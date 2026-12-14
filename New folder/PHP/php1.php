<?php
//write a php program to check whether the number entered is positiv/negative or zero entered by user.
$num=readline("enter the number to be checked");
//writeline($num);
if(!is_numeric($num))
	echo"enter a valid number";
elseif($nujm>0)
echo"the entered number $num is positive";
elseif($num<0)
echo"the entered number $num is negative";
else{
	echo"the entered number $num is zero";
}
?>