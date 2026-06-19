<?php
$conn = new mysqli('localhost', 'root', '', 'online_assessment');

$scheduleId = 9;

echo "=== RAW JUNCTION TABLE FOR SCHEDULE $scheduleId ===\n";
$result = $conn->query("SELECT * FROM exam_schedule_exam_types WHERE schedule_id = $scheduleId");

echo "Total records in junction: " . $result->num_rows . "\n\n";

while ($row = $result->fetch_assoc()) {
    echo "ID: {$row['id']}, Schedule: {$row['schedule_id']}, ExamType: {$row['exam_type_id']}\n";
}

$conn->close();
