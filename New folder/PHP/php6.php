<?php
//create an array with 5 elements . Find and display minimum and maximum value from the 
//array.
$nums=array(1,3,6,9,20,12,4);
echo "Array elements \n";
foreach ($nums as $num) {
 echo $num . "\n";
}
$min = min($nums);
$max= max($nums);
echo " The maximum value is : " . $max;
echo "\n The minimum value is : ". $min ;
?>