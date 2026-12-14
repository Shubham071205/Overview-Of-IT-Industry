<?php
include("connection.php");
?>
<html>
 <head>
 <title>unititled document</title>
 </head>
 <body>
 <h1>delete student record</h1>
	<div style="float:right;width:250px;margin-right:100px;">
		<form action="unit3_10_studdel.php" method="post">
		<table>
		<tr>
		<td> <select name="stud_id">
				<option value="">please select</option>
				<?php
				 $stud="select * from student";
				 $qry=mysqli_query($con,$stud);
				 while($row_search=mysqli_fetch_array($qry))
				 {?>
				<option value="">please select</option>
			<option value="<?php echo $row_search
			["student_id"];?>">
			<?php echo $row_search["student_id"];?>
			</option>
				<?php }?>
				</select>
				</td>
				<td><input type="submit" name="submit" value="delete">
				</td>
				</tr>
				<h4> <?php if(isset($_GET["msg"]))
				{
					echo $_GET["msg"];
				}?>
				</h4>
				</table>
				</form>
				</div>
				</body>
</html>