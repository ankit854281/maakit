<?php
// ============================================================
// Fee Receipt API (old-ERP style fee collection, see feecollect_lib.php)
//
//   GET  ?a=state&ses=2026-27          sessions, students, who may do what, next receipt no
//   GET  ?a=ledger&ses=&sid=           one child: heads, totals, old due, receipts, old card
//   GET  ?a=statement&sid=[&from=2024-25]   one child, every session from `from` to the current one: month-wise heads, paid,
//                                       discount, due, receipts, old due (Chairman / Principal / office — read only)
//   GET  ?a=today&ses=&date=           receipts of one day (Quick Fee in the Manager app)
//   POST ?a=collect {ses,sid,alloc[{i,amt}],late,discount,mode,…,nonce}   Accountant / Principal
//   POST ?a=cancel  {ses,no,reason,nonce}                                  Principal
//   POST ?a=start   {ses,apply,confirm:'START'}                            Principal
//   POST ?a=newLedger {ses,sid,from}                                       Principal
//   POST ?a=addFee  {ses,sids[],m,type,amt,remark,nonce}  Add Other Fee / Old Due (one child or a class)   Accountant / Principal
//   POST ?a=dropFee {ses,sid,i,reason}                    remove an added head nothing was paid on            Principal
//   POST ?a=discount {ses,sid,i,amt,reason}               Fee Discount (Head Wise)                            Principal
//   POST ?a=undoDisc {ses,sid,i,reason[,old:1]}           take a head-wise discount back (old:1 = one the old ERP gave) Principal
//   POST ?a=discMany {ses,sid,items[{i,amt}],remark,nonce} Fee Discount (Head Wise) page: many heads at once   Principal
//   POST ?a=editDisc {ses,sid,i,amt,reason}               Fee Discount › Edit: set a discount to a new amount  Principal
// ============================================================
declare(strict_types=1);
require __DIR__ . '/inc.php';
require __DIR__ . '/registers_lib.php';
require __DIR__ . '/feecollect_lib.php';

$a = (string)($_GET['a'] ?? 'state');
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
try { $db = sch_db(); } catch (Throwable $e) { sch_fail('Server is not reachable right now. Please try again in a few minutes.', 503); }
$u = sch_auth();
$role = (string)$u['role'];
$uid = sch_uid_of($u);
if (!in_array($role, ['principal', 'chairman', 'accountant', 'reception', 'manager'], true)) sch_fail('Fee Receipt is not open for this login.', 403);
$canCollect = in_array($role, ['principal', 'accountant', 'manager'], true);   // manager: Manager app (owner, 13 Nov 2026: "manager app me fee receipt karne ka")
$isP = $role === 'principal';
$in = [];
if ($method === 'POST') { $in = json_decode((string)file_get_contents('php://input', false, null, 0, 200000), true); if (!is_array($in)) sch_fail('Bad request.'); }
$ses = ofc_ses((string)($in['ses'] ?? $_GET['ses'] ?? ''));
$banks = (sch_rec_get('settings', 'main')['ofcBanks'] ?? null) ?: [['name' => 'UBI-…8120', 'modes' => ['Cash', 'NEFT', 'UPI']], ['name' => 'HDFC BANK-3039', 'modes' => ['Cash', 'Cheque', 'UPI', 'Online']]];
$lock = function () use ($db) { $db->beginTransaction(); $db->query("SELECT uid FROM sch_users WHERE uid='principal' FOR UPDATE")->fetch(); };
$rcpts = function (string $ses, string $sid = '') use ($db): array {
    $st = $db->prepare("SELECT d FROM sch_records WHERE k='ofcRcpt' AND r LIKE ? AND deleted=0"); $st->execute([$ses . '|%']); $out = [];
    foreach ($st as $row) { $r = json_decode((string)$row['d'], true); if (is_array($r) && ($sid === '' || $r['sid'] === $sid)) $out[] = $r; }
    usort($out, fn($x, $y) => [$x['date'], $x['n']] <=> [$y['date'], $y['n']]); return $out;
};

try {
switch ($a) {
case 'state': {
    $cfg = ofc_cfg(); $students = reg_students();
    $sessions = array_values(array_unique(array_merge(array_keys($cfg['sessions']), [ofc_ses(reg_session())], ['2026-27', '2025-26', '2024-25', '2023-24'])));
    $sessions = array_values(array_filter($sessions)); rsort($sessions);
    if ($ses === '') $ses = ofc_ses(reg_session()) ?: $sessions[0];
    $led = [];
    $st = $db->prepare("SELECT r FROM sch_records WHERE k='ofcLed' AND r LIKE ? AND deleted=0"); $st->execute([$ses . '|%']);
    foreach ($st as $row) $led[substr((string)$row['r'], strlen($ses) + 1)] = true;
    $seq = sch_rec_get('ofcSeq', $ses);
    $list = [];
    foreach ($students as $id => $s) $list[] = ['id' => $id, 'name' => (string)($s['name'] ?? ''), 'cls' => (string)($s['cls'] ?? ''), 'section' => (string)($s['section'] ?? ''), 'father' => (string)($s['father'] ?? ''), 'adm' => (string)($s['adm'] ?? ''), 'phone' => (string)($s['phone'] ?? ''), 'ledger' => isset($led[$id]), 'inactive' => !empty($s['inactive'])];
    $set = sch_rec_get('settings', 'main') ?? [];
    sch_json(['ok' => true, 'ses' => $ses, 'sessions' => $sessions, 'live' => $cfg['sessions'][$ses] ?? null, 'students' => $list, 'role' => $role, 'canCollect' => $canCollect, 'isPrincipal' => $isP,
        'next' => $seq ? $seq['prefix'] . ($seq['n'] + 1) : '', 'banks' => $banks, 'modes' => OFC_MODES, 'feeTypes' => OFC_FEE_TYPES, 'months' => OFC_MONTHS, 'today' => (new DateTimeImmutable('now', new DateTimeZone('Asia/Kolkata')))->format('Y-m-d'),
        'school' => (string)($set['school'] ?? 'SN Mishra Singapore International School')]);
}
case 'ledger': {
    $sid = (string)($_GET['sid'] ?? ''); if ($ses === '' || $sid === '') sch_fail('Choose the session and the student.');
    $L = sch_rec_get('ofcLed', $ses . '|' . $sid);
    $card = ofc_cards($ses)[$sid] ?? null;
    if ($card) unset($card['months']);   // the live heads come from the ledger once a session is started
    $t = $L ? ofc_totals($L) : null;
    $ph = sch_rec_get('phoStu', $sid); $photo = $ph ? (string)((sch_rec_get('phoImg', (string)$ph['img']) ?? [])['data'] ?? '') : '';
    // Previous session (owner, 20 Nov 2026: "old session ka fee old session me update ho, new ka new me — old pending ho to show kare aur new ka fee na le")
    $ps = ofc_prev($ses); $pl = sch_rec_get('ofcLed', $ps . '|' . $sid);
    $prev = ['ses' => $ps, 'live' => (bool)ofc_live($ps), 'due' => $pl ? max(0, ofc_totals($pl)['balance']) : 0];
    sch_json(['ok' => true, 'photo' => $photo, 'ledger' => $L, 'totals' => $t, 'prev' => $prev, 'oldDue' => $L ? ofc_old_due($ses, $sid, $L) : null, 'receipts' => $rcpts($ses, $sid), 'card' => $card, 'adj' => ofc_adj_list($ses, $sid),
        'cardMonths' => $L ? null : ((ofc_cards($ses)[$sid] ?? [])['months'] ?? null)]);
}
case 'statement': {
    // Full fee statement of one child (owner, 24 Nov 2026: "Astha Tiwari class 10 ka fee pura detail 2024 session se aaj tak bana kar
    // do, Chairman Sir ko dena hai — aur ye session pura March tak"). Read only. A session not started in the new ERP is read from
    // the old ERP fee card (same as Fee Receipt shows). Amounts in paise; head 'paid' includes its discount ('disc').
    $sid = (string)($_GET['sid'] ?? ''); if ($sid === '') sch_fail('Choose the student.');
    $stu = reg_students()[$sid] ?? null; if (!$stu) sch_fail('Student not found.');
    $cur = ofc_ses(reg_session()) ?: '2026-27'; $from = ofc_ses((string)($_GET['from'] ?? '2024-25')) ?: '2024-25';
    $out = [];
    // Owner, 3 Dec 2026 ("all session payment date add nahi ho rahi"): 2024-25 / 2025-26 fees were taken in the OLD ERP, whose
    // receipts live in the Old ERP Receipts archive (oldreceipt + oldrcptdet lines), not in ofcRcpt. Bring this child's in too.
    $sesOf = fn($v) => preg_replace('/^(20\d\d)-20(\d\d)$/', '$1-$2', trim((string)$v));
    $dateOf = function (string $d): string { if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $d)) return $d;
        return preg_match('#^(\d{1,2})[-/](\d{1,2})[-/](\d{4})#', $d, $m) ? sprintf('%04d-%02d-%02d', $m[3], $m[2], $m[1]) : ''; };
    $paise = function ($v): int { $x = str_replace([',', '₹', ' '], '', (string)$v); return is_numeric($x) ? (int)round(((float)$x) * 100) : 0; };
    $oldR = []; $want = [];
    foreach (reg_rows('oldreceipt') as $r) { if ((string)($r['student'] ?? '') !== $sid || stripos((string)($r['status'] ?? ''), 'cancel') !== false) continue;
        $sx = $sesOf($r['session'] ?? ''); $oldR[$sx][] = $r; $want[$sx . '|' . (string)$r['receiptNo']] = true; }
    $oldLines = [];
    if ($want) foreach (reg_rows('oldrcptdet') as $r) { $k = $sesOf($r['session'] ?? '') . '|' . (string)($r['receiptNo'] ?? ''); if (!isset($want[$k])) continue;
        foreach ((array)($r['lines'] ?? []) as $i => $l) { $l = array_values((array)$l); if (count($l) >= 4) $oldLines[$k][] = [(string)($i + 1), trim((string)$l[1]), trim((string)$l[2]), $paise($l[3])]; } }
    for ($y = (int)substr($from, 0, 4); $y <= (int)substr($cur, 0, 4); $y++) {
        $sx = $y . '-' . substr((string)($y + 1), 2);
        $L = sch_rec_get('ofcLed', $sx . '|' . $sid); $src = 'live';
        if (!$L) { $c = ofc_cards($sx)[$sid] ?? null; if ($c) { $L = ofc_ledger_from_card($sx, $sid, $c, $stu); $src = 'card'; } }
        if (!$L) { $out[] = ['ses' => $sx, 'none' => true]; continue; }
        $R = array_values(array_filter($rcpts($sx, $sid), fn($r) => ($r['status'] ?? '') !== 'Cancelled'));
        $out[] = ['ses' => $sx, 'src' => $src, 'from' => (string)($L['from'] ?? ''), 'cls' => (string)($L['cls'] ?? ''), 'section' => (string)($L['section'] ?? ''), 'scheme' => (string)($L['scheme'] ?? ''),
            'oldFee' => (int)($L['oldFee'] ?? 0), 'oldDue' => $src === 'live' ? ofc_old_due($sx, $sid, $L) : (int)($L['oldFee'] ?? 0),
            'heads' => array_values(array_map(fn($h) => ['m' => (int)$h['m'], 'name' => (string)$h['name'], 'amt' => (int)$h['amt'], 'paid' => (int)$h['paid'], 'disc' => (int)($h['disc'] ?? 0), 'na' => !empty($h['na'])], (array)$L['heads'])),
            'receipts' => (function () use ($R, $sx, $oldR, $oldLines, $dateOf) {
                $L2 = array_map(fn($r) => ['no' => (string)$r['no'], 'date' => (string)$r['date'], 'total' => (int)($r['received'] ?? $r['total'] ?? 0), 'mode' => (string)($r['mode'] ?? ''), 'lines' => $r['lines'] ?? []], $R);
                $have = array_flip(array_column($L2, 'no'));
                foreach ($oldR[$sx] ?? [] as $o) { $no = (string)$o['receiptNo']; if (isset($have[$no])) continue;
                    $L2[] = ['no' => $no, 'date' => $dateOf((string)($o['date'] ?? '')), 'total' => (int)($o['received'] ?? 0), 'mode' => trim(preg_replace('/\s+Cleared$/', '', (string)($o['mode'] ?? ''))),
                        'lines' => $oldLines[$sx . '|' . $no] ?? ((string)($o['months'] ?? '') !== '' ? [['1', 'Fee', (string)$o['months'], (int)($o['received'] ?? 0)]] : []), 'old' => true]; }
                usort($L2, fn($a, $b) => strcmp($a['date'], $b['date']) ?: strnatcmp($a['no'], $b['no']));
                return $L2;
            })()];
    }
    $set = sch_rec_get('settings', 'main') ?? [];
    sch_json(['ok' => true, 'student' => ['id' => $sid, 'name' => (string)($stu['name'] ?? ''), 'cls' => (string)($stu['cls'] ?? ''), 'section' => (string)($stu['section'] ?? ''), 'father' => (string)($stu['father'] ?? ''), 'mother' => (string)($stu['mother'] ?? ''), 'adm' => (string)($stu['adm'] ?? ''), 'phone' => (string)($stu['phone'] ?? '')],
        'sessions' => $out, 'current' => $cur, 'today' => (new DateTimeImmutable('now', new DateTimeZone('Asia/Kolkata')))->format('Y-m-d'), 'school' => (string)($set['school'] ?? 'SN Mishra Singapore International School')]);
}
case 'today': {
    // Quick Fee (Manager app, 13 Nov 2026): today's receipts for the "Aaj ki fee" box.
    $tz = new DateTimeZone('Asia/Kolkata'); $d = (string)($_GET['date'] ?? (new DateTimeImmutable('now', $tz))->format('Y-m-d'));
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $d) || $ses === '') sch_fail('Choose the session and the date.');
    $out = []; $by = []; $tot = 0;
    foreach ($rcpts($ses) as $r) { if ($r['date'] !== $d) continue;
        $ok = ($r['status'] ?? '') !== 'Cancelled';
        $out[] = ['no' => $r['no'], 'n' => $r['n'], 'name' => $r['name'], 'cls' => $r['cls'], 'received' => $r['received'], 'mode' => $r['mode'], 'by' => $r['by'], 'time' => $r['time'] ?? '', 'status' => $r['status'] ?? '',
            // owner, 2 Dec 2026: WhatsApp from the "Today's fee" list — same text as after saving, so the full receipt fields are sent too
            'sid' => $r['sid'] ?? '', 'section' => $r['section'] ?? '', 'date' => $r['date'], 'lines' => $r['lines'] ?? [], 'late' => (int)($r['late'] ?? 0),
            'balanceAfter' => (int)($r['balanceAfter'] ?? 0), 'paidTill' => (string)($r['paidTill'] ?? ''), 'paidAfter' => $r['paidAfter'] ?? null];
        if ($ok) { $tot += $r['received']; $by[$r['mode']] = ($by[$r['mode']] ?? 0) + $r['received']; } }
    usort($out, fn($x, $y) => $y['n'] <=> $x['n']);
    sch_json(['ok' => true, 'date' => $d, 'receipts' => $out, 'total' => $tot, 'byMode' => $by]);
}
case 'collect': {
    if ($method !== 'POST') sch_fail('POST only', 405);
    if (!$canCollect) sch_fail('Only the Accountant, Manager or the Principal can take fees.', 403);
    $live = ofc_live($ses); if (!$live) sch_fail('Fees for ' . $ses . ' are not taken here yet. The Principal starts the session first.');
    $sid = (string)($in['sid'] ?? ''); $nonce = (string)($in['nonce'] ?? '');
    if (!preg_match('/^[a-f0-9]{16,64}$/', $nonce)) sch_fail('Bad request.');
    $tz = new DateTimeZone('Asia/Kolkata'); $today = (new DateTimeImmutable('now', $tz))->format('Y-m-d');
    $date = (string)($in['date'] ?? $today);
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) || $date > $today) throw new InvalidArgumentException('Choose a date that is not in the future.');
    // Old ERP is closed (licence ended 15 Nov 2026): the Principal may enter a back-dated receipt, back to 1 April of the session (owner, 25 Nov 2026)
    if ($date < $live['from']) {
        $sesStart = substr($ses, 0, 4) . '-04-01';
        if (!$isP) throw new InvalidArgumentException('This session is taken in the new ERP from ' . $live['from'] . '. Only the Principal can enter a receipt dated before that.');
        if ($date < $sesStart) throw new InvalidArgumentException('Choose a date inside session ' . $ses . ' (from ' . $sesStart . ').');
    }
    $mode = (string)($in['mode'] ?? 'Cash'); if (!in_array($mode, OFC_MODES, true)) throw new InvalidArgumentException('Choose the Payment Mode.');
    $txt = fn($k, $n = 120) => mb_substr(trim(preg_replace('/[\x00-\x1f\x7f]/u', ' ', (string)($in[$k] ?? ''))), 0, $n);
    $bank = $txt('bank'); $cheque = $txt('cheque', 40); $chequeDate = $txt('chequeDate', 10); $depBank = $txt('depositBank', 60); $depDate = $txt('depositDate', 10);
    if ($mode !== 'Cash') {
        if ($depBank === '' || !in_array($depBank, array_column($banks, 'name'), true)) throw new InvalidArgumentException('Select Deposit Bank Name First');
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $depDate)) throw new InvalidArgumentException('Enter Bank Deposit Date');
        if ($mode !== 'Cheque') { $bank = 'NA'; $cheque = 'NA'; $chequeDate = $date; }
        elseif ($cheque === '') throw new InvalidArgumentException('Enter the Cheque No.');
    } else { $bank = ''; $cheque = ''; $chequeDate = ''; $depBank = ''; $depDate = ''; }
    $late = ofc_amount($in['late'] ?? '0', 'Late Fee'); $disc = ofc_amount($in['discount'] ?? '0', 'Discount');
    $alloc = [];
    foreach ((array)($in['alloc'] ?? []) as $x) $alloc[] = ['i' => (int)($x['i'] ?? 0), 'amt' => ofc_amount($x['amt'] ?? '0', 'Amount')];
    $lock();
    $prior = sch_rec_get('ofcReq', $nonce);
    if ($prior) { $db->commit(); sch_json(['ok' => true, 'receipt' => $prior['receipt'], 'repeat' => true]); }
    $L = sch_rec_get('ofcLed', $ses . '|' . $sid); if (!$L) throw new InvalidArgumentException('This child has no fee card in the new ERP for ' . $ses . '.');
    $p = ofc_price($L, $alloc, $late, $disc, ofc_old_due($ses, $sid, $L));
    $r = ofc_write_receipt($u, $uid, $ses, $sid, $L, $alloc, $p, ['date' => $date, 'mode' => $mode, 'bank' => $bank, 'cheque' => $cheque, 'chequeDate' => $chequeDate,
        'depositBank' => $depBank, 'depositDate' => $depDate, 'remark' => $txt('remark', 300), 'followupDate' => $txt('followupDate', 10), 'followupRemark' => $txt('followupRemark', 300)]);
    sch_rec_put('ofcReq', $nonce, ['receipt' => $r], $uid);
    $db->commit();
    sch_json(['ok' => true, 'receipt' => $r]);
}
case 'cancel': {
    if ($method !== 'POST') sch_fail('POST only', 405);
    if (!$isP) sch_fail('Only the Principal can cancel a receipt.', 403);
    $no = (string)($in['no'] ?? ''); $reason = mb_substr(trim((string)($in['reason'] ?? '')), 0, 300);
    if (mb_strlen($reason) < 4) throw new InvalidArgumentException('Write why this receipt is cancelled.');
    $lock();
    $r = sch_rec_get('ofcRcpt', $ses . '|' . $no); if (!$r) throw new InvalidArgumentException('Receipt not found.');
    if ($r['status'] === 'Cancelled') { $db->commit(); sch_json(['ok' => true, 'receipt' => $r]); }
    $L = sch_rec_get('ofcLed', $ses . '|' . $r['sid']);
    foreach ($L['heads'] as &$h) foreach ($r['alloc'] as $x) if ($x['i'] === $h['i']) $h['paid'] = max(0, $h['paid'] - $x['amt']);
    unset($h);
    $r['status'] = 'Cancelled'; $r['cancelReason'] = $reason; $r['cancelBy'] = $u['label'] ?? $uid; $r['cancelAt'] = sch_now_ms();
    sch_rec_put('ofcLed', $ses . '|' . $r['sid'], $L, $uid); sch_rec_put('ofcRcpt', $ses . '|' . $no, $r, $uid);
    sch_log($u, 'ofcRcpt', 'Cancelled Fee Receipt ' . $no . ' · ' . $r['name'] . ' · ' . $reason);
    $db->commit(); sch_json(['ok' => true, 'receipt' => $r]);
}
case 'start': {
    if ($method !== 'POST') sch_fail('POST only', 405);
    if (!$isP) sch_fail('Only the Principal can start fee collection for a session.', 403);
    if ($ses === '') throw new InvalidArgumentException('Choose the session.');
    $students = reg_students(); $cards = ofc_cards($ses);
    $make = []; $skipped = []; $have = 0; $oldest = '';
    foreach ($cards as $sid => $c) {
        if (str_starts_with((string)$sid, 'old:') || !isset($students[$sid])) { $skipped[] = (string)($c['name'] ?? '') . ' (not in the new ERP)'; continue; }
        if (sch_rec_get('ofcLed', $ses . '|' . $sid)) { $have++; continue; }
        $L = ofc_ledger_from_card($ses, (string)$sid, $c, $students[$sid]);
        if (!$L['heads']) { $skipped[] = $L['name'] . ' (no fee heads on the old card)'; continue; }
        $make[$sid] = $L;
        $d = (string)($c['asOn'] ?? ''); if ($d !== '' && ($oldest === '' || strcmp($d, $oldest) < 0)) $oldest = $d;
    }
    [$prefix, $next] = ofc_next_from_cards($cards);
    $live = ofc_live($ses);
    // An older session started after the next one (owner, 20 Nov 2026): match each child's pending to the next session's card
    $nx = (int)substr($ses, 0, 4) + 1; $nses = $nx . '-' . substr((string)($nx + 1), 2); $match = ofc_live($nses) ? $nses : '';
    $mUp = 0; $mDown = 0; $mN = 0;
    if ($match !== '') foreach ($make as $sid => $L) { $NL = sch_rec_get('ofcLed', $match . '|' . $sid); if (!$NL) continue;
        [$L2] = ofc_match_next($L, $NL); $d = (max(0, ofc_totals($L)['balance']) + (int)($L['oldFee'] ?? 0)) - (max(0, ofc_totals($L2)['balance']) + (int)($L2['oldFee'] ?? 0));
        if ($d !== 0) { $mN++; if ($d > 0) $mDown += $d; else $mUp -= $d; } }
    $preview = ['ok' => true, 'ses' => $ses, 'create' => count($make), 'already' => $have, 'skipped' => $skipped, 'firstNo' => $live ? null : ($next ? $prefix . $next : $prefix . '1'), 'copiedOn' => $oldest, 'live' => $live,
        'match' => $match === '' ? null : ['next' => $match, 'children' => $mN, 'lowered' => $mDown, 'raised' => $mUp]];
    if (($in['apply'] ?? false) !== true) sch_json($preview);
    if (($in['confirm'] ?? '') !== 'START') throw new InvalidArgumentException('Type START to confirm.');
    $from = (string)($in['from'] ?? ''); if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $from)) throw new InvalidArgumentException('Choose the first date fees are taken here.');
    $lock();
    foreach ($make as $sid => $L) { if (sch_rec_get('ofcLed', $ses . '|' . $sid)) continue;
        if ($match !== '' && ($NL = sch_rec_get('ofcLed', $match . '|' . $sid))) { [$L, $chg] = ofc_match_next($L, $NL);
            foreach ($chg as $e) ofc_adj_log($ses, $sid, $e + ['remark' => 'Matched to the old ERP figure on the ' . $match . ' card (copied later)', 'by' => $u['label'] ?? $uid], $uid); }
        sch_rec_put('ofcLed', $ses . '|' . $sid, $L, $uid); }
    if (!$live) {
        if (!sch_rec_get('ofcSeq', $ses)) sch_rec_put('ofcSeq', $ses, ['prefix' => $prefix, 'n' => max(0, $next - 1)], $uid);
        $cfg = ofc_cfg(); $cfg['sessions'][$ses] = ['from' => $from, 'by' => $u['label'] ?? $uid, 'at' => sch_now_ms(), 'firstNo' => $prefix . max(1, $next)];
        sch_rec_put('ofcCfg', 'main', $cfg, $uid);
    }
    sch_log($u, 'ofcCfg', 'Fee Receipt started for ' . $ses . ' from ' . $from . ' · ' . count($make) . ' fee cards');
    $db->commit();
    $preview['applied'] = true; $preview['live'] = ofc_live($ses); sch_json($preview);
}
case 'newLedger': {
    if ($method !== 'POST') sch_fail('POST only', 405);
    if (!$isP) sch_fail('Only the Principal can set a child\'s fee card.', 403);
    $sid = (string)($in['sid'] ?? ''); $from = (string)($in['from'] ?? '');
    $students = reg_students(); if (!isset($students[$sid])) throw new InvalidArgumentException('Choose the student.');
    $lock();
    if (sch_rec_get('ofcLed', $ses . '|' . $sid)) throw new InvalidArgumentException('This child already has a fee card for ' . $ses . '.');
    $src = sch_rec_get('ofcLed', $ses . '|' . $from); if (!$src) throw new InvalidArgumentException('Choose a classmate whose fee card should be copied.');
    $heads = array_map(fn($h) => ['i' => $h['i'], 'm' => $h['m'], 'name' => $h['name'], 'amt' => $h['amt'], 'paid' => 0, 'na' => !empty($h['na'])], $src['heads']);
    $s = $students[$sid];
    $L = ['session' => $ses, 'sid' => $sid, 'oldId' => '', 'name' => (string)$s['name'], 'cls' => (string)($s['cls'] ?? ''), 'section' => (string)($s['section'] ?? ''), 'adm' => (string)($s['adm'] ?? ''),
        'father' => (string)($s['father'] ?? ''), 'mother' => (string)($s['mother'] ?? ''), 'mobile' => (string)($s['phone'] ?? ''), 'scheme' => $src['scheme'], 'oldFee' => 0, 'transferFee' => 0,
        'heads' => $heads, 'from' => 'Copied from the fee card of ' . $src['name'] . ' by ' . ($u['label'] ?? $uid)];
    sch_rec_put('ofcLed', $ses . '|' . $sid, $L, $uid);
    sch_log($u, 'ofcLed', 'Fee card for ' . $L['name'] . ' (' . $ses . ') copied from ' . $src['name']);
    $db->commit(); sch_json(['ok' => true, 'ledger' => $L]);
}
case 'addFee': {
    // Old ERP Fee › Add Other Fee (studentothfee.php / bulk stu_addotherfee.php): a fee head added to the child's card in a
    // month. Fee Type "Old Due" puts the child's old due on the card (blank amount = all of it) so it can be collected.
    if ($method !== 'POST') sch_fail('POST only', 405);
    if (!$canCollect) sch_fail('Only the Accountant or the Principal can add fees.', 403);
    if (!ofc_live($ses)) throw new InvalidArgumentException('Fees for ' . $ses . ' are not taken here yet.');
    $type = (string)($in['type'] ?? ''); if (!in_array($type, OFC_FEE_TYPES, true)) throw new InvalidArgumentException('Select Fee Type');
    $m = (int)($in['m'] ?? 4); if (!isset(OFC_MONTHS[$m])) throw new InvalidArgumentException('Select Month');
    $remark = mb_substr(trim(preg_replace('/[\x00-\x1f\x7f]/u', ' ', (string)($in['remark'] ?? ''))), 0, 80);
    $amtIn = trim((string)($in['amt'] ?? ''));
    $amt = $amtIn === '' ? 0 : ofc_amount($amtIn, 'Amount', false);
    if ($type !== 'Old Due' && $amt <= 0) throw new InvalidArgumentException('Enter Amount');
    $sids = array_values(array_unique(array_map('strval', (array)($in['sids'] ?? []))));
    if (!$sids || count($sids) > 600) throw new InvalidArgumentException('Choose the student.');
    $nonce = (string)($in['nonce'] ?? ''); if (!preg_match('/^[a-f0-9]{16,64}$/', $nonce)) sch_fail('Bad request.');
    $lock();
    if ($prior = sch_rec_get('ofcReq', $nonce)) { $db->commit(); sch_json(['ok' => true, 'repeat' => true] + $prior['res']); }
    $added = 0; $skipped = []; $one = count($sids) === 1;
    foreach ($sids as $sid) {
        $L = sch_rec_get('ofcLed', $ses . '|' . $sid);
        if (!$L) { if ($one) throw new InvalidArgumentException('This child has no fee card for ' . $ses . '.'); $skipped[] = $sid . ' (no fee card)'; continue; }
        $x = $amt;
        if ($type === 'Old Due') {
            if (ofc_live(ofc_prev($ses))) { if ($one) throw new InvalidArgumentException('Session ' . ofc_prev($ses) . ' is open in Fee Receipt — take the old fee in that session (choose ' . ofc_prev($ses) . ' at the top), not on this card.'); $skipped[] = $L['name'] . ' (take it in ' . ofc_prev($ses) . ')'; continue; }
            $od = ofc_old_due($ses, $sid, $L); $x = $amt ?: $od;
            if ($od <= 0 || $x > $od) { $why = $od <= 0 ? 'has no old due' : 'old due is only ' . number_format($od / 100, 2); if ($one) throw new InvalidArgumentException('This child ' . $why . '.'); $skipped[] = $L['name'] . ' (' . $why . ')'; continue; }
            $L['oldMoved'] = (int)($L['oldMoved'] ?? 0) + $x;
        }
        $i = max(array_merge([0], array_column($L['heads'], 'i'))) + 1;
        $name = $type . ($remark !== '' ? ' - ' . $remark : '');
        $L['heads'][] = ['i' => $i, 'm' => $m, 'name' => $name, 'amt' => $x, 'paid' => 0, 'na' => false, 'add' => ['type' => $type, 'by' => $u['label'] ?? $uid, 'at' => sch_now_ms()]];
        sch_rec_put('ofcLed', $ses . '|' . $sid, $L, $uid);
        ofc_adj_log($ses, $sid, ['act' => 'add', 'type' => $type, 'i' => $i, 'm' => $m, 'name' => $name, 'amt' => $x, 'remark' => $remark, 'by' => $u['label'] ?? $uid], $uid);
        if ($one) ofc_clear_doubt($sid, $u, 'added ' . $type);
        $added++;
    }
    if (!$added) throw new InvalidArgumentException('Nothing was added: ' . implode(', ', array_slice($skipped, 0, 5)));
    $res = ['added' => $added, 'skipped' => $skipped];
    sch_rec_put('ofcReq', $nonce, ['res' => $res], $uid);
    sch_log($u, 'ofcLed', 'Add Other Fee ' . $type . ' (' . OFC_MONTHS[$m] . ') ' . ($amt ? '₹' . number_format($amt / 100, 2) : 'all old due') . ' to ' . $added . ' fee card(s), ' . $ses);
    $db->commit(); sch_json(['ok' => true] + $res);
}
case 'discMany': {
    // Old ERP Fee › Fee Discount (Head Wise) (studentfee_dischead.php): a Disc box on every head of the fee card, the
    // Discount box adds them up, one Remark, one Submit. All heads are saved together or none.
    if ($method !== 'POST') sch_fail('POST only', 405);
    if (!$isP) sch_fail('Only the Principal can give a discount.', 403);
    if (!ofc_live($ses)) throw new InvalidArgumentException('Fees for ' . $ses . ' are not taken here yet.');
    $sid = (string)($in['sid'] ?? '');
    $remark = mb_substr(trim(preg_replace('/[\x00-\x1f\x7f]/u', ' ', (string)($in['remark'] ?? ''))), 0, 200);
    if ($remark === '') $remark = 'Fee Discount (Head Wise)';
    $items = array_slice((array)($in['items'] ?? []), 0, 200); $want = [];
    foreach ($items as $it) { $i = (int)($it['i'] ?? 0); $amt = ofc_amount($it['amt'] ?? '0', 'Disc'); if ($i && $amt > 0) $want[$i] = ($want[$i] ?? 0) + $amt; }
    if (!$want) throw new InvalidArgumentException('Enter the discount in the Disc box of a fee.');
    $nonce = (string)($in['nonce'] ?? ''); if (!preg_match('/^[a-f0-9]{16,64}$/', $nonce)) sch_fail('Bad request.');
    $lock();
    if ($prior = sch_rec_get('ofcReq', $nonce)) { $db->commit(); sch_json(['ok' => true, 'repeat' => true] + $prior['res']); }
    $L = sch_rec_get('ofcLed', $ses . '|' . $sid); if (!$L) throw new InvalidArgumentException('This child has no fee card for ' . $ses . '.');
    $idx = array_flip(array_column($L['heads'], 'i')); $log = []; $sum = 0;
    foreach ($want as $i => $amt) {
        if (!isset($idx[$i])) throw new InvalidArgumentException('A fee head was not found. Open the child again.');
        $k = $idx[$i]; $h = $L['heads'][$k]; $label = $h['name'] . ' (' . OFC_MONTHS[$h['m']] . ')';
        if (!empty($h['na'])) throw new InvalidArgumentException($label . ' is not active for this child.');
        if ($amt > $h['amt'] - $h['paid']) throw new InvalidArgumentException('Disc of ' . $label . ' is more than its balance (' . number_format(($h['amt'] - $h['paid']) / 100, 2) . ').');
        $L['heads'][$k]['paid'] += $amt; $L['heads'][$k]['disc'] = (int)($h['disc'] ?? 0) + $amt; $sum += $amt;
        $log[] = ['act' => 'disc', 'i' => $i, 'm' => $h['m'], 'name' => $h['name'], 'amt' => $amt, 'remark' => $remark, 'by' => $u['label'] ?? $uid];
    }
    sch_rec_put('ofcLed', $ses . '|' . $sid, $L, $uid);
    foreach ($log as $e) ofc_adj_log($ses, $sid, $e, $uid);
    $res = ['heads' => count($log), 'total' => $sum];
    sch_rec_put('ofcReq', $nonce, ['res' => $res], $uid);
    sch_log($u, 'ofcLed', 'Fee discount (head wise) ₹' . number_format($sum / 100, 2) . ' on ' . count($log) . ' head(s) · ' . $L['name'] . ' · ' . $remark);
    ofc_clear_doubt($sid, $u, 'head-wise discount');
    $db->commit(); sch_json(['ok' => true] + $res);
}
case 'editDisc': {
    // Old ERP Fee Discount table › Edit: change a discount given here to a new amount (0 = take it back).
    if ($method !== 'POST') sch_fail('POST only', 405);
    if (!$isP) sch_fail('Only the Principal can change a discount.', 403);
    if (!ofc_live($ses)) throw new InvalidArgumentException('Fees for ' . $ses . ' are not taken here yet.');
    $sid = (string)($in['sid'] ?? ''); $i = (int)($in['i'] ?? 0);
    $new = ofc_amount($in['amt'] ?? '', 'Discount Amount');
    $reason = mb_substr(trim(preg_replace('/[\x00-\x1f\x7f]/u', ' ', (string)($in['reason'] ?? ''))), 0, 200);
    if (mb_strlen($reason) < 3) throw new InvalidArgumentException('Write the reason.');
    $lock();
    $L = sch_rec_get('ofcLed', $ses . '|' . $sid); if (!$L) throw new InvalidArgumentException('This child has no fee card for ' . $ses . '.');
    $k = array_search($i, array_column($L['heads'], 'i'), true); if ($k === false) throw new InvalidArgumentException('Select the fee head.');
    $h = $L['heads'][$k]; $disc = (int)($h['disc'] ?? 0); $label = $h['name'] . ' (' . OFC_MONTHS[$h['m']] . ')';
    if ($disc <= 0) throw new InvalidArgumentException($label . ' has no discount given here.');
    $room = $h['amt'] - ($h['paid'] - $disc);
    if ($new > $room) throw new InvalidArgumentException('Discount is more than the balance of ' . $label . ' (' . number_format($room / 100, 2) . ').');
    $L['heads'][$k]['paid'] = $h['paid'] - $disc + $new; $L['heads'][$k]['disc'] = $new;
    sch_rec_put('ofcLed', $ses . '|' . $sid, $L, $uid);
    ofc_adj_log($ses, $sid, ['act' => 'undisc', 'i' => $i, 'm' => $h['m'], 'name' => $h['name'], 'amt' => $disc, 'remark' => 'Edit: ' . $reason, 'by' => $u['label'] ?? $uid], $uid);
    if ($new > 0) ofc_adj_log($ses, $sid, ['act' => 'disc', 'i' => $i, 'm' => $h['m'], 'name' => $h['name'], 'amt' => $new, 'remark' => 'Edit: ' . $reason, 'by' => $u['label'] ?? $uid], $uid);
    sch_log($u, 'ofcLed', 'Fee discount edited ' . $label . ' ₹' . number_format($disc / 100, 2) . ' → ₹' . number_format($new / 100, 2) . ' · ' . $L['name'] . ' · ' . $reason);
    ofc_clear_doubt($sid, $u, 'discount edited');
    $db->commit(); sch_json(['ok' => true, 'ledger' => $L]);
}
case 'dropFee':
case 'discount':
case 'undoDisc': {
    if ($method !== 'POST') sch_fail('POST only', 405);
    if (!$isP) sch_fail('Only the Principal can do this.', 403);
    if (!ofc_live($ses)) throw new InvalidArgumentException('Fees for ' . $ses . ' are not taken here yet.');
    $sid = (string)($in['sid'] ?? ''); $i = (int)($in['i'] ?? 0);
    $reason = mb_substr(trim(preg_replace('/[\x00-\x1f\x7f]/u', ' ', (string)($in['reason'] ?? ''))), 0, 200);
    if (mb_strlen($reason) < 3) throw new InvalidArgumentException('Write the reason.');
    $amt = $a === 'discount' ? ofc_amount($in['amt'] ?? '', 'Discount Amount', false) : 0;
    $lock();
    $L = sch_rec_get('ofcLed', $ses . '|' . $sid); if (!$L) throw new InvalidArgumentException('This child has no fee card for ' . $ses . '.');
    $k = array_search($i, array_column($L['heads'], 'i'), true); if ($k === false) throw new InvalidArgumentException('Select the fee head.');
    $h = $L['heads'][$k]; $disc = (int)($h['disc'] ?? 0); $label = $h['name'] . ' (' . OFC_MONTHS[$h['m']] . ')';
    if ($a === 'dropFee') {
        if (empty($h['add'])) throw new InvalidArgumentException('Only a fee added here (Add Other Fee) can be removed.');
        if ($h['paid'] > 0) throw new InvalidArgumentException($label . ' is already paid or discounted. Cancel that first.');
        if ($h['add']['type'] === 'Old Due') $L['oldMoved'] = max(0, (int)($L['oldMoved'] ?? 0) - $h['amt']);
        array_splice($L['heads'], $k, 1); $amt = $h['amt'];
    } elseif ($a === 'discount') {
        if (!empty($h['na'])) throw new InvalidArgumentException($label . ' is not active for this child.');
        if ($amt > $h['amt'] - $h['paid']) throw new InvalidArgumentException('Discount is more than the balance of ' . $label . ' (' . number_format(($h['amt'] - $h['paid']) / 100, 2) . ').');
        $L['heads'][$k]['paid'] += $amt; $L['heads'][$k]['disc'] = $disc + $amt;
    } elseif ($disc <= 0 && !empty($in['old'])) {
        // Take back a discount the OLD ERP gave (its fee card "Fee Discount" table), owner 20 Nov 2026: "jo act ka total 4500
        // hai vo teeno bachcho ka lagega". Only the amount the old card lists for this head + month, once (oldUndo).
        if (!empty($h['oldUndo'])) throw new InvalidArgumentException('The old ERP discount of ' . $label . ' was already taken back.');
        $T = (array)((ofc_cards($ses)[$sid] ?? [])['tables']['Fee Discount'] ?? []); $old = 0;
        foreach (array_slice($T, 1) as $row) { $row = array_map('strval', (array)$row);
            if (count($row) >= 6 && trim($row[3] ?? '') === OFC_MONTHS[$h['m']] && strcasecmp(trim($row[4] ?? ''), trim((string)$h['name'])) === 0) $old += (int)round((float)str_replace(',', '', $row[5]) * 100); }
        if ($old <= 0) throw new InvalidArgumentException($label . ' has no old ERP discount.');
        if ($old > $h['paid']) throw new InvalidArgumentException('The old ERP discount of ' . $label . ' is more than what is settled on it.');
        $L['heads'][$k]['paid'] = $h['paid'] - $old; $L['heads'][$k]['oldUndo'] = $old; $amt = $old;
    } else {
        if ($disc <= 0) throw new InvalidArgumentException($label . ' has no discount given here.');
        $L['heads'][$k]['paid'] = max(0, $h['paid'] - $disc); $L['heads'][$k]['disc'] = 0; $amt = $disc;
    }
    sch_rec_put('ofcLed', $ses . '|' . $sid, $L, $uid);
    ofc_adj_log($ses, $sid, ['act' => $a === 'dropFee' ? 'drop' : ($a === 'discount' ? 'disc' : 'undisc'), 'i' => $i, 'm' => $h['m'], 'name' => $h['name'], 'amt' => $amt, 'remark' => $reason, 'by' => $u['label'] ?? $uid], $uid);
    sch_log($u, 'ofcLed', ['dropFee' => 'Removed added fee ', 'discount' => 'Fee discount ', 'undoDisc' => 'Discount taken back '][$a] . $label . ' ₹' . number_format($amt / 100, 2) . ' · ' . $L['name'] . ' · ' . $reason);
    ofc_clear_doubt($sid, $u, $a);
    $db->commit(); sch_json(['ok' => true, 'ledger' => $L]);
}
default: sch_fail('Unknown action.', 404);
}
} catch (InvalidArgumentException $e) {
    if ($db->inTransaction()) $db->rollBack();
    sch_fail($e->getMessage());
} catch (Throwable $e) {
    if ($db->inTransaction()) $db->rollBack();
    error_log('feecollect_api: ' . $e->getMessage());
    sch_fail($e instanceof RuntimeException ? $e->getMessage() : 'Could not complete this. Nothing was saved.', 500);
}
