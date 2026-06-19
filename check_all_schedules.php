<?php
$conn = new mysqli('localhost', 'root', '', 'online_assessment');

echo "=== ALL SCHEDULES AND EXAM TYPES COUNT ===\n";
$result = $conn->query("
    SELECT 
        es.id,
        es.title,
        COUNT(eset.exam_type_id) as exam_types_count
    FROM exam_schedules es
    LEFT JOIN exam_schedule_exam_types eset ON es.id = eset.schedule_id
    GROUP BY es.id
    ORDER BY es.id DESC
");

while ($row = $result->fetch_assoc()) {
    echo "Schedule {$row['id']}: {$row['title']} = {$row['exam_types_count']} exam types\n";
    
    // Show detail
    $detail = $conn->query("
        SELECT et.id, et.name
        FROM exam_types et
        JOIN exam_schedule_exam_types eset ON et.id = eset.exam_type_id
        WHERE eset.schedule_id = {$row['id']}
    ");
    
    while ($type = $detail->fetch_assoc()) {
        echo "  - {$type['name']}\n";
    }
}

$conn->close();
