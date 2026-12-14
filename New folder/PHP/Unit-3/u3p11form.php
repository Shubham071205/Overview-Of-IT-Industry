<?php 
include("connection.php");
$student_id=$_GET["sid"];
echo "</br></br>";
echo "student_id".$student_id;

$sel_stud="select * from student where student_id =$student_id";
	
	$res=mysqli_query($con,$sel_stud);
	echo "</br></br>";
	
	
	
	$row=mysqli_fetch_array($res);
	
	
	$sid=$row["student_id"];
	$sname=$row["student_name"];
	
	
	$cid=$row["course_id"];
	
	$mobileno=$row["mobileno"];
	

if(isset($_GET["msg"]))
{                         
    echo $_GET["msg"];
}
?>


<html>
<head>
	<title>student table edit</title>
<body>
	<form action="u3p11update.php" method="post">
	<table>
                <caption>student edit info</caption>
                <tr>
				<td><label for="empid">student id</label></td>
				    <td><input type="number" name="txtstudent_id" value= "<?php echo $sid;?>" readonly></td>
				</tr>
                <tr>
                    <td><label>student name</label></td>
				    <td><input type="text" name="txtstudent_name" value="<?php echo $sname; ?>"></td>
                </tr>
				<tr>
				<td><label>student course id</label></td>
				    <td><input type="number" name="txtcourse_id" value="<?php echo $cid;?>"></td>
				</tr>
				<tr>
					<td><label>student mobileno</label></td>
				    <td><input type="number" name="txtmobileno" value="<?php echo $mobileno;?>"></td>
				</tr>
				
				
				<tr>
                    <td colspan="2"><input type="submit" name="submit" value="update">
                             
                    </td>
                </tr>
    </table>
    </form>
</body>
</html>     
				
					