<?php
// Isolated CI integration test for temporary guest chat. Never runs on production.
require_once __DIR__.'/../../config.php';
if (PHP_SAPI !== 'cli' || DB_NAME !== 'maakit_jaanch') throw new RuntimeException('CI database only');
require_once __DIR__.'/../../inc/db.php';
$pdo->exec(file_get_contents(__DIR__.'/../../sql/maakit-chat.sql'));
function mc_check(bool $ok,string $what):void{if(!$ok)throw new RuntimeException('Guest chat: '.$what);}
$root=dirname(__DIR__,2);
$flag=tempnam(sys_get_temp_dir(),'mkchat-flag-');
$log=tempnam(sys_get_temp_dir(),'mkchat-log-');
file_put_contents($flag,"<?php define('MAAKIT_CHAT_ENABLED',true);");
$sock=stream_socket_server('tcp://127.0.0.1:0',$errno,$err);
mc_check($sock!==false,'allocate local port');
$address=stream_socket_get_name($sock,false);fclose($sock);
$base='http://'.$address.'/chat.php';
$proc=proc_open([PHP_BINARY,'-d','auto_prepend_file='.$flag,'-S',$address,'-t',$root],[0=>['pipe','r'],1=>['file',$log,'a'],2=>['file',$log,'a']],$pipes);
mc_check(is_resource($proc),'start test server');fclose($pipes[0]);
function mc_http(string $base,array &$session,?array $body=null):array{
 $c=curl_init($base);
 $opts=[CURLOPT_RETURNTRANSFER=>true,CURLOPT_HEADER=>true,CURLOPT_TIMEOUT=>8,CURLOPT_PROXY=>''];
 if(isset($session['cookie']))$opts[CURLOPT_COOKIE]=$session['cookie'];
 if($body!==null){$opts[CURLOPT_POST]=true;$opts[CURLOPT_POSTFIELDS]=http_build_query($body+['csrf'=>$session['csrf']??'']);}
 curl_setopt_array($c,$opts);$raw=curl_exec($c);$status=curl_getinfo($c,CURLINFO_HTTP_CODE);$size=curl_getinfo($c,CURLINFO_HEADER_SIZE);curl_close($c);
 mc_check(is_string($raw),'HTTP request');$head=substr($raw,0,$size);$data=substr($raw,$size);
 if(preg_match('/^Set-Cookie:\s*(PHPSESSID=[^;\r\n]+)/mi',$head,$m))$session['cookie']=$m[1];
 if($body===null){mc_check($status===200&&preg_match('/const csrf="([a-f0-9]+)"/',$data,$m)===1,'page and CSRF');$session['csrf']=$m[1];mc_check(stripos($head,'no-store')!==false,'private page not cached');return [];}
 $j=json_decode($data,true);mc_check(is_array($j),'JSON response');return [$status,$j];
}
function mc_action(string $base,array &$s,string $action,array $extra=[]):array{
 [$status,$data]=mc_http($base,$s,['action'=>$action]+$extra);
 mc_check($status===200&&!isset($data['error']),$action.' failed');return $data;
}
try{
 $ready=false;for($i=0;$i<40;$i++){[$host,$port]=explode(':',$address);$c=@fsockopen($host,(int)$port,$e,$m,.1);if($c){fclose($c);$ready=true;break;}usleep(100000);}
 mc_check($ready,'server starts');
 $a=[];$b=[];$c=[];foreach([&$a,&$b,&$c] as &$s)mc_http($base,$s);unset($s);
 [$status,$bad]=mc_http($base,$a,['action'=>'join','name'=>'Test Adult A','adult'=>'yes','csrf'=>'wrong']);mc_check($status===403,'CSRF rejects forged request');
 $aa=mc_action($base,$a,'join',['name'=>'Test Adult A','adult'=>'yes']);
 $bb=mc_action($base,$b,'join',['name'=>'Test Adult B','adult'=>'yes']);
 $cc=mc_action($base,$c,'join',['name'=>'Test Adult C','adult'=>'yes']);
 $invite=mc_action($base,$a,'invite',['peer'=>$bb['me']['id']]);$room=$invite['room']['id'];
 mc_check(!$invite['room']['accepted'],'consent required');
 $pending=mc_action($base,$b,'poll');mc_check($pending['room']['incoming'],'incoming request visible');
 [$status,$bad]=mc_http($base,$a,['action'=>'send','room'=>$room,'body'=>'not allowed yet']);mc_check(isset($bad['error']),'pre-consent message rejected');
 mc_action($base,$b,'accept',['room'=>$room]);
 $sent=mc_action($base,$a,'send',['room'=>$room,'body'=>'Synthetic hello']);
 mc_check(count($sent['messages'])===1,'sender receives own message');
 $received=mc_action($base,$b,'poll',['room'=>$room]);mc_check(($received['messages'][0]['body']??'')==='Synthetic hello','recipient receives message');
 $mid=(string)$received['messages'][0]['id'];
 mc_check(!empty($received['v4']),'V4 tables enabled');
 $ack=mc_action($base,$b,'poll',['room'=>$room,'after'=>$mid,'read_after'=>$mid,'typing'=>'yes']);
 $seen=mc_action($base,$a,'poll',['room'=>$room,'after'=>$mid]);
 mc_check((string)$seen['room']['peerRead']===$mid&&(string)$seen['room']['peerDelivered']===$mid&&!empty($seen['room']['typing']),'peer receipts and typing');
 $react=mc_action($base,$b,'react',['room'=>$room,'message_id'=>$mid,'emoji'=>'❤️']);
 mc_check(($react['reactions'][0]['emoji']??'')==='❤️','reaction saved');
 $seen=mc_action($base,$a,'poll',['room'=>$room]);
 mc_check(($seen['reactions'][0]['emoji']??'')==='❤️','peer reaction visible');
 [$status,$bad]=mc_http($base,$c,['action'=>'react','room'=>$room,'message_id'=>$mid,'emoji'=>'👍']);mc_check(isset($bad['error']),'third guest cannot react');
 $outsider=mc_action($base,$c,'poll',['room'=>$room]);mc_check(empty($outsider['messages'])&&empty($outsider['room']),'third guest cannot read');
 [$status,$bad]=mc_http($base,$c,['action'=>'send','room'=>$room,'body'=>'forbidden']);mc_check(isset($bad['error']),'third guest cannot send');
 mc_action($base,$b,'end',['room'=>$room]);$ended=mc_action($base,$a,'poll',['room'=>$room]);mc_check(empty($ended['room'])&&empty($ended['messages']),'end removes conversation for both');
 $q=$pdo->prepare('SELECT COUNT(*) FROM mkchat_messages WHERE room=?');$q->execute([$room]);mc_check((int)$q->fetchColumn()===0,'server deleted messages');
 $q=$pdo->prepare('SELECT COUNT(*) FROM mkchat_reactions WHERE message_id=?');$q->execute([$mid]);mc_check((int)$q->fetchColumn()===0,'reactions deleted with messages');
 $q=$pdo->prepare('SELECT COUNT(*) FROM mkchat_state WHERE room=?');$q->execute([$room]);mc_check((int)$q->fetchColumn()===0,'receipt and typing metadata deleted with room');
 foreach([&$a,&$b,&$c] as &$s)mc_action($base,$s,'leave');unset($s);
 echo "Guest chat: consent, CSRF, isolation, message delivery and deletion passed\n";
}finally{proc_terminate($proc);proc_close($proc);@unlink($flag);@unlink($log);}
