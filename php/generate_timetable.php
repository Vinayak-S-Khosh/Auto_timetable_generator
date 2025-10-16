<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'hod') {
    die("Access denied");
}

$department = $_POST['department'] ?? '';
$semester = $_POST['semester'] ?? '';
$board = $_POST['board'] ?? '';

if (!$department || !$semester || !$board) {
    echo json_encode(['success' => false, 'message' => 'Missing required parameters']);
    exit();
}

class TimetableGenerator {
    private $conn;
    private $department;
    private $semester;
    private $board;
    private $subjects = [];
    private $teachers = [];
    private $assignments = [];
    private $timetable = [];
    private $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
    private $periods = [
        '1' => '9:00 – 10:00',
        '2' => '10:15 – 11:15',
        '3' => '11:20 – 12:20',
        '4' => '1:05 – 2:00',
        '5' => '2:05 – 3:00'
    ];
    
    public function __construct($conn, $department, $semester, $board) {
        $this->conn = $conn;
        $this->department = $department;
        $this->semester = $semester;
        $this->board = $board;
    }
    
    public function generate() {
        try {
            // Load data
            $this->loadSubjects();
            $this->loadTeachers();
            $this->loadAssignments();
            
            // Initialize timetable
            $this->initializeTimetable();
            
            // Generate timetable
            $this->generateTimetable();
            
            return [
                'success' => true,
                'message' => 'Draft generated. Review and click Save Timetable to store it.',
                'timetable' => $this->timetable
            ];
            
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Error generating timetable: ' . $e->getMessage()
            ];
        }
    }
    
    private function loadSubjects() {
        $stmt = $this->conn->prepare("
            SELECT id, name, periods_per_week, subject_type 
            FROM subjects 
            WHERE department = ? AND semester = ? AND board = ? AND name != '-'
            ORDER BY subject_type DESC, periods_per_week DESC
        ");
        $stmt->bind_param("sss", $this->department, $this->semester, $this->board);
        $stmt->execute();
        $result = $stmt->get_result();
        
        while ($row = $result->fetch_assoc()) {
            $this->subjects[] = $row;
        }
        $stmt->close();
    }
    
    private function loadTeachers() {
        $stmt = $this->conn->prepare("SELECT id, name FROM users WHERE role = 'teacher'");
        $stmt->execute();
        $result = $stmt->get_result();
        
        while ($row = $result->fetch_assoc()) {
            $this->teachers[$row['id']] = $row['name'];
        }
        $stmt->close();
    }
    
    private function loadAssignments() {
        $stmt = $this->conn->prepare("
            SELECT subject_id, teacher_id 
            FROM teacher_subject_assignments 
            WHERE department = ? AND semester = ? AND board = ?
        ");
        $stmt->bind_param("sss", $this->department, $this->semester, $this->board);
        $stmt->execute();
        $result = $stmt->get_result();
        
        while ($row = $result->fetch_assoc()) {
            $this->assignments[$row['subject_id']] = $row['teacher_id'];
        }
        $stmt->close();
    }
    
    private function initializeTimetable() {
        foreach ($this->days as $day) {
            foreach ($this->periods as $period_num => $time) {
                $this->timetable[$day][$time] = [
                    'subject_id' => null,
                    'teacher_id' => null,
                    'subject_name' => '',
                    'teacher_name' => ''
                ];
            }
        }
    }
    
    private function generateTimetable() {
        // Sort subjects by priority (core subjects first, then by periods per week)
        usort($this->subjects, function($a, $b) {
            if ($a['subject_type'] !== $b['subject_type']) {
                return $a['subject_type'] === 'core' ? -1 : 1;
            }
            return $b['periods_per_week'] - $a['periods_per_week'];
        });
        
        // Track counts to help spreading
        $subjectDailyCounts = []; // subject_id => day => count
        $subjectDoubleUsed = [];  // subject_id => bool (one allowed double across the week)

        // Allocate periods for each subject
        foreach ($this->subjects as $subject) {
            if (!isset($this->assignments[$subject['id']])) {
                continue; // Skip subjects without assigned teachers
            }
            
            $teacher_id = $this->assignments[$subject['id']];
            $required_periods = $subject['periods_per_week'];
            $allocated_periods = 0;

            // Determine soft target per day to spread evenly
            $numDays = count($this->days);
            $targetPerDay = max(1, intdiv($required_periods + $numDays - 1, $numDays)); // ceil
            $maxPerDay = max(2, $targetPerDay); // do not exceed 2 of same subject per day

            // While we still have to place periods, try days with lowest count for this subject
            while ($allocated_periods < $required_periods) {
                // Order days by current count for this subject (ascending)
                $orderedDays = $this->days;
                // Slight randomization to avoid identical day patterns
                shuffle($orderedDays);
                usort($orderedDays, function($d1, $d2) use (&$subjectDailyCounts, $subject) {
                    $c1 = $subjectDailyCounts[$subject['id']][$d1] ?? 0;
                    $c2 = $subjectDailyCounts[$subject['id']][$d2] ?? 0;
                    return $c1 <=> $c2;
                });

                $placedInThisRound = false;
                foreach ($orderedDays as $day) {
                    if ($allocated_periods >= $required_periods) break;

                    $currentDayCount = $subjectDailyCounts[$subject['id']][$day] ?? 0;
                    if ($currentDayCount >= $maxPerDay) {
                        continue; // respect per-day cap for subject
                    }

                    // Try to place in a non-adjacent slot first over a shuffled period order
                    $periodTimes = array_values($this->periods);
                    shuffle($periodTimes);
                    foreach ($periodTimes as $time) {
                        if ($allocated_periods >= $required_periods) break;

                        if (!$this->isSlotAvailable($day, $time)) continue;
                        if (!$this->isValidAssignment($teacher_id, $day, $time)) continue;
                        if (!$this->respectsSubjectSpacing($subject['id'], $day, $time, $subjectDoubleUsed)) continue; // avoid adjacency with limited exception

                        // Place
                        $this->timetable[$day][$time] = [
                            'subject_id' => $subject['id'],
                            'teacher_id' => $teacher_id,
                            'subject_name' => $subject['name'],
                            'teacher_name' => $this->teachers[$teacher_id]
                        ];
                        $subjectDailyCounts[$subject['id']][$day] = ($subjectDailyCounts[$subject['id']][$day] ?? 0) + 1;
                        $allocated_periods++;
                        $placedInThisRound = true;
                        break;
                    }
                }

                // If we couldn't place with spacing, allow flexible placement (still respect per-day max)
                if (!$placedInThisRound) {
                    foreach ($orderedDays as $day) {
                        if ($allocated_periods >= $required_periods) break;
                        $currentDayCount = $subjectDailyCounts[$subject['id']][$day] ?? 0;
                        if ($currentDayCount >= $maxPerDay) continue;
                        $periodTimes = array_values($this->periods);
                        shuffle($periodTimes);
                        foreach ($periodTimes as $time) {
                            if ($allocated_periods >= $required_periods) break;
                            if (!$this->isSlotAvailable($day, $time)) continue;
                            if (!$this->isValidAssignment($teacher_id, $day, $time)) continue;

                            $this->timetable[$day][$time] = [
                                'subject_id' => $subject['id'],
                                'teacher_id' => $teacher_id,
                                'subject_name' => $subject['name'],
                                'teacher_name' => $this->teachers[$teacher_id]
                            ];
                            $subjectDailyCounts[$subject['id']][$day] = ($subjectDailyCounts[$subject['id']][$day] ?? 0) + 1;
                            $allocated_periods++;
                            $placedInThisRound = true;
                            break;
                        }
                    }
                }

                // If still nothing placed, break to avoid infinite loop
                if (!$placedInThisRound) {
                    break;
                }
            }

            // If some are still unplaced, try any remaining slots as last resort
            if ($allocated_periods < $required_periods) {
                $this->fillRemainingPeriods($subject, $teacher_id, $required_periods - $allocated_periods);
            }
        }

        // Final diversification step: avoid identical daily patterns
        $this->diversifyDailyPatterns();
    }
    
    private function isSlotAvailable($day, $time) {
        return $this->timetable[$day][$time]['subject_id'] === null;
    }
    
    // Ensure the same subject is not adjacent in the same day (avoid next-to-next)
    private function respectsSubjectSpacing($subject_id, $day, $time, &$subjectDoubleUsed) {
        // Build ordered list of times to find neighbors
        $times = array_values($this->periods); // in period order
        $index = array_search($time, $times, true);
        if ($index === false) return true;
        // Check previous slot
        if ($index - 1 >= 0) {
            $prevTime = $times[$index - 1];
            $prev = $this->timetable[$day][$prevTime] ?? null;
            if ($prev && $prev['subject_id'] === $subject_id) {
                // Allow at most one double period per subject across the week to keep variety
                if (!isset($subjectDoubleUsed[$subject_id]) || $subjectDoubleUsed[$subject_id] === false) {
                    $subjectDoubleUsed[$subject_id] = true;
                } else {
                    return false;
                }
            }
        }
        // Check next slot
        if ($index + 1 < count($times)) {
            $nextTime = $times[$index + 1];
            $next = $this->timetable[$day][$nextTime] ?? null;
            if ($next && $next['subject_id'] === $subject_id) {
                if (!isset($subjectDoubleUsed[$subject_id]) || $subjectDoubleUsed[$subject_id] === false) {
                    $subjectDoubleUsed[$subject_id] = true;
                } else {
                    return false;
                }
            }
        }
        return true;
    }

    // Try to ensure that no two days have identical subject sequences
    private function diversifyDailyPatterns() {
        $times = array_values($this->periods);
        $patterns = [];
        foreach ($this->days as $day) {
            $patterns[$day] = $this->dayPattern($day, $times);
        }

        // For days with identical patterns, mutate by rotating/shuffling safe slots
        for ($i = 0; $i < count($this->days); $i++) {
            for ($j = $i + 1; $j < count($this->days); $j++) {
                $d1 = $this->days[$i];
                $d2 = $this->days[$j];
                if ($patterns[$d1] !== '' && $patterns[$d1] === $patterns[$d2]) {
                    // Mutate day d2
                    $this->mutateDaySchedule($d2, $times);
                    $patterns[$d2] = $this->dayPattern($d2, $times);
                }
            }
        }
    }

    private function dayPattern($day, $times) {
        $ids = [];
        foreach ($times as $t) {
            $ids[] = $this->timetable[$day][$t]['subject_id'] ?? 0;
        }
        return implode('-', $ids);
    }

    private function mutateDaySchedule($day, $times) {
        // Try simple rotation or swap two positions to change pattern while respecting adjacency rule
        // Attempt a few times
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $newOrder = $times;
            if (rand(0,1) === 0) {
                // rotation
                $shift = rand(1, max(1, count($times) - 1));
                $newOrder = array_merge(array_slice($times, $shift), array_slice($times, 0, $shift));
            } else {
                // swap two
                $a = rand(0, count($times) - 1);
                $b = rand(0, count($times) - 1);
                if ($a !== $b) {
                    $tmp = $newOrder[$a];
                    $newOrder[$a] = $newOrder[$b];
                    $newOrder[$b] = $tmp;
                }
            }

            // Build new row and check adjacency per subject for this day
            $entries = [];
            foreach ($times as $t) { $entries[$t] = $this->timetable[$day][$t]; }
            $rearranged = [];
            foreach ($newOrder as $t) { $rearranged[$t] = array_shift($entries); }

            if ($this->noAdjacencyInDay($rearranged, $newOrder)) {
                // Apply rearranged order to timetable for that day
                $ordered = [];
                $i = 0;
                foreach ($newOrder as $t) {
                    $ordered[$t] = array_values($rearranged)[$i++];
                }
                foreach ($newOrder as $idx => $t) {
                    $this->timetable[$day][$t] = $ordered[$t];
                }
                return; // mutated
            }
        }
    }

    private function noAdjacencyInDay($row, $times) {
        for ($i = 0; $i < count($times) - 1; $i++) {
            $curr = $row[$times[$i]];
            $next = $row[$times[$i+1]];
            if (!empty($curr['subject_id']) && $curr['subject_id'] === ($next['subject_id'] ?? null)) {
                return false;
            }
        }
        return true;
    }

    private function isValidAssignment($teacher_id, $day, $time) {
        // Check if teacher is already assigned at this time
        foreach ($this->days as $d) {
            foreach ($this->periods as $period_num => $t) {
                if ($this->timetable[$d][$t]['teacher_id'] == $teacher_id && 
                    $this->timetable[$d][$t]['subject_id'] !== null) {
                    if ($d == $day && $t == $time) {
                        return false; // Same slot
                    }
                }
            }
        }
        
        // Check daily limit (max 4 periods per day)
        $daily_count = 0;
        foreach ($this->periods as $period_num => $t) {
            if ($this->timetable[$day][$t]['teacher_id'] == $teacher_id && 
                $this->timetable[$day][$t]['subject_id'] !== null) {
                $daily_count++;
            }
        }
        if ($daily_count >= 4) {
            return false;
        }
        
        // Check weekly limit (max 16 periods per week)
        $weekly_count = 0;
        foreach ($this->days as $d) {
            foreach ($this->periods as $period_num => $t) {
                if ($this->timetable[$d][$t]['teacher_id'] == $teacher_id && 
                    $this->timetable[$d][$t]['subject_id'] !== null) {
                    $weekly_count++;
                }
            }
        }
        if ($weekly_count >= 16) {
            return false;
        }
        
        return true;
    }
    
    private function fillRemainingPeriods($subject, $teacher_id, $remaining_periods) {
        // Try to find any available slots for remaining periods
        foreach ($this->days as $day) {
            if ($remaining_periods <= 0) break;
            
            foreach ($this->periods as $period_num => $time) {
                if ($remaining_periods <= 0) break;
                
                if ($this->isSlotAvailable($day, $time) && 
                    $this->isValidAssignment($teacher_id, $day, $time)) {
                    
                    $this->timetable[$day][$time] = [
                        'subject_id' => $subject['id'],
                        'teacher_id' => $teacher_id,
                        'subject_name' => $subject['name'],
                        'teacher_name' => $this->teachers[$teacher_id]
                    ];
                    $remaining_periods--;
                }
            }
        }
    }
    
    // Note: We intentionally do not save here. Saving happens only when HOD clicks "Save Timetable".
}

// Generate timetable
$generator = new TimetableGenerator($conn, $department, $semester, $board);
$result = $generator->generate();

header('Content-Type: application/json');
echo json_encode($result);
?>
