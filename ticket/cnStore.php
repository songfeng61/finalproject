<?php

$hostname_cnStore = "localhost";
$database_cnStore = "travel";
$username_cnStore = "root";
$password_cnStore = "";
$cnstore = mysqli_connect($hostname_cnStore, $database_cnStore, $username_cnStore, $password_cnStore) or trigger_error(mysqli_error(),E_USER_ERROR); 
mysqli_query($link, 'SET NAMES utf8');
?>