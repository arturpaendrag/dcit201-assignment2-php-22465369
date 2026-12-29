<?php
declare(strict_types=1);

/**
 * Name: Midodzi Emmanuel Mawuli
 * Student ID: 22465369
 * Question: 1 - Test Program
 */

require_once __DIR__ . '/StudentRecord.php';

echo "=== Question 1: Student Academic Record ===\n\n";

$student = new StudentRecord('10987654', '  Kwame Mensah  ');
echo "Created record for: {$student->getName()} (ID: {$student->studentId})\n";

// Empty record average
echo "Initial average (no scores): " . $student->getAverage() . "\n\n";

// Add valid scores
echo "Adding valid scores:\n";
var_dump($student->addScore('DCIT 201', 84.5)); // true
var_dump($student->addScore('DCIT 203', 72));   // true
var_dump($student->addScore('MATH 223', 66));   // true
var_dump($student->addScore('STAT 221', 42));   // true

// Rejected additions
echo "\nRejecting invalid scores/codes:\n";
echo "Score above 100: ";
var_dump($student->addScore('DCIT 205', 105));  // false
echo "Duplicate course: ";
var_dump($student->addScore('DCIT 201', 90));   // false
echo "Badly formatted course code: ";
var_dump($student->addScore('dcit201', 75));    // false

// Stats & grades
echo "\nCourse count: " . $student->getCourseCount() . "\n";
echo "Average score: " . $student->getAverage() . "\n";
echo "DCIT 201 grade: " . $student->getGrade('DCIT 201') . "\n";
echo "DCIT 203 grade: " . $student->getGrade('DCIT 203') . "\n";
echo "MATH 223 grade: " . $student->getGrade('MATH 223') . "\n";
echo "STAT 221 grade: " . $student->getGrade('STAT 221') . "\n";
echo "UNKN 999 grade: " . $student->getGrade('UNKN 999') . "\n\n";

// Test empty name rejection
try {
    $student->setName('   ');
} catch (InvalidArgumentException $e) {
    echo "Caught expected exception (empty name): {$e->getMessage()}\n";
}

// Test accessing private $scores from outside
try {
    $scores = $student->scores;
} catch (Error $e) {
    echo "Caught expected error (accessing private \$scores): {$e->getMessage()}\n";
}

// Test modifying readonly $studentId
try {
    $student->studentId = '11223344';
} catch (Error $e) {
    echo "Caught expected error (modifying readonly \$studentId): {$e->getMessage()}\n";
}