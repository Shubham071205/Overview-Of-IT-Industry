<?php
//write a php program that prints fibonacci series till the numbert entered by user
$first_num=0;
$second_num=1;
$n=readline("enter the last number for series:");
echo"fibonacci series:$first_num,$second_num";
for($i=2;$i<$n;$i++)
{
	$next_num=$first_num+$second_num;
	echo",$next_num";
	$first_num=$second_num;
	$second_num=$next_num;
}