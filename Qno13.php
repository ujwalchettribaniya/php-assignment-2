<?php
//Write a PHP program that reads 10 numbers and stops input when a negative number is entered.
$numbers = array();
for ($i = 1; $i <= 10; $i++) {

 echo "Enter number $i: ";
 $handle = fopen("php://stdin", "r");
 $num = (int)trim(fgets($handle));
 if ($num < 0) {
 echo "Negative number entered. Stopping input.\n";
 break;
 }
 $numbers[] = $num;
}
echo "Numbers entered: " . implode(", ", $numbers) . "\n";
?>
