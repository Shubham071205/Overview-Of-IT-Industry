<?php
//write a php program to accecpt a number from user and find its squre and cube.
$num=readline("enter the number:");
if(!is_numeric($num)){
	echo "enter a valid number\n";
}
elseif($num>0)
{
	$squre=$num*$num;
	$cube=$num *$num*$num;
	echo "squre of number is:".$squre;
	echo "\n cube of number is:".$cube;
}
?>