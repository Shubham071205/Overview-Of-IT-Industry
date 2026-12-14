<?php
	include("connection.php");
	 $student_id=$_POST["txtstudent_id"];
	 $student_name=$_POST["txtstudent_name"];
	 $course_id=$_POST["txtcourse_id"];
	 $mobileno=$_POST["txtmobileno"];
	 
	 
	if(!empty($student_name))
	{
		$update_qty="update student SET student_id= '$student_id', student_name='$student_name',course_id='$course_id',mobileno='$mobileno' where student_id=$student_id";
		
		$update_res=mysqli_query($con,$update_qty);
		if($update_res)
		{
			header("location:u3p11.php");
		}
		else
		{
			header("location:u3p11form.php?msg=Please try again."");
		}
	}
	else
		{
			header("location:u3p11form.php?msg=Please try again.");
		}
?>