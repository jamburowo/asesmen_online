#!/usr/bin/env php
<?php
/**
 * Direct database verification
 */

// Direct MySQLi connection
$conn = new mysqli('localhost', 'root', '', 'online_assessment');

if ($conn->connect_error) {
    echo "Connection failed: " . $conn->connect_error . "\n";
    exit(1);
}

echo "\n=== DATABASE STRUCTURE VERIFICATION ===\n\n";

// Check exam_schedules structure
echo "1. Table: exam_schedules\n";
$result = $conn->query("DESCRIBE exam_schedules");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        echo "   - {$row['Field']}: {$row['Type']}" . ($row['Null'] === 'YES' ? " (nullable)" : " (NOT NULL)") . "\n";
    }
} else {
    echo "   ✗ Error: " . $conn->error . "\n";
}

// Check if exam_type_id exists
$result = $conn->query("SELECT COUNT(*) as count FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME='exam_schedules' AND COLUMN_NAME='exam_type_id'");
$row = $result->fetch_assoc();
if ($row['count'] > 0) {
    echo "   ⚠️  WARNING: exam_type_id column STILL EXISTS!\n";
} else {
    echo "   ✓ exam_type_id column removed successfully\n";
}

// Check exam_schedule_exam_types table
echo "\n2. Table: exam_schedule_exam_types\n";
$result = $conn->query("DESCRIBE exam_schedule_exam_types");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        echo "   - {$row['Field']}: {$row['Type']}\n";
    }
} else {
    echo "   ✗ Table does not exist or error: " . $conn->error . "\n";
}

// Check exam_schedule_participants table
echo "\n3. Table: exam_schedule_participants\n";
$result = $conn->query("DESCRIBE exam_schedule_participants");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        echo "   - {$row['Field']}: {$row['Type']}\n";
    }
} else {
    echo "   ✗ Table does not exist or error: " . $conn->error . "\n";
}

echo "\n=== DATA COUNT ===\n\n";

// Count data
$result = $conn->query("SELECT COUNT(*) as count FROM exam_types");
$row = $result->fetch_assoc();
echo "Exam Types: {$row['count']}\n";

$result = $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'Peserta'");
$row = $result->fetch_assoc();
echo "Peserta: {$row['count']}\n";

$result = $conn->query("SELECT COUNT(*) as count FROM exam_schedules");
$row = $result->fetch_assoc();
echo "Exam Schedules: {$row['count']}\n";

echo "\n✓ Verification complete!\n\n";

$conn->close();
