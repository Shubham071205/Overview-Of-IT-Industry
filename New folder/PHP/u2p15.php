<html> 
<head> 
<title>Practical-15</title> 
</head> 
<body> 
<form name="concatstring" action= "" method="post">  
Fname : <input type="text" name = "fname" id="firstname"><br> 
Lname : <input type="text" name = "lname" id="lastname"><br> 
<input type = "submit" name="submit" value="submit">  
</form> 
</body> 
</html> 

<?php  
//Create two functions in php, parameterized and non paramterized for implementing string 
//concatenation operation 
function string_cat() 
{ 
$fname=$_POST["fname"]; 
$lname=$_POST["lname"]; 
$FullName= $fname. "  " .$lname; 
echo $FullName ."<br>"; 
} 
string_cat(); 
function str_cat($fname,$lname) 
{ 
$FullName= $fname." ".$lname; 
echo $FullName; 
}  
str_cat($_POST["fname"],$_POST["lname"]); 
?> 