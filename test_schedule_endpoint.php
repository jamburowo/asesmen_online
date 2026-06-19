<?php
$conn = new mysqli('localhost', 'root', '', 'online_assessment');

$scheduleId = 9;

echo "=== RAW QUERY RESULT FOR SCHEDULE $scheduleId ===\n";
$result = $conn->query("
    SELECT et.*, eset.schedule_id
    FROM exam_types et
    JOIN exam_schedule_exam_types eset ON et.id = eset.exam_type_id
    WHERE eset.schedule_id = $scheduleId
");

echo "Row count: " . $result->num_rows . "\n\n";

$count = 0;
while ($row = $result->fetch_assoc()) {
    $count++;
    echo "Row $count:\n";
    echo "  ID: {$row['id']}\n";
    echo "  Name: {$row['name']}\n";
    echo "  Duration: {$row['duration']}\n";
    echo "  Schedule ID: {$row['schedule_id']}\n\n";
}

// Now test with deduplication tracking
echo "=== DEDUPLICATION TEST ===\n";
$result = $conn->query("
    SELECT et.*, eset.schedule_id
    FROM exam_types et
    JOIN exam_schedule_exam_types eset ON et.id = eset.exam_type_id
    WHERE eset.schedule_id = $scheduleId
");

$displayedTypes = [];
$dedupCount = 0;
while ($row = $result->fetch_assoc()) {
    if (!in_array($row['id'], $displayedTypes)) {
        $displayedTypes[] = $row['id'];
        $dedupCount++;
        echo "Displayed: {$row['name']}\n";
    } else {
        echo "SKIPPED (duplicate): {$row['name']}\n";
    }
}

echo "\nTotal after dedup: $dedupCount\n";

$conn->close();

try {
    $db = \Config\Database::connect();
    
    echo "\n=== CHECKING DATABASE STRUCTURE ===\n\n";
    
    // Check exam_schedules table structure
    echo "1. Table: exam_schedules\n";
    $fields = $db->getFieldData('exam_schedules');
    if ($fields) {
        foreach ($fields as $field) {
            echo "   - {$field->name}: {$field->type}" . ($field->null ? " (nullable)" : " (NOT NULL)") . "\n";
        }
    }
    
    // Check if exam_type_id column exists
    if ($db->fieldExists('exam_type_id', 'exam_schedules')) {
        echo "   ⚠️  WARNING: exam_type_id column STILL EXISTS!\n";
    } else {
        echo "   ✓ exam_type_id column removed successfully\n";
    }
    
    echo "\n2. Table: exam_schedule_exam_types\n";
    $fields = $db->getFieldData('exam_schedule_exam_types');
    if ($fields) {
        foreach ($fields as $field) {
            echo "   - {$field->name}: {$field->type}" . ($field->null ? " (nullable)" : " (NOT NULL)") . "\n";
        }
    } else {
        echo "   ✗ Table does not exist!\n";
    }
    
    echo "\n3. Table: exam_schedule_participants\n";
    $fields = $db->getFieldData('exam_schedule_participants');
    if ($fields) {
        foreach ($fields as $field) {
            echo "   - {$field->name}: {$field->type}" . ($field->null ? " (nullable)" : " (NOT NULL)") . "\n";
        }
    } else {
        echo "   ✗ Table does not exist!\n";
    }
    
    echo "\n=== DATA CHECK ===\n\n";
    
    // Check exam types
    $examTypes = $db->query("SELECT COUNT(*) as count FROM exam_types")->getRow();
    echo "Exam Types: {$examTypes->count}\n";
    
    // Check peserta
    $peserta = $db->query("SELECT COUNT(*) as count FROM users WHERE role = 'Peserta'")->getRow();
    echo "Peserta: {$peserta->count}\n";
    
    echo "\n✓ All checks complete!\n";
    
} catch (\Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
    echo "   File: " . $e->getFile() . "\n";
    echo "   Line: " . $e->getLine() . "\n";
}

