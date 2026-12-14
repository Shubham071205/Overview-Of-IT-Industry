<?php
//create an associative array and display its elements. 
$person = array( 
"name" => "Alice", 
"age" => 30, 
"city" => "New York" 
); 
// Display elements 
foreach ($person as $key => $value) { 
echo "$key: $value<br>"; 
} 
$carlist = array( 
"ertiga"=>90000, 
"i20"=>60000, 
"scorpio"=>100000 
); 
echo $carlist["ertiga"]. "</br>"; 
echo $carlist["i20"]. "</br>"; 
echo $carlist["scorpio"]; 
?> 