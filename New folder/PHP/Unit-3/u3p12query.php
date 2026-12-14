<?php

include("connection.php");
$empid=$_POST["txtempid"];
$name=$_POST["txtempname"];

//echo "name is : ". $name;

if(!empty($name))
{
	echo "name is : ". $name;
	$updateqty= "update employee set empname='$name' where empid=$empid";
	$res=mysqli_query($con,$updateqty);
	if($res)
	{
		header("location:u3p12.php");// "record update succefully";
	}
	else
	{
		header("location:u3p12edit.php");
	}
}	?>
