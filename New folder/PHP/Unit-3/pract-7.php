<html>
<head>
	<title>untitled document</title>
	</head>
	<body>
	<h3>update product price to 100 whose product id is less than 4</h3>
	<form action="pract7_update.php" method="post">
	
	<input type="submit" name="submit" value="update">
	<h4><?php if(isset($GET["msg"]))
	{
		echo$_GET["msg"];
	}?>
	</h4>
	</form>
</html>
