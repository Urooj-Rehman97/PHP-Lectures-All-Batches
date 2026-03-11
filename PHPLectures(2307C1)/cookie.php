<?php
$_cookiename = "Username";
$_cookievalue = "student";

setcookie($_cookiename, $_cookievalue, time()+86400 * 30, "/" );

echo $_COOKIE[$_cookiename]; 
?>