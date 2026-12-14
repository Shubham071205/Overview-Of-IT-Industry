<?php
$num1=readline("Enter number1:");
$num2=readline("Enter number2:");

if(!is_numeric($num1)||!is_numeric($num2))
	echo "Enter a valid number:";
else{
	$Add=$num1+$num2;
	$Substract=$num1-$num2;
	$Multiply=$num1*$num2;
	echo "\n Addition of two numbers=".$Add;
	echo "\n Substraction of two numbers=".$Substract;
	echo "\n Multiplication of two numbers=".$Multiply;
}
?>	