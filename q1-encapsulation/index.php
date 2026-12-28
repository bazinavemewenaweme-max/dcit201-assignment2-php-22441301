<?php
declare(strict_types = 1);

// Student Name: [Wenaweme Bazinaveme]
// Student ID: [22441301]
// Question 1: Encapsulation - index

require_once"StudentRecord.php";
$record = new StudentRecord("22441301","Wenaweme Bazinaveme");

var_dump($record->addScore("DCIT 201", 85));
var_dump($record->addScore("MATH 121", 60));
var_dump($record->addScore("DCIT 101", 75));


// the inputs that will fail
var_dump($record->addScore("ENGL 101", 150));
var_dump($record->addScore("DCIT 201", 89));
var_dump($record->addScore("math 132", 85));


echo "Courses: " . $record->getCourseCount() . "<br>";
echo "Average: " . $record->getAverage() . "<br>";
echo "DCIT 201 grade: " . $record->getGrade("DCIT 201") . "<br>";
echo "MATH 121 grade: " . $record->getGrade("MATH 121") . "<br>";
echo "DCIT 101 grade: " . $record->getGrade("DCIT 101") . "<br>";
echo "math 132 grade: " . $record->getGrade("math 132") . "<br>";

try {
    $record->setName("   ");
    echo "Empty name was accepted<br>";
} catch (InvalidArgumentException $e) {
    echo "Empty name rejected: " . $e->getMessage() . "<br>";
}



try {
    var_dump($record->scores);
    echo "scores was accessible<br>";
} catch (Error $e) {
    echo "scores is private: " . $e->getMessage() . "<br>";
}

try {
    $record->studentId = "53535622";
    echo "studentId was changed<br>";
} catch (Error $e) {
    echo "studentId is readonly: " . $e->getMessage() . "<br>";
}