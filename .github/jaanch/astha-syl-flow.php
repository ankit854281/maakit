<?php
// ============================================================
//  जाँच — one-time owner change (school/seed_lib.php sch_seed_astha_syl, 4 Dec 2026): Astha Ma'am's 7th Maths (23) and
//  G.K. (57) syllabus from her register, with exam tags; her own timetable label is used; a chapter already there keeps
//  its done date and only gains tags; runs once; logged.
// ============================================================
require_once __DIR__ . '/../../config.php';
if (DB_NAME !== 'maakit_jaanch') throw new RuntimeException('CI database only');
require_once __DIR__ . '/../../inc/db.php';
require_once __DIR__ . '/../../school/inc.php';
require_once __DIR__ . '/../../school/seed_lib.php';
function as_check($ok, $m) { if (!$ok) throw new RuntimeException('Astha syllabus flow: ' . $m); }
$pdo = sch_db();
foreach (['sch_sessions', 'sch_users', 'sch_records', 'sch_log', 'sch_login_fail'] as $t) $pdo->exec("DELETE FROM $t");
$put = fn($k, $r, $d) => sch_rec_put($k, $r, $d, 'principal');

sch_seed_astha_syl(); as_check(sch_rec_get('salSeed', 'astha-7th-syllabus-2026-27') === null, 'waits for the timetable');

$put('settings', 'main', ['school' => 'T']);
$put('teacher', 'AS', ['name' => "Astha Tiwari Ma'am", 'role' => 'Maths']);
$put('teacher', 'OT', ['name' => 'Other Sir', 'role' => 'GK']);
$put('alloc', 'main', [['c' => '7th', 's' => 'Mathematics', 't' => 'AS'], ['c' => '7th', 's' => 'G.K', 't' => 'OT'], ['c' => '7th', 's' => 'G.K.', 't' => 'AS'], ['c' => '8th', 's' => 'Maths', 't' => 'AS']]);
// a chapter already done in the app (same name + book) and one from another book
$put('syl', '7th|Mathematics', ['chapters' => [
    ['n' => 'Integers', 'done' => '2026-05-10', 'topics' => ['x'], 'book' => "Mathematics (Astha Ma'am's register)", 'ex' => []],
    ['n' => 'Large Numbers Around Us', 'done' => null, 'topics' => [], 'book' => 'R.S. Aggarwal Mathematics — Book 1']], 'targetCount' => '', 'targetDate' => '']);
sch_seed_astha_syl();

$M = sch_rec_get('syl', '7th|Mathematics'); $G = sch_rec_get('syl', '7th|G.K.');
as_check(is_array($M) && count($M['chapters']) === 24, 'maths: 22 added + Integers updated + other book kept = 24, got ' . count($M['chapters'] ?? []));
$m = array_column($M['chapters'], null, 'n');
as_check($m['Integers']['done'] === '2026-05-10' && $m['Integers']['topics'] === ['x'] && $m['Integers']['ex'] === ['ut1', 'hy'], 'done chapter kept, tags added ' . json_encode($m['Integers']));
as_check($m['Simple Interest']['ex'] === ['hy'] && $m['Congruence']['ex'] === ['ut4', 'ann'] && $m['Probability']['ex'] === ['ann'] && $m['Exponents and Powers']['ex'] === ['ut2', 'hy'], 'maths exam tags');
as_check(isset($m['Large Numbers Around Us']) && $m['Probability']['bookChapter'] === 23, 'other book kept; register numbers');
as_check(is_array($G) && count($G['chapters']) === 57 && sch_rec_get('syl', '7th|G.K') === null, "G.K. goes to Astha's own label (not Other Sir's)");
$g = array_column($G['chapters'], null, 'n');
as_check($g['Beauty of Flowers']['ex'] === ['ut1', 'hy'] && $g['Sobriquets']['ex'] === ['hy'] && $g['Mother Teresa']['ex'] === ['ut3', 'ann'] && $g['Cubes and Dice']['ex'] === ['ut4', 'ann'] && $g['Paper Folding and Cutting']['ex'] === ['ann'], 'G.K. exam tags');
as_check($g['Wonderful Nature']['ex'] === ['ut2', 'hy'] && $g['Wonderful Nature (Part 2)']['ex'] === ['ut3', 'ann'] && $g['Paper Folding and Cutting']['bookChapter'] === 57, 'repeated chapter kept apart; numbering 1–57');
as_check(sch_rec_get('syl', '8th|Maths') === null, '8th untouched');
as_check((int)$pdo->query("SELECT COUNT(*) FROM sch_log WHERE k='Syllabus' AND x LIKE '%Astha%'")->fetchColumn() >= 1, 'logged');
$put('syl', '7th|G.K.', ['chapters' => [], 'targetCount' => '', 'targetDate' => '']);
sch_seed_astha_syl(); as_check(sch_rec_get('syl', '7th|G.K.')['chapters'] === [], 'runs once');
foreach (['sch_sessions', 'sch_users', 'sch_records', 'sch_log', 'sch_login_fail'] as $t) $pdo->exec("DELETE FROM $t");
echo "Astha syllabus flow: OK\n";
