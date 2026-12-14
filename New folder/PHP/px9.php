<?php
$output;
$num=readline("Enter the number:");
if(!is_numeric($num))
	echo"Enter a valid number";
else{
	echo"the even number are:";
	
	for($i=1;$i<=$num;$i++)
	{
		if($i%2==0)
			$output=$i.",";
	}
}
$output=rtrim($output,",");
echo $output;
?>