<?php 
include("connection.php");
$studid = $_GET["studentid"];
echo "HELLO".$studid;



$sel_stud ="select * from student where student_id =$studid";
	
	$res=mysqli_query($con,$sel_stud);
	$row=mysqli_fetch_array($res);
	$address=$row["address"];

if(isset($_GET["msg"]))
{                         
    echo $_GET["msg"];
}
?>

<html>
    <head>
        <title>address update</title>
    </head>
    <body>
        <form action="unit3_9_studentupdate.php" method="post">
            <table>
                <caption>student address Update</caption>
                <tr>
                    <td><label>student id</label></td>
                    <td><input type="text" name="txtstudentid" value= "<?php echo $studid;?>"></td>
                </tr>
                <tr>
                    
                    <td><label for="address">address</label></td>
                    <td><input type="text" name="addressval" value="<?php echo $address; ?>"></textarea></td>
                </tr>
                <tr>
                    <td colspan="2"><input type="submit" name="submit" value="update">
                             <input type="reset" name="reset" value="reset">
                    </td>
                </tr>
            </table>
        </form>
    </body>
</html>     
