<?php
$conn = new mysqli('localhost', 'root', '', 'online_assessment');

// Test untuk user ID 2 (Dewi)
$userId = 2;

echo "=== EXAM TYPES FOR USER $userId ===\n";
$result = $conn->query("
    SELECT DISTINCT
        et.id,
        et.name,
        et.description,
        et.duration,
        et.total_questions,
        1 as is_scheduled,
        es.execution_date,
        es.execution_time,
        CONCAT(DATE(es.execution_date), ' ', es.execution_time) as scheduled_start_time,
        es.id as schedule_id
    FROM exam_types et
    INNER JOIN exam_schedule_exam_types eset ON et.id = eset.exam_type_id
    INNER JOIN exam_schedules es ON eset.schedule_id = es.id
    INNER JOIN exam_schedule_participants esp ON es.id = esp.schedule_id
    WHERE esp.user_id = $userId
    ORDER BY es.execution_date ASC
");

echo "Total scheduled exams: " . $result->num_rows . "\n\n";

while ($row = $result->fetch_assoc()) {
    echo "Exam: {$row['name']} ({$row['duration']} min, {$row['total_questions']} questions)\n";
    echo "  Schedule: {$row['execution_date']} {$row['execution_time']}\n";
    echo "  Schedule ID: {$row['schedule_id']}\n\n";
}

// Also test with user that has no schedules
$userId = 1;
echo "=== EXAM TYPES FOR USER $userId (no schedules) ===\n";
$result = $conn->query("
    SELECT DISTINCT
        et.id,
        et.name,
        et.duration,
        1 as is_scheduled
    FROM exam_types et
    INNER JOIN exam_schedule_exam_types eset ON et.id = eset.exam_type_id
    INNER JOIN exam_schedules es ON eset.schedule_id = es.id
    INNER JOIN exam_schedule_participants esp ON es.id = esp.schedule_id
    WHERE esp.user_id = $userId
    ORDER BY es.execution_date ASC
");

echo "Total scheduled exams: " . $result->num_rows . "\n";

$conn->close();
