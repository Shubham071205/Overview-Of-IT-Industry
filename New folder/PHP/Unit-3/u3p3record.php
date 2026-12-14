<?php
include("connection.php");
$sel_query="select * from product";
$res= mysqli_query($con,$sel_query);
?>
<html>
<head>
  <title>untitled document</title>
  </head>
  <body>
  <h3><a href="u3p3form.php">+add new record</a><h3>
  <table border="1">
  
  <tr>
       <th>product id</th>
	   <th>product name</th>
	   <th>product price</th>
	   <th>product quantity</th>
	   <th>product rate</th>
	   <th>Edit</th>
	   </tr>
	   <?php
	   while($row=mysqli_fetch_array($res))
	   {
		   ?>
	   <tr bgcolor="#FFCC33">
	   <td><?php echo $row["pro_id"]; ?></td>
	   <td><?php echo $row["pro_name"]; ?></td>
	   <td><?php echo $row["pro_price"]; ?></td>
	   <td><?php echo $row["qoh"]; ?></td>
	   <td><?php echo $row["rate"]; ?></td>
	   <td><?php echo "<a href=u3p3main.php?pid=$row[pro_id]>Edit</a>" ?>
	   </tr>
	   <?php } ?>
	   </table>
	   </form>
	   </body>
	   </html>
	   
	   