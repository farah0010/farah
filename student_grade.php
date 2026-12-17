<?php

// Abu's information
$name1 = "Abu";
$marks1 = 75;

// Raj's information
$name2 = "Raj";
$marks2 = 85;

// Calculate Abu's grade
if ($marks1 >= 80) {
    $grade1 = "A";
} elseif ($marks1 >= 70) {
    $grade1 = "B";
} elseif ($marks1 >= 60) {
    $grade1 = "C";
} elseif ($marks1 >= 50) {
    $grade1 = "D";
} else {
    $grade1 = "E";
}

// Calculate Raj's grade
if ($marks2 >= 80) {
    $grade2 = "A";
} elseif ($marks2 >= 70) {
    $grade2 = "B";
} elseif ($marks2 >= 60) {
    $grade2 = "C";
} elseif ($marks2 >= 50) {
    $grade2 = "D";
} else {
    $grade2 = "E";
}

// Display Abu's information
echo "Name: $name1<br>";
echo "Marks: $marks1<br>";
echo "Grade: $grade1<br><br>";

// Display Raj's information
echo "Name: $name2<br>";
echo "Marks: $marks2<br>";
echo "Grade: $grade2";

?>