<?php

$hostname_cnstore = "localhost";
$database_cnstore = "travel";
$username_cnstore = "root";
$password_cnstore = "";
$cnstore = mysqli_connect($hostname_cnstore, $username_cnstore, $password_cnstore) or trigger_error(mysqli_error(),E_USER_ERROR); 
?>