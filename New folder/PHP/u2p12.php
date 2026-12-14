<?php 
//Write a program in php to demonstrate the use of multidimentional array. 
$shop = array("mobile"=>array("samsung"=>"m12","mi"=>"note9Pro","apple"=>"i16") 
,"laptop"=>array("Dell"=>"insp12","HP"=>"hp220","Lenovo"=>"z234")); 
echo $shop["mobile"]["samsung"]."<br>"; 
echo $shop["mobile"]["mi"]."<br>"; 
echo $shop["laptop"]["Lenovo"]."<br>"; 
echo $shop["laptop"]["Dell"]."<br>"; 
//display output with foreach loop 
foreach($shop as $key=>$val) 
{ 
echo "<br>[".$key."]=".$val; 
}  
?> 
