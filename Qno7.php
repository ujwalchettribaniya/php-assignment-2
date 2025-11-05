<?php
//Write a PHP program to print even numbers between 1 and 20 using do...while.

$num = 1;

do {
    if ($num % 2 == 0) {
        echo $num . " ";
    }
    $num++;
} while ($num <= 20);
?>
