<!doctype html>
<html>
<head>
<title>unit-4practical-1</title>
<script type="text/javascript" language="javascript">
function showdata()
{
var xmlhttp;
if(window.XMLHttpRequest)
{
	xmlhttp=new XMLHttpRequest();
}
var uname=document.getElementById('myname').value;


//alert("Username =" + uname);
xmlhttp.open('POST','u4p1scriptcode.php?nm='+uname,true);
xmlhttp.onreadystatechange=function()
{
	if(xmlhttp.readyState=4 && xmlhttp.status==200)
	{
		document.getElementById("info").innerHTML=xmlhttp.responseText;
	}
	else
	{
		document.getElementById("info").innerHTML="Response not set. Something goes  wrong..!"
	}
	
}
xmlhttp.send();
}
</script>
</head>
<body>
<form name="frm" id="frm1" action="post">
Enter Username:<input type="text" id="myname" name="txtname" onkeyup="showdata(); return false">
</form>
<h1><div id="info"></div></h1>
</body>                                                                                                                        
</html>