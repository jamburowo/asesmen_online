<?php
// Simulate CodeIgniter environment
require __DIR__ . '/app/Models/ExamScheduleExamTypeModel.php';
require __DIR__ . '/app/Models/ExamScheduleParticipantModel.php';
require __DIR__ . '/vendor/autoload.php';

$model = new \App\Models\ExamScheduleExamTypeModel();
$scheduleId = 8;

echo "=== TESTING getExamTypesWithDetails($scheduleId) ===\n";
$examTypes = $model->getExamTypesWithDetails($scheduleId);

echo "Count: " . count($examTypes) . "\n";
foreach ($examTypes as $type) {
    echo "ID: {$type['id']}, Name: {$type['name']}, Duration: {$type['duration']}\n";
}
