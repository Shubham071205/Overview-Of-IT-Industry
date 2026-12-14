<?php
include("connection.php");
$db_createTable=" create table student
	(student_id int(8) unsigned auto_increment primary key,
	student_name varchar(30) not null,
	course_id int(20) not null,
	age int(50) not null,
	mobileno int(10))";
$query=mysqli_query($con,$db_createTable);
if($query){
	echo"<br> product table created succesfully";
	

}
else{
	echo"<br>  product table not created succesfully";
}
?>