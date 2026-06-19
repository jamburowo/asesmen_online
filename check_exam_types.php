<?php
$conn = new mysqli('localhost', 'root', '', 'online_assessment');

echo "=== EXAM SCHEDULE EXAM TYPES ===\n";
$result = $conn->query('SELECT * FROM exam_schedule_exam_types');
if ($result->num_rows === 0) {
    echo "No exam types found!\n";
} else {
    while ($row = $result->fetch_assoc()) {
        echo "Schedule: {$row['schedule_id']}, ExamType: {$row['exam_type_id']}\n";
    }
}

echo "\n=== VERIFY SCHEDULE 7 ===\n";
$result = $conn->query("
    SELECT 
        es.id,
        es.title,
        COUNT(DISTINCT eset.exam_type_id) as exam_types_count,
        GROUP_CONCAT(et.name SEPARATOR ', ') as exam_types
    FROM exam_schedules es
    LEFT JOIN exam_schedule_exam_types eset ON es.id = eset.schedule_id
    LEFT JOIN exam_types et ON eset.exam_type_id = et.id
    WHERE es.id = 7
    GROUP BY es.id
");
$row = $result->fetch_assoc();
print_r($row);

$conn->close();
