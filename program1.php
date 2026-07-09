<?php
// Name: Your Name
// Subject: PHP
// Assignment: PHP Programs

echo "<h3>1. Previous Semester Result</h3>";
define("COLLEGE_NAME", "ABC College");
$student_name = "John";
$subject1 = 75;
$subject2 = 80;
$subject3 = 65;
$total = $subject1 + $subject2 + $subject3;
$percentage = $total / 3;

echo "College: " . COLLEGE_NAME . "<br>";
echo "Student Name: " . $student_name . "<br>";
echo "Total Marks: " . $total . "<br>";
echo "Percentage: " . $percentage . "%<br>";

if ($percentage >= 50) {
    echo "Result: PASS<br>";
} else {
    echo "Result: FAIL<br>";
}

echo "<hr>";

echo "<h3>2. Maximum and Minimum</h3>";
$a = 10;
$b = 25;
$c = 5;
echo "Numbers: $a, $b, $c <br>";
echo "Maximum: " . max($a, $b, $c) . "<br>";
echo "Minimum: " . min($a, $b, $c) . "<br>";

echo "<hr>";

echo "<h3>3. Operators in PHP</h3>";
$x = 10;
$y = 5;
echo "Addition: " . ($x + $y) . "<br>";
echo "Subtraction: " . ($x - $y) . "<br>";
echo "Multiplication: " . ($x * $y) . "<br>";
echo "Division: " . ($x / $y) . "<br>";
echo ($x > $y) ? "x is greater<br>" : "y is greater<br>";

if ($x > 0 && $y > 0) {
    echo "Both are positive numbers<br>";
}

echo "<hr>";

echo "<h3>4. Current Month</h3>";
$month = date("n");

// if-else
if ($month == 1) {
    echo "January<br>";
} elseif ($month == 2) {
    echo "February<br>";
} elseif ($month == 3) {
    echo "March<br>";
} else {
    echo "Other Month<br>";
}

// switch
switch ($month) {
    case 1:
        echo "January";
        break;
    case 2:
        echo "February";
        break;
    case 3:
        echo "March";
        break;
    default:
        echo "Other Month";
}

echo "<hr>";

echo "<h3>5. Print 5 to 10</h3>";
echo "Using For Loop:<br>";
for ($i = 5; $i <= 10; $i++) {
    echo $i . " ";
}

echo "<br>Using ForEach Loop:<br>";
$arr = range(5, 10);
foreach ($arr as $num) {
    echo $num . " ";
}
?>