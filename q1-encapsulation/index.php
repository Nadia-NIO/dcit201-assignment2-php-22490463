<?php
// Name: Ibrahim Nadia Olabimpe
// Student ID: 22490463
// Question: 1 - Encapsulation
declare(strict_types=1);

require_once "StudentRecord.php";

echo "===== STUDENT ACADEMIC RECORD =====\n\n";

$student = new StudentRecord("22490463", "Ibrahim Nadia Olabimpe.");

echo "Student ID: " . $student->studentId . "\n";
echo "Student Name: " . $student->getName() . "\n\n";

echo "===== ADDING SCORES =====\n";

echo "DCIT 201: ";
var_dump($student->addScore("DCIT 201", 85));

echo "DCIT 203: ";
var_dump($student->addScore("DCIT 203", 76));

echo "DCIT 211: ";
var_dump($student->addScore("DCIT 211", 63));

echo "\n===== TESTING INVALID SCORES =====\n";

echo "Score above 100: ";
var_dump($student->addScore("DCIT 207", 120));

echo "Duplicate course: ";
var_dump($student->addScore("DCIT 201", 90));

echo "Bad course code: ";
var_dump($student->addScore("dcit 209", 80));

echo "\n--- ACADEMIC SUMMARY ---\n";

echo "Number of courses: " . $student->getCourseCount() . "\n";
echo "Average score: " . $student->getAverage() . "\n";

echo "\n---- COURSE GRADES ----\n";

echo "DCIT 201 Grade: " . $student->getGrade("DCIT 201") . "\n";
echo "DCIT 203 Grade: " . $student->getGrade("DCIT 203") . "\n";
echo "DCIT 211 Grade: " . $student->getGrade("DCIT 211") . "\n";
echo "DCIT 210 Grade: " . $student->getGrade("DCIT 210") . "\n";

echo "\n===== TESTING ENCAPSULATION =====\n";

try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Empty name rejected: " . $e->getMessage() . "\n";
}

try {
    echo $student->scores;
} catch (Error $e) {
    echo "Private scores cannot be accessed from outside the class.\n";
}

try {
    $student->studentId = "87654321";
} catch (Error $e) {
    echo "Student ID cannot be changed because it is readonly.\n";
}

echo "\n ... TESTING COMPLETE ...\n";
