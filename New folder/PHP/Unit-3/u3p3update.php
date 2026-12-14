<?php
include('connection.php');

$pro_id=$_POST["pro_id"]; 
//$qoh=$_post["pro_qoh"];
$rate=$_POST["rate"];

echo "rate".$rate;

$newrate=($rate *5)/100+$rate;
echo "newrate".$newrate;

if(!empty($rate))
{
	echo  "newrate ".$newrate;
	$update_qty="update product set rate=$newrate where pro_id=$pro_id";
	$update_res=mysqli_query($con,$update_qty);
	
	if($update_res)
	{
		header("location:u3p3record.php");
	}
}

else
{
		header("location:u3p3main.php?msg=please try again");
}
?>