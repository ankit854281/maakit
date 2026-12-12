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
     $result['room']=['id'=>$room['id'],'name'=>mcq('SELECT name FROM mkchat_people WHERE id=?',[$peer])->fetchColumn(),'accepted'=>(bool)$room['accepted'],'incoming'=>$room['b']===$id,'peerId'=>$peer,'online'=>(bool)mcq('SELECT 1 FROM mkchat_people WHERE id=? AND seen>=UTC_TIMESTAMP()-INTERVAL 45 SECOND',[$peer])->fetchColumn()];
     if($room['accepted'])$result['messages']=mcq('SELECT id,sender,body,created FROM mkchat_messages WHERE room=? AND id>? ORDER BY id LIMIT 100',[$room['id'],post('room')===$room['id']?max(0,(int)post('after')):0])->fetchAll();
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
:root{color-scheme:light;--bg:#fff6ef;--surface:#fff;--ink:#2a1530;--muted:#765f70;--line:#efdee5;--brand:#b51d5b;--soft:#f9e8ef;--chat:#f7eef1;--green:#16784b}
*{box-sizing:border-box}body{margin:0;background:var(--bg);color:var(--ink);font:16px 'Noto Sans Devanagari','Mukta','Hind',Arial,sans-serif}body.dark{color-scheme:dark;--bg:#1c101e;--surface:#291c2b;--ink:#fff1f8;--muted:#cbb4c3;--line:#483244;--brand:#a91b57;--soft:#45263b;--chat:#211523;--green:#80e3a7}main{max-width:900px;margin:auto;padding:16px}header,.line,.chathead{display:flex;justify-content:space-between;align-items:center;gap:10px}h1,h2,h3,p{margin:0}h1{font-size:23px}h2{font-size:20px}h3{font-size:15px}a{color:inherit}button,input{font:inherit;border-radius:12px;padding:11px;min-height:44px}input:not([type=checkbox]){width:100%;border:1px solid var(--line);background:var(--surface);color:var(--ink)}button{border:0;background:var(--brand);color:white;cursor:pointer;font-weight:600}button:disabled{opacity:.5;cursor:default}.quiet{background:var(--soft);color:var(--ink)}button:focus-visible,input:focus-visible,a:focus-visible{outline:3px solid #df8b32;outline-offset:2px}section{background:var(--surface);border:1px solid var(--line);border-radius:24px;padding:18px;margin:12px 0}.brand{display:flex;align-items:center;gap:10px}.logo,.avatar{display:grid;place-items:center;border-radius:50%;flex:none;background:var(--soft);color:var(--ink);font-weight:700}.logo{width:44px;height:44px;background:var(--brand);color:white}.avatar{width:44px;height:44px;position:relative}.available:after{content:"";position:absolute;bottom:0;right:0;width:11px;height:11px;border:2px solid var(--surface);border-radius:50%;background:var(--green)}.person{display:flex;align-items:center;gap:12px;padding:12px 0;border-bottom:1px solid var(--line)}.person:last-child{border:0}.person .who{flex:1;min-width:0}.person strong,.person small{display:block;overflow-wrap:anywhere}.person button{min-width:64px}.muted,small{color:var(--muted);font-size:13px;line-height:1.5}.pill{font-size:13px;color:var(--green);background:var(--surface);padding:7px 10px;border-radius:99px;white-space:nowrap}.dot{display:inline-block;width:8px;height:8px;background:var(--green);border-radius:50%;margin-right:5px}.brand small{display:block}#alert-banner{background:var(--soft);color:var(--ink);border:1px solid var(--line);padding:10px 14px;border-radius:12px;margin:8px 0;font-size:14px}#alert-settings{padding:14px}#status{font-size:13px;min-height:22px;color:var(--muted);margin-top:8px}#join{max-width:440px;margin:20px auto}label{display:block;margin:12px 0}#join button{width:100%}#lobby h3{margin-top:20px}#people{max-height:50vh;overflow:auto}#chat{padding:0;overflow:hidden;display:flex;flex-direction:column;height:min(74vh,680px);height:min(74dvh,680px)}.chathead{padding:12px 14px;border-bottom:1px solid var(--line)}.chathead .who{flex:1;min-width:0;overflow-wrap:anywhere}.chathead button{font-size:13px}.notice{text-align:center;padding:8px 12px;background:var(--soft);font-size:12px;color:var(--muted)}.tools{display:flex;gap:8px;padding:8px 12px;flex-wrap:wrap}.tools button{font-size:13px;min-height:36px;padding:7px 10px}.messages{flex:1;min-height:0;overflow:auto;display:flex;flex-direction:column;gap:8px;padding:14px;background:var(--chat)}.bubble{align-self:flex-start;background:var(--surface);padding:10px 12px 6px;border-radius:16px 16px 16px 4px;max-width:85%;overflow-wrap:anywhere;white-space:pre-wrap}.mine{align-self:flex-end;background:var(--brand);color:white;border-radius:16px 16px 4px 16px}.bubble .meta{display:flex;justify-content:flex-end;gap:8px;font-size:11px;opacity:.85;white-space:normal}.bubble .reply{background:transparent;color:inherit;font-size:12px;min-height:28px;padding:0 5px;text-decoration:underline}.composer{padding:10px;display:flex;align-items:center;gap:6px;border-top:1px solid var(--line);background:var(--surface)}.composer input{flex:1;min-width:0}.composer button{flex:none}.emoji{display:flex;gap:5px;flex-wrap:wrap;padding:8px}.emoji button{background:var(--soft);color:var(--ink);font-size:20px;padding:7px 10px}.quote{display:flex;align-items:center;justify-content:space-between;padding:8px 12px;font-size:13px;background:var(--soft);gap:8px}.quote span{overflow:hidden;text-overflow:ellipsis;white-space:nowrap}.empty{padding:26px 8px;text-align:center;color:var(--muted)}.foot{display:block;margin:14px 0;line-height:1.6}.foot summary{cursor:pointer}.foot p{margin:8px 0}[hidden]{display:none!important}#pending{padding:12px 14px}#chat[data-active="false"]{height:auto}@media(max-width:600px){main{padding:10px}body.in-chat main{padding:0;display:flex;flex-direction:column;height:100dvh}body.in-chat header,body.in-chat #lobby,body.in-chat .foot{display:none}body.in-chat #status{padding:0 10px;margin:0}body.in-chat #chat{height:auto;flex:1;min-height:0;margin:0;border-radius:0;border:0}body.in-chat #chat[data-active="false"]{height:auto}.chathead{padding:10px}.chathead button{min-width:48px}.brand small{font-size:11px}}
</style></head><body><main>
<header><div class="brand"><div class="logo" aria-hidden="true">M</div><div><h1>Maakit Chat</h1><small>बात खत्म, चैट खत्म।</small></div></div><div class="line"><span class="pill" id="online">Connecting…</span><button class="quiet" id="theme" aria-label="Switch theme">☾</button><button class="quiet" id="alerts" aria-label="Notification settings" aria-expanded="false">Alerts</button></div></header>
<p id="status" role="status"></p><section id="alert-settings" hidden><h2>Notifications</h2><label><input id="online-alert" type="checkbox"> Alert when more guests come online (no names)</label><label><input id="sound-alert" type="checkbox"> Sound for new messages and requests</label><button id="device-alert" class="quiet">Enable device alerts</button><p id="alert-help" class="muted">Alerts work while this chat page is connected. Device alerts require browser permission; messages are never shown in lock-screen previews. Closed-page push is not supported.</p></section><div id="alert-banner" role="status" hidden></div>
<section id="join" hidden><h2>Start a conversation</h2><p class="muted">अपना नाम डालें। मोबाइल नंबर की जरूरत नहीं।</p><form id="joinform"><label>Nickname / अपना नाम<input id="name" required maxlength="50" minlength="2" autocomplete="off"></label><label><input type="checkbox" id="adult" required> I am 18 or older.</label><button>Join chat / जुड़ें</button></form><small>Use a nickname, not your phone number. No permanent account is created.</small></section>
<section id="lobby" hidden><div class="line"><div><small>Welcome / स्वागत है</small><h2 id="welcome"></h2></div><button id="leave" class="quiet">Leave</button></div><h3>Discover online people / ऑनलाइन लोग</h3><label><input aria-label="Search by nickname" placeholder="Search people / नाम खोजें" id="people-search" type="search" maxlength="50" autocomplete="off"></label><div id="people"></div></section>
<section id="chat" data-active="false" hidden><div class="chathead"><button id="back" class="quiet" aria-label="Back to people">‹</button><div class="avatar" id="peer-avatar"></div><div class="who"><h2 id="peer"></h2><small id="peer-status"></small></div><button id="end">End</button></div><div class="notice">Temporary chat · End deletes active messages for both</div><p id="pending"></p><div class="tools"><button id="accept" hidden>Accept / स्वीकार करें</button><button id="block" class="quiet">Block</button><a class="muted" href="/support.php" target="_blank" rel="noopener noreferrer">Report abuse</a><button id="chat-theme" class="quiet">☾ Theme</button><button id="chat-alerts" class="quiet">Alerts</button></div><div id="messages" class="messages" role="log" aria-live="polite"></div><div id="quote" class="quote" hidden><span id="quote-text"></span><button id="cancel-quote" class="quiet" aria-label="Cancel reply">×</button></div><div id="emoji" class="emoji" hidden></div><form id="send" class="composer"><button type="button" id="emoji-toggle" class="quiet" aria-label="Emoji picker">☺</button><input id="message" aria-label="Message" maxlength="1000" required autocomplete="off" placeholder="Message / संदेश"><button>Send</button></form></section>
<details class="foot muted"><summary>Privacy & safety / गोपनीयता</summary><p>Only accepted one-to-one chats. End Chat removes messages for both from the active database. Offline for two minutes or no messages for 30 minutes also expires a chat (cleanup on next request). Screenshots, copies and hosting backups may remain. Not end-to-end encrypted. Do not share personal information. Block unwanted requests and <a href="/support.php">contact Maakit support</a> for abuse.</p><a href="/">Maakit home</a></details>
<script nonce="<?=h($nonce)?>">
const csrf=<?=json_encode(csrf())?>,$=id=>document.getElementById(id);
let room=null,me=null,after=0,timer,people=[],reply='',minimized=false,chain=Promise.resolve(),pollQueued=false;
let priorOnline=null,priorRoom=null,unread=0,deviceOptIn=false,audio=null,bannerTimer,alertGeneration=0;
function show(id,yes){$(id).hidden=!yes}
function updateTitle(){document.title=unread?'('+unread+') Maakit Chat':'Maakit Chat'}
function markVisible(){if(!document.hidden&&!minimized&&room?.accepted){unread=0;updateTitle()}}
document.addEventListener('visibilitychange',markVisible);
function alertUser(message,kind){
 const generation=++alertGeneration;
 $('alert-banner').textContent=message;show('alert-banner',true);
 clearTimeout(bannerTimer);bannerTimer=setTimeout(()=>show('alert-banner',false),6000);
 if(kind!=='online'&&$('sound-alert').checked&&audio?.state==='running'){
  try{const osc=audio.createOscillator(),gain=audio.createGain();osc.frequency.value=660;gain.gain.setValueAtTime(.09,audio.currentTime);gain.gain.exponentialRampToValueAtTime(.001,audio.currentTime+.16);osc.connect(gain);gain.connect(audio.destination);osc.start();osc.stop(audio.currentTime+.17)}catch(e){}
 }
 if(deviceOptIn&&document.hidden&&'Notification' in window&&Notification.permission==='granted'){
  const opts={body:message,tag:'maakit-chat-alert',renotify:false};
  if('serviceWorker' in navigator){
   navigator.serviceWorker.getRegistration().then(reg=>{if(generation!==alertGeneration)return;if(reg)return reg.showNotification('Maakit Chat',opts);try{new Notification('Maakit Chat',opts)}catch(e){}}).catch(()=>{});
  }else{try{new Notification('Maakit Chat',opts)}catch(e){}}
 }
}
function settings(){const open=$('alert-settings').hidden;show('alert-settings',open);$('alerts').setAttribute('aria-expanded',String(open))}
$('alerts').onclick=settings;$('chat-alerts').onclick=settings;
$('sound-alert').onchange=async()=>{if(!$('sound-alert').checked)return;try{const A=window.AudioContext||window.webkitAudioContext;if(!A)throw Error('Audio unavailable');audio=audio||new A();await audio.resume()}catch(e){$('sound-alert').checked=false;status('Sound is unavailable on this browser.')}};
$('device-alert').onclick=async()=>{if(!('Notification' in window)){status('Device notifications are unavailable. In-page alerts still work.');return}try{deviceOptIn=(await Notification.requestPermission())==='granted';$('device-alert').textContent=deviceOptIn?'Device alerts enabled':'Enable device alerts';status(deviceOptIn?'Device alerts enabled while connected.':'Permission not granted.')}catch(e){status('Browser notification permission unavailable.')}};

function status(s){$('status').textContent=s}
function nicknameKey(value){return value.trim().normalize('NFC').toLowerCase()}
function initial(name){return Array.from(name.trim())[0]?.toUpperCase()||'?'}
function clearReply(){reply='';show('quote',false)}
function renderPeople(){
 const query=nicknameKey($('people-search').value),matches=people.filter(p=>nicknameKey(p.name).includes(query));
 $('people').replaceChildren();
 for(const p of matches){
  const row=document.createElement('div');row.className='person';
  const av=document.createElement('div');av.className='avatar available';av.textContent=initial(p.name);
  const who=document.createElement('div');who.className='who';
  const name=document.createElement('strong');name.textContent=p.name;
  const sub=document.createElement('small');sub.textContent=(Number(p.busy)?'In a chat':'Online')+' · '+p.id.slice(0,6);
  who.append(name,sub);const b=document.createElement('button');
  const current=room&&room.name===p.name&&p.id===room.peerId;
  b.textContent=current?'Open':Number(p.busy)?'Busy':'Chat';
  b.disabled=!current&&(!!room||!!Number(p.busy));
  b.onclick=()=>{if(current){minimized=false;layout()}else act('invite',{peer:p.id})};
  row.append(av,who,b);$('people').append(row)
 }
 if(!matches.length){const e=document.createElement('p');e.className='empty';e.textContent=query?'No matching online people.':'No other online people yet.';$('people').append(e)}
 if(room&&minimized){const b=document.createElement('button');b.textContent='Return to chat with '+room.name;b.onclick=()=>{minimized=false;layout()};$('people').prepend(b)}
}
function layout(){
 show('join',!me);show('lobby',!!me);show('chat',!!room&&!minimized);markVisible();
 document.body.classList.toggle('in-chat',!!room&&!minimized)
}
function render(d){
 $('online').textContent=d.online+' online';me=d.me;
 if(me&&priorOnline!==null&&d.online>priorOnline&&$('online-alert').checked)alertUser('More guests are online now.','online');
 priorOnline=me?d.online:null;
 if(!me){room=null;after=0;people=[];minimized=false;priorRoom=null;unread=0;updateTitle();alertGeneration++;show('alert-banner',false);$('people-search').value='';$('people').replaceChildren();$('messages').replaceChildren();$('message').value='';clearReply();layout();return}
 $('welcome').textContent=me.name;
 const changed=room?.id!==d.room?.id;
 if(changed){unread=0;updateTitle();alertGeneration++;show('alert-banner',false);$('messages').replaceChildren();$('message').value='';after=0;minimized=false;clearReply();show('emoji',false)}
 if(room&&!d.room)status('Chat ended. Messages removed.');
 room=d.room;people=d.people||[];layout();renderPeople();
 if(room?.incoming&&!room.accepted&&priorRoom!==room.id)alertUser('New chat request. Open Maakit Chat to respond.','request');
 priorRoom=room?.id||null;
 if(!room)return;
 $('chat').dataset.active=String(room.accepted);
 $('peer').textContent=room.name;$('peer-avatar').textContent=initial(room.name);
 $('peer-avatar').classList.toggle('available',room.online);
 $('peer-status').textContent=room.online?'Online':'Connection away';
 $('pending').textContent=room.accepted?'':room.incoming?'Incoming chat request · Accept to start':'Waiting for acceptance…';
 show('pending',!room.accepted);show('accept',!room.accepted&&room.incoming);show('messages',room.accepted);show('send',room.accepted);
 const incoming=(d.messages||[]).filter(m=>m.sender!==me.id&&Number(m.id)>after);
 if(incoming.length){if(document.hidden||minimized){unread+=incoming.length;updateTitle()}if(!changed||document.hidden||minimized)alertUser('New message in your chat.','message')}
 const msg=$('messages'),nearBottom=msg.scrollHeight-msg.scrollTop-msg.clientHeight<90;
 for(const m of d.messages||[]){
  const el=document.createElement('div');el.className='bubble'+(m.sender===me.id?' mine':'');
  const body=document.createElement('div');body.textContent=m.body;
  const meta=document.createElement('div');meta.className='meta';
  const t=document.createElement('span');const dt=new Date(m.created.replace(' ','T')+'Z');t.textContent=Number.isNaN(dt.getTime())?'':dt.toLocaleTimeString([],{hour:'2-digit',minute:'2-digit'});
  const b=document.createElement('button');b.type='button';b.className='reply';b.textContent='Reply';b.onclick=()=>{reply=Array.from(m.body).slice(0,120).join('');$('quote-text').textContent='Reply: '+reply;show('quote',true);$('message').focus()};
  meta.append(t,b);el.append(body,meta);msg.append(el);after=Math.max(after,Number(m.id))
 }
 if(d.messages?.length&&(nearBottom||changed||d.messages.some(m=>m.sender===me.id)))msg.scrollTop=msg.scrollHeight
}
async function request(action,extra,expected){
 if(expected&&room?.id!==expected){status('This chat has ended.');return false}
 try{const body=new URLSearchParams({csrf,action,room:room?.id||'',after:String(after),...extra});const r=await fetch(location.pathname,{method:'POST',body,cache:'no-store',credentials:'same-origin'});const d=await r.json();if(d.error){status(d.error);return false}status('');render(d);return true}
 catch(e){status('Connection lost. Retrying…');$('messages').replaceChildren();after=0;return false}
}
function act(action,extra={}){
 const expected=['send','end','block','accept'].includes(action)?room?.id:null;
 const p=chain.then(()=>request(action,extra,expected));chain=p.catch(()=>false);return p
}
async function poll(){if(pollQueued)return;pollQueued=true;await act('poll');pollQueued=false;timer=setTimeout(poll,3000)}
$('people-search').oninput=renderPeople;
$('joinform').onsubmit=e=>{e.preventDefault();act('join',{name:$('name').value,adult:$('adult').checked?'yes':'no'})};
$('accept').onclick=()=>act('accept');
$('end').onclick=()=>{if(confirm('End this chat and delete messages for both?'))act('end')};
$('block').onclick=()=>{if(confirm('Block this guest for your current session and end chat?'))act('block')};
$('leave').onclick=()=>{if(confirm('Leave chat? Active messages will be deleted.'))act('leave')};
$('back').onclick=()=>{minimized=true;layout();renderPeople()};
$('cancel-quote').onclick=clearReply;
$('emoji-toggle').onclick=()=>show('emoji',$('emoji').hidden);
for(const emoji of ['😊','😂','❤️','👍','🙏','👋','✨','😄','🎉','🤔','😢','🔥']){const b=document.createElement('button');b.type='button';b.textContent=emoji;b.onclick=()=>{const input=$('message');if(input.value.length+emoji.length<=1000){input.value+=emoji;input.focus()}show('emoji',false)};$('emoji').append(b)}
function theme(){document.body.classList.toggle('dark');$('theme').textContent=document.body.classList.contains('dark')?'☀':'☾'}
$('theme').onclick=theme;$('chat-theme').onclick=theme;
let sending=false;
$('send').onsubmit=async e=>{e.preventDefault();if(sending||!room?.accepted)return;const input=$('message'),v=input.value.trim(),q=reply; if(!v)return;const body=q?'↪ '+q+'\n'+v:v;if(Array.from(body).length>1000){status('Message and reply must fit within 1000 characters.');return}sending=true;try{if(await act('send',{body})){if(input.value.trim()===v)input.value='';if(reply===q)clearReply();show('emoji',false)}}finally{sending=false}};
poll();
</script></main></body></html>
