<!--create a function that acceot 3 numbers as a parameters and chack whrther the sum of 3 number is prime or not. note:input should be collected from the user using html page
<!DOCTYPE HTML>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport"content="widh=device-width,initial-scale=1.0">
<title>check sum for prime</title>
</head>
<body>
<h2>enter 3 numbers</h2>
<form method="post" action=" ">
number 1:<input type="number" name="num1" required><br><br
number 2:<input type="number" name="num2" required><br><br
number 3:<input type="number" name="num3" required><br><br
</form>
</body>
</html>
<<?php
function isprime($num)
{
	if($num<=1)return false;
	if($num==2)return true;
	if($num%2==0)return false;

