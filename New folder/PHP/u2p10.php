<?php  
//Create an array $sub,assign five elements to it and display the elements assigned using for 
loop 
// and foreach statement 
$sub=array(1,2,3,4,5,56,67,88,98); 
print_r($sub); 
$cnt = count($sub); 
echo "<br> array length:  ". $cnt; 
for($i=0;$i<$cnt;$i++) 
{ 
echo "<br> arr[".$i."] =" . $sub[$i]; 
} 
echo "<br> <b>using foreach loop </b>"; 
foreach($sub as $val) 
{ 
echo "<br>".$val ; 
} 
echo "<br> with mix datatype"; 
$m =array("banana",1, 33.67,'M'); 
echo "<br>"; 
print_r($m); 
for($i=0;$i<count($m);$i++) 
{ 
echo "<br> arr[".$i."] =" . $m[$i]; 
} 
echo "<br> <b>using foreach loop </b>"; 
foreach($m as $val) 
{ 
echo "<br>".$val ; 
} 
?> 