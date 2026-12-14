<?php
include("connection.php");
$db_create="create databaseb db-1";
$query=aysqli_query($con,$db_create);
if ($query)
{
	echo "database created sucssefully";
}
else
{
	echo "database not created";
}
?>