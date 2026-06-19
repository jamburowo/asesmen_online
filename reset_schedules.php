<?php
$conn = new mysqli('localhost', 'root', '', 'online_assessment');
$conn->query('DELETE FROM exam_schedule_participants');
$conn->query('DELETE FROM exam_schedule_exam_types');
$conn->query('DELETE FROM exam_schedules');
echo 'Deleted all schedules and related data' . PHP_EOL;
$conn->close();
