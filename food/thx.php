<!DOCTYPE html>
<html lang="zh">
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>無標題文件</title>
<link rel="stylesheet" href="../style/style1.css">
</head>
<style>
.container {
    width: 90%;
    max-width: 800px;
    margin: 10px auto;
}
a{
    text-decoration:none;
    color:#006600;
    font-size:18px;
    font-weight:700;
    display:block;
    text-align:center;
    margin-top:20px;
}
</style>
<body>
    <header>
        <div class="logo">
            <img src="../images/title.png" alt="Logo" title="四川美食旅遊網">
        </div>
        <div class="logo1">
            <img src="../images/4r.gif" alt="Logo1" title="四川美食旅遊網">
        </div>

        <nav>
            <ul>
                <li><a href="../index.html">首頁</a></li>
                <li><a href="../ticket/select.php">旅遊行程</a></li>
                <li><a href="../food/food.php">特產購買</a></li>
                <li><a href="../message.php" target="_top" class="contact">聯絡我們</a></li>
                <li><a href="../../dins/login.html">員工登入</a></li>
            </ul>
        </nav>
    </header>
<div class="container">
<?php
session_start();

$na = $_POST["na"];
$tel = $_POST["tel"];
$addr = $_POST["addr"];
$totala = $_SESSION["totala"];

$link = mysqli_connect("localhost","root","");
mysqli_query($link, "set names utf8");
$db_selected = mysqli_select_db($link, "kuma");
$sql = "select * from car";
$result = mysqli_query($link, $sql);
while($row = mysqli_fetch_assoc($result))
{
	$sql = "insert into car1(name,tel,addr,iname,price,pie,total) values('".$na."','".$tel."','".$addr."','".$row["name"]."','".$row["price"]."','".$row["pie"]."','".$totala."')";
$result1 = mysqli_query($link, $sql);
}
$sql1="truncate table car";
$result2 = mysqli_query($link, $sql1);
echo "<div style='text-align:center'>感謝您的購買，歡迎再次使用。</div>";
?>
<a href="../index.html">回首頁</a>
</div>
</body>
</html>
