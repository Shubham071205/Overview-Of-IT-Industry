<?php

//wrote a php scriptg to set a cookie name "username" with the value "wellcome" with an expiration tome of one hour and display its value.
$cookie_name="username";
$cookie_value="wellcome";
set cookie($cookie_name,$cookie_value,time()+600,"/","",0);

//for 10 minute set 600 for 2daya set 2*24*60*60");
echo"cookie is:".$cookie_name."</br>";
if(isset($_COOKIE[$cookie_name]))
{
	echo"cookie is set with valuye=".$_COOKIE[$cookie_name];
}
else
{
	echo"cookie is not set";
}
?>
