<?php
include("connection.php");

if(!empty($_POST["stud_id"]))
{
	$delrec=$_POST["stud_id"];
	$sel_query="delete from student where student_id=$delrec";
	$res=mysqli_query($con,$sel_query);
	if($res)
	{
		header("location:u3_10_studdelform.php? msg=record deleted successfully");
	}
}
	else
	{
		echo "please try again";
	}
?>