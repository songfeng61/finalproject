<!DOCTYPE html>
<html lang="zh">
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>無標題文件</title>
</head>

<body>
<?php
$link = mysqli_connect("localhost","root","");
mysqli_query($link, "set names utf8");
$db_selected = mysqli_select_db($link, "kuma");
$sql = "truncate table car";
$result = mysqli_query($link, $sql);

header("location:car.php");
?>
</body>
</html>