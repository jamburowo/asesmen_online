<?php
$conn = new mysqli('localhost', 'root', '', 'online_assessment');

echo "=== EXAM SCHEDULES ===\n";
$result = $conn->query('SELECT id, title, execution_date FROM exam_schedules ORDER BY id DESC LIMIT 5');
while ($row = $result->fetch_assoc()) {
    echo "ID: {$row['id']}, Title: {$row['title']}, Date: {$row['execution_date']}\n";
}

echo "\n=== EXAM SCHEDULE PARTICIPANTS ===\n";
$result = $conn->query('SELECT * FROM exam_schedule_participants ORDER BY schedule_id DESC LIMIT 10');
if ($result->num_rows === 0) {
    echo "No participants found!\n";
} else {
    while ($row = $result->fetch_assoc()) {
        echo "Schedule: {$row['schedule_id']}, User: {$row['user_id']}\n";
    }
}

echo "\n=== CHECK LOGS ===\n";
$result = $conn->query("SELECT * FROM `log` ORDER BY date DESC LIMIT 5");
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        print_r($row);
    }
}
$conn->close();
