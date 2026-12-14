<?php
include("connection.php");
$db_create="create database mydb";
$query=mysqli_query($con,$db_create);
if ($query)
{
	echo "database created sucssefully";
}
else
{
	echo "database not created";
}
?>