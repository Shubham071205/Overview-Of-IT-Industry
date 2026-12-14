<?php
include("connection.php");
if(!empty($_POST["pro_id"]))
{
	$search=$_POST["pro_id"];
	$sel_query="select * from product where pro_id=$search";
	$res=mysqli_query($con,$sel_query);
}
else
{
	$sel_query="select * from product";
	$res=mysqli_query($con,$sel_query);
}

?>
<html>
    <head>
        <title>Untitled Document</title>
    </head>
    <body>
	<div style="folat:right;width:250px;margin-right:100px;">
        <form action="<?php $_SERVER["PHP_SELF"];?>"method="POST">
            <table>
                <tr>
                    <td><label>Product id</label></td>
                    <td><select  name="pro_id">
                            <option value="">Please Select</option>
                            <?php
								$products= "select * from product";
								$qry= mysqli_query($con,$products); 
								while($row_Search=mysqli_fetch_array($qry))
                            {?>
							<option value="<?php echo $row_Search["pro_id"];?>">
								<?php echo $row_Search["pro_id"];?>
							</option>  
                            <?php }?>  
                        </select> 
                    </td>
                    <td><input type="submit" name="search" value="search">
                    </td>
                </tr>
			</table>
        </form>
	</div>
			<div style="margin-top:40px; margin-left:50px;float:left;">
        <table border="1">
               
                <tr>
                    <th>product id</th>
                    <th>product name</th>
                    <th>product price</th>
                    <th>product qoh</th>
				    <th>product rate</th>
                    <th>Edit</th>
                </tr>
                <?php
                    while ($row=mysqli_fetch_array($res))
                    { ?>
                        <tr bgcolor="#FFCC33">
                        <td><?php echo $row["pro_id"]; ?></td>
                        <td><?php echo $row["pro_name"]; ?></td>
                        <td><?php echo $row["pro_price"]; ?></td>
                        <td><?php echo $row["qoh"]; ?></td>
						<td><?php echo $row["rate"]; ?></td>
                         </tr>
                    <?php }  ?>
             </table>
		</div>
    </body>
</html>     
