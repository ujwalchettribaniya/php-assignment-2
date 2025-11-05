<?php 
// Write a PHP program that prints numbers from 1-20 but skips even numbers. 
for ($i = 1; $i <= 20; $i++) { 
    // If the number is even, skip it
    if ($i % 2 == 0) continue; 
    // Otherwise, print the number
    echo $i . " "; 
} 
?>
