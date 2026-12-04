<?php
// ============================================================
// One-time data changes the owner asked for, done on the server so nobody has to tap through the ERP.
// Each runs ONCE (flag in `salSeed`, a "sal" kind that never goes to phones) the first time anyone's
// app loads data (api.php load/since) or the Salary app opens its sheet, and is written as uid `system`
// with a line in the Activity Log.
// ============================================================
declare(strict_types=1);
require_once __DIR__ . '/salary_lib.php';

// Shared: make one person a class teacher. The teacher = the active teacher with that name, else the same person brought
// back under the OLD ID from settings.leftTeachers (old attendance / salary keep matching), else a new teacher T<n>.
// A salary entry that was closed (until / inactive) is opened again; a NEW teacher's salary starts from $fromYm (salary not
// set — the Manager sets it). Only that class's `ct` changes; the previous class teacher stays on the staff. Runs once per
// flag and waits while classes/main does not exist yet.
function sch_seed_class_teacher(string $flag, string $match, string $newName, string $role, string $cls, string $fromYm, string $why): void {
    if (sch_rec_get('salSeed', $flag)) return;
    $classes = sch_rec_get('classes', 'main');
    if (!is_array($classes) || !array_filter($classes, fn($c) => ($c['c'] ?? '') === $cls)) return;
    $set = sch_rec_get('settings', 'main') ?? []; $left = (array)($set['leftTeachers'] ?? []);
    $teachers = sal_rows('teacher'); $done = []; $tid = null;
    foreach ($teachers as $k => $t) if (sal_name_same((string)($t['name'] ?? ''), $match)) { $tid = (string)$k; break; }
    if ($tid === null) {
        foreach ($left as $k => $n) if (sal_name_same((string)$n, $match)) { $tid = (string)$k; break; }
        if ($tid !== null) {
            sch_rec_put('teacher', $tid, ['name' => (string)$left[$tid], 'role' => $role, 'phone' => ''], 'system');
            unset($left[$tid]); $set['leftTeachers'] = $left; sch_rec_put('settings', 'main', $set, 'system');
            $done[] = "$newName back on the staff (old ID $tid)";
        } else {
            $n = 1; while (isset($teachers['T' . $n]) || isset($left['T' . $n])) $n++; $tid = 'T' . $n;
            sch_rec_put('teacher', $tid, ['name' => $newName, 'role' => $role, 'phone' => ''], 'system');
            if (!sch_rec_get('salStaff', 't:' . $tid)) sch_rec_put('salStaff', 't:' . $tid, ['monthly' => null, 'paidLeave' => 1, 'active' => true, 'from' => $fromYm . '-01'], 'system');
            $done[] = "$newName added as a teacher ($tid) — set the PIN in Settings and the salary in the Salary app";
        }
    }
    $ss = sch_rec_get('salStaff', 't:' . $tid);
    if ($ss && (($ss['until'] ?? '') !== '' || ($ss['active'] ?? true) === false)) { unset($ss['until']); $ss['active'] = true; sch_rec_put('salStaff', 't:' . $tid, $ss, 'system'); $done[] = 'salary entry active again'; }
    $all = sal_rows('teacher'); $old = '';
    foreach ($classes as &$c) if (($c['c'] ?? '') === $cls) { $old = (string)($c['ct'] ?? ''); $c['ct'] = $tid; } unset($c);
    if ($old !== $tid) { sch_rec_put('classes', 'main', array_values($classes), 'system'); $done[] = "$cls class teacher: " . (string)($all[$old]['name'] ?? ($left[$old] ?? ($old ?: 'none'))) . ' → ' . (string)($all[$tid]['name'] ?? $newName); }
    sch_rec_put('salSeed', $flag, ['at' => sch_now_ms(), 'tid' => $tid, 'done' => $done], 'system');
    sch_log(['uid' => 'system', 'role' => 'system', 'label' => 'System'], 'Settings', "Owner request ($why): " . (implode('; ', $done) ?: "$newName was already $cls class teacher"));
}

// Owner, 18 Nov 2026: "Ritu Ma'am fir se aa gayi hain, UKG class teacher bana do, add kar do, Rati Ma'am ko hata do".
// UKG → Ritu (that removes Rati Ma'am from UKG; she stays on the staff).
function sch_seed_ritu_ukg(): void {
    sch_seed_class_teacher('ritu-ukg-2026-11', 'Ritu Singh', "Ritu Singh Ma'am", 'UKG Class Teacher', 'UKG', '2026-11', '18 Nov 2026');
}

// Owner, 18 Nov 2026: "Ankit Tripathi Sir ko add, class 8th ka" — new teacher, Class 8th class teacher, salary from November.
function sch_seed_ankit_8th(): void {
    sch_seed_class_teacher('ankit-8th-2026-11', 'Ankit Tripathi', 'Ankit Tripathi Sir', 'Class 8th Class Teacher', '8th', '2026-11', '18 Nov 2026');
}

// ============================================================
// LKG Half Yearly 2026-27 marks from the class register (owner, 19 Nov 2026: "Ye marks add dijiye please" — two photos of
// the LKG register: Hindi, English, Math, EVS, Drawing; Pre test, Copy, SEA, hf for 30 children). Saved as Term-1 (the
// Half Yearly) like the 5th-class register. Register Pre test is out of 20 → halved to the card's 10 (same as 5th);
// Copy → Notebook /5, SEA /5, hf → Term Exam /80, Ab → AB, blank stays blank.
// Safe: a child already having ANY mark in a subject keeps it (nothing typed by a teacher is overwritten); children are
// matched by name inside LKG (exact words first, then the only close match); register names that are not found or
// match more than one child (two "Shivansh Rai") are skipped and named in the Activity Log for the class teacher.
// ============================================================
const SCH_LKG_HY_SUBJ = ['Hindi', 'English', 'Math', 'EVS', 'Drawing'];
const SCH_LKG_HY = [
    [1, 'Abhinav Rai', [[8, 5, 5, 61], [8, 5, 5, 73], [8, 5, 5, 'AB'], [7, 5, 5, 79], [5, 5, 5, 65]]],
    [2, 'Ananya Pandey', [[6, 5, 5, 67], [8, 5, 5, 75], [10, 5, 5, 67], [9, 5, 5, 80], [7, 5, 5, 65]]],
    [3, 'Ansh Prajapati', [[8, 5, 5, 75], [8, 5, 5, 76], [10, 5, 5, 71], [8, 5, 5, 80], [8, 5, 5, 70]]],
    [4, 'Arushi Chauhan', [[8, 5, 5, 77], [7, 5, 5, 77], [10, 5, 5, 77], [7, 5, 5, 78], [6, 5, 5, 65]]],
    [5, 'Arnay Rai', [[6, 5, 5, 70], [7, 5, 5, 75], [5, 5, 5, 57], [6, 5, 5, 'AB'], [5, 5, 5, 60]]],
    [6, 'Divas Arya', [[8, 5, 5, 78], [8, 5, 5, 66], [8, 5, 5, 55], [5, 5, 5, 'AB'], [7, 5, 5, 'AB']]],
    [7, 'Kritika', [[7, 5, 5, 75], [6, 5, 5, 76], [9, 5, 5, 80], [5, 5, 5, 'AB'], [9, 5, 5, 65]]],
    [8, 'Ruhi Yadav', [[7, 5, 5, 64], [8, 5, 5, 80], [7, 5, 5, 63], [5, 5, 5, 80], [6, 5, 5, 70]]],
    [9, 'Nikki Gautam', [[7, 5, 5, 80], [10, 5, 5, 80], [10, 5, 5, 80], [7, 5, 5, 'AB'], [5, 5, 5, 70]]],
    [10, 'Manshvi Raghuvanshi', [[9, 5, 5, 80], [9, 5, 5, 80], [10, 5, 5, 80], [9, 5, 5, 80], [7, 5, 5, 55]]],
    [11, 'Shiva Saroj', [[12, 5, 5, 75], [14, 5, 5, 75], [5, 5, 5, 65], [7, 5, 5, 80], [9, 5, 5, 70]]],
    [12, 'Parth Pandey', [[9, 5, 5, 77], [9, 5, 5, 77], [9, 5, 5, 74], [9, 5, 5, 'AB'], [7, 5, 5, 70]]],
    [13, 'Rishabh Pal', [[6, 5, 5, 75], [7, 5, 5, 74], [4, 5, 5, 65], [5, 5, 5, 66], [8, 5, 5, 65]]],
    [14, 'Suyam Tiwari', [[16, 5, 5, 80], [9, 5, 5, 79], [9, 5, 5, 80], [9, 5, 5, 80], [9, 5, 5, 70]]],
    [15, 'Shivansh Rai', [[7, 5, 5, 65], [7, 5, 5, 62], [10, 5, 5, 55], [4, 5, 5, 'AB'], [6, 5, 5, 60]]],
    [16, 'Shreyam Bind', [[4, 5, 5, 'AB'], [8, 5, 5, 'AB'], [8, 5, 5, 'AB'], [6, 5, 5, 'AB'], [7, 5, 5, 'AB']]],
    [17, 'Yansh Pasi', [[8, 5, 5, 77], [10, 5, 5, 80], [9, 5, 5, 80], [8, 5, 5, 80], [8, 5, 5, 55]]],
    [18, 'Ananya Tiwari', [[7, 5, 5, 'AB'], [7, 5, 5, 'AB'], [5, 5, 5, 59], [5, 5, 5, 46], [5, 5, 5, 55]]],
    [19, 'Vaishnavi Bind', [[10, 5, 5, 'AB'], [7, 5, 5, 'AB'], [8, 5, 5, 'AB'], [12, 5, 5, 'AB'], [7, 5, 5, 'AB']]],
    [20, 'Diksha Kumari', [[7, 5, 5, 75], [8, 5, 5, 80], [10, 5, 5, 78], [7, 5, 5, 80], [6, 5, 5, 70]]],
    [21, 'Ananya Maurya', [[7, 5, 5, 77], [9, 5, 5, 'AB'], [9, 5, 5, 55], [7, 5, 5, 43], [7, 5, 5, 70]]],
    [22, 'Pragya Sharma', [[8, 5, 5, 77], [8, 5, 5, 77], [8, 5, 5, 75], [8, 5, 5, 62], [5, 5, 5, 70]]],
    [23, 'Shivansh Singh', [[11, 5, 5, 75], [13, 5, 5, 77], [9, 5, 5, 66], [6, 5, 5, 61], [8, 5, 5, 70]]],
    [24, 'Siddharth Arya', [[6, 5, 5, 76], [9, 5, 5, 76], [8, 5, 5, 59], [7, 5, 5, 38], [9, 5, 5, 60]]],
    [25, 'Arnav Sharma', [[7, 5, 5, 72], [8, 5, 5, 72], [6, 5, 5, 75], [7, 5, 5, 'AB'], [7, 5, 5, 70]]],
    [26, 'Parishu Saroj', [[11, 5, 5, 67], [7, 5, 5, 76], [7, 5, 5, 64], [10, 5, 5, 61], [6, 5, 5, 55]]],
    [27, 'Samarth Jaiswal', [[7, 5, 5, ''], [8, 5, 5, 80], [8, 5, 5, 65], [8, 5, 5, 47], [8, 5, 5, 55]]],
    [28, 'Shivansh Rai', [[7, 5, 5, 65], [12, 5, 5, 77], [7, 5, 5, 65], [7, 5, 5, 'AB'], [7, 5, 5, 60]]],
    [29, 'Kritika Rai', [[5, 5, 5, 72], [12, 5, 5, 70], [6, 5, 5, 75], [6, 5, 5, 'AB'], [5, 5, 5, 70]]],
    [30, 'Kavya', [[6, 5, 5, 71], [13, 5, 5, 77], [7, 5, 5, 59], [6, 5, 5, 'AB'], [6, 5, 5, 'AB']]],
];
const SCH_LKG_HY_CHECK = [
    '5|EVS' => 'hf: number struck, red Ab written',
    '6|EVS' => 'hf: number struck, red Ab written',
    '7|EVS' => 'hf: number struck, red Ab written',
    '9|EVS' => 'hf: "46" and red Ab both written',
    '12|EVS' => 'hf: "79" and red Ab both written',
    '13|EVS' => 'hf: 66 or 68',
    '18|EVS' => 'hf: 46 written over red Ab',
    '24|Math' => 'hf: 59 or 51',
    '27|Hindi' => 'hf blank in register'
];
function sch_seed_lkg_hy_subject(string $reg, array $alloc): string {
    $k = fn($s) => preg_replace('/[^a-z]/', '', strtolower($s));
    $syn = ['math' => ['math', 'maths', 'mathematics', 'mathsandmental', 'numbers'], 'evs' => ['evs', 'environmentalstudies', 'environment', 'environmentalscience', 'science'],
            'drawing' => ['drawing', 'art', 'artcraft', 'artandcraft', 'drawingcolouring', 'drawingandcolouring'], 'hindi' => ['hindi'], 'english' => ['english']][$k($reg)] ?? [$k($reg)];
    foreach ($alloc as $s) if (in_array($k($s), $syn, true)) return $s;
    foreach ($alloc as $s) foreach ($syn as $x) if (str_starts_with($k($s), $x)) return $s;
    return $reg;
}
function sch_seed_lkg_hy(): void {
    $flag = 'lkg-halfyearly-2026-27';
    if (sch_rec_get('salSeed', $flag)) return;
    $kids = array_filter(sal_rows('student'), fn($s) => ($s['cls'] ?? '') === 'LKG');
    if (count($kids) < 5) return;                                   // LKG children not in the ERP yet — try on a later load
    $ses = '2026-27'; $exam = 'Term-1';
    $alloc = []; foreach ((array)sch_rec_get('alloc', 'main') as $al) if (($al['c'] ?? '') === 'LKG' && ($al['s'] ?? '') !== '' && !in_array($al['s'], $alloc, true)) $alloc[] = (string)$al['s'];
    $subj = array_map(fn($s) => sch_seed_lkg_hy_subject($s, $alloc), SCH_LKG_HY_SUBJ);
    // match register names → LKG children
    $nameCount = array_count_values(array_map(fn($r) => strtolower(trim($r[1])), SCH_LKG_HY));
    $words = fn($n) => (function ($w) { sort($w); return implode(' ', $w); })(sal_name_words($n));
    $claimed = []; $match = []; $skip = [];
    foreach (SCH_LKG_HY as [$n, $name]) {                              // pass 1: same words exactly
        if ($nameCount[strtolower(trim($name))] > 1) { $skip[$n] = "$n. $name (two children with this name in the register)"; continue; }
        $hit = array_keys(array_filter($kids, fn($s) => $words((string)($s['name'] ?? '')) === $words($name)));
        if (count($hit) === 1 && !isset($claimed[$hit[0]])) { $match[$n] = $hit[0]; $claimed[$hit[0]] = 1; }
        elseif (count($hit) > 1) $skip[$n] = "$n. $name (more than one child of this name in the ERP)";
    }
    foreach (SCH_LKG_HY as [$n, $name]) {                              // pass 2: the only close match among children left
        if (isset($match[$n]) || isset($skip[$n])) continue;
        $hit = array_keys(array_filter($kids, fn($s, $id) => !isset($claimed[$id]) && sal_name_same((string)($s['name'] ?? ''), $name), ARRAY_FILTER_USE_BOTH));
        if (!$hit) {                                                     // pass 3: first name spelt a little differently (Suyam / Swayam), rest the same
            $rw = sal_name_words($name);
            $hit = array_keys(array_filter($kids, function ($s, $id) use ($claimed, $rw) {
                if (isset($claimed[$id])) return false; $kw = sal_name_words((string)($s['name'] ?? ''));
                if (!$kw || !$rw || levenshtein($kw[0], $rw[0]) > 2 || min(strlen($kw[0]), strlen($rw[0])) < 4) return false;
                $a = array_slice($kw, 1); $b = array_slice($rw, 1); return !array_diff($a, $b) || !array_diff($b, $a);
            }, ARRAY_FILTER_USE_BOTH));
        }
        if (count($hit) === 1) { $match[$n] = $hit[0]; $claimed[$hit[0]] = 1; } else $skip[$n] = "$n. $name (" . (count($hit) ? 'more than one close name' : 'not found in ERP LKG') . ')';
    }
    $half = fn($v) => $v === 'AB' || $v === '' ? $v : round($v / 2, 2) + 0;
    $filled = 0; $kept = 0; $kidsDone = [];
    foreach (SCH_LKG_HY_SUBJ as $i => $reg) {
        $key = "$ses|$exam|LKG|{$subj[$i]}"; $rec = sch_rec_get('prcMarks', $key) ?? ['subject' => $subj[$i], 'rows' => []];
        $rows = (array)($rec['rows'] ?? []); $changed = false;
        foreach (SCH_LKG_HY as [$n, $name, $m]) {
            if (!isset($match[$n])) continue; $sid = $match[$n];
            $old = (array)($rows[$sid] ?? []);
            if (array_filter($old, fn($x) => (string)$x !== '')) { $kept++; continue; }
            [$pt, $cp, $sea, $hf] = $m[$i];
            $rows[$sid] = ['pt' => $half($pt), 'nb' => $cp, 'sea' => $sea, 'te' => $hf]; $filled++; $changed = true; $kidsDone[$sid] = 1;
        }
        if ($changed) sch_rec_put('prcMarks', $key, ['subject' => $subj[$i], 'rows' => $rows, 'by' => 'System (LKG register, owner 19 Nov 2026)', 'at' => sch_now_ms()], 'system');
    }
    $checks = []; foreach (SCH_LKG_HY_CHECK as $k => $t) { [$n, $s] = explode('|', $k); $nm = ''; foreach (SCH_LKG_HY as $r) if ($r[0] === (int)$n) $nm = $r[1]; $checks[] = "$n. $nm $s — $t"; }
    sch_rec_put('salSeed', $flag, ['at' => sch_now_ms(), 'matched' => $match, 'skipped' => array_values($skip), 'filled' => $filled, 'kept' => $kept, 'subjects' => $subj], 'system');
    $sys = ['uid' => 'system', 'role' => 'system', 'label' => 'System'];          // log lines are cut at 1000 characters — one line per part
    sch_log($sys, 'Progress Report', 'LKG Half Yearly (Term-1) marks from the register: ' . count($kidsDone) . ' children, ' . $filled . ' subject entries filled (' . implode(', ', $subj) . ')' . ($kept ? "; $kept already entered — kept" : ''));
    foreach (array_chunk(array_values($skip), 8) as $part) sch_log($sys, 'Progress Report', 'LKG Half Yearly — NOT entered, fill by hand: ' . implode('; ', $part));
    sch_log($sys, 'Progress Report', 'LKG Half Yearly — please check against the register: ' . implode('; ', $checks));
}

// ============================================================
// Mamta Ma'am's Hindi + Sanskrit syllabus 2026-27 from her register (owner, 23 Nov 2026: "Ye syllabus add karige mamta maam
// ka hindi or sanskrit" — 9 photos: Hindi 6th–10th with Vyakaran, Sanskrit 6th–8th; re-done 25 Nov 2026 "mamta maam ka
// syllabus add nahi kyu kiya" — the 23 Nov push never reached GitHub). Chapters go into `syl` with `book` and `ex` (exam ids)
// like the Teacher App's Planner → Syllabus. Register sections → exams: UT-1 → ut1+hy, UT-2 → ut2+hy, H.Y → hy,
// UT-3 → ut3+ann, UT-4 → ut4+ann, Annual → ann; 6th Vyakaran note says Annual = 14 to 27, so its UT-3 is ut3 only.
// Key = class|subject of Mamta's timetable subject (exact, else a combined one like "Hindi/Sanskrit"). A chapter already
// there (same name + book) keeps its done date and only gains the exam tags; nothing is removed. Runs once (salSeed flag).
const SCH_MAMTA_SYL_JSON = <<<'JSON'
{"10th|Hindi": [["क्षितिज", [["ut1", ["नेताजी का चश्मा (गद्य)", "सूरदास के पद (पद्य)"]], ["ut2", ["बालगोबिन भगत (गद्य)", "राम-लक्ष्मण-परशुराम संवाद (पद्य)"]], ["hy", ["लखनवी अंदाज़ (गद्य)", "आत्मकथ्य (पद्य)"]], ["ut3", ["उत्साह, अट नहीं रही है (पद्य)", "यह दंतुरित मुस्कान (पद्य)", "एक कहानी यह भी (गद्य)"]], ["ut4", ["नौबतखाने में इबादत (गद्य)", "संस्कृति (गद्य)", "संगतकार (पद्य)"]]]], ["कृतिका", [["hy", ["माता का अँचल"]], ["ann", ["साना-साना हाथ जोड़ि", "मैं क्यों लिखता हूँ?"]]]], ["व्याकरण", [["ut1", ["अलंकार", "रचना के आधार पर वाक्य भेद"]], ["ut2", ["वाच्य तथा वाच्य परिवर्तन", "पद-परिचय"]], ["hy", ["संवाद-लेखन", "ई-मेल लेखन", "स्ववृत्त-लेखन"]], ["ut3", ["विज्ञापन-लेखन", "संदेश लेखन"]], ["ut4", ["पत्र-लेखन", "निबंध: साइबर सुरक्षा: जागरूकता ही समाधान", "निबंध: स्वस्थ जीवन शैली", "निबंध: एक यादगार पारिवारिक अवकाश"]]]]], "9th|Hindi": [["हिंदी पाठ्यपुस्तक", [["ut1", ["दो बैलों की कथा (गद्य)", "रैदास के पद (पद्य)"]], ["ut2", ["क्या लिखूँ? (गद्य)", "राम-लक्ष्मण-परशुराम संवाद (पद्य)"]], ["hy", ["संवदीन / संवाधीन (गद्य)", "भारती, जय विजय करे! (पद्य)"]], ["ut3", ["ऐसी भी बातें होती हैं (गद्य)", "झाँसी की रानी (पद्य)"]], ["ut4", ["आखिरी चट्टान तक (गद्य)", "घर की याद (पद्य)"]], ["ann", ["रीढ़ की हड्डी (गद्य)", "मैं और मेरा देश (गद्य)"]]]], ["व्याकरण", [["ut1", ["उपसर्ग, प्रत्यय", "समास"]], ["ut2", ["अर्थ की दृष्टि से वाक्य भेद", "अलंकार"]], ["ann", ["अनुच्छेद-लेखन", "पत्र-लेखन", "लघु कथा", "सूचना-लेखन", "ई-मेल लेखन"]]]]], "8th|Hindi": [["हिंदी पाठ्यपुस्तक", [["ut1", ["किसको नमन करूँ मैं", "पूस की रात"]], ["ut2", ["बड़ा मीठा लगा", "मांडले जेल से"]], ["hy", ["रहीम के दोहे", "शास्त्री जी", "अकबरी लोटा"]], ["ut3", ["अँधेर नगरी चौपट राजा", "मुक्ति की आकांक्षा"]], ["ut4", ["किसान के बेटे", "दो कविताएँ"]], ["ann", ["हिमालय की बेटियाँ", "शहीदों की मजारों पर", "नेता जी सुभाषचंद्र बोस"]]]], ["व्याकरण", [["ut1", ["भाषा, बोली, लिपि, व्याकरण", "वर्ण-विचार", "शब्द-विचार"]], ["ut2", ["संधि", "समास", "उपसर्ग"]], ["hy", ["प्रत्यय", "शब्द-भंडार", "संज्ञा", "लिंग", "वचन", "निबंध: मेरे प्रिय नेता लालबहादुर शास्त्री", "निबंध: परिश्रम का महत्व", "निबंध: मेले का दृश्य"]], ["ut3", ["कारक", "सर्वनाम", "विशेषण", "क्रिया"]], ["ut4", ["काल", "वाच्य", "अव्यय"]], ["ann", ["विराम-चिह्न", "मुहावरे", "अलंकार", "पत्र-लेखन", "निबंध-लेखन"]]]]], "7th|Hindi": [["हिंदी पाठ्यपुस्तक", [["ut1", ["माँ! कह एक कहानी", "चतुर तोता"]], ["ut2", ["शिक्षाप्रद दोहे", "भाग्य विधाता कौन"]], ["hy", ["हार की खुशी", "सुदामा चरित"]], ["ut3", ["मनभावन सावन", "संगीत स्वामी हरिदास"]], ["ut4", ["ग्राम शोभा", "शिक्षा के लिए मेरा संघर्ष"]], ["ann", ["सूर्य की शक्ति और स्वास्थ्य", "प्रशंसा का चक्कर", "मीरा के पद"]]]], ["व्याकरण", [["ut1", ["भाषा, बोली, लिपि और व्याकरण", "वर्ण-विचार", "शब्द-विचार"]], ["ut2", ["संधि", "समास", "उपसर्ग-प्रत्यय"]], ["hy", ["शब्द-भंडार", "संज्ञा", "लिंग", "वचन", "निबंध: मेरी माता", "निबंध: सच्ची मित्रता", "निबंध: परिश्रम का महत्व"]], ["ut3", ["कारक", "सर्वनाम", "विशेषण"]], ["ut4", ["क्रिया", "काल", "अव्यय"]], ["ann", ["विराम-चिह्न", "मुहावरे", "पत्र-लेखन", "निबंध"]]]]], "6th|Hindi": [["हिंदी पाठ्यपुस्तक", [["ut1", ["मातृभूमि", "किक"]], ["ut2", ["बादल चले गए वे", "हार की जीत"]], ["hy", ["कबीरदास के दोहे", "पहली बूँद", "जलाओ दीये"]], ["ut3", ["कत्थक नृत्य", "मेरे तो गिरधर गोपाल"]], ["ut4", ["नमक का दरोगा", "हल्दी घाटी का युद्ध"]], ["ann", ["अविस्मरणीय यात्रा", "धरती से सितारों तक", "मैं और मेरा देश"]]]], ["व्याकरण", [["ut1", ["भाषा, बोली, लिपि और व्याकरण", "वर्ण-विचार", "शब्द-विचार"]], ["ut2", ["संधि", "समास", "उपसर्ग-प्रत्यय"]], ["hy", ["शब्द-भंडार", "संज्ञा", "लिंग", "वचन", "निबंध: मेरी मातृभूमि", "निबंध: वर्षा ऋतु", "निबंध: परोपकार"]], ["ut3", ["कारक", "सर्वनाम", "विशेषण"]], ["ut4", ["क्रिया", "काल", "अव्यय"]], ["ann", ["विराम-चिह्न", "मुहावरे एवं लोकोक्तियाँ", "अपठित गद्यांश", "अपठित पद्यांश", "पत्र-लेखन", "निबंध-लेखन"]]]]], "8th|Sanskrit": [["संस्कृत", [["ut1", ["वन्दना", "स्वर्ग यात्रा", "चतुरः वानरः"]], ["ut2", ["मतिः एव बलात् गरीयसी", "ईश्वरभक्तः अमात्यः"]], ["hy", ["शठे शाठ्यं समाचरेत्", "सप्त भगिन्यः", "रक्तदानम्"]], ["ut3", ["उपदेशो हि मूर्खाणाम्", "नीतिश्लोकाः"]], ["ut4", ["व्यायामः", "सत्यप्रिया धेनुः"]], ["ann", ["कल्पना चावला", "विद्यालयस्य क्रीडा-दिवसः", "सुभाषितानि", "परिशिष्टम्"]]]]], "7th|Sanskrit": [["संस्कृत", [["ut1", ["वन्दना", "अभ्यासस्य महत्त्वम्", "सूर्यः"]], ["ut2", ["आयुर्वेदः", "अस्माकं देशः"]], ["hy", ["बिलस्य वाणी न कदापि मे श्रुता", "दुर्जनः परिहर्तव्यः", "होलिकोत्सवः"]], ["ut3", ["साइना नेहवालः", "महाराणा प्रतापः"]], ["ut4", ["महापुरुषौ", "श्रीकृष्णः"]], ["ann", ["गीतामृतम्", "सर्वोत्तमाः वृक्षाः", "गौतम बुद्धः", "परिशिष्टम्"]]]]], "6th|Sanskrit": [["संस्कृत", [["ut1", ["वन्दना", "संस्कृत व्याकरणम्", "प्रभातवेला"]], ["ut2", ["भारतवर्षम्", "मम दिनचर्या"]], ["hy", ["एकलव्यस्य गुरुदक्षिणा", "मातुः आदेशः"]], ["ut3", ["हिमालयः", "वीर सुभाषः"]], ["ut4", ["सुभाषितानि", "प्रदूषणम्"]], ["ann", ["ऋतुराज-वसन्तः", "नीतिश्लोकाः", "नृपस्य गजः", "परिशिष्टम्"]]]]]}
JSON;
function sch_seed_mamta_syl(): void {
    $flag = 'mamta-syllabus-2026-27';
    if (sch_rec_get('salSeed', $flag)) return;
    $alloc = (array)sch_rec_get('alloc', 'main');
    if (!$alloc) return;
    $tid = null;
    foreach (sal_rows('teacher') as $k => $t) if (sal_name_same((string)($t['name'] ?? ''), 'Mamta')) { $tid = (string)$k; break; }
    $tid ??= 'MA';
    $map = ['ut1' => ['ut1', 'hy'], 'ut2' => ['ut2', 'hy'], 'hy' => ['hy'], 'ut3' => ['ut3', 'ann'], 'ut4' => ['ut4', 'ann'], 'ann' => ['ann']];
    $done = [];
    foreach (json_decode(SCH_MAMTA_SYL_JSON, true) as $key => $books) {
        [$cls, $sub] = explode('|', $key);
        $subs = []; $any = [];
        foreach ($alloc as $a) if (($a['c'] ?? '') === $cls) { $any[] = (string)($a['s'] ?? ''); if (($a['t'] ?? '') === $tid) $subs[] = (string)($a['s'] ?? ''); }
        $pick = null;
        foreach ([$subs, $any] as $list) {
            if ($pick === null) foreach ($list as $s) if (strcasecmp($s, $sub) === 0) { $pick = $s; break; }
            if ($pick === null) foreach ($list as $s) if (in_array(strtolower($sub), array_map('trim', explode('/', strtolower($s))), true)) { $pick = $s; break; }
        }
        $pick ??= $sub;
        $r = "$cls|$pick";
        $y = sch_rec_get('syl', $r); if (!is_array($y)) $y = ['chapters' => [], 'targetCount' => '', 'targetDate' => ''];
        $y['chapters'] = array_values((array)($y['chapters'] ?? []));
        $add = 0; $upd = 0;
        foreach ($books as [$book, $parts]) foreach ($parts as [$sec, $names]) foreach ($names as $n) {
            $ex = ($key === '6th|Hindi' && $book === 'व्याकरण' && $sec === 'ut3') ? ['ut3'] : $map[$sec];
            $hit = false;
            foreach ($y['chapters'] as &$ch) if (mb_strtolower(trim((string)($ch['n'] ?? ''))) === mb_strtolower($n) && (string)($ch['book'] ?? '') === $book) {
                $ch['ex'] = array_values(array_unique(array_merge((array)($ch['ex'] ?? []), $ex))); $hit = true; $upd++; break;
            }
            unset($ch);
            if (!$hit) { $y['chapters'][] = ['n' => $n, 'done' => null, 'topics' => [], 'book' => $book, 'ex' => $ex]; $add++; }
        }
        sch_rec_put('syl', $r, $y, 'system');
        $done[] = "$cls $pick: $add added" . ($upd ? ", $upd updated" : '');
    }
    sch_rec_put('salSeed', $flag, ['at' => sch_now_ms(), 'tid' => $tid, 'done' => $done], 'system');
    sch_log(['uid' => 'system', 'role' => 'system', 'label' => 'System'], 'Syllabus', "Mamta Ma'am's Hindi/Sanskrit syllabus from her register (owner 23 Nov 2026): " . implode('; ', $done));
}

// ============================================================
// Astha Ma'am's Class 7th Maths and G.K. syllabus 2026-27 from her register (owner, 4 Dec 2026: "ye syllabus astha maam ka
// add kardo and exam allocate kar do" — 2 photos: Maths UT-1 … Annual, G.K. 1–57 by UT-1 … Annual). Same rule as Mamta
// Ma'am's: chapters go into `syl` with `book`, `bookChapter` (register number) and `ex` (exam ids); UT-1 → ut1+hy,
// UT-2 → ut2+hy, H.Y → hy, UT-3 → ut3+ann, UT-4 → ut4+ann, Annual → ann. Subject = Astha's 7th timetable subject that
// matches (Maths / Mathematics; G.K. / GK / General Knowledge), else any 7th one, else the plain name. A chapter already
// there (same name + book) keeps its done date and only gains the exam tags; nothing is removed. Runs once (salSeed flag).
// Two register lines are cut at the page edge — "35. Being a responsible…" and "39. An unforgettable…" — kept as written
// for the teacher to complete in the app; "31. Wonderful Nature" repeats UT-2's 13 and is stored as "(Part 2)".
const SCH_ASTHA_SYL_JSON = <<<'JSON'
{"7th|Maths": [["Mathematics (Astha Ma'am's register)", [["ut1", ["Integers", "Fractions", "Decimals"]], ["ut2", ["Rational Numbers", "Exponents and Powers", "Algebraic Expressions"]], ["hy", ["Linear Equations in One Variable", "Ratio and Proportion", "Unitary Method", "Percentage", "Profit and Loss", "Simple Interest"]], ["ut3", ["Lines and Angles", "Properties of Parallel Lines", "Properties of Triangles"]], ["ut4", ["Congruence", "Constructions", "Reflection and Rotational Symmetry"]], ["ann", ["Three-Dimensional Shapes", "Mensuration", "Collection and Organisation of Data (Mean, Median and Mode)", "Bar Graphs", "Probability"]]]]], "7th|GK": [["G.K. (Astha Ma'am's register)", [["ut1", ["Beauty of Flowers", "Our Universe", "Famous Hindi Writers", "Traditional Games", "Structure of the Earth", "Names of Parliaments", "Food Fiesta", "Plants Quiz", "Medicines and Health"]], ["ut2", ["Famous Sculptures", "Never Give Up", "About the Earth", "Wonderful Nature", "Facts about Animals", "Quiz on Diseases", "Newspapers", "Car Race", "The Earth and Atmosphere"]], ["hy", ["Sobriquets", "Folk Dances", "Sight of Animals", "Discoveries and Inventions", "Literature Quiz", "Martial Arts", "Ecosystem", "World Quiz", "Quiz Time", "Versatile Coconut Plant"]], ["ut3", ["Computer Test", "Water Sports", "Wonderful Nature (Part 2)", "National Anthems", "New States and Union Territories", "The Saguaro Cactus", "Being a Responsible", "Riya – A Clever Girl", "Mother Teresa", "Me and My Work"]], ["ut4", ["An Unforgettable", "Logical Venn Diagrams", "Mind Games", "Test on Positions", "Operations on Numbers", "Coding-Decoding", "Puzzles", "Riddle Test", "Series Completion", "Cubes and Dice"]], ["ann", ["Patterns", "Dot Situations Test", "Analogy and Classification", "Geometrical Figures", "Embedded Figures", "Mirror and Water Images", "Blood Relations", "Arithmetic Operations", "Paper Folding and Cutting"]]]]]}
JSON;
function sch_seed_astha_syl(): void {
    $flag = 'astha-7th-syllabus-2026-27';
    if (sch_rec_get('salSeed', $flag)) return;
    $alloc = (array)sch_rec_get('alloc', 'main');
    if (!$alloc) return;
    $tid = null;
    foreach (sal_rows('teacher') as $k => $t) if (sal_name_same((string)($t['name'] ?? ''), 'Astha')) { $tid = (string)$k; break; }
    $map = ['ut1' => ['ut1', 'hy'], 'ut2' => ['ut2', 'hy'], 'hy' => ['hy'], 'ut3' => ['ut3', 'ann'], 'ut4' => ['ut4', 'ann'], 'ann' => ['ann']];
    $kinds = ['Maths' => ['maths', 'math', 'mathematics'], 'GK' => ['gk', 'generalknowledge', 'gkgeneralknowledge']];
    $norm = fn($s) => preg_replace('/[^a-z]/', '', strtolower((string)$s));
    $done = [];
    foreach (json_decode(SCH_ASTHA_SYL_JSON, true) as $key => $books) {
        [$cls, $sub] = explode('|', $key);
        $mine = []; $any = [];
        foreach ($alloc as $a) if (($a['c'] ?? '') === $cls) { $s = (string)($a['s'] ?? ''); if (in_array($norm($s), $kinds[$sub], true)) { $any[] = $s; if ($tid !== null && ($a['t'] ?? '') === $tid) $mine[] = $s; } }
        $pick = $mine[0] ?? $any[0] ?? ($sub === 'GK' ? 'G.K.' : 'Maths');
        $r = "$cls|$pick";
        $y = sch_rec_get('syl', $r); if (!is_array($y)) $y = ['chapters' => [], 'targetCount' => '', 'targetDate' => ''];
        $y['chapters'] = array_values((array)($y['chapters'] ?? []));
        $add = 0; $upd = 0; $no = 0;
        foreach ($books as [$book, $parts]) foreach ($parts as [$sec, $names]) foreach ($names as $n) {
            $no++; $ex = $map[$sec]; $hit = false;
            foreach ($y['chapters'] as &$ch) if (mb_strtolower(trim((string)($ch['n'] ?? ''))) === mb_strtolower($n) && (string)($ch['book'] ?? '') === $book) {
                $ch['ex'] = array_values(array_unique(array_merge((array)($ch['ex'] ?? []), $ex))); $hit = true; $upd++; break;
            }
            unset($ch);
            if (!$hit) { $y['chapters'][] = ['n' => $n, 'done' => null, 'topics' => [], 'book' => $book, 'bookChapter' => $no, 'ex' => $ex]; $add++; }
        }
        sch_rec_put('syl', $r, $y, 'system');
        $done[] = "$cls $pick: $add added" . ($upd ? ", $upd updated" : '');
    }
    sch_rec_put('salSeed', $flag, ['at' => sch_now_ms(), 'tid' => $tid, 'done' => $done], 'system');
    sch_log(['uid' => 'system', 'role' => 'system', 'label' => 'System'], 'Syllabus', "Astha Ma'am's 7th Maths and G.K. syllabus from her register (owner 4 Dec 2026): " . implode('; ', $done));
}

// ============================================================
// Class 6th and 8th Maths, R.S. Aggarwal (owner, 4 Dec 2026: "ye rs aggarwal se tha math, vaise 6th and 8th ka inke pattern
// se kardo"). Astha Ma'am's 7th register follows the R.S. Aggarwal book (older, non-NCF edition) chapter by chapter:
// UT-1 = ch 1–3, UT-2 = 4–6, Half Yearly = next 6, UT-3 = next 3, UT-4 = next 3, Annual = the rest. The same pattern on the
// same edition: 6th (24 chapters) — HY 7–12, Annual 19–24; 8th (25 chapters) — HY 7–13, Annual 20–25. Chapter lists as
// published for that edition (6th: Number System … Bar Graph; 8th: Rational Numbers … Graphs). Exam tags as for 7th
// (UT-1 → ut1+hy … Annual → ann). Subject = the class's Maths timetable label (Astha's first); same keep-and-tag rule; once.
// 6th was taken out the same morning — the school's 6th book is the NEW edition (13 chapters); see sch_seed_rsa6_new().
const SCH_RSA_MATHS_JSON = <<<'JSON'
{"8th|Maths": [["R.S. Aggarwal Mathematics", [["ut1", ["Rational Numbers", "Exponents", "Squares and Square Roots"]], ["ut2", ["Cubes and Cube Roots", "Playing with Numbers", "Operations on Algebraic Expressions"]], ["hy", ["Factorisation", "Linear Equations", "Percentage", "Profit and Loss", "Compound Interest", "Direct and Inverse Proportions", "Time and Work"]], ["ut3", ["Polygons", "Quadrilaterals", "Parallelograms"]], ["ut4", ["Construction of Quadrilaterals", "Area of a Trapezium and a Polygon", "Three-Dimensional Figures"]], ["ann", ["Volume and Surface Area of Solids", "Data Handling", "Constructing and Interpreting Bar Graphs", "Pie Charts", "Probability", "Graphs"]]]]]}
JSON;
function sch_seed_rsa_maths(): void {
    $flag = 'rsa-6th-8th-maths-2026-27';
    if (sch_rec_get('salSeed', $flag)) return;
    $alloc = (array)sch_rec_get('alloc', 'main');
    if (!$alloc) return;
    $tid = null;
    foreach (sal_rows('teacher') as $k => $t) if (sal_name_same((string)($t['name'] ?? ''), 'Astha')) { $tid = (string)$k; break; }
    $map = ['ut1' => ['ut1', 'hy'], 'ut2' => ['ut2', 'hy'], 'hy' => ['hy'], 'ut3' => ['ut3', 'ann'], 'ut4' => ['ut4', 'ann'], 'ann' => ['ann']];
    $norm = fn($s) => preg_replace('/[^a-z]/', '', strtolower((string)$s));
    $done = [];
    foreach (json_decode(SCH_RSA_MATHS_JSON, true) as $key => $books) {
        [$cls] = explode('|', $key);
        $mine = []; $any = [];
        foreach ($alloc as $a) if (($a['c'] ?? '') === $cls) { $s = (string)($a['s'] ?? ''); if (in_array($norm($s), ['maths', 'math', 'mathematics'], true)) { $any[] = $s; if ($tid !== null && ($a['t'] ?? '') === $tid) $mine[] = $s; } }
        $pick = $mine[0] ?? $any[0] ?? 'Maths';
        $r = "$cls|$pick";
        $y = sch_rec_get('syl', $r); if (!is_array($y)) $y = ['chapters' => [], 'targetCount' => '', 'targetDate' => ''];
        $y['chapters'] = array_values((array)($y['chapters'] ?? []));
        $add = 0; $upd = 0; $no = 0;
        foreach ($books as [$book, $parts]) foreach ($parts as [$sec, $names]) foreach ($names as $n) {
            $no++; $ex = $map[$sec]; $hit = false;
            foreach ($y['chapters'] as &$ch) if (mb_strtolower(trim((string)($ch['n'] ?? ''))) === mb_strtolower($n) && (string)($ch['book'] ?? '') === $book) {
                $ch['ex'] = array_values(array_unique(array_merge((array)($ch['ex'] ?? []), $ex))); $hit = true; $upd++; break;
            }
            unset($ch);
            if (!$hit) { $y['chapters'][] = ['n' => $n, 'done' => null, 'topics' => [], 'book' => $book, 'bookChapter' => $no, 'ex' => $ex]; $add++; }
        }
        sch_rec_put('syl', $r, $y, 'system');
        $done[] = "$cls $pick: $add added" . ($upd ? ", $upd updated" : '');
    }
    sch_rec_put('salSeed', $flag, ['at' => sch_now_ms(), 'done' => $done], 'system');
    sch_log(['uid' => 'system', 'role' => 'system', 'label' => 'System'], 'Syllabus', '6th/8th Maths R.S. Aggarwal, exam-wise like the 7th register (owner 4 Dec 2026): ' . implode('; ', $done));
}

// ============================================================
// Class 6th Maths — the NEW R.S. Aggarwal edition, 13 chapters (owner, 4 Dec 2026: "nahi yaar class 6th me 12 ya 13 chapters
// hai bas"). These 13 are already in `syl` from the 2026-27 textbook import (book "R.S. Aggarwal Mathematics"). Exam-wise in
// the 7th register's proportions (3/3/6/3/3/5 of 23 → 2/2/3/2/2/2 of 13): UT-1 1–2, UT-2 3–4, Half Yearly 5–7, UT-3 8–9,
// UT-4 10–11, Annual 12–13; tags UT-1 → ut1+hy … Annual → ann (set, not merged, on these 13). Missing ones are added.
// Clean-up of the old-edition 6th chapters the earlier seed of that morning may have added (same book name, never started:
// no done date, no topics); anything a teacher touched stays. Runs once.
const SCH_RSA6_PLAN = '[["ut1", ["Number System", "Mathematical Patterns"]], ["ut2", ["Whole Numbers", "Prime Time"]], ["hy", ["Number Play", "Integers", "Fractions"]], ["ut3", ["Decimals", "Lines and Angles"]], ["ut4", ["Constructions", "Symmetry"]], ["ann", ["Perimeter and Area", "Data Handling"]]]';
const SCH_RSA6_OLD = '["Factors and Multiples", "Simplification", "Algebraic Expressions", "Linear Equations in One Variable", "Ratio, Proportion and Unitary Method", "Line Segment, Ray and Line", "Parallel Lines", "Angles and Their Measurement", "Polygons", "Triangles", "Quadrilaterals", "Circles", "Three-Dimensional Shapes", "Two-Dimensional Reflection Symmetry", "Concept of Perimeter and Area", "Pictograph", "Bar Graph"]';
function sch_seed_rsa6_new(): void {
    $flag = 'rsa-6th-new-edition-2026-27';
    if (sch_rec_get('salSeed', $flag)) return;
    $alloc = (array)sch_rec_get('alloc', 'main');
    if (!$alloc) return;
    $tid = null;
    foreach (sal_rows('teacher') as $k => $t) if (sal_name_same((string)($t['name'] ?? ''), 'Astha')) { $tid = (string)$k; break; }
    $norm = fn($x) => preg_replace('/[^a-z]/', '', strtolower((string)$x));
    $mine = []; $any = [];
    foreach ($alloc as $a) if (($a['c'] ?? '') === '6th') { $x = (string)($a['s'] ?? ''); if (in_array($norm($x), ['maths', 'math', 'mathematics'], true)) { $any[] = $x; if ($tid !== null && ($a['t'] ?? '') === $tid) $mine[] = $x; } }
    $r = '6th|' . ($mine[0] ?? $any[0] ?? 'Maths');
    $book = 'R.S. Aggarwal Mathematics';
    $map = ['ut1' => ['ut1', 'hy'], 'ut2' => ['ut2', 'hy'], 'hy' => ['hy'], 'ut3' => ['ut3', 'ann'], 'ut4' => ['ut4', 'ann'], 'ann' => ['ann']];
    $y = sch_rec_get('syl', $r); if (!is_array($y)) $y = ['chapters' => [], 'targetCount' => '', 'targetDate' => ''];
    $low = fn($x) => mb_strtolower(trim((string)$x));
    $old = array_map($low, json_decode(SCH_RSA6_OLD, true));
    $before = count((array)($y['chapters'] ?? []));
    $y['chapters'] = array_values(array_filter((array)($y['chapters'] ?? []), fn($ch) => !((string)($ch['book'] ?? '') === $book && in_array($low($ch['n'] ?? ''), $old, true) && empty($ch['done']) && empty($ch['topics']))));
    $removed = $before - count($y['chapters']); $tag = 0; $add = 0; $no = 0;
    foreach (json_decode(SCH_RSA6_PLAN, true) as [$sec, $names]) foreach ($names as $n) {
        $no++; $hit = false;
        foreach ($y['chapters'] as &$ch) if ($low($ch['n'] ?? '') === $low($n) && (string)($ch['book'] ?? '') === $book) { $ch['ex'] = $map[$sec]; $hit = true; $tag++; break; }
        unset($ch);
        if (!$hit) { $y['chapters'][] = ['n' => $n, 'done' => null, 'topics' => [], 'book' => $book, 'bookChapter' => $no, 'ex' => $map[$sec]]; $add++; }
    }
    sch_rec_put('syl', $r, $y, 'system');
    sch_rec_put('salSeed', $flag, ['at' => sch_now_ms(), 'record' => $r, 'tagged' => $tag, 'added' => $add, 'removed' => $removed], 'system');
    sch_log(['uid' => 'system', 'role' => 'system', 'label' => 'System'], 'Syllabus', "6th Maths new R.S. Aggarwal edition, exam-wise (owner 4 Dec 2026): $r — $tag tagged, $add added, $removed old-edition chapters removed");
}

// Middle-school textbook records for session 2026-27. Chapter headings are index data; topics are teaching summaries.
const SCH_MIDDLE_SYLLABUS_JSON = <<<'JSON'
{
  "6th|maths": [
    {"n":"Number System","book":"R.S. Aggarwal Mathematics","bookChapter":1,"topics":["Place value and numeration","Comparing and rounding numbers"],"sourceUrl":"https://www.stjohnsranchi.org/images/Syllabus/6/Syllabus%20Class%20VI%20%282025-26%29.pdf"},
    {"n":"Mathematical Patterns","book":"R.S. Aggarwal Mathematics","bookChapter":2,"topics":["Patterns in sequences","Figurate numbers"],"sourceUrl":"https://www.stjohnsranchi.org/images/Syllabus/6/Syllabus%20Class%20VI%20%282025-26%29.pdf"},
    {"n":"Whole Numbers","book":"R.S. Aggarwal Mathematics","bookChapter":3,"topics":["Number line","Properties of whole-number operations"],"sourceUrl":"https://www.stjohnsranchi.org/images/Syllabus/6/Syllabus%20Class%20VI%20%282025-26%29.pdf"},
    {"n":"Prime Time","book":"R.S. Aggarwal Mathematics","bookChapter":4,"topics":["Factors and multiples","Prime factorisation","HCF and LCM"],"sourceUrl":"https://www.stjohnsranchi.org/images/Syllabus/6/Syllabus%20Class%20VI%20%282025-26%29.pdf"},
    {"n":"Number Play","book":"R.S. Aggarwal Mathematics","bookChapter":5,"topics":["Digit patterns","Number puzzles"],"sourceUrl":"https://www.stjohnsranchi.org/images/Syllabus/6/Syllabus%20Class%20VI%20%282025-26%29.pdf"},
    {"n":"Integers","book":"R.S. Aggarwal Mathematics","bookChapter":6,"topics":["Positive and negative numbers","Addition and subtraction on a number line"],"sourceUrl":"https://www.stjohnsranchi.org/images/Syllabus/6/Syllabus%20Class%20VI%20%282025-26%29.pdf"},
    {"n":"Fractions","book":"R.S. Aggarwal Mathematics","bookChapter":7,"topics":["Equivalent fractions","Comparison and operations"],"sourceUrl":"https://www.stjohnsranchi.org/images/Syllabus/6/Syllabus%20Class%20VI%20%282025-26%29.pdf"},
    {"n":"Decimals","book":"R.S. Aggarwal Mathematics","bookChapter":8,"topics":["Decimal place value","Comparing and calculating with decimals"],"sourceUrl":"https://www.stjohnsranchi.org/images/Syllabus/6/Syllabus%20Class%20VI%20%282025-26%29.pdf"},
    {"n":"Lines and Angles","book":"R.S. Aggarwal Mathematics","bookChapter":9,"topics":["Lines, rays and segments","Classifying and measuring angles"],"sourceUrl":"https://www.stjohnsranchi.org/images/Syllabus/6/Syllabus%20Class%20VI%20%282025-26%29.pdf"},
    {"n":"Constructions","book":"R.S. Aggarwal Mathematics","bookChapter":10,"topics":["Compass and ruler constructions","Geometric figures"],"sourceUrl":"https://www.stjohnsranchi.org/images/Syllabus/6/Syllabus%20Class%20VI%20%282025-26%29.pdf"},
    {"n":"Symmetry","book":"R.S. Aggarwal Mathematics","bookChapter":11,"topics":["Lines of symmetry","Symmetric shapes"],"sourceUrl":"https://www.stjohnsranchi.org/images/Syllabus/6/Syllabus%20Class%20VI%20%282025-26%29.pdf"},
    {"n":"Perimeter and Area","book":"R.S. Aggarwal Mathematics","bookChapter":12,"topics":["Boundary length","Area of rectangles and compound figures"],"sourceUrl":"https://www.stjohnsranchi.org/images/Syllabus/6/Syllabus%20Class%20VI%20%282025-26%29.pdf"},
    {"n":"Data Handling","book":"R.S. Aggarwal Mathematics","bookChapter":13,"topics":["Organising data","Reading and drawing graphs"],"sourceUrl":"https://www.stjohnsranchi.org/images/Syllabus/6/Syllabus%20Class%20VI%20%282025-26%29.pdf"}
  ],
  "7th|maths": [
    {"n":"Large Numbers Around Us","book":"R.S. Aggarwal Mathematics — Book 1","bookChapter":1,"topics":["Place value","Comparing and estimating large numbers"],"sourceUrl":"https://www.apsvijaynagar.com/pdf/CLASS-VII-ANNUAL-SYLLABUS-2026-27.pdf","aliases":["Large Number Around Us"]},
    {"n":"Arithmetic Expressions","book":"R.S. Aggarwal Mathematics — Book 1","bookChapter":2,"topics":["Operations with brackets","Order of operations"],"sourceUrl":"https://www.apsvijaynagar.com/pdf/CLASS-VII-ANNUAL-SYLLABUS-2026-27.pdf"},
    {"n":"Decimal Numbers — A Peek Beyond the Point","book":"R.S. Aggarwal Mathematics — Book 1","bookChapter":3,"topics":["Decimal place value","Comparing and representing decimals"],"sourceUrl":"https://www.apsvijaynagar.com/pdf/CLASS-VII-ANNUAL-SYLLABUS-2026-27.pdf","aliases":["Decimals","A Peek Beyond the Point","Decimals Numbers — A Peek Beyond the Point"]},
    {"n":"Expressions Using Letter Numbers","book":"R.S. Aggarwal Mathematics — Book 1","bookChapter":4,"topics":["Variables and terms","Writing and simplifying expressions"],"sourceUrl":"https://www.apsvijaynagar.com/pdf/CLASS-VII-ANNUAL-SYLLABUS-2026-27.pdf"},
    {"n":"Parallel and Intersecting Lines","book":"R.S. Aggarwal Mathematics — Book 1","bookChapter":5,"topics":["Angle pairs","Parallel lines and transversals"],"sourceUrl":"https://www.apsvijaynagar.com/pdf/CLASS-VII-ANNUAL-SYLLABUS-2026-27.pdf"},
    {"n":"Number Play","book":"R.S. Aggarwal Mathematics — Book 1","bookChapter":6,"topics":["Number patterns","Digit puzzles"],"sourceUrl":"https://www.apsvijaynagar.com/pdf/CLASS-VII-ANNUAL-SYLLABUS-2026-27.pdf"},
    {"n":"Triangles and Their Constructions","book":"R.S. Aggarwal Mathematics — Book 1","bookChapter":7,"topics":["Triangle properties","Constructing triangles from given measurements"],"sourceUrl":"https://www.apsvijaynagar.com/pdf/CLASS-VII-ANNUAL-SYLLABUS-2026-27.pdf","aliases":["Triangles and Their Construction","A Tale of Three Intersecting Lines"]},
    {"n":"Working with Fractions","book":"R.S. Aggarwal Mathematics — Book 1","bookChapter":8,"topics":["Fraction operations","Fraction word problems"],"sourceUrl":"https://www.apsvijaynagar.com/pdf/CLASS-VII-ANNUAL-SYLLABUS-2026-27.pdf"},
    {"n":"Congruence (Geometric Twins)","book":"R.S. Aggarwal Mathematics — Book 2","bookChapter":1,"topics":["Matching sides and angles","Triangle congruence"],"sourceUrl":"https://www.apsvijaynagar.com/pdf/CLASS-VII-ANNUAL-SYLLABUS-2026-27.pdf","aliases":["Congruence","Geometric Twins"]},
    {"n":"Operations on Integers","book":"R.S. Aggarwal Mathematics — Book 2","bookChapter":2,"topics":["Adding, subtracting, multiplying and dividing integers","Sign rules"],"sourceUrl":"https://www.apsvijaynagar.com/pdf/CLASS-VII-ANNUAL-SYLLABUS-2026-27.pdf","aliases":["Operations on Integer","Operations with Integers"]},
    {"n":"HCF and LCM","book":"R.S. Aggarwal Mathematics — Book 2","bookChapter":3,"topics":["Factorisation","Common factors and common multiples"],"sourceUrl":"https://www.apsvijaynagar.com/pdf/CLASS-VII-ANNUAL-SYLLABUS-2026-27.pdf","aliases":["Finding Common Ground"]},
    {"n":"Multiplication and Division of Decimals","book":"R.S. Aggarwal Mathematics — Book 2","bookChapter":4,"topics":["Decimal products and quotients","Place-value reasoning"],"sourceUrl":"https://www.apsvijaynagar.com/pdf/CLASS-VII-ANNUAL-SYLLABUS-2026-27.pdf","aliases":["Another Peek Beyond the Point"]},
    {"n":"Connecting the Dots","book":"R.S. Aggarwal Mathematics — Book 2","bookChapter":5,"topics":["Locating points","Reading and making graphs"],"sourceUrl":"https://www.apsvijaynagar.com/pdf/CLASS-VII-ANNUAL-SYLLABUS-2026-27.pdf"},
    {"n":"Constructions and Tilings","book":"R.S. Aggarwal Mathematics — Book 2","bookChapter":6,"topics":["Geometric construction","Tessellations"],"sourceUrl":"https://www.apsvijaynagar.com/pdf/CLASS-VII-ANNUAL-SYLLABUS-2026-27.pdf"},
    {"n":"Finding the Unknown","book":"R.S. Aggarwal Mathematics — Book 2","bookChapter":7,"topics":["Identifying the unknown","Solving simple equations"],"sourceUrl":"https://www.apsvijaynagar.com/pdf/CLASS-VII-ANNUAL-SYLLABUS-2026-27.pdf"}
  ],
  "8th|maths": [
    {"n":"Squares and Square Roots","book":"R.S. Aggarwal Mathematics — Book 1","bookChapter":1,"topics":["Square numbers","Methods for finding square roots"],"sourceUrl":"https://www.thestudypath.com/class-8/rs-aggarwal-solutions/"},
    {"n":"Cubes and Cube Roots","book":"R.S. Aggarwal Mathematics — Book 1","bookChapter":2,"topics":["Cube numbers","Prime factorisation for cube roots"],"sourceUrl":"https://www.thestudypath.com/class-8/rs-aggarwal-solutions/"},
    {"n":"Exponents","book":"R.S. Aggarwal Mathematics — Book 1","bookChapter":3,"topics":["Laws of powers","Standard form"],"sourceUrl":"https://www.thestudypath.com/class-8/rs-aggarwal-solutions/","aliases":["Power Play"]},
    {"n":"The Story of Numbers","book":"R.S. Aggarwal Mathematics — Book 1","bookChapter":4,"topics":["Numerals and place value","Comparing numeral systems"],"sourceUrl":"https://www.thestudypath.com/class-8/rs-aggarwal-solutions/","aliases":["A Story of Numbers"]},
    {"n":"Quadrilaterals","book":"R.S. Aggarwal Mathematics — Book 1","bookChapter":5,"topics":["Angle sums","Properties of common quadrilaterals"],"sourceUrl":"https://www.thestudypath.com/class-8/rs-aggarwal-solutions/"},
    {"n":"Number Play","book":"R.S. Aggarwal Mathematics — Book 1","bookChapter":6,"topics":["Divisibility tests","Number patterns"],"sourceUrl":"https://www.thestudypath.com/class-8/rs-aggarwal-solutions/"},
    {"n":"Operations on Algebraic Expressions","book":"R.S. Aggarwal Mathematics — Book 1","bookChapter":7,"topics":["Combining terms","Multiplying expressions","Algebraic identities"],"sourceUrl":"https://www.thestudypath.com/class-8/rs-aggarwal-solutions/","aliases":["Operations on Algebraic Expression","We Distribute, Yet Things Multiply"]},
    {"n":"Proportional Reasoning (Ratio and Proportion)","book":"R.S. Aggarwal Mathematics — Book 1","bookChapter":8,"topics":["Equivalent ratios","Solving proportions"],"sourceUrl":"https://www.thestudypath.com/class-8/rs-aggarwal-solutions/","aliases":["Proportional Reasoning 1"]},
    {"n":"Fractions in Disguise","book":"R.S. Aggarwal Mathematics — Book 2","bookChapter":1,"topics":["Fractions, decimals and percentages","Comparing representations"],"sourceUrl":"https://www.thestudypath.com/class-8/rs-aggarwal-solutions/"},
    {"n":"The Baudhayana–Pythagoras Theorem","book":"R.S. Aggarwal Mathematics — Book 2","bookChapter":2,"topics":["Right triangles","Finding a missing side"],"sourceUrl":"https://www.thestudypath.com/class-8/rs-aggarwal-solutions/"},
    {"n":"Proportional Reasoning — 2","book":"R.S. Aggarwal Mathematics — Book 2","bookChapter":3,"topics":["Direct and inverse variation","Applying proportions"],"sourceUrl":"https://www.thestudypath.com/class-8/rs-aggarwal-solutions/"},
    {"n":"Exploring Some Geometric Themes","book":"R.S. Aggarwal Mathematics — Book 2","bookChapter":4,"topics":["Angle and line relationships","Geometric reasoning"],"sourceUrl":"https://www.thestudypath.com/class-8/rs-aggarwal-solutions/"},
    {"n":"Tales by Dots and Lines","book":"R.S. Aggarwal Mathematics — Book 2","bookChapter":5,"topics":["Recognising dot and line patterns","Explaining geometric relationships"],"sourceUrl":"https://www.thestudypath.com/class-8/rs-aggarwal-solutions/"},
    {"n":"Topics in Algebra","book":"R.S. Aggarwal Mathematics — Book 2","bookChapter":6,"topics":["Representing patterns with algebra","Working with expressions"],"sourceUrl":"https://www.thestudypath.com/class-8/rs-aggarwal-solutions/","aliases":["Algebra Play"]},
    {"n":"Area","book":"R.S. Aggarwal Mathematics — Book 2","bookChapter":7,"topics":["Area of polygons","Breaking compound shapes into simpler figures"],"sourceUrl":"https://www.thestudypath.com/class-8/rs-aggarwal-solutions/"}
  ]
}
JSON;

function sch_middle_syl_name(string $value): string {
    $value = preg_replace('/^\s*(?:ch(?:apter)?\.?\s*\d+\s*[:.\-–]?\s*|\d+\s*[.\-–:)]+\s*)/iu', '', $value);
    return preg_replace('/[^a-z0-9]+/', '', strtolower($value));
}

function sch_middle_syl_book_matches(string $book): bool {
    $book = sch_middle_syl_name($book);
    return str_contains($book, 'aggarwal') || str_contains($book, 'agarwal') || str_contains($book, 'agrawal');
}

// Ignore books or editions that conflict with the current records. Match by heading without renaming
// existing rows because chapter text and older teaching records can reference a chapter by that heading.
function sch_middle_syl_merge(array $current, array $reference): ?array {
    $chapters = array_values((array)($current['chapters'] ?? []));
    $matches = [];
    $refByName = [];
    foreach ($reference as $i => $row) {
        foreach (array_merge([$row['n']], $row['aliases'] ?? []) as $name) {
            $refByName[sch_middle_syl_name($name)] = $i;
        }
    }

    foreach ($chapters as $i => $row) {
        $name = sch_middle_syl_name((string)($row['n'] ?? ''));
        $book = trim((string)($row['book'] ?? ''));
        if ($book !== '' && !sch_middle_syl_book_matches($book)
            && !in_array(sch_middle_syl_name($book), ['book1', 'book2', 'part1', 'part2', 'mainbook'], true)) return null;
        if (!isset($refByName[$name])) return null;
        $ref = $refByName[$name];
        if (isset($matches[$ref])) return null;
        if (preg_match('/(?:book|part)\s*[-:]?\s*([12])\b/i', $book, $part)
            && !str_ends_with($reference[$ref]['book'], 'Book ' . $part[1])) return null;
        $matches[$ref] = $i;
    }

    $updated = [];
    foreach ($reference as $i => $row) {
        unset($row['aliases']);
        $existing = isset($matches[$i]) ? $chapters[$matches[$i]] : ['done' => null];
        foreach ($row as $field => $value) {
            if (empty($existing[$field])) $existing[$field] = $value;
        }
        $updated[] = $existing;
    }
    $current['chapters'] = $updated;
    if (empty($current['targetCount'])) $current['targetCount'] = (string)count($reference);
    $current['targetDate'] ??= '';
    return $current;
}

function sch_seed_middle_syllabus(): void {
    if (date('Y-m-d') < '2026-04-01' || date('Y-m-d') >= '2027-04-01') return;
    $flag = 'middle-maths-science-2026-27';
    $previous = sch_rec_get('salSeed', $flag);
    $reference = json_decode(SCH_MIDDLE_SYLLABUS_JSON, true, 512, JSON_THROW_ON_ERROR);
    if (!array_diff_key($reference, $previous['subjects'] ?? [])) return;

    $aliases = ['mathematics' => 'maths', 'maths' => 'maths', 'math' => 'maths'];
    $subjects = [];
    foreach ((array)sch_rec_get('alloc', 'main') as $period) {
        $class = (string)($period['c'] ?? '');
        $name = trim((string)($period['s'] ?? ''));
        $label = sch_middle_syl_name($name);
        $kind = $aliases[$label] ?? '';
        $key = "$class|$kind";
        if (!isset($reference[$key]) || isset($previous['subjects'][$key])) continue;
        $subjects[$key][$name] = true;
    }
    if (!$subjects) return;

    $db = sch_db();
    $db->beginTransaction();
    try {
        // Lock the import marker first, including the first request, so two devices cannot both seed.
        $marker = $db->prepare("INSERT INTO sch_records (k,r,d,deleted,ver,by_uid,updated_at)
            VALUES ('salSeed', ?, '{}', 0, 0, 'system', NOW()) ON DUPLICATE KEY UPDATE r=VALUES(r)");
        $marker->execute([$flag]);
        $lock = $db->prepare('SELECT d FROM sch_records WHERE k=? AND r=? AND deleted=0 FOR UPDATE');
        $lock->execute(['salSeed', $flag]);
        $state = json_decode((string)$lock->fetchColumn(), true, 512, JSON_THROW_ON_ERROR)['subjects'] ?? [];
        $log = [];
        foreach ($subjects as $key => $names) {
            if (isset($state[$key])) continue;
            [$class, $kind] = explode('|', $key, 2);
            if (count($names) !== 1) {
                $log[] = "$class $kind: skipped, multiple timetable labels";
                $state[$key] = 'multiple timetable labels';
                continue;
            }
            $name = array_key_first($names);
            $record = "$class|$name";
            $lock->execute(['syl', $record]);
            $stored = $lock->fetchColumn();
            $current = $stored === false ? [] : json_decode((string)$stored, true, 512, JSON_THROW_ON_ERROR);
            $merged = sch_middle_syl_merge($current, $reference[$key]);
            if ($merged === null) {
                $log[] = "$class $name: skipped, saved chapters or edition do not match";
                $state[$key] = 'saved chapters or edition do not match';
                continue;
            }
            if ($merged !== $current) sch_rec_put('syl', $record, $merged, 'system');
            $n = count($merged['chapters']);
            $state[$key] = $n;
            $log[] = "$class $name: $n chapter records";
        }
        if ($log) {
            sch_rec_put('salSeed', $flag, ['at' => sch_now_ms(), 'subjects' => $state], 'system');
            sch_log(['uid' => 'system', 'role' => 'system', 'label' => 'System'], 'Syllabus', '2026-27 textbook import: ' . implode('; ', $log));
        }
        $db->commit();
    } catch (Throwable $e) {
        if ($db->inTransaction()) $db->rollBack();
        throw $e;
    }
}

// ============================================================
// Class 6th G.K. syllabus 2026-27 for Astha Ma'am's G.K. (owner, 4 Dec 2026: "ye class 6th gk hai isse bhi astha maam ke
// syllabus gk me add kardo" — photo of the book's contents page). The book has 57 lessons: General Knowledge 1–34, Moral
// Science 1–5 (numbered here 35–39) and Reasoning 1–18 (40–57). The photo gives no exam split, so it follows her 7th G.K.
// register exactly (also 57): 1–9 UT-1, 10–18 UT-2, 19–28 Half Yearly, 29–38 UT-3, 39–48 UT-4, 49–57 Annual — which also
// puts moral science in UT-3/UT-4 and reasoning in UT-4/Annual, as in 7th. Exam tags as for 7th (UT-1 → ut1+hy … Annual →
// ann). "Noble Prize Winners" in the book is spelt "Nobel". Subject = Astha's own 6th G.K. timetable label, else any 6th
// G.K. one, else "G.K."; a chapter already there (same name + book) keeps its done date and only gains tags; runs once.
const SCH_ASTHA_GK6_JSON = <<<'JSON'
{"6th|GK": [["G.K. Class 6th (book contents)", [["ut1", ["Useful Plants", "Space Exploration", "The Ramayana", "Know About Sports", "Inside the Earth", "Picture Quiz", "Shining India", "Useful Crops", "Science Facts"]], ["ut2", ["Renowned Indian Painters", "Legends of Sports", "Unique Places on Earth", "Major Religions", "Famous Temples", "Quiz on Birds", "Our Galaxy", "Indian Films", "The Pride of Nation"]], ["hy", ["Crisis on Earth", "Nobel Prize Winners", "Freedom Movement", "Strange Animals", "Space Talk", "Best Voice", "Olympic Champions", "The Good Earth", "Famous Places", "Hill Stations"]], ["ut3", ["Amazing Fish", "Cricket Quiz", "Save the Environment", "The United Nations", "Real Names", "Dinosaurs", "A Mischievous Boy", "The Moon Lake", "Karna – The Greatest Donor", "The Faithful Sheepdog"]], ["ut4", ["Good Habits", "Coding Decoding", "IQ Test", "Blood Relations", "Riddles", "Arithmetic Operations", "Brain Storming", "Paper Folding and Cutting", "Venn Diagram", "Logical Sequence"]], ["ann", ["Mirror Image", "Cubes and Dice", "Series Completion", "Pattern", "Embedded Figures", "Test on Position and Direction", "Grouping of Figures and Figure Formation", "Geometry and Symmetry", "Alphabets, Numbers and Words Based Test"]]]]]}
JSON;
function sch_seed_astha_gk6(): void {
    $flag = 'astha-6th-gk-syllabus-2026-27';
    if (sch_rec_get('salSeed', $flag)) return;
    $alloc = (array)sch_rec_get('alloc', 'main');
    if (!$alloc) return;
    $tid = null;
    foreach (sal_rows('teacher') as $k => $t) if (sal_name_same((string)($t['name'] ?? ''), 'Astha')) { $tid = (string)$k; break; }
    $map = ['ut1' => ['ut1', 'hy'], 'ut2' => ['ut2', 'hy'], 'hy' => ['hy'], 'ut3' => ['ut3', 'ann'], 'ut4' => ['ut4', 'ann'], 'ann' => ['ann']];
    $kinds = ['GK' => ['gk', 'generalknowledge', 'gkgeneralknowledge']];
    $norm = fn($s) => preg_replace('/[^a-z]/', '', strtolower((string)$s));
    $done = [];
    foreach (json_decode(SCH_ASTHA_GK6_JSON, true) as $key => $books) {
        [$cls, $sub] = explode('|', $key);
        $mine = []; $any = [];
        foreach ($alloc as $a) if (($a['c'] ?? '') === $cls) { $s = (string)($a['s'] ?? ''); if (in_array($norm($s), $kinds[$sub], true)) { $any[] = $s; if ($tid !== null && ($a['t'] ?? '') === $tid) $mine[] = $s; } }
        $pick = $mine[0] ?? $any[0] ?? 'G.K.';
        $r = "$cls|$pick";
        $y = sch_rec_get('syl', $r); if (!is_array($y)) $y = ['chapters' => [], 'targetCount' => '', 'targetDate' => ''];
        $y['chapters'] = array_values((array)($y['chapters'] ?? []));
        $add = 0; $upd = 0; $no = 0;
        foreach ($books as [$book, $parts]) foreach ($parts as [$sec, $names]) foreach ($names as $n) {
            $no++; $ex = $map[$sec]; $hit = false;
            foreach ($y['chapters'] as &$ch) if (mb_strtolower(trim((string)($ch['n'] ?? ''))) === mb_strtolower($n) && (string)($ch['book'] ?? '') === $book) {
                $ch['ex'] = array_values(array_unique(array_merge((array)($ch['ex'] ?? []), $ex))); $hit = true; $upd++; break;
            }
            unset($ch);
            if (!$hit) { $y['chapters'][] = ['n' => $n, 'done' => null, 'topics' => [], 'book' => $book, 'bookChapter' => $no, 'ex' => $ex]; $add++; }
        }
        sch_rec_put('syl', $r, $y, 'system');
        $done[] = "$cls $pick: $add added" . ($upd ? ", $upd updated" : '');
    }
    sch_rec_put('salSeed', $flag, ['at' => sch_now_ms(), 'tid' => $tid, 'done' => $done], 'system');
    sch_log(['uid' => 'system', 'role' => 'system', 'label' => 'System'], 'Syllabus', "Class 6th G.K. syllabus for Astha Ma'am from the book contents (owner 4 Dec 2026): " . implode('; ', $done));
}

// Every one-time change, in order (called from api.php load / since and salary_api.php sheet).
function sch_seeds(): void {
    foreach (['sch_seed_ritu_ukg', 'sch_seed_ankit_8th', 'sch_seed_lkg_hy', 'sch_seed_mamta_syl', 'sch_seed_middle_syllabus', 'sch_seed_astha_syl', 'sch_seed_rsa_maths', 'sch_seed_rsa6_new', 'sch_seed_astha_gk6'] as $f) { try { $f(); } catch (Throwable $e) { error_log("$f: " . $e->getMessage()); } }
}
