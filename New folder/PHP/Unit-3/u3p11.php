<?php
include("connection.php");
$sel_query="select * from student";
$res=mysqli_query($con,$sel_query);
?>
<html>
<head>
  <title>untitled document</title>
  </head>
  <body>
  <h3><a href="">+add new record</a><h3>
  <table border="50">
  
  <tr>
       <th>student_id</th>
	   <th>student_name</th>
	   <th>course_id</th>
	   <th>mobileno</th>
	   
	   <th>Edit</th>
	   </tr>
	   <?php
	   while($row=mysqli_fetch_array($res))
	   {
		   ?>
	   <tr bgcolor="#FFCC33">
	   <td><?php echo $row["student_id"]; ?></td>
	   <td><?php echo $row["student_name"]; ?></td>
	   <td><?php echo $row["course_id"]; ?></td>
	   <td><?php echo $row["mobileno"]; ?></td>
	   
	   <td><?php echo "<a href=u3p11form.php?sid=$row[student_id]>Edit</a>" ?>
	   </tr>
	   <?php } ?>
	   </table>
	   </form>
	   </body>
	   </html>
	   
	   