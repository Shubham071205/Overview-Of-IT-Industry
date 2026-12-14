<?php
include("connection.php");
$query = "select * from product where pro_Id IN(1,2,3)";
$res = mysqli_query($con,$query);
if($res)
{
	$num_rows = mysqli_num_rows($res);
}
	else{
		echo"Error: " . $con->error;
	}
if($num_rows>0)
{
	$update_qty="update product set pro_price=100 where pro_id in(1,2,3)";
	 $update_res=mysqli_query($con,$update_qty);
	 if($update_res)
	 {
		header("location:pract-7.php?msg=record updated suceessfully");
	 }
}
ELSE
{
	echo "no record found";
}
	$con->close();
	?>