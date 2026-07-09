<?php
// Program 5: Print 5 to 10 using For and ForEach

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