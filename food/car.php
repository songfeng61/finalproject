<!DOCTYPE html>
<html lang="zh">
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>購物車</title>
<link rel="stylesheet" href="../style/style1.css">
<style>
table{
	border-collapse:collapse;
	border:1px solid black;
	margin: 0 auto;
}
</style>
</head>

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
<div style="text-align:center;">
<?php
$link = mysqli_connect("localhost","root","");
mysqli_query($link, "set names utf8");
$db_selected = mysqli_select_db($link, "kuma");
$sql = "select * from car";
$result = mysqli_query($link, $sql);
$totala = 0;
echo "<table><tr><td  colspan='5'><h3>您所購買的品項</h3></td></tr>";
echo "<tr><td align='center' width='100px'>品名</td><td align='center' width='100px'>價格</td><td align='center' width='100px'>數量</td><td align='center' width='100px'>小計</td><td></td></tr>";
while($row = mysqli_fetch_assoc($result))
{
	$row['price']=(int)$row['price'];$row['pie']=(int)$row['pie'];
	$total = $row['price']*$row["pie"];
	$totala += $total;
	echo "<tr><td align='center'>".$row["name"]."</td><td align='center'>".$row["price"]."</td><td align='center'>".$row["pie"]."</td><td align='center'>".$total."元</td><td>"?>
    <input type='button' value='刪除' onclick="location.href='del.php?id=<?php echo $row["name"] ?>'">&nbsp;&nbsp;
	<?php echo "</tr>";
	echo "<br>";
}
echo "<tr><td align='center'>總計</td><td colspan='2'></td><td align='center'><font color='red'>".$totala."元</font></td><td></td></tr></table>";
?>
<input type='button' value='繼續購物' onclick="location.href='food.php';target='main'">&nbsp;&nbsp;
<input type='button' onclick="location.href='del1.php'" value='清空購物車'>&nbsp;&nbsp;
<input type='button' value='確認商品' onclick="location.href='check.php';target='main';" />

</body>
</html>