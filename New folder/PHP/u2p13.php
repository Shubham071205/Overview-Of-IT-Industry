<?php 
//write  a program in php to sort the array of given 5 numbersin ascending and descinding 
order. 
$arr =  array(11,4,23,3,12,59,2,34); 
//echo "Before sorting an array <br>"; 
echo nl2br("\nBefore sorting an array\n"); 
for ($i=0;$i<count($arr);$i++) 
{ 
echo "arr[$i]=".$arr[$i]."\n"; 
} 
for($i=0;$i<count($arr);$i++) 
{ 
for($j=$i+1;$j<count($arr);$j++) 
{ 
if($arr[$i]>$arr[$j]) 
{ 
$temp=$arr[$i]; 
$arr[$i]=$arr[$j]; 
$arr[$j]=$temp; 
} 
} 
} 
echo "\nAfter sorting an array in Assending \n"; 
for($i=0;$i<count($arr);$i++) 
{ 
echo $arr[$i]."\n"; 
} 
for($i=0;$i<count($arr);$i++) 
{ 
for($j=$i+1;$j<count($arr);$j++) 
{ 
if($arr[$i]<$arr[$j]) 
{ 
$temp=$arr[$i]; 
$arr[$i]=$arr[$j]; 
$arr[$j]=$temp; 
} 
} 
} 
echo "After sorting an array in Descending <br>"; 
for ($i=0;$i<count($arr);$i++) 
{ 
echo $arr[$i]."\n"; 
} 
?> 