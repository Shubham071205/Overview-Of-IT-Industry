<?php

include("connection.php");

if(!empty($_POST["product_id"]))
{
	$pid=$_POST["product_id"];
	$delqty= "delete from product where pro_id=$pid";
	$res=mysqli_query($con,$delqty);
	if($res)
	{
		echo"record deleted succefully";
	}
	else
	{
		header("location:Unit2_deleteform.php");
	}
}	?>






<html>
    <head>
        <title>Untitled Document</title>
    </head>
    <body>
        <form action="<?php $_SERVER["PHP_SELF"];?>" method="post">
            <table>
                <caption>Product Update</caption>
                <tr>
                    <td><label>Product Name</label></td>
                    <td><select  name="pro_id">
                            <option value="">Please Select</option>
                             <?php
                             $products= "select * from product order by pro_id Asc";
                            $qry= mysqli_query($con,$products);
                            while($row_Search=mysqli_fetch_array($qry))
                            {?>
                                <option value="<?php echo $row_Search["pro_id"];?>"
                                     <?php if($row_Search["pro_id"]==$row_Search["pro_id"])
									 {echo "";}
										else{ echo "selected";}?> > 
                                     <?php echo $row_Search["pro_id"];?> 
                                </option>  
                            <?php }?>  
                        </select> 
                    </td>
                </tr>
                
                <tr>
                    <td colspan="2"><input type="submit" name="submit" value="delete">
                             
                    </td>
                </tr>
            </table>
        </form>
    </body>
</html>     
