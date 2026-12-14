<?php
if(isset($_GET["msg"]))
{
	echo $_GET["msg"];
}
?>

<html>
	<head>
		<title>untitled document</title>
	</head>
	<body>
	<form action="u3p3insert.php" method="post">
		<table>
		<caption><b>add product</b></caption>
		<tr>
		<td><label for="name">name</label></td>
		<td><input type="text" name="pro_name"></td>
		</tr>
		<tr>
		<td><label for="price">price</label></td>
		<td><input type="number" name="pro_price"></td>
		</tr>
		<tr>
		<td><label for="qty">quentity</label></td>
		<td><input type="number" name="pro_qoh"></td>
		</tr>
		<tr>
						<td><label for="rate">rate</label></td>
						<td><input type="number" name="pro_rate"  step="0.01"></td>
					</tr>
					
					
					<tr>
						<td colspan="2"> 
						<input type="submit" name="submit" value="submit">
						<input type="reset" name="reset" value="reset">
						</td>
					</tr>
			</table>
	<form/>
	</body>
</html>
		