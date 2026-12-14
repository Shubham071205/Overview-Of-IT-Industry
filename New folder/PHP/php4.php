<?php
//accecpt a string from user write php progream to check whether that entered string is pallindron or not.
function pallindron($mystring)
{
	$revstring=strrev($mystring);
	if($revstring==$mystring)
	{
		echo$mystring,"is a pallindron string.\n";
	}
	else
	{
		echo$mystring,"is not a pallindron string,\n";
	}
}
pallindron($mystr);
pallindron("rubber");
pallindron("malyalam");
?>