<?php
// जाँच — Fee Statement — Share (stmtshare_api.php, owner 2 Dec 2026): who may open it, the class list with family key and dues,
// mark / status / undo for the whole family, history, and that fees are never changed.
require_once __DIR__ . '/../../config.php';
if (DB_NAME !== 'maakit_jaanch') throw new RuntimeException('CI database only');
require_once __DIR__ . '/../../inc/db.php';
require_once __DIR__ . '/../../school/inc.php';
function ssc($ok, $m) { if (!$ok) throw new RuntimeException('Statement share flow: ' . $m); }
function ssh(string $path, ?string $tok, ?array $body = null): array {
    $c = curl_init('http://127.0.0.1:8099' . $path);
    $o = [CURLOPT_RETURNTRANSFER => true, CURLOPT_PROXY => '', CURLOPT_TIMEOUT => 30, CURLOPT_HTTPHEADER => ['Content-Type: application/json', 'X-School-Token: ' . ($tok ?? '')]];
    if ($body !== null) { $o[CURLOPT_POST] = true; $o[CURLOPT_POSTFIELDS] = json_encode($body); }
    curl_setopt_array($c, $o); $raw = (string)curl_exec($c); $code = curl_getinfo($c, CURLINFO_HTTP_CODE); curl_close($c);
    ssc(!preg_match('/Fatal error|Warning:|Uncaught/', $raw), "PHP error $path: " . substr($raw, 0, 300)); return [$code, json_decode($raw, true)];
}
$pdo = sch_db();
foreach (['sch_sessions', 'sch_users', 'sch_records', 'sch_log', 'sch_login_fail'] as $t) $pdo->exec("DELETE FROM $t");
$put = fn($k, $r, $d) => sch_rec_put($k, $r, $d, 'principal');
$put('settings', 'main', ['school' => 'SS School', 'session' => '2026-27', 'sessionStart' => '2026-04-01']);
// two sisters on one mobile (5th and 8th) + one other child
$put('student', 's1', ['id' => 's1', 'name' => 'Riya Test', 'cls' => '5th', 'father' => 'M Test', 'adm' => '701', 'phone' => '9839100011']);
$put('student', 's2', ['id' => 's2', 'name' => 'Siya Test', 'cls' => '8th', 'father' => 'M Test', 'adm' => '702', 'phone' => '9839100011']);
$put('student', 's3', ['id' => 's3', 'name' => 'Aman Test', 'cls' => '5th', 'father' => 'K Test', 'adm' => '703', 'phone' => '9839100022']);
$put('teacher', 'K', ['name' => 'K Sir']);
foreach (['s1' => '5th', 's2' => '8th', 's3' => '5th'] as $sid => $cls)
    $put('ofcLed', "2026-27|$sid", ['session' => '2026-27', 'sid' => $sid, 'cls' => $cls, 'name' => $sid, 'oldFee' => 0, 'heads' => [
        ['i' => 1, 'm' => 4, 'name' => 'Tuition Fee', 'amt' => 100000, 'paid' => 100000, 'na' => false],
        ['i' => 2, 'm' => 5, 'name' => 'Tuition Fee', 'amt' => 100000, 'paid' => 0, 'na' => false]]]);
$cfg = sch_rec_get('ofcCfg', 'main') ?? []; $cfg['sessions']['2026-27'] = ['from' => '2026-04-01', 'by' => 'test']; $put('ofcCfg', 'main', $cfg);
$pin = fn($uid, $role, $tid, $p) => $pdo->prepare('INSERT INTO sch_users (uid, role, tid, pin_hash, must_change) VALUES (?,?,?,?,0)')->execute([$uid, $role, $tid, password_hash($p, PASSWORD_DEFAULT)]);
$pin('principal', 'principal', null, '5555'); $pin('t:K', 'teacher', 'K', '7777');
$login = function (array $b) { [$c, $j] = ssh('/school/api.php?a=login', null, $b); return $j['token'] ?? null; };
$P = $login(['role' => 'principal', 'pin' => '5555']); ssc($P, 'principal login');
$K = $login(['role' => 'teacher', 'tid' => 'K', 'pin' => '7777']); ssc($K, 'teacher login');
$fees0 = $pdo->query("SELECT GROUP_CONCAT(d ORDER BY r) FROM sch_records WHERE k='ofcLed'")->fetchColumn();

[$c] = ssh('/school/stmtshare_api.php?a=list', $K); ssc($c === 403, 'a teacher opened the share list');
[$c, $L] = ssh('/school/stmtshare_api.php?a=list', $P); ssc($c === 200, 'list: ' . json_encode($L));
$R = array_column($L['rows'], null, 'sid');
ssc(isset($R['s1'], $R['s2'], $R['s3']) && $R['s1']['fam'] === '9839100011' && $R['s2']['fam'] === $R['s1']['fam'] && $R['s3']['fam'] !== $R['s1']['fam'], 'family key (same mobile) ' . json_encode($R));
ssc($R['s1']['shared'] === null && $R['s1']['times'] === 0 && in_array('5th', $L['classes'], true), 'nothing shared yet');
[, $L5] = ssh('/school/stmtshare_api.php?a=list&cls=5th', $P); ssc(count($L5['rows']) === 2, 'class filter');

[$c] = ssh('/school/stmtshare_api.php?a=mark', $P, ['sids' => [], 'how' => 'pdf-share']); ssc($c === 400, 'empty mark refused');
[$c, $M] = ssh('/school/stmtshare_api.php?a=mark', $P, ['sids' => ['s1', 's2'], 'how' => 'pdf-share']); ssc($c === 200 && $M['marked'] === 2 && $M['how'] === 'pdf-share', 'family marked: ' . json_encode($M));
[, $S] = ssh('/school/stmtshare_api.php?a=status&sids=s1,s2,s3', $P); $S = array_column($S['rows'], null, 'sid');
ssc($S['s1']['shared']['how'] === 'pdf-share' && $S['s2']['shared']['date'] === date('Y-m-d') && $S['s3']['shared'] === null, 'status ' . json_encode($S));
ssh('/school/stmtshare_api.php?a=mark', $P, ['sids' => ['s1'], 'how' => 'bogus']);
[, $L] = ssh('/school/stmtshare_api.php?a=list', $P); $R = array_column($L['rows'], null, 'sid');
ssc($R['s1']['times'] === 2 && $R['s1']['shared']['how'] === 'manual' && $R['s2']['times'] === 1, 'second mark counted, unknown "how" saved as manual');
[$c, $U] = ssh('/school/stmtshare_api.php?a=unmark', $P, ['sids' => ['s1', 's2']]); ssc($c === 200 && $U['unmarked'] === 2, 'undo');
[, $S] = ssh('/school/stmtshare_api.php?a=status&sids=s1', $P); ssc($S['rows'][0]['shared'] === null, 'undone mark is gone');
$h = json_decode((string)$pdo->query("SELECT d FROM sch_records WHERE k='acctStmt' AND r='2026-27|s1'")->fetchColumn(), true);
ssc(($h['hist'][0]['how'] ?? '') === 'undone' && count($h['hist']) === 3, 'history keeps the undo ' . json_encode($h));
[$c] = ssh('/school/stmtshare_api.php?a=mark', $K, ['sids' => ['s3'], 'how' => 'manual']); ssc($c === 403, 'a teacher marked');
ssc($pdo->query("SELECT GROUP_CONCAT(d ORDER BY r) FROM sch_records WHERE k='ofcLed'")->fetchColumn() === $fees0, 'fees were changed');
foreach (['sch_sessions', 'sch_users', 'sch_records', 'sch_log', 'sch_login_fail'] as $t) $pdo->exec("DELETE FROM $t");
echo "Statement share flow: OK\n";
