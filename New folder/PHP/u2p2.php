<?php
if(isset($_cookie['wellcome']))
{
	setcookie('wellcome',time()-3600,'/');
echo"cookie'wellcome' has been deleted.";
}
else
{
	echo"cookie'wellcome' does not  exit.";
}
?>
