<?php
$conn = new mysqli('localhost', 'root', '', 'online_assessment');

echo "=== ALL SCHEDULES WITH EXAM TYPES ===\n";
$result = $conn->query("
    SELECT 
        es.id,
        es.title,
        es.execution_date,
        es.execution_time,
        GROUP_CONCAT(et.name SEPARATOR ', ') as exam_types,
        COUNT(DISTINCT esp.id) as participant_count
    FROM exam_schedules es
    LEFT JOIN exam_schedule_exam_types eset ON es.id = eset.schedule_id
    LEFT JOIN exam_types et ON eset.exam_type_id = et.id
    LEFT JOIN exam_schedule_participants esp ON es.id = esp.schedule_id
    GROUP BY es.id
    ORDER BY es.execution_date DESC
");

while ($row = $result->fetch_assoc()) {
    echo "\nSchedule ID: {$row['id']}\n";
    echo "Title: {$row['title']}\n";
    echo "Exam Types: {$row['exam_types']}\n";
    echo "Participant Count: {$row['participant_count']}\n";
}

$conn->close();
