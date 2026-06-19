<?php
// Load CodeIgniter environment
require_once __DIR__ . '/app/Config/Database.php';

$db = new \CodeIgniter\Database\MySQLi([
    'DSN'      => 'mysql:host=localhost;dbname=online_assessment',
    'hostname' => 'localhost',
    'username' => 'root',
    'password' => '',
    'database' => 'online_assessment',
    'DBDriver' => 'MySQLi',
    'DBPrefix' => '',
    'pConnect' => false,
    'DBDebug'  => true,
    'charset'  => 'utf8mb4',
    'DBCollat' => 'utf8mb4_unicode_ci',
    'swapPre'  => '',
    'encrypt'  => false,
    'compress' => false,
    'strictOn' => false,
    'failover' => [],
    'port'     => 3306,
]);

// Query ongoing attempts
$query = "SELECT 
    ea.id,
    ea.user_id,
    ea.exam_type_id,
    ea.start_time,
    ea.status,
    et.duration,
    et.name
FROM exam_attempts ea
JOIN exam_types et ON ea.exam_type_id = et.id
WHERE ea.status = 'Ongoing'
LIMIT 5";

$results = $db->query($query)->getResultArray();

echo "=== ONGOING EXAMS DEBUG ===\n";
echo "Current Server Time: " . date('Y-m-d H:i:s') . " (" . time() . ")\n";
echo "=========================\n\n";

foreach ($results as $attempt) {
    $startTime = strtotime($attempt['start_time']);
    $currentTime = time();
    $elapsedSeconds = $currentTime - $startTime;
    $totalDurationSeconds = $attempt['duration'] * 60;
    $remainingSeconds = $totalDurationSeconds - $elapsedSeconds;
    $remainingMinutes = floor($remainingSeconds / 60);
    $remainingSecondsOnly = $remainingSeconds % 60;
    
    echo "Attempt ID: {$attempt['id']}\n";
    echo "  Exam: {$attempt['name']} (Duration: {$attempt['duration']} min)\n";
    echo "  Start Time: {$attempt['start_time']} ({$startTime})\n";
    echo "  Current Time: " . date('Y-m-d H:i:s') . " ({$currentTime})\n";
    echo "  Elapsed: {$elapsedSeconds} seconds\n";
    echo "  Total Duration: {$totalDurationSeconds} seconds\n";
    echo "  Remaining: " . str_pad($remainingMinutes, 2, '0', STR_PAD_LEFT) . ':' . str_pad($remainingSecondsOnly, 2, '0', STR_PAD_LEFT) . "\n";
    echo "  Status: " . ($remainingSeconds <= 0 ? "EXPIRED" : "ACTIVE") . "\n";
    echo "---\n";
}
