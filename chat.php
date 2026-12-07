<?php
declare(strict_types=1);
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');
header("Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline'; style-src 'self' 'unsafe-inline'; frame-ancestors 'none'; base-uri 'none'; form-action 'self'");
header('X-Robots-Tag: noindex, nofollow');
session_name('mk_guest_chat');
session_set_cookie_params(['lifetime'=>0,'path'=>'/chat.php','secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off','httponly'=>true,'samesite'=>'Strict']);
ini_set('session.use_strict_mode','1');
session_start();
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
function reply(array $data, int $status=200): void {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}
if ($_SERVER['REQUEST_METHOD']==='POST') {
    if (!hash_equals($_SESSION['csrf'], (string)($_SERVER['HTTP_X_CHAT_CSRF'] ?? ''))) reply(['error'=>'Reload and try again.'],403);
    if ((int)($_SERVER['CONTENT_LENGTH'] ?? 0)>8192) reply(['error'=>'Request too large.'],413);
    $in=json_decode(file_get_contents('php://input'),true);
    if (!is_array($in)) reply(['error'=>'Invalid request.'],400);
    $action=$in['action'] ?? '';
    $me=(int)($_SESSION['user'] ?? 0);
    try {
        require __DIR__.'/inc/db.php';
        if ($action==='join') {
            if ($me) reply(['me'=>$me]);
            $name=trim(is_string($in['name'] ?? null)?$in['name']:'');
            if (!preg_match('/^[\p{L}\p{M}\p{N} _.-]{1,40}$/u',$name)) reply(['error'=>'Enter a name of 1–40 letters or numbers.'],400);
            if (time()-(int)($_SESSION['last_join'] ?? 0)<10) reply(['error'=>'Try again shortly.'],429);
            session_regenerate_id(true);
            $q=$pdo->prepare('INSERT INTO mk_guest_chat_users(display_name,last_seen) VALUES(?,NOW())');
            $q->execute([$name]);
            $_SESSION['user']=(int)$pdo->lastInsertId();
            $_SESSION['last_join']=time();
            reply(['me'=>$_SESSION['user']]);
        }
        if (!$me) reply(['error'=>'Join chat first.'],401);
        if ($action==='leave') {
            $pdo->prepare('UPDATE mk_guest_chat_users SET last_seen=DATE_SUB(NOW(),INTERVAL 1 DAY) WHERE id=?')->execute([$me]);
            unset($_SESSION['user']);
            reply(['ok'=>true]);
        }
        $pdo->prepare('UPDATE mk_guest_chat_users SET last_seen=NOW() WHERE id=?')->execute([$me]);
        $peer=filter_var($in['peer'] ?? 0,FILTER_VALIDATE_INT) ?: 0;
        if ($action==='block' && $peer>0 && $peer!==$me) {
            $pdo->prepare('INSERT IGNORE INTO mk_guest_chat_blocks(user_id,blocked_id) SELECT ?,id FROM mk_guest_chat_users WHERE id=?')->execute([$me,$peer]);
            reply(['ok'=>true]);
        }
        if ($action==='send') {
            $body=trim(is_string($in['body'] ?? null)?$in['body']:'');
            if ($peer<=0 || $peer===$me || $body==='' || !preg_match('//u',$body) || mb_strlen($body,'UTF-8')>1000) reply(['error'=>'Choose a user and enter up to 1000 characters.'],400);
            if (microtime(true)-(float)($_SESSION['last_send'] ?? 0)<1) reply(['error'=>'Please send more slowly.'],429);
            $q=$pdo->prepare('INSERT INTO mk_guest_chat_messages(sender_id,recipient_id,body) SELECT ?,u.id,? FROM mk_guest_chat_users u WHERE u.id=? AND NOT EXISTS(SELECT 1 FROM mk_guest_chat_blocks b WHERE (b.user_id=? AND b.blocked_id=u.id) OR (b.user_id=u.id AND b.blocked_id=?))');
            $q->execute([$me,$body,$peer,$me,$me]);
            if (!$q->rowCount()) reply(['error'=>'This conversation is unavailable.'],403);
            $_SESSION['last_send']=microtime(true);
            reply(['ok'=>true]);
        }
        if ($action==='state') {
            $q=$pdo->prepare('SELECT id,display_name FROM mk_guest_chat_users u WHERE last_seen >= DATE_SUB(NOW(),INTERVAL 45 SECOND) AND id<>? AND NOT EXISTS(SELECT 1 FROM mk_guest_chat_blocks b WHERE (b.user_id=? AND b.blocked_id=u.id) OR (b.user_id=u.id AND b.blocked_id=?)) ORDER BY last_seen DESC,id DESC LIMIT 200');
            $q->execute([$me,$me,$me]); $users=$q->fetchAll();
            $count=(int)$pdo->query('SELECT COUNT(*) FROM mk_guest_chat_users WHERE last_seen >= DATE_SUB(NOW(),INTERVAL 45 SECOND)')->fetchColumn();
            $messages=[];
            if ($peer>0 && $peer!==$me) {
                $q=$pdo->prepare('SELECT id,sender_id,body,created_at FROM mk_guest_chat_messages WHERE ((sender_id=? AND recipient_id=?) OR (sender_id=? AND recipient_id=?)) AND NOT EXISTS(SELECT 1 FROM mk_guest_chat_blocks WHERE (user_id=? AND blocked_id=?) OR (user_id=? AND blocked_id=?)) ORDER BY id DESC LIMIT 100');
                $q->execute([$me,$peer,$peer,$me,$me,$peer,$peer,$me]); $messages=array_reverse($q->fetchAll());
            }
            reply(['me'=>$me,'online'=>$count,'users'=>$users,'messages'=>$messages]);
        }
        reply(['error'=>'Unknown action.'],400);
    } catch (Throwable $e) { error_log('Guest chat request failed: '.get_class($e)); reply(['error'=>'Chat unavailable. Please try again later.'],503); }
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>MAAKIT Chat</title>
<style>
*{box-sizing:border-box}body{margin:0;background:#fff6ef;color:#261627;font-family:Arial,sans-serif}header{background:#d6246e;color:white;padding:18px 5%;display:flex;justify-content:space-between;align-items:center}header a{color:white;text-decoration:none}main{max-width:980px;margin:24px auto;padding:0 14px}section{background:white;border:1px solid #eddde5;border-radius:20px;padding:20px}h1,h2,p{margin:0 0 14px}button,input{font:inherit;border-radius:12px;padding:12px}button{border:0;background:#d6246e;color:white;cursor:pointer}button:disabled{opacity:.5;cursor:default}input{border:1px solid #d9cad3;min-width:0;width:100%}form{display:flex;gap:8px}#join{max-width:460px;margin:60px auto}#room{grid-template-columns:minmax(150px,1fr) minmax(0,2fr);gap:12px}#room:not([hidden]){display:grid}#users{display:grid;gap:8px;max-height:55vh;overflow:auto}#users button{background:#fff1f5;color:#551c35;text-align:left;overflow-wrap:anywhere}#users button.active{outline:2px solid #d6246e}#messages{height:50vh;min-height:220px;overflow:auto;display:flex;flex-direction:column;gap:8px;padding:10px;background:#fff9f6;border-radius:14px;margin:12px 0}.bubble{align-self:flex-start;background:#f0e8ef;padding:10px 14px;border-radius:14px;max-width:85%;white-space:pre-wrap;overflow-wrap:anywhere}.mine{align-self:flex-end;background:#ffe0ec}.dot{display:inline-block;width:9px;height:9px;background:#24aa68;border-radius:50%;margin-right:8px}.muted{color:#725b6d;font-size:14px}#status{color:#a02143;min-height:22px;margin:10px 0}#block,#leave{background:#62445b}#room h2{overflow-wrap:anywhere} [hidden]{display:none!important}@media(max-width:620px){#room:not([hidden]){grid-template-columns:1fr}#users{max-height:125px}#messages{height:38vh}section{padding:13px}main{margin:12px auto}}
</style></head><body><header><strong>MAAKIT · Chat</strong><a href="/">Home</a></header><main>
<section id="join"><h1>Start chatting</h1><p>अपना नाम लिखें और ऑनलाइन लोगों से बात करें।</p><form id="joinForm"><input id="name" maxlength="40" required placeholder="Your name / आपका नाम" autocomplete="nickname"><button>Join</button></form><p class="muted" style="margin-top:15px">Guest names are not verified. Do not share passwords, addresses or private details. Messages are stored on the server, not end-to-end encrypted.</p></section>
<div id="room" hidden><section><h2><span class="dot"></span><span id="count">—</span> online</h2><p class="muted">Including you · Active in the last 45 seconds</p><div id="users"></div><button id="leave" style="margin-top:12px">Leave chat</button></section><section><h2 id="peerTitle">Choose someone to chat</h2><button id="block" hidden>Block user</button><div id="messages" role="log" aria-live="polite"></div><form id="sendForm"><input id="body" maxlength="1000" placeholder="Type a message…" disabled required autocomplete="off"><button id="send" disabled>Send</button></form></section></div><p id="status" role="status"></p></main>
<script>
const $=id=>document.getElementById(id), csrf=<?=json_encode($_SESSION['csrf'],JSON_HEX_TAG)?>;
let me=<?= (int)($_SESSION['user'] ?? 0) ?>,peer=0,busy=false,last='',epoch=0;
async function api(action,extra={}){const r=await fetch(location.pathname,{method:'POST',headers:{'Content-Type':'application/json','X-Chat-CSRF':csrf},body:JSON.stringify({action,...extra}),cache:'no-store'});const d=await r.json();if(!r.ok)throw Error(d.error||'Chat unavailable');return d}
function error(e){$('status').textContent=e.message||'Chat unavailable'}
function show(){ $('join').hidden=!!me;$('room').hidden=!me;}
function choose(u){peer=Number(u.id);epoch++;last='';$('peerTitle').textContent=u.display_name+' #'+u.id;$('messages').replaceChildren();$('body').disabled=false;$('send').disabled=false;$('block').hidden=false;poll();}
function reset(){peer=0;epoch++;last='';$('peerTitle').textContent='Choose someone to chat';$('messages').replaceChildren();$('body').disabled=true;$('send').disabled=true;$('block').hidden=true;}
async function poll(){if(!me||busy)return;busy=true;const requested=peer,version=epoch;try{const d=await api('state',{peer:requested});if(version!==epoch||!me)return;$('count').textContent=d.online;const list=$('users');list.replaceChildren();for(const u of d.users){const b=document.createElement('button');b.type='button';b.textContent=u.display_name+' #'+u.id;if(Number(u.id)===peer)b.className='active';b.onclick=()=>choose(u);list.append(b)}if(!d.users.length)list.textContent='No other users online yet.';const key=JSON.stringify(d.messages);if(last!==key){const box=$('messages'), bottom=box.scrollHeight-box.scrollTop-box.clientHeight<80;box.replaceChildren();for(const m of d.messages){const b=document.createElement('div');b.className='bubble'+(Number(m.sender_id)===me?' mine':'');b.textContent=m.body;box.append(b)}if(bottom||last==='')box.scrollTop=box.scrollHeight;last=key}$('status').textContent=''}catch(e){error(e)}finally{busy=false;if(version!==epoch&&me)poll()}}
$('joinForm').onsubmit=async e=>{e.preventDefault();try{const d=await api('join',{name:$('name').value});me=Number(d.me);show();poll()}catch(e){error(e)}};
$('sendForm').onsubmit=async e=>{e.preventDefault();if(!peer||$('send').disabled)return;const input=$('body'),value=input.value,recipient=peer;$('send').disabled=true;try{await api('send',{peer:recipient,body:value});if(input.value===value)input.value='';poll()}catch(e){error(e)}finally{$('send').disabled=!peer}};
$('block').onclick=async()=>{if(!peer||!confirm('Block this user?'))return;try{await api('block',{peer});reset();poll()}catch(e){error(e)}};
$('leave').onclick=async()=>{try{await api('leave');me=0;reset();show()}catch(e){error(e)}};
show();poll();setInterval(poll,4000);
</script></body></html>
