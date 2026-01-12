<!DOCTYPE html>
<html lang="zh">
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>購物車</title>
</head>

<body>
<?php
$name = $_POST["name"];
$price = $_POST["price"];
$pie = $_POST["pie"];
$link = mysqli_connect("localhost","root","");
mysqli_query($link, "set names utf8");
$db_selected = mysqli_select_db($link, "kuma");
$sql = "insert into car(no,name,price,pie)value('','$name','$price','$pie')";
$result = mysqli_query($link, $sql);
header("location:car.php");
?>
</body>
</html>