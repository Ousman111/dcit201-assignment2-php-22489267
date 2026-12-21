<?php
declare(strict_types=1);

// Name: Ousmane Yakubu Sy
// Student ID: 22489267
// Question 1: Encapsulation Testing

require_once 'StudentRecord.php';

echo "===== STUDENT ACADEMIC RECORD =====\n\n";

// Create a student record.
$student = new StudentRecord("22489267", "Ousmane Yakubu Sy");

echo "Student ID: " . $student->studentId . "\n";
echo "Student Name: " . $student->getName() . "\n\n";

// Add valid course scores.
echo "ADDING VALID SCORES:\n";
var_dump($student->addScore("DCIT 201", 85.0));
var_dump($student->addScore("DCIT 202", 78.0));
var_dump($student->addScore("DCIT 203", 65.0));
var_dump($student->addScore("DCIT 204", 48.0));

// Test invalid scores.
echo "\nTESTING INVALID SCORES:\n";
var_dump($student->addScore("DCIT 205", 105.0));

// Test duplicate course.
echo "\nTESTING DUPLICATE COURSE:\n";
var_dump($student->addScore("DCIT 201", 90.0));

// Test badly formatted course code.
echo "\nTESTING BAD COURSE CODE:\n";
var_dump($student->addScore("dcit 206", 70.0));

// Display course count and average.
echo "\nACADEMIC SUMMARY:\n";
echo "Number of Courses: " . $student->getCourseCount() . "\n";
echo "Average Score: " . $student->getAverage() . "\n";

// Display grades.
echo "\nCOURSE GRADES:\n";
echo "DCIT 201: " . $student->getGrade("DCIT 201") . "\n";
echo "DCIT 202: " . $student->getGrade("DCIT 202") . "\n";
echo "DCIT 203: " . $student->getGrade("DCIT 203") . "\n";
echo "DCIT 204: " . $student->getGrade("DCIT 204") . "\n";
echo "DCIT 299: " . $student->getGrade("DCIT 299") . "\n";

// Test empty name rejection.
echo "\nTESTING EMPTY NAME:\n";
try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Rejected: " . $e->getMessage() . "\n";
}

// Test private scores access.
echo "\nTESTING PRIVATE SCORES:\n";
try {
    $student->scores;
} catch (Error $e) {
    echo "Access denied: " . $e->getMessage() . "\n";
}

// Test readonly student ID.
echo "\nTESTING READONLY STUDENT ID:\n";
try {
    $student->studentId = "12345678";
} catch (Error $e) {
    echo "Change rejected: " . $e->getMessage() . "\n";
}


// Test invalid student ID.
echo "\nTESTING INVALID STUDENT ID:\n";
try {
    $invalidStudent = new StudentRecord("1234567", "Test Student");
} catch (InvalidArgumentException $e) {
    echo "Rejected: " . $e->getMessage() . "\n";
}

// Test average when there are no scores.
echo "\nTESTING EMPTY ACADEMIC RECORD:\n";
$emptyStudent = new StudentRecord("12345678", "Test Student");
echo "Average with no scores: " . $emptyStudent->getAverage() . "\n";

echo "\n===== END OF TEST =====\n";
