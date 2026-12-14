<?php 
include("connection.php");
$empid=$_GET["eid"];
echo "</br></br>";
echo "empid".$empid;

$sel_emp="select * from employee where empid =$empid";
	
	$res=mysqli_query($con,$sel_emp);
	echo "</br></br>";
	print_r($res);
	echo "</br></br>";
	
	$row=mysqli_fetch_array($res);
	
	print_r($row);
	$ename=$row["empname"];
	$esalary=$row["empsalary"];
	
	
	$address=$row["empaddress"];
	$ejobcode=$row["jobcode"];
	$emobileno=$row["mobileno"];
	

if(isset($_GET["msg"]))
{                         
    echo $_GET["msg"];
}
?>


<html>
<head>
	<title>employee table edit</title>
<body>
	<form action="u3p14update.php" method="post">
	<table>
                <caption>employee edit info</caption>
                <tr>
				<td><label for="empid">employee id</label></td>
				    <td><input type="number" name="empid" value= "<?php echo $empid;?>" readonly></td>
				</tr>
                <tr>
                    <td><label>employee name</label></td>
				    <td><input type="text" name="empname" value="<?php echo $ename; ?>"></td>
                </tr>
				<tr>
				<td><label>employee salary</label></td>
				    <td><input type="text" name="empsalary" value="<?php echo $esalary;?>"></td>
				</tr>
				<tr>
					<td><label>employee address</label></td>
				    <td><input type="text" name="empaddress" value="<?php echo $address;?>"></td>
				</tr>
				<tr>
					<td><label>employee jobcode</label></td>
				    <td><input type="text" name="jobcode" value="<?php echo $ejobcode;?>"></td>
				</tr>
				<tr>
					<td><label>employee mobileno</label></td>
				    <td><input type="text" name="mobileno" value="<?php echo $emobileno;?>"</td>
				</tr>
				
				<tr>
                    <td colspan="2"><input type="submit" name="submit" value="update">
                             
                    </td>
                </tr>
    </table>
    </form>
</body>
</html>     
				
					