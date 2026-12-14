<?php
	include("connection.php");
	 $studId=$_POST["txtstudid"];
	 $addr=$_POST["address"];
	 
	if(!empty($addr))
	{
		$update_qty="UPDATE student SET stud_address='$addr' where student_id=$stuId";
		$update_res=mysqli_query($con,$update_qty);
		if($update_res)
		{
			header("location:u3_9_student_record.php");
		}
		else
		{
			header("location:u3_9studenteditform.php");
		}
	}
?>
	
	
	