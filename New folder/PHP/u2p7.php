<?php
//Write a php program that deletes duplicate values from array.
$colors = array("Red", "Green", "Blue", "Yellow", "Purple");
$nums=array(1,3,6,9,20,12,4,3,6,20);
echo "/n Array elements /n";
foreach ($nums as $num) {
 echo $num . "/n";
}
echo "/n";
echo "/n After deleting duplicate values from array: /n";
$uniqueno = array_unique($nums);
foreach ($uniqueno as $number)

{
echo $number."/n";
}
?>