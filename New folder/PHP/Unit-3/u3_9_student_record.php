<?php
include("connection.php");
$sel_query="select * from student";
$res=mysqli_query($con,$sel_query);
?>
<html>
<body>
<h1>student record</h1>
<table border="1">
	<tr>
		<th>student id</th>
		<th>student name</th>
		<th>student address</th>
		<th>student age</th>
		<th>student cource</th>
		<th>student mobileno</th>
		<th>edit</th>
	</tr>
	<?php
	while($row=mysqli_fetch_array($res))
	{?>
	<tr bgcolor="pink">
		<td><?php echo $row["student_id"];?></td>
		<td><?php echo $row["student_name"];?></td>
		<td><?php echo $row["address"];?></td>
		<td><?php echo $row["age"];?></td>
		<td><?php echo $row["course_id"];?></td>
		<td><?php echo $row["mobileno"];?></td>
		<td><?php echo "<a href=unit3_9studenteditform.php?studentid=$row[student_id]>edit</a>"?></td>
	</tr>
	<?php } ?>	
</table>
</body>
</html>