<?php 
include("connection.php");
$empid=$_GET["empid"];
echo "empid=".$empid;

$sel_emp ="select * from employee where empid =$empid";
	
	$res=mysqli_query($con,$sel_emp);
	$row=mysqli_fetch_array($res);
	$empname=$row["empname"];



if(isset($_GET["msg"]))
{                         
    echo $_GET["msg"];
}
?>

<html>
    <head>
        <title>name update</title>
    </head>
    <body>
        <form action="u3p12query.php" method="POST">
            <table>
                <caption>employee name Update</caption>
                <tr>
                    <td><label> employee id</label></td>
                    <td><input type="text" name="txtempid" value= "<?php echo $empid;?>"></td>
                </tr>
                <tr>
                    
                    <td><label for="empname">name</label></td>
                    <td><input type="text" name="txtempname" value="<?php echo $empname; ?>"></td>
                </tr>
                <tr>
                    <td colspan="2"><input type="submit" name="submit" value="update">
                             
                    </td>
                </tr>
            </table>
        </form>
    </body>
</html>     
