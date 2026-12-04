<?php
// ============================================================
//  जाँच — one-time owner change (school/seed_lib.php sch_seed_rsa_maths, 4 Dec 2026): 6th (24) and 8th (25) Maths from
//  R.S. Aggarwal, exam-wise in the 7th register's pattern; class label used; done chapter kept; runs once; logged.
// ============================================================
require_once __DIR__ . '/../../config.php';
if (DB_NAME !== 'maakit_jaanch') throw new RuntimeException('CI database only');
require_once __DIR__ . '/../../inc/db.php';
require_once __DIR__ . '/../../school/inc.php';
require_once __DIR__ . '/../../school/seed_lib.php';
function rm_check($ok, $m) { if (!$ok) throw new RuntimeException('R.S. Aggarwal maths flow: ' . $m); }
$pdo = sch_db();
foreach (['sch_sessions', 'sch_users', 'sch_records', 'sch_log', 'sch_login_fail'] as $t) $pdo->exec("DELETE FROM $t");
$put = fn($k, $r, $d) => sch_rec_put($k, $r, $d, 'principal');
sch_seed_rsa_maths(); rm_check(sch_rec_get('salSeed', 'rsa-6th-8th-maths-2026-27') === null, 'waits for the timetable');
$put('settings', 'main', ['school' => 'T']);
$put('teacher', 'AS', ['name' => "Astha Tiwari Ma'am"]);
$put('teacher', 'XY', ['name' => 'Other Sir']);
$put('alloc', 'main', [['c' => '6th', 's' => 'Mathematics', 't' => 'XY'], ['c' => '8th', 's' => 'Maths', 't' => 'AS'], ['c' => '7th', 's' => 'Maths', 't' => 'AS']]);
$put('syl', '8th|Maths', ['chapters' => [['n' => 'Rational Numbers', 'done' => '2026-04-20', 'topics' => [], 'book' => 'R.S. Aggarwal Mathematics', 'ex' => []]], 'targetCount' => '', 'targetDate' => '']);
sch_seed_rsa_maths();
$S6 = array_column(sch_rec_get('syl', '6th|Mathematics')['chapters'] ?? [], null, 'n');
$S8 = array_column(sch_rec_get('syl', '8th|Maths')['chapters'] ?? [], null, 'n');
rm_check(count($S6) === 24 && count($S8) === 25, 'counts 24 / 25: ' . count($S6) . ' / ' . count($S8));
rm_check($S6['Whole Numbers']['ex'] === ['ut1', 'hy'] && $S6['Simplification']['ex'] === ['ut2', 'hy'] && $S6['Parallel Lines']['ex'] === ['hy'] && $S6['Polygons']['ex'] === ['ut3', 'ann'] && $S6['Circles']['ex'] === ['ut4', 'ann'] && $S6['Bar Graph']['ex'] === ['ann'] && $S6['Bar Graph']['bookChapter'] === 24, '6th tags');
rm_check($S8['Rational Numbers']['done'] === '2026-04-20' && $S8['Rational Numbers']['ex'] === ['ut1', 'hy'], '8th done chapter kept, tagged');
rm_check($S8['Time and Work']['ex'] === ['hy'] && $S8['Parallelograms']['ex'] === ['ut3', 'ann'] && $S8['Three-Dimensional Figures']['ex'] === ['ut4', 'ann'] && $S8['Volume and Surface Area of Solids']['ex'] === ['ann'] && $S8['Graphs']['bookChapter'] === 25, '8th tags');
rm_check(sch_rec_get('syl', '7th|Maths') === null, '7th untouched here');
rm_check((int)$pdo->query("SELECT COUNT(*) FROM sch_log WHERE k='Syllabus' AND x LIKE '%R.S. Aggarwal%'")->fetchColumn() === 1, 'logged once');
$put('syl', '6th|Mathematics', ['chapters' => [], 'targetCount' => '', 'targetDate' => '']);
sch_seed_rsa_maths(); rm_check(sch_rec_get('syl', '6th|Mathematics')['chapters'] === [], 'runs once');
foreach (['sch_sessions', 'sch_users', 'sch_records', 'sch_log', 'sch_login_fail'] as $t) $pdo->exec("DELETE FROM $t");
echo "R.S. Aggarwal maths flow: OK\n";
