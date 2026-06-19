<?php
$conn = new mysqli('localhost', 'root', '', 'online_assessment');

echo "=== EXAM TYPES FOR SCHEDULE 8 ===\n";
$result = $conn->query("
    SELECT et.*, eset.schedule_id
    FROM exam_types et
    JOIN exam_schedule_exam_types eset ON et.id = eset.exam_type_id
    WHERE eset.schedule_id = 8
");

while ($row = $result->fetch_assoc()) {
    echo "ID: {$row['id']}, Name: {$row['name']}, Duration: {$row['duration']}\n";
}

echo "\nTotal: " . $result->num_rows . "\n";

$conn->close();
