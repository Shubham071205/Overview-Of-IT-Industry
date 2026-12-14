<?php 
include("connection.php");

$pro_id=$_GET["pid"]; // this id is come from unit2_4_product_record.php page querystring;
$sel_product = "select * from Product where Pro_Id = $pro_id ";

$res_product = mysqli_query($con,$sel_product);
$row=mysqli_fetch_array($res_product);

$pid=$row["pro_id"];//get record from database and save in variable.
$pname	=$row["pro_name"];
$rate = $row["rate"];

if(isset($_GET["msg"]))
{                         
    echo $_GET["msg"];
}
?>

<html>
    <head>
        <title>Untitled Document</title>
    </head>
    <body>
        <form action="u3p3update.php" method="POST">
            <table>
                <caption>Product Update</caption>
                <tr>
                    <td><label>Product Name</label></td>
                    <td><select  name="pro_id">
                            <option value="">Please Select</option>
                             <?php
                             $products= "select * from product order by Pro_name Asc";
                            $qry= mysqli_query($con,$products);
                            while($row_Search=mysqli_fetch_array($qry))
                            {?>
                                <option value="<?php echo $row_Search["pro_id"];?>"
                                     <?php if($row_Search["pro_id"]==$pid) 
									 {echo "selected";}
										else{ echo "";}?> > 
                                     <?php echo $row_Search["pro_name"];?> 
                                </option>  
                            <?php }?>  
                        </select> 
                    </td>
                </tr>
                <tr>
                    
                    <td><label for="rate">rate</label></td>
                    <td><input type="text" name="rate" value="<?php echo $rate; ?>"></td>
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
