<?php
include("connection.php");
$db_createTable="create table product
	(pro_id int(3) unsigned auto_increment primary key,
	pro_name varchar(30) not null,
	pro_price float(5,2) not null,
	qoh int(5) not null,
	rate float(5,2) not null)";
$query=mysqli_query($con,$db_createTable);
if($query){
	echo"<br> product table created succesfully";
	

}
else{
	echo"<br>  product table not created succesfully";
}
?>