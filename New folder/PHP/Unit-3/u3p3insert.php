<?php
include('connection.php');
$productname=$_POST["pro_name"];
$price=$_POST["pro_price"];
$qoh=$_POST["pro_qoh"];
$rate=$_POST["pro_rate"];


if(!empty($productname) && !empty($price) && !empty($qoh) && !empty($rate))
{
$ins_query="insert into product(pro_name,pro_price,qoh,rate)
values('$productname','$price','$qoh','$rate')";
$res= mysqli_query($con,$ins_query);

if($res)
{
	ECHO "Record inserted successfully." ;
	header("localtion:u3p3record.php");
}
}

else{
	header("location:u3p3form.php?msg=please try again");
}
?>