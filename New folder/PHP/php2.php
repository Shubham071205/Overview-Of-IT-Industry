<?php
//write php program to find max number the two number enter by user
$num1=readline("enter number1: ");
$num2=readline("enter number2: ");
if(!is_numeric($num1) || !is_numeric($num2))
	echo "enter a valid number";
elseif ($num1 > $num2)
echo "number1 $num1 is greater than number2";
else
	echo"number2 $num2 is greater than number1";
?>