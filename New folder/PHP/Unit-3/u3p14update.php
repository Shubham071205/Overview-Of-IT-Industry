<?php
	include("connection.php");
	 $empid=$_POST["empid"];
	 $empname=$_POST["empname"];
	 $empsalary=$_POST["empsalary"];
	 $empaddress=$_POST["empaddress"];
	 $jobcode=$_POST["jobcode"];
	 $mobileno=$_POST["mobileno"];
	 
	if(!empty($empname))
	{
		$update_qty="update employee SET empname= '$empname', empsalary='$empsalary',empaddress='$empaddress',jobcode='$jobcode',mobileno='$mobileno' where empid=$empid";
		
		$update_res=mysqli_query($con,$update_qty);
		if($update_res)
		{
			header("location:u3p14.php");
		}
		else
		{
			header("location:u3p14form.php");
		}
	}
?>
	
	
	