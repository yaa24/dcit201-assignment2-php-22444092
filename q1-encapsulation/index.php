
<?php
declare(strict_types=1);

// Name: NANA YAA BOADIWAA ATAKORA | Student ID: 22444092 | Question 1

require_once 'StudentRecord.php';

$ugstudent = new StudentRecord("22454092", "  Konadu Owusu-Mensah ");
echo "Student: " . $ugstudent->getName() . " (ID: " . $ugstudent->studentId . ")\n\n";


echo "--- Adding Valid Scores ---\n";
echo "DCIT 201 (84.5): " . ($ugstudent->addScore("DCIT 201", 84.5) ? "Added" : "Rejected") . "\n";
echo "DCIT 203 (71.0): " . ($ugstudent->addScore("DCIT 203", 71.0) ? "Added" : "Rejected") . "\n";
echo "MATH 223 (58.0): " . ($ugstudent->addScore("MATH 223", 58.0) ? "Added" : "Rejected") . "\n\n";


echo "--- Testing Rejected Scores ---\n";
echo "Score above 100 (105): " . ($ugstudent->addScore("STAT 201", 105) ? "Added" : "Rejected") . "\n";
echo "Duplicate course (DCIT 201): " . ($ugstudent->addScore("DCIT 201", 90) ? "Added" : "Rejected") . "\n";
echo "Bad format (dcit201): " . ($ugstudent->addScore("dcit201", 80) ? "Added" : "Rejected") . "\n\n";


echo "--- Summary & Grades ---\n";
echo "Courses Count: " . $ugstudent->getCourseCount() . "\n";
echo "Average Score: " . $ugstudent->getAverage() . "\n";
echo "Grade for DCIT 201: " . $ugstudent->getGrade("DCIT 201") . "\n";
echo "Grade for MATH 223: " . $ugstudent->getGrade("MATH 223") . "\n";
echo "Grade for unregistered course (PHYS 101): " . $ugstudent->getGrade("PHYS 101") . "\n\n";


echo "--- Testing Encapsulation & Errors ---\n";


try {
    $ugstudent->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Empty name error caught: " . $e->getMessage() . "\n";
}


try {
    echo $ugstudent->scores["DCIT 201"];
} catch (Error $e) {
    echo "Private property error caught: " . $e->getMessage() . "\n";
}


try {
    $ugstudent->studentId = "11111111";
} catch (Error $e) {
    echo "Readonly property error caught: " . $e->getMessage() . "\n";
}
