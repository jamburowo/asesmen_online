<?php
$conn = new mysqli('localhost', 'root', '', 'online_assessment');

$scheduleId = 8;

echo "=== TESTING CONTROLLER DATA FOR SCHEDULE $scheduleId ===\n\n";

// Get schedule
$result = $conn->query("SELECT * FROM exam_schedules WHERE id = $scheduleId");
$schedule = $result->fetch_assoc();
echo "Schedule Title: " . $schedule['title'] . "\n";

// Get exam types using the same query as the model (WHAT CONTROLLER USES)
$result = $conn->query("
    SELECT et.*, eset.schedule_id
    FROM exam_types et
    JOIN exam_schedule_exam_types eset ON et.id = eset.exam_type_id
    WHERE eset.schedule_id = $scheduleId
");
echo "Exam Types Count: " . $result->num_rows . "\n";
while ($type = $result->fetch_assoc()) {
    echo "  - {$type['name']} (Duration: {$type['duration']}, Questions: {$type['total_questions']})\n";
}

// Get participants
$result = $conn->query("
    SELECT esp.*, u.name, u.username
    FROM exam_schedule_participants esp
    JOIN users u ON esp.user_id = u.id
    WHERE esp.schedule_id = $scheduleId
");
echo "\nParticipants Count: " . $result->num_rows . "\n";
while ($p = $result->fetch_assoc()) {
    echo "  - {$p['name']} ({$p['username']})\n";
}

echo "\n✓ This is exactly what the controller passes to the view.\n";

$conn->close();
