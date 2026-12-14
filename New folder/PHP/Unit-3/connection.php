<?php
	//error_reporting("e_all"):
	$host="localhost";
	$user="sem6";
	$pass="kbca1234";
	$dbname= "mydb";//"product_details";//"mydb";
	
	$con=mysqli_connect($host,$user,$pass,$dbname);
	
	if($con)
	{
		echo "connection establish";
	}
	else
	{
		echo "connection not establish";
	}
?>