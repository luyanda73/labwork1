<?php
// Program 3: Operators in PHP

$a = 10;
$b = 5;

echo "Addition: " . ($a + $b) . "<br>";
echo "Subtraction: " . ($a - $b) . "<br>";
echo "Multiplication: " . ($a * $b) . "<br>";
echo "Division: " . ($a / $b) . "<br>";

echo ($a > $b) ? "a is greater<br>" : "b is greater<br>";

if ($a > 0 && $b > 0) {
    echo "Both are positive numbers";
}
?>