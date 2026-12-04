<?php
// ============================================================
//  जाँच — one-time owner change (school/seed_lib.php sch_seed_astha_gk6, 4 Dec 2026): Class 6th G.K. (57 lessons from the
//  book contents) for Astha Ma'am, exam-tagged like her 7th G.K.; her own label; done chapter kept; runs once; logged.
// ============================================================
require_once __DIR__ . '/../../config.php';
if (DB_NAME !== 'maakit_jaanch') throw new RuntimeException('CI database only');
require_once __DIR__ . '/../../inc/db.php';
require_once __DIR__ . '/../../school/inc.php';
require_once __DIR__ . '/../../school/seed_lib.php';
function g6_check($ok, $m) { if (!$ok) throw new RuntimeException('Astha 6th G.K. flow: ' . $m); }
$pdo = sch_db();
foreach (['sch_sessions', 'sch_users', 'sch_records', 'sch_log', 'sch_login_fail'] as $t) $pdo->exec("DELETE FROM $t");
$put = fn($k, $r, $d) => sch_rec_put($k, $r, $d, 'principal');
$B = 'G.K. Class 6th (book contents)';

sch_seed_astha_gk6(); g6_check(sch_rec_get('salSeed', 'astha-6th-gk-syllabus-2026-27') === null, 'waits for the timetable');

$put('settings', 'main', ['school' => 'T']);
$put('teacher', 'AS', ['name' => "Astha Pandey Ma'am", 'role' => 'Maths']);
$put('teacher', 'OT', ['name' => 'Other Sir', 'role' => 'GK']);
$put('alloc', 'main', [['c' => '6th', 's' => 'GK', 't' => 'OT'], ['c' => '6th', 's' => 'G.K.', 't' => 'AS'], ['c' => '7th', 's' => 'G.K.', 't' => 'AS']]);
$put('syl', '6th|G.K.', ['chapters' => [['n' => 'Useful Plants', 'done' => '2026-04-20', 'topics' => ['t'], 'book' => $B, 'ex' => []]], 'targetCount' => '', 'targetDate' => '']);
sch_seed_astha_gk6();

$G = sch_rec_get('syl', '6th|G.K.');
g6_check(is_array($G) && count($G['chapters']) === 57 && sch_rec_get('syl', '6th|GK') === null, "57 lessons on Astha's own label, got " . count($G['chapters'] ?? []));
$g = array_column($G['chapters'], null, 'n');
g6_check($g['Useful Plants']['done'] === '2026-04-20' && $g['Useful Plants']['ex'] === ['ut1', 'hy'], 'done chapter kept, tags added');
g6_check($g['The Pride of Nation']['ex'] === ['ut2', 'hy'] && $g['Hill Stations']['ex'] === ['hy'] && $g['The Faithful Sheepdog']['ex'] === ['ut3', 'ann'] && $g['Logical Sequence']['ex'] === ['ut4', 'ann'] && $g['Mirror Image']['ex'] === ['ann'], 'exam tags');
g6_check($g['Alphabets, Numbers and Words Based Test']['bookChapter'] === 57 && $g['Good Habits']['bookChapter'] === 39 && isset($g['Nobel Prize Winners']), 'numbering 1–57');
g6_check(sch_rec_get('syl', '7th|G.K.') === null, '7th untouched');
g6_check((int)$pdo->query("SELECT COUNT(*) FROM sch_log WHERE k='Syllabus' AND x LIKE '%6th G.K.%'")->fetchColumn() >= 1, 'logged');
$put('syl', '6th|G.K.', ['chapters' => [], 'targetCount' => '', 'targetDate' => '']);
sch_seed_astha_gk6(); g6_check(sch_rec_get('syl', '6th|G.K.')['chapters'] === [], 'runs once');
foreach (['sch_sessions', 'sch_users', 'sch_records', 'sch_log', 'sch_login_fail'] as $t) $pdo->exec("DELETE FROM $t");
echo "Astha 6th G.K. flow: OK\n";
