<?php
// Maakit temporary, text-only guest chat. No customer/staff identity is reused.
require_once __DIR__.'/inc/fn.php';
// Release only after the hosting operator enables the beta in private config.php.
if (!defined('MAAKIT_CHAT_ENABLED') || MAAKIT_CHAT_ENABLED !== true) {
 header('Cache-Control: no-store'); header('X-Robots-Tag: noindex'); http_response_code(503);
 exit('Maakit Chat is not enabled yet.');
}
header('Cache-Control: no-store, private, max-age=0');
header('X-Robots-Tag: noindex, nofollow');
header('Referrer-Policy: no-referrer');
$nonce=base64_encode(random_bytes(18));
header("Content-Security-Policy: default-src 'none'; script-src 'nonce-$nonce'; style-src 'nonce-$nonce'; connect-src 'self'; form-action 'self'; base-uri 'none'; frame-ancestors 'none'");
function mcq($sql,$args=[]){global $pdo;$s=$pdo->prepare($sql);$s->execute($args);return $s;}
function mcid(){return bin2hex(random_bytes(16));}
function mcroom($id){return mcq('SELECT * FROM mkchat_rooms WHERE a=? OR b=?',[$id,$id])->fetch();}
function mcfail($m){throw new DomainException($m);}
function mcclean(){
 mcq('DELETE FROM mkchat_rooms WHERE touched < UTC_TIMESTAMP()-INTERVAL 30 MINUTE OR (accepted=0 AND touched < UTC_TIMESTAMP()-INTERVAL 2 MINUTE)');
 mcq('DELETE FROM mkchat_people WHERE seen < UTC_TIMESTAMP()-INTERVAL 2 MINUTE');
}
if($_SERVER['REQUEST_METHOD']==='POST'){
 header('Content-Type: application/json; charset=utf-8');
 if(!csrf_ok()){http_response_code(403);echo '{"error":"Reload this page."}';exit;}
 $action=post('action');$id=$_SESSION['mkchat_id']??'';
 $lock='mkchat-'.substr(hash('sha256',DB_NAME),0,32);$held=false;
 try{
  $held=(int)mcq('SELECT GET_LOCK(?,2)',[$lock])->fetchColumn()===1;
  if(!$held)mcfail('Busy. Try again.');
  $pdo->beginTransaction();mcclean();
  $me=$id?mcq('SELECT * FROM mkchat_people WHERE id=?',[$id])->fetch():false;
  if(!$me){unset($_SESSION['mkchat_id']);$id='';}
  if($action==='join'){
   if($me)mcfail('Already joined.');
   $name=post('name');
   if(post('adult')!=='yes'||mb_strlen($name)<2||mb_strlen($name)>50||!preg_match('/^[\p{L}\p{M}\p{N} _.-]+$/u',$name))mcfail('Enter a valid nickname (2–50 letters/numbers) and confirm 18+.');
   if(time()-(int)($_SESSION['mkchat_join']??0)<10)mcfail('Please try again in a moment.');
   $origin=hash_hmac('sha256',$_SERVER['REMOTE_ADDR']??'',DB_PASS);
   if((int)mcq('SELECT COUNT(*) FROM mkchat_people WHERE origin=?',[$origin])->fetchColumn()>=10|| (int)mcq('SELECT COUNT(*) FROM mkchat_people')->fetchColumn()>=300)mcfail('Chat is busy.');
   $id=mcid();mcq('INSERT INTO mkchat_people(id,name,origin,seen) VALUES(?,?,?,UTC_TIMESTAMP())',[$id,$name,$origin]);
   $_SESSION['mkchat_id']=$id;$_SESSION['mkchat_join']=time();
   $me=['id'=>$id,'name'=>$name];
  }
  if(!$me){
   $result=['me'=>null,'online'=>(int)mcq('SELECT COUNT(*) FROM mkchat_people WHERE seen>=UTC_TIMESTAMP()-INTERVAL 45 SECOND')->fetchColumn()];
  }else{
   mcq('UPDATE mkchat_people SET seen=UTC_TIMESTAMP() WHERE id=?',[$id]);
   $room=mcroom($id);$rid=post('room');
   $peer=$room?($room['a']===$id?$room['b']:$room['a']):'';
   if($action==='invite'){
    $to=post('peer');
    if($room||$to===$id||!preg_match('/^[a-f0-9]{32}$/D',$to))mcfail('Select an available person.');
    if(time()-(int)($_SESSION['mkchat_invite']??0)<5)mcfail('Try again in a moment.');
    if(!mcq('SELECT id FROM mkchat_people WHERE id=? AND seen>=UTC_TIMESTAMP()-INTERVAL 45 SECOND',[$to])->fetch()||mcroom($to)||mcq('SELECT 1 FROM mkchat_blocks WHERE (owner=? AND peer=?) OR (owner=? AND peer=?)',[$id,$to,$to,$id])->fetch())mcfail('Person unavailable.');
    mcq('INSERT INTO mkchat_rooms(id,a,b,touched) VALUES(?,?,?,UTC_TIMESTAMP())',[mcid(),$id,$to]);$_SESSION['mkchat_invite']=time();
   }elseif(in_array($action,['accept','end','send','block'],true)){
    if(!$room||$rid!==$room['id'])mcfail('This chat has ended.');
    if($action==='accept'){
     if($room['b']!==$id||$room['accepted'])mcfail('No pending request.');
     mcq('UPDATE mkchat_rooms SET accepted=1,touched=UTC_TIMESTAMP() WHERE id=?',[$rid]);
    }elseif($action==='end'||$action==='block'){
     if($action==='block')mcq('INSERT IGNORE INTO mkchat_blocks(owner,peer) VALUES(?,?)',[$id,$peer]);
     mcq('DELETE FROM mkchat_rooms WHERE id=?',[$rid]);
    }else{
     $body=post('body');
     if(!$room['accepted']||$body===''||mb_strlen($body)>1000||strlen($body)>4000)mcfail('Invalid message.');
     if((float)($_SESSION['mkchat_sent']??0)+0.8>microtime(true))mcfail('Sending too quickly.');
     if((int)mcq('SELECT COUNT(*) FROM mkchat_messages WHERE room=?',[$rid])->fetchColumn()>=1000)mcfail('Chat limit reached. End and start another chat.');
     mcq('INSERT INTO mkchat_messages(room,sender,body,created) VALUES(?,?,?,UTC_TIMESTAMP())',[$rid,$id,$body]);
     mcq('UPDATE mkchat_rooms SET touched=UTC_TIMESTAMP() WHERE id=?',[$rid]);$_SESSION['mkchat_sent']=microtime(true);
    }
   }elseif($action==='leave'){
    mcq('DELETE FROM mkchat_people WHERE id=?',[$id]);unset($_SESSION['mkchat_id']);$me=null;
   }elseif(!in_array($action,['poll','join'],true))mcfail('Unknown action.');
   $online=(int)mcq('SELECT COUNT(*) FROM mkchat_people WHERE seen>=UTC_TIMESTAMP()-INTERVAL 45 SECOND')->fetchColumn();
   $result=['me'=>$me?['name'=>$me['name'],'id'=>$id]:null,'online'=>$online,'people'=>[],'room'=>null,'messages'=>[]];
   if($me){
    $room=mcroom($id);
    $result['people']=mcq('SELECT p.id,p.name, EXISTS(SELECT 1 FROM mkchat_rooms r WHERE r.a=p.id OR r.b=p.id) AS busy FROM mkchat_people p WHERE p.id<>? AND p.seen>=UTC_TIMESTAMP()-INTERVAL 45 SECOND AND NOT EXISTS(SELECT 1 FROM mkchat_blocks x WHERE (x.owner=? AND x.peer=p.id) OR (x.peer=? AND x.owner=p.id)) ORDER BY p.name,p.id LIMIT 300',[$id,$id,$id])->fetchAll();
    if($room){
     $peer=$room['a']===$id?$room['b']:$room['a'];
     $result['room']=['id'=>$room['id'],'name'=>mcq('SELECT name FROM mkchat_people WHERE id=?',[$peer])->fetchColumn(),'accepted'=>(bool)$room['accepted'],'incoming'=>$room['b']===$id];
     if($room['accepted'])$result['messages']=mcq('SELECT id,sender,body FROM mkchat_messages WHERE room=? AND id>? ORDER BY id LIMIT 100',[$room['id'],post('room')===$room['id']?max(0,(int)post('after')):0])->fetchAll();
    }
   }
  }
  $pdo->commit();
 }catch(DomainException $e){if($pdo->inTransaction())$pdo->rollBack();$result=['error'=>$e->getMessage()];}
 catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();http_response_code(503);$result=['error'=>'Chat temporarily unavailable.'];}
 finally{if($held)mcq('SELECT RELEASE_LOCK(?)',[$lock]);}
 echo json_encode($result,JSON_INVALID_UTF8_SUBSTITUTE);exit;
}
?><!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Maakit Chat</title>
<style nonce="<?=h($nonce)?>">
*{box-sizing:border-box}body{margin:0;background:#fff6ef;color:#2a1530;font:16px 'Noto Sans Devanagari','Mukta','Hind',Arial,sans-serif}main{max-width:780px;margin:auto;padding:20px}header{display:flex;justify-content:space-between;align-items:center;gap:12px}h1{font-size:28px}a{color:#a51a54}section{background:white;border:1px solid #eddce3;border-radius:22px;padding:18px;margin:15px 0}button,input{font:inherit;border-radius:12px;padding:12px;min-height:44px}input:not([type=checkbox]){width:100%;border:1px solid #bfaab4}button{border:0;background:#b51d5b;color:white;cursor:pointer}button:disabled{opacity:.5;cursor:default}.quiet{background:#f4e6ec;color:#6d2444}.line{display:flex;gap:8px;align-items:center;flex-wrap:wrap}.line input{flex:1;width:auto;min-width:100px}.person{display:flex;align-items:center;justify-content:space-between;border-bottom:1px solid #f1e5eb;padding:10px 0;gap:8px}.person span{overflow-wrap:anywhere}.dot{display:inline-block;width:10px;height:10px;background:#18874a;border-radius:50%;margin-right:6px}#messages{height: min(48vh,430px);overflow:auto;display:flex;flex-direction:column;gap:8px;padding:8px;background:#faf4f7;border-radius:12px}.bubble{align-self:flex-start;background:#eee0e8;padding:10px 14px;border-radius:15px;max-width:85%;white-space:pre-wrap;overflow-wrap:anywhere}.mine{align-self:flex-end;background:#b51d5b;color:white}small{display:block;line-height:1.6;color:#634b5c}#status{min-height:24px;color:#a51a54}[hidden]{display:none!important}label{display:block;margin:12px 0}#online{white-space:nowrap}
</style></head><body><main>
<header><div><a href="/">Maakit home</a><h1>Maakit Chat / बातचीत</h1></div><span id="online">Connecting…</span></header>
<p id="status" role="status"></p>
<section id="join" hidden><h2>Start chatting</h2><form id="joinform"><label>Nickname / अपना नाम<input id="name" required maxlength="50" minlength="2" autocomplete="off"></label><label><input type="checkbox" id="adult" required> I am 18 or older.</label><button>Join chat / जुड़ें</button></form><small>Use a nickname, not your phone number. No permanent account is created.</small></section>
<section id="lobby" hidden><div class="line"><h2 id="welcome"></h2><button id="leave" class="quiet">Leave / बाहर जाएं</button></div><h3>Online people / ऑनलाइन लोग</h3><label>Search by nickname / नाम से खोजें<input id="people-search" type="search" maxlength="50" autocomplete="off"></label><div id="people"></div></section>
<section id="chat" hidden><h2 id="peer"></h2><p id="pending"></p><div class="line"><button id="accept" hidden>Accept / स्वीकार करें</button><button id="end" class="quiet">End chat & delete / चैट मिटाएं</button><button id="block" class="quiet">Block / ब्लॉक</button></div><div id="messages" role="log" aria-live="polite"></div><form id="send" class="line"><input id="message" aria-label="Message" maxlength="1000" required autocomplete="off" placeholder="Type a message…"><button>Send / भेजें</button></form></section>
<small>Only accepted one-to-one chats. End Chat removes messages for both from the active database. Offline for two minutes or no messages for 30 minutes also expires a chat (cleanup on next request). Screenshots, copies and hosting backups may remain. Not end-to-end encrypted. Do not share personal information. Block unwanted requests; <a href="/support.php">contact Maakit support</a> for abuse.</small>
<script nonce="<?=h($nonce)?>">
const csrf=<?=json_encode(csrf())?>,$=id=>document.getElementById(id);
let room=null,me=null,after=0,busy=false,timer,people=[];
function show(id,yes){$(id).hidden=!yes}
function status(s){$('status').textContent=s}
function nicknameKey(value){return value.trim().normalize('NFC').toLowerCase()}
function renderPeople(){
 const query=nicknameKey($('people-search').value);
 const matches=people.filter(person=>nicknameKey(person.name).includes(query));
 $('people').replaceChildren();
 for(const p of matches){const row=document.createElement('div');row.className='person';const name=document.createElement('span');name.textContent=p.name+' · '+p.id.slice(0,6);const b=document.createElement('button');b.textContent=Number(p.busy)?'Busy':'Chat';b.disabled=!!room||!!Number(p.busy);b.onclick=()=>act('invite',{peer:p.id});row.append(name,b);$('people').append(row)}
 if(!matches.length)$('people').textContent=query?'No matching online people.':'No other online people yet.';
}
function render(d){
 $('online').textContent=d.online+' online';me=d.me;
 show('join',!me);show('lobby',!!me);show('chat',!!d.room);
 if(!me){room=null;after=0;people=[];$('people-search').value='';$('people').replaceChildren();$('messages').replaceChildren();return}
 $('welcome').textContent='Hello, '+me.name;
 if(room?.id!==d.room?.id){$('messages').replaceChildren();$('message').value='';after=0}
 if(room&&!d.room)status('Chat ended. Messages removed.');
 room=d.room;
 people=d.people||[];
 renderPeople();
 if(!room)return;
 $('peer').textContent=room.name;
 $('pending').textContent=room.accepted?'Private conversation':room.incoming?'Incoming chat request':'Waiting for acceptance…';
 show('accept',!room.accepted&&room.incoming);show('messages',room.accepted);show('send',room.accepted);
 for(const m of d.messages||[]){const el=document.createElement('div');el.className='bubble'+(m.sender===me.id?' mine':'');el.textContent=m.body;$('messages').append(el);after=Math.max(after,Number(m.id))}
 if(d.messages?.length)$('messages').scrollTop=$('messages').scrollHeight;
}
async function act(action,extra={}){
 if(busy)return false;busy=true;clearTimeout(timer);
 try{const body=new URLSearchParams({csrf,action,room:room?.id||'',after:String(after),...extra});const r=await fetch(location.pathname,{method:'POST',body,cache:'no-store',credentials:'same-origin'});const d=await r.json();if(d.error){status(d.error);return false}status('');render(d);return true}
 catch(e){status('Connection lost. Retrying…');$('messages').replaceChildren();after=0;return false}
 finally{busy=false;timer=setTimeout(()=>act('poll'),3000)}
}
$('people-search').oninput=renderPeople;
$('joinform').onsubmit=e=>{e.preventDefault();act('join',{name:$('name').value,adult:$('adult').checked?'yes':'no'})};
$('accept').onclick=()=>act('accept');
$('end').onclick=()=>{if(confirm('End this chat and delete messages for both?'))act('end')};
$('block').onclick=()=>act('block');
$('leave').onclick=()=>{if(confirm('Leave chat? Active messages will be deleted.'))act('leave')};
$('send').onsubmit=async e=>{e.preventDefault();const v=$('message').value;if(await act('send',{body:v}))$('message').value=''};
act('poll');
</script></main></body></html>
