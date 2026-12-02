<?php
// ============================================================================
//  Fee Statement — Share list (owner, 2 Dec 2026: "jaise Chairman Sir ke liye ek bachche ka all session ka statement banaya
//  hai — kitna kab paid kiye, kitna pending, sibling ke saath — waise ERP me bhi; download kar pau, PDF me share kar pau, aur
//  jiska share karu uska pata rahe — kitne jan ka kar diya, kitne ka nahi, taki unka bhi kar pau").
//  Page: stmtshare.php / stmtshare.js (list) and feestatement.php (the statement + PDF). Read-only on fees.
//   GET  ?a=list[&cls=]          every active child with a fee card in the current session (same figures as Fee Calling —
//                                ff_snapshot): due till today, old due, and when the statement was last shared
//   GET  ?a=status&sids=a,b      just the share marks of these children (the statement page; no fee maths)
//   POST ?a=mark {sids:[], how}  statement shared — how: 'pdf-share' | 'pdf-download' | 'print' | 'manual'.
//                                Pass every child of the family (the statement PDF holds the brothers/sisters too).
//   POST ?a=unmark {sids:[]}     undo a wrong "shared" mark (the history keeps that it was undone)
//  Records: acctStmt  <session>|<sid>  {sid, last:{date,at,by,how}, times, hist:[last 10]}  ('acct' prefix — never in the normal load).
//  Open for: Principal, Chairman, Manager, Accountant, Reception (same as the statement itself, feecollect_api.php?a=statement).
// ============================================================================
declare(strict_types=1);
require __DIR__ . '/inc.php';
require_once __DIR__ . '/followup_lib.php';

$a = (string)($_GET['a'] ?? 'list');
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
try { $db = sch_db(); } catch (Throwable $e) { sch_fail('Server is not reachable right now. Please try again in a few minutes.', 503); }
$u = sch_auth(); $role = (string)$u['role']; $uid = sch_uid_of($u);
if (!in_array($role, ['principal', 'chairman', 'manager', 'accountant', 'reception'], true)) sch_fail('Fee statement sharing is open for the Principal, Chairman, Manager and the office.', 403);
$in = $method === 'POST' ? (json_decode((string)file_get_contents('php://input', false, null, 0, 200000), true) ?: []) : [];
$ses = ff_session();
$settings = sch_rec_get('settings', 'main') ?? [];

$marks = function () use ($db, $ses): array {
    $q = $db->prepare("SELECT d FROM sch_records WHERE k='acctStmt' AND deleted=0 AND r LIKE ?"); $q->execute([$ses . '|%']); $o = [];
    foreach ($q as $row) { $d = json_decode((string)$row['d'], true); if (is_array($d) && !empty($d['sid'])) $o[(string)$d['sid']] = $d; }
    return $o;
};
$sidsIn = function () use ($in): array {
    $s = array_values(array_unique(array_filter(array_map('strval', (array)($in['sids'] ?? [])), fn($x) => (bool)preg_match('/^[A-Za-z0-9_\-]{1,40}$/', $x))));
    if (!$s) sch_fail('Choose the children first.');
    if (count($s) > 1500) sch_fail('Too many at once.');
    return $s;
};

if ($a === 'list' && $method === 'GET') {
    $cls = (string)($_GET['cls'] ?? '');
    $snap = ff_snapshot($db, $ses); $M = $marks(); $rows = []; $classes = []; $REG = reg_students();
    foreach ($snap as $c) {
        $sid = (string)$c['sid']; $st = sch_rec_get('student', $sid) ?? [];
        if (!$st || !empty($st['inactive'])) continue;
        $classes[(string)$c['cls']] = true;
        if ($cls !== '' && (string)$c['cls'] !== $cls) continue;
        $m = $M[$sid] ?? null; $last = $m && !empty($m['last']) ? $m['last'] : null;
        $rows[] = ['sid' => $sid, 'name' => (string)$c['name'], 'cls' => (string)$c['cls'], 'section' => (string)$c['section'], 'father' => (string)$c['father'],
            'phone' => (string)$c['phone'],
            // family key = the student record's mobile, exactly what the statement page uses to find brothers/sisters
            'fam' => sch_phone10((string)($REG[$sid]['phone'] ?? $st['phone'] ?? '')), 'adm' => (string)($st['adm'] ?? $st['admNo'] ?? ''), 'due' => (int)$c['due'], 'oldDue' => (int)$c['oldDue'],
            'shared' => $last ? ['date' => (string)$last['date'], 'by' => (string)$last['by'], 'how' => (string)$last['how']] : null, 'times' => (int)($m['times'] ?? 0)];
    }
    sch_json(['ok' => true, 'session' => $ses, 'today' => date('Y-m-d'), 'rows' => $rows, 'classes' => array_keys($classes),
        'school' => (string)($settings['school'] ?? 'SN Mishra Singapore International School')]);
}
if ($a === 'status' && $method === 'GET') {
    $want = array_slice(array_values(array_filter(explode(',', (string)($_GET['sids'] ?? '')), fn($x) => (bool)preg_match('/^[A-Za-z0-9_\-]{1,40}$/', $x))), 0, 20);
    $rows = [];
    foreach ($want as $sid) { $m = sch_rec_get('acctStmt', "$ses|$sid"); $last = $m && !empty($m['last']) ? $m['last'] : null;
        $rows[] = ['sid' => $sid, 'shared' => $last ? ['date' => (string)$last['date'], 'by' => (string)$last['by'], 'how' => (string)$last['how']] : null, 'times' => (int)($m['times'] ?? 0)]; }
    sch_json(['ok' => true, 'session' => $ses, 'rows' => $rows]);
}
if ($a === 'mark' && $method === 'POST') {
    $sids = $sidsIn(); $how = in_array(($in['how'] ?? ''), ['pdf-share', 'pdf-download', 'print', 'manual'], true) ? (string)$in['how'] : 'manual';
    $date = date('Y-m-d'); $now = sch_now_ms(); $n = 0; $names = [];
    foreach ($sids as $sid) { $st = sch_rec_get('student', $sid); if (!$st) continue;
        $old = sch_rec_get('acctStmt', "$ses|$sid") ?? [];
        $ev = ['date' => $date, 'at' => $now, 'by' => (string)$u['label'], 'how' => $how];
        $hist = array_slice(array_merge([$ev], (array)($old['hist'] ?? [])), 0, 10);
        sch_rec_put('acctStmt', "$ses|$sid", ['sid' => $sid, 'name' => (string)($st['name'] ?? ''), 'cls' => (string)($st['cls'] ?? ''), 'last' => $ev,
            'times' => (int)($old['times'] ?? 0) + 1, 'hist' => $hist, 'uid' => $uid], $uid);
        $n++; $names[] = (string)($st['name'] ?? $sid); }
    if (!$n) sch_fail('Student not found.');
    sch_log($u, 'Fee Statement share', implode(', ', array_slice($names, 0, 6)) . ($n > 6 ? ' +' . ($n - 6) : '') . ' (' . $how . ')');
    sch_json(['ok' => true, 'marked' => $n, 'date' => $date, 'by' => (string)$u['label'], 'how' => $how]);
}
if ($a === 'unmark' && $method === 'POST') {
    $sids = $sidsIn(); $n = 0; $now = sch_now_ms();
    foreach ($sids as $sid) { $old = sch_rec_get('acctStmt', "$ses|$sid"); if (!$old || empty($old['last'])) continue;
        $old['hist'] = array_slice(array_merge([['date' => date('Y-m-d'), 'at' => $now, 'by' => (string)$u['label'], 'how' => 'undone']], (array)($old['hist'] ?? [])), 0, 10);
        $old['last'] = null; $old['times'] = max(0, (int)($old['times'] ?? 1) - 1);
        sch_rec_put('acctStmt', "$ses|$sid", $old, $uid); $n++; }
    sch_log($u, 'Fee Statement share', "$n mark" . ($n === 1 ? '' : 's') . ' undone');
    sch_json(['ok' => true, 'unmarked' => $n]);
}
sch_fail('Unknown request.', 404);
