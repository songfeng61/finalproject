<!DOCTYPE html>
<html lang="zh">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>購物清單</title>
<link rel="stylesheet" href="../style/style1.css">
<style>
body {
    font-family: Arial, sans-serif;
}
.container {
    width: 90%;
    max-width: 800px;
    margin: 10px auto;
}
.cart, .userinfo {
    border: 1px solid black;
    border-collapse: collapse;
    padding: 10px;
    margin-bottom: 20px;
}
.row {
    display: flex;
    justify-content: space-between;
    border-bottom: 1px solid #ccc;
    padding: 5px 0;
}
.row.header {
    font-weight: bold;
    text-align: center;
}
.row.total {
    font-weight: bold;
    color: red;
}
.cell {
    flex: 1;
    text-align: center;
}
.cell.wide {
    flex: 3;
    text-align: left;
}
input[type="text"] {
    width: 95%;
    padding: 3px;
}
button {
    padding: 5px 10px;
    margin-top: 10px;
}
</style>
<script>
function check_data() {
    const form = document.form1;
    if (form.na.value.length == 0) {
        alert("請填上您的姓名！");
        return false;
    }
    if (form.tel.value.length == 0) {
        alert("請填上您的聯絡電話！");
        return false;
    }
    if (form.addr.value.length == 0) {
        alert("請輸入您地址！");
        return false;
    }
    form.submit();
}
</script>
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
<div class="container">
<?php
session_start();
$link = mysqli_connect("localhost", "root", "");
mysqli_query($link, "set names utf8");
$db_selected = mysqli_select_db($link, "kuma");
$sql = "SELECT * FROM car";
$result = mysqli_query($link, $sql);
$totala = 0;
?>
<form name="form1" action="thx.php" method="post">
    <div class="cart">
        <div class="row header">
            <div class="cell wide">品名</div>
            <div class="cell">價格</div>
            <div class="cell">數量</div>
            <div class="cell">小計</div>
        </div>
        <?php while($row = mysqli_fetch_assoc($result)): 
			$row['price']=(int)$row['price'];$row['pie']=(int)$row['pie'];
            $total = $row["price"] * $row["pie"];
            $totala += $total;
        ?>
        <div class="row">
            <div class="cell wide"><?php echo $row["name"]; ?></div>
            <div class="cell"><?php echo $row["price"]; ?></div>
            <div class="cell"><?php echo $row["pie"]; ?></div>
            <div class="cell"><?php echo $total; ?>元</div>
        </div>
        <?php endwhile; ?>
        <div class="row total">
            <div class="cell wide">總計</div>
            <div class="cell"></div>
            <div class="cell"></div>
            <div class="cell"><?php echo $totala; ?>元</div>
        </div>
    </div>

    <div class="userinfo">
        <div class="row header">
            <div class="cell wide">基本資料</div>
        </div>
        <div class="row">
            <div class="cell wide">姓名</div>
            <div class="cell"><input type="text" name="na"></div>
        </div>
        <div class="row">
            <div class="cell wide">聯絡電話</div>
            <div class="cell"><input type="text" name="tel"></div>
        </div>
        <div class="row">
            <div class="cell wide">地址</div>
            <div class="cell"><input type="text" name="addr"></div>
        </div>
    </div>

    <button type="button" onclick="check_data()">確認</button>
    <button type="button" onclick="location.href='car.php'">上一頁</button>
</form>
<?php
$_SESSION["totala"] = $totala;
mysqli_free_result($result);
mysqli_close($link);
?>
</div>
</body>
</html>
