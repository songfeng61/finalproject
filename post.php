<!DOCTYPE html>
<html lang="zh">
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>無標題文件</title>
</head>

<body>
<?php
$name    = $_POST["name"];
$phone   = $_POST["phone"];
$content = $_POST["content"];
$current_time = date("Y-m-d H:i:s");

$link = mysqli_connect("localhost","root","");
mysqli_query($link, "set names utf8");
$db_selected = mysqli_select_db($link, "kuma");
$sql = "insert into message(name,phone,content,date)value('$name','$phone','$content','$current_time')";
$result = mysqli_query($link, $sql);
mysqli_close($link);
header("location:message.php");
exit();
?>
</body>
</html>