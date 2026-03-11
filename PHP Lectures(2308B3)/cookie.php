<?php
$cookiename = "User";
$cookievalue = "Urooj Rehman";

setcookie($cookiename, $cookievalue, time()+ 86400 *30, "/");

header("Location: form.php");
?>