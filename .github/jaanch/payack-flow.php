<?php
// जाँच — Fee Payment Acknowledgement data (demandbill_api.php?a=paid, owner 2 Dec 2026): families with a receipt on the date,
// siblings together (same mobile), receipt mode on the bill, cancelled receipts left out, teachers refused, bad date refused.
require_once __DIR__ . '/../../config.php';
if (DB_NAME !== 'maakit_jaanch') throw new RuntimeException('CI database only');
require_once __DIR__ . '/../../inc/db.php';
require_once __DIR__ . '/../../school/inc.php';
function pac($ok, $m) { if (!$ok) throw new RuntimeException('Payment acknowledgement flow: ' . $m); }
function pah(string $path, ?string $tok, ?array $body = null): array {
    $c = curl_init('http://127.0.0.1:8099' . $path);
    $o = [CURLOPT_RETURNTRANSFER => true, CURLOPT_PROXY => '', CURLOPT_TIMEOUT => 30, CURLOPT_HTTPHEADER => ['Content-Type: application/json', 'X-School-Token: ' . ($tok ?? '')]];
    if ($body !== null) { $o[CURLOPT_POST] = true; $o[CURLOPT_POSTFIELDS] = json_encode($body); }
    curl_setopt_array($c, $o); $raw = (string)curl_exec($c); $code = curl_getinfo($c, CURLINFO_HTTP_CODE); curl_close($c);
    pac(!preg_match('/Fatal error|Warning:|Uncaught/', $raw), "PHP error $path: " . substr($raw, 0, 300)); return [$code, json_decode($raw, true)];
}
$pdo = sch_db();
foreach (['sch_sessions', 'sch_users', 'sch_records', 'sch_log', 'sch_login_fail'] as $t) $pdo->exec("DELETE FROM $t");
$put = fn($k, $r, $d) => sch_rec_put($k, $r, $d, 'principal');
$put('settings', 'main', ['school' => 'PA School', 'session' => '2026-27', 'sessionStart' => '2026-04-01']);
$put('student', 'p1', ['id' => 'p1', 'name' => 'Riya Pay', 'cls' => '5th', 'father' => 'M Pay', 'adm' => '801', 'phone' => '9839100031']);
$put('student', 'p2', ['id' => 'p2', 'name' => 'Siya Pay', 'cls' => '8th', 'father' => 'M Pay', 'adm' => '802', 'phone' => '9839100031']);
$put('student', 'p3', ['id' => 'p3', 'name' => 'Aman Pay', 'cls' => '5th', 'father' => 'K Pay', 'adm' => '803', 'phone' => '9839100032']);
$put('teacher', 'K', ['name' => 'K Sir']);
$cfg = sch_rec_get('ofcCfg', 'main') ?? []; $cfg['sessions']['2026-27'] = ['from' => '2026-04-01', 'by' => 'test']; $put('ofcCfg', 'main', $cfg);
foreach (['p1' => '5th', 'p2' => '8th', 'p3' => '5th'] as $sid => $cls)
    $put('ofcLed', "2026-27|$sid", ['session' => '2026-27', 'sid' => $sid, 'cls' => $cls, 'name' => $sid, 'oldFee' => 0, 'heads' => [
        ['i' => 1, 'm' => 4, 'name' => 'Tuition Fee', 'amt' => 100000, 'paid' => $sid === 'p1' ? 100000 : 0, 'na' => false],
        ['i' => 2, 'm' => 5, 'name' => 'Tuition Fee', 'amt' => 100000, 'paid' => 0, 'na' => false]]]);
$day = '2026-11-20';
$put('ofcRcpt', '2026-27|1-50', ['session' => '2026-27', 'no' => '1-50', 'n' => 50, 'sid' => 'p1', 'date' => $day, 'received' => 100000, 'total' => 100000, 'discount' => 0, 'late' => 0, 'mode' => 'UPI', 'lines' => [['1', 'Tuition Fee', 'April', 100000]], 'status' => 'Cleared']);
$put('ofcRcpt', '2026-27|1-51', ['session' => '2026-27', 'no' => '1-51', 'n' => 51, 'sid' => 'p3', 'date' => $day, 'received' => 50000, 'total' => 50000, 'discount' => 0, 'late' => 0, 'mode' => 'Cash', 'lines' => [['1', 'Tuition Fee', 'April', 50000]], 'status' => 'Cancelled']);
// old-session dues paid the same day (2025-26 series) + a receipt of a child with no 2026-27 card
$put('ofcRcpt', '2025-26|1-900', ['session' => '2025-26', 'no' => '1-900', 'n' => 900, 'sid' => 'p2', 'date' => $day, 'received' => 40000, 'total' => 40000, 'discount' => 0, 'late' => 0, 'mode' => 'Cash', 'lines' => [['1', 'Tuition Fee', 'March', 40000]], 'status' => 'Cleared']);
$put('ofcRcpt', '2025-26|1-901', ['session' => '2025-26', 'no' => '1-901', 'n' => 901, 'sid' => 'gone1', 'name' => 'Left Child', 'cls' => '9th', 'date' => $day, 'received' => 25000, 'total' => 25000, 'discount' => 0, 'late' => 0, 'mode' => 'UPI', 'lines' => [], 'status' => 'Cleared']);
$pin = fn($uid, $role, $tid, $p) => $pdo->prepare('INSERT INTO sch_users (uid, role, tid, pin_hash, must_change) VALUES (?,?,?,?,0)')->execute([$uid, $role, $tid, password_hash($p, PASSWORD_DEFAULT)]);
$pin('chairman', 'chairman', null, '6666'); $pin('t:K', 'teacher', 'K', '7777');
$login = function (array $b) { [, $j] = pah('/school/api.php?a=login', null, $b); return $j['token'] ?? null; };
$CH = $login(['role' => 'chairman', 'pin' => '6666']); pac($CH, 'chairman login');
$K = $login(['role' => 'teacher', 'tid' => 'K', 'pin' => '7777']); pac($K, 'teacher login');

[$c] = pah('/school/demandbill_api.php?a=paid&date=' . $day, $K); pac($c === 403, 'a teacher opened the day list');
[$c] = pah('/school/demandbill_api.php?a=paid&date=2026-13-01', $CH); pac($c === 400, 'bad date accepted');
[$c, $j] = pah('/school/demandbill_api.php?a=paid&date=' . $day, $CH); pac($c === 200 && $j['day'] === $day, 'day list: ' . json_encode($j));
pac(count($j['families']) === 1, 'only the family with a live receipt (cancelled p3 left out): ' . count($j['families']));
$F = array_column($j['families'][0], null, 'sid');
pac(isset($F['p1'], $F['p2']) && count($F) === 2, 'sister p2 comes with p1');
pac($F['p1']['receipts'][0]['no'] === '1-50' && $F['p1']['receipts'][0]['mode'] === 'UPI' && (int)$F['p1']['receipts'][0]['amt'] === 1000, 'receipt with mode ' . json_encode($F['p1']['receipts']));
pac($F['p1']['total']['received'] === 1000 && $F['p2']['total']['received'] === 0, 'session received per child');
pac(count($F['p2']['day']) === 1 && $F['p2']['day'][0]['session'] === '2025-26' && (int)$F['p2']['day'][0]['amt'] === 400 && count($F['p1']['day']) === 1, 'old-session receipt of the day reaches the family: ' . json_encode($F['p2']['day']));
$A = array_column($j['dayAll'], null, 'no');
pac(count($j['dayAll']) === 3 && $A['1-50']['shown'] && $A['1-900']['shown'] && !$A['1-901']['shown'] && !isset($A['1-51']), 'day list of every receipt (cancelled out, no-card child flagged): ' . json_encode($j['dayAll']));
[, $b] = pah('/school/demandbill_api.php?a=bill&sid=p2&date=' . $day, $CH); pac(count(array_column($b['kids'], null, 'sid')['p2']['day']) === 1, 'single family with date carries the day receipts');
[, $j2] = pah('/school/demandbill_api.php?a=paid&date=2026-11-21', $CH); pac($j2['families'] === [], 'no receipts that day');
foreach (['sch_sessions', 'sch_users', 'sch_records', 'sch_log', 'sch_login_fail'] as $t) $pdo->exec("DELETE FROM $t");
echo "Payment acknowledgement flow: OK\n";
