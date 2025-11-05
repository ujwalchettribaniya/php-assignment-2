<?php
//Write a program that calculates factorial of a number using do-while loop.
$n = 5;
$fact = 1;
$i = 1;

do {
    $fact *= $i;
    $i++;
} while ($i <= $n);

echo "Factorial of $n is $fact";
?>
