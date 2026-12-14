<?php
include("connection.php");
$sel_query="select * from employee";
$res= mysqli_query($con,$sel_query);
?>
<html>
<head>
  <title>untitled document</title>
  </head>
  <body>
  <h3><a href="">+add new record</a><h3>
  <table border="1">
  
  <tr>
       <th>empid</th>
	   <th>empname</th>
	   <th>empsalary</th>
	   <th>empadress</th>
	   <th>Edit</th>
	   </tr>
	   <?php
	   while($row=mysqli_fetch_array($res))
	   {
		   ?>
	   <tr bgcolor="#FFCC33">
	   <td><?php echo $row["empid"]; ?></td>
	   <td><?php echo $row["empname"]; ?></td>
	   <td><?php echo $row["empsalary"]; ?></td>
	   <td><?php echo $row["empaddress"]; ?></td>
	  
	   <td><?php echo "<a href=u3p12edit.php?empid=$row[empid]>Edit</a>" ?>
	   </tr>
	   <?php } ?>
	   </table>
	   </form>
	   </body>
	   </html>
	   
	   