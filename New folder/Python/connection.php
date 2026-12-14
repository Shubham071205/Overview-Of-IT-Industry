<?php
	//error_reporting("e_all"):
	$host="localhost";
	$user="root";//"sem6";
	$pass="";//"kbca1234"
	
	$con=mysqli_connect($host,$user,$pass);
	
	if($con)
	{
		echo "connection establish";
	}
	else
	{
		echo"connection not establish";
	}
?>