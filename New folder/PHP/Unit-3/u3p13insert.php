<?php
include('connection.php');
$productid=$_POST["pro_id"];
$name=$_POST["pro_name"];
$qoh=$_POST["qoh"]; 
$price=$_POST["pro_price"];

ECHO $productid;
ECHO $name;
ECHO $qoh;
ECHO $price;

if(!empty($productid) && !empty($name) && !empty($qoh) && !empty($price))
{
	
	ECHO "hello";
$ins_query="insert into product(pro_id,pro_name,qoh,pro_price)
values('$productid','$name','$qoh','$price')";
$res= mysqli_query($con,$ins_query);

if($res)
{
	ECHO "Record inserted successfully." ;
	header("localtion:u3p13insert.php");
}
}

else{
	header("location:u3p13.php?msg=please try again");
}
?>