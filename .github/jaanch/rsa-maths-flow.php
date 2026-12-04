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
$S8 = array_column(sch_rec_get('syl', '8th|Maths')['chapters'] ?? [], null, 'n');
rm_check(count($S8) === 25 && sch_rec_get('syl', '6th|Mathematics') === null, '8th 25 chapters; 6th left to the new-edition seed');
rm_check($S8['Rational Numbers']['done'] === '2026-04-20' && $S8['Rational Numbers']['ex'] === ['ut1', 'hy'], '8th done chapter kept, tagged');
rm_check($S8['Time and Work']['ex'] === ['hy'] && $S8['Parallelograms']['ex'] === ['ut3', 'ann'] && $S8['Three-Dimensional Figures']['ex'] === ['ut4', 'ann'] && $S8['Volume and Surface Area of Solids']['ex'] === ['ann'] && $S8['Graphs']['bookChapter'] === 25, '8th tags');

// 6th: the new edition (13, from the textbook import) + old-edition leftovers from the first seed of that morning
$B = 'R.S. Aggarwal Mathematics';
$new13 = ['Number System', 'Mathematical Patterns', 'Whole Numbers', 'Prime Time', 'Number Play', 'Integers', 'Fractions', 'Decimals', 'Lines and Angles', 'Constructions', 'Symmetry', 'Perimeter and Area', 'Data Handling'];
$ch = array_map(fn($n) => ['n' => $n, 'done' => $n === 'Integers' ? '2026-06-01' : null, 'topics' => ['t'], 'book' => $B, 'ex' => $n === 'Number System' ? ['ut1', 'hy'] : []], array_slice($new13, 0, 12));   // Data Handling missing
foreach (['Factors and Multiples', 'Simplification', 'Polygons', 'Bar Graph'] as $n) $ch[] = ['n' => $n, 'done' => null, 'topics' => [], 'book' => $B, 'ex' => ['ut1', 'hy']];
$ch[] = ['n' => 'Circles', 'done' => '2026-07-01', 'topics' => [], 'book' => $B, 'ex' => []];          // a teacher marked it done → stays
$ch[] = ['n' => 'Pictograph', 'done' => null, 'topics' => [], 'book' => 'Other Book', 'ex' => []];      // another book → stays
$put('syl', '6th|Mathematics', ['chapters' => $ch, 'targetCount' => '', 'targetDate' => '']);
sch_seed_rsa6_new();
$S6 = array_column(sch_rec_get('syl', '6th|Mathematics')['chapters'], null, 'n');
rm_check(count($S6) === 15 && !isset($S6['Factors and Multiples']) && !isset($S6['Bar Graph']) && isset($S6['Circles']) && isset($S6['Pictograph']), '6th: 13 + touched + other book: ' . implode(', ', array_keys($S6)));
rm_check($S6['Number System']['ex'] === ['ut1', 'hy'] && $S6['Prime Time']['ex'] === ['ut2', 'hy'] && $S6['Fractions']['ex'] === ['hy'] && $S6['Lines and Angles']['ex'] === ['ut3', 'ann'] && $S6['Symmetry']['ex'] === ['ut4', 'ann'] && $S6['Data Handling']['ex'] === ['ann'], '6th new-edition tags');
rm_check($S6['Integers']['done'] === '2026-06-01' && $S6['Integers']['topics'] === ['t'] && $S6['Data Handling']['bookChapter'] === 13, 'done kept; missing chapter added');
$put('syl', '6th|Mathematics', ['chapters' => [], 'targetCount' => '', 'targetDate' => '']);
sch_seed_rsa6_new(); rm_check(sch_rec_get('syl', '6th|Mathematics')['chapters'] === [], '6th fix runs once');
rm_check(sch_rec_get('syl', '7th|Maths') === null, '7th untouched here');
rm_check((int)$pdo->query("SELECT COUNT(*) FROM sch_log WHERE k='Syllabus' AND x LIKE '%R.S. Aggarwal%'")->fetchColumn() === 2, 'logged (8th seed + 6th fix)');
$put('syl', '8th|Maths', ['chapters' => [], 'targetCount' => '', 'targetDate' => '']);
sch_seed_rsa_maths(); rm_check(sch_rec_get('syl', '8th|Maths')['chapters'] === [], 'runs once');
foreach (['sch_sessions', 'sch_users', 'sch_records', 'sch_log', 'sch_login_fail'] as $t) $pdo->exec("DELETE FROM $t");
echo "R.S. Aggarwal maths flow: OK\n";
