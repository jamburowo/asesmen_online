<?php
// Auto-submit expired exams script
// Usage: php autosubmit_expired.php

// Minimal setup
define('FCPATH', __DIR__ . DIRECTORY_SEPARATOR);
define('BASEPATH', __DIR__ . '/vendor/codeigniter4/framework/system/');
define('APPPATH', __DIR__ . '/app/');

// Autoload
require_once __DIR__ . '/vendor/autoload.php';

// Load CodeIgniter
$app = require_once __DIR__ . '/app/Config/Paths.php';

// Get database connection
$db = \Config\Database::connect();

// Get current time
$currentTime = time();
echo "Current Server Time: " . date('Y-m-d H:i:s', $currentTime) . "\n";
echo "=================================\n\n";

// Get all ongoing attempts
$query = "SELECT 
    ea.id,
    ea.user_id,
    ea.exam_type_id,
    ea.start_time,
    ea.status,
    et.duration,
    et.name,
    et.total_questions
FROM exam_attempts ea
JOIN exam_types et ON ea.exam_type_id = et.id
WHERE ea.status = 'Ongoing'";

$results = $db->query($query)->getResultArray();

$autoSubmitted = 0;

foreach ($results as $attempt) {
    $startTime = strtotime($attempt['start_time']);
    $elapsedSeconds = $currentTime - $startTime;
    $totalDurationSeconds = $attempt['duration'] * 60;
    $remainingSeconds = $totalDurationSeconds - $elapsedSeconds;
    
    echo "Attempt ID: {$attempt['id']}\n";
    echo "  Exam: {$attempt['name']} (Duration: {$attempt['duration']} min)\n";
    echo "  Start: {$attempt['start_time']}\n";
    echo "  Elapsed: " . floor($elapsedSeconds / 60) . " min, Remaining: " . floor($remainingSeconds / 60) . " min\n";
    
    // If time expired, auto-submit
    if ($elapsedSeconds >= $totalDurationSeconds) {
        echo "  Status: EXPIRED - Auto-submitting...\n";
        
        // Calculate score
        $answerQuery = "SELECT COUNT(*) as total, SUM(is_correct) as correct FROM answers WHERE attempt_id = ?";
        $answerResults = $db->query($answerQuery, [$attempt['id']])->getRowArray();
        
        $correctCount = $answerResults['correct'] ?? 0;
        $totalAnswered = $answerResults['total'] ?? 0;
        $score = ($attempt['total_questions'] > 0) ? ($correctCount / $attempt['total_questions']) * 100 : 0;
        
        // Update attempt
        $updateData = [
            'end_time' => date('Y-m-d H:i:s', $currentTime),
            'score' => $score,
            'correct_answers' => $correctCount,
            'status' => 'Submitted'
        ];
        
        $db->table('exam_attempts')->update($updateData, ['id' => $attempt['id']]);
        $autoSubmitted++;
        echo "  ✓ Submitted (Score: " . round($score, 2) . "%)\n";
    } else {
        echo "  Status: ACTIVE\n";
    }
    
    echo "---\n";
}

echo "\nTotal auto-submitted: {$autoSubmitted}\n";
?>
