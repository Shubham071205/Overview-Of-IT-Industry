<?php  
// write a program to count the total number of times a specific value appeares in an array. 
$cnt=0; 
$match=21; 
$arr=array(1,3,5,3,6,7,87,34,21,12,21); 
//$arr =array (1,3,22,1,4,35,21,1,5,33); 
for($i=0;$i<count($arr);$i++) 
{ 
if($arr[$i]==$match) 
$cnt++; 
} 
echo $match. " found ".$cnt. " times"; 
?> 