<?php
//Write a PHP program to print prime numbers between 1 and 50.
for ($num = 2; $num <= 50; $num++) {
 $prime = true;
 for ($i = 2; $i <= $num/2; $i++) {
 if ($num % $i == 0) {
 $prime = false;
 break;
 }
 }
 if ($prime) echo $num . " ";
}
?>
