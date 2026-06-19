<?php
$conn = new mysqli('localhost', 'root', '', 'online_assessment');

// Simulate exactly what getExamTypesWithDetails does in the model
$scheduleId = 9;

// The exact query that the model uses
// Using subquery to prevent JOIN duplication
$result = $conn->query("
    SELECT DISTINCT et.*,
        eset.schedule_id
    FROM exam_types et
    JOIN exam_schedule_exam_types eset ON et.id = eset.exam_type_id
    WHERE eset.schedule_id = $scheduleId
");

echo "=== MODEL METHOD TEST (WITH DISTINCT) ===\n";
echo "Row count: " . $result->num_rows . "\n\n";

while ($row = $result->fetch_assoc()) {
    echo "ID: {$row['id']}, Name: {$row['name']}\n";
}

echo "\n=== WITHOUT DISTINCT (Current implementation) ===\n";
$result = $conn->query("
    SELECT et.*, eset.schedule_id
    FROM exam_types et
    JOIN exam_schedule_exam_types eset ON et.id = eset.exam_type_id
    WHERE eset.schedule_id = $scheduleId
");

echo "Row count: " . $result->num_rows . "\n\n";

while ($row = $result->fetch_assoc()) {
    echo "ID: {$row['id']}, Name: {$row['name']}\n";
}

$conn->close();
