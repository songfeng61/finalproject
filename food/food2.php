<!DOCTYPE html>
<html lang="zh">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>四川美食</title>
<link rel="stylesheet" href="../style/style1.css">
<style>
    /* 外層容器：用 flex 置中、並能換行 */
    .container {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 20px;
    padding: 20px;
    background-color: #ffffff00;
}

/* 商品卡片 */
.all {
    width: 350px;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 8px;
    background-color: #fff;
    display: flex;
    flex-direction: column;
    text-align: center;
}

.all img {
    width: 100%;
    height: 300px;
    object-fit: cover;
}

/* 商品名稱 + 價格 */
.nam {
    margin-top: 10px;
    font-size: 20px;
    font-weight: bold;
}

/* 商品描述 */
.det {
    margin-top: 10px;
    text-align: left;
    font-size: 15px;
}

/* 下方返回連結 */
.foot {
    width: 100%;
    text-align: center;
    margin: 20px 0;
}

.foot a {
    font-size: 18px;
    color: #0066cc;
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

<?php
echo "<h1 align='center'>菜色價錢單</h1>";

$cona = $_POST["cona"];
$proitem = $_POST["proitem"];
$lopa = $_POST["lopa"];
$hipa = $_POST["hipa"];

echo "<h2 align='center'>您設定的查詢條件如下:</h2>";
echo "<h2 align='center'>分類: .$cona.　菜名: .$proitem</h2>";
echo "<h2 align='center'>價格區間: 自 $lopa 至 $hipa 元</h2>";

$link = mysqli_connect("localhost", "root", "");
mysqli_select_db($link, "kuma");
mysqli_query($link, "SET NAMES utf8");

if(($cona == "全部") && ($proitem == "全部")) {
    $sql = "SELECT * FROM food WHERE price >= '$lopa' AND price <= '$hipa'";
}
elseif(($cona == "全部") && ($proitem != "全部")) {
    $sql = "SELECT * FROM food WHERE name='$proitem' AND price >= '$lopa' AND price <= '$hipa'";
}
elseif(($cona != "全部") && ($proitem == "全部")) {
    $sql = "SELECT * FROM food WHERE brand='$cona' AND price >= '$lopa' AND price <= '$hipa'";
}
else {
    $sql = "SELECT * FROM food WHERE name='$proitem' AND brand='$cona' AND price >= '$lopa' AND price <= '$hipa'";
}

$result = mysqli_query($link, $sql);

if(mysqli_num_rows($result) == 0) {
    echo "<h1 align='center'>查無符合條件資料</h1>";
}
else {
    echo "<div class='container'>";

    while ($row = mysqli_fetch_array($result, MYSQLI_BOTH)) {
        echo "<form action='pay.php' method='post'>";
        echo "<div class='all'>";

        echo "<img src='img/".$row[3]."'>";

        echo "<div class='nam'>$row[1]　$row[2] 元</div>";
        echo "<input type='hidden' name='name' value='$row[1]'>";
        echo "<input type='hidden' name='price' value='$row[2]'>";

        echo "<div class='det'>";
        echo $row[4] . "<br>";
        echo "<input type='number' min='0' max='50' name='pie'><br>";
        echo "<input type='submit' value='購買'>";
        echo "</div>";

        echo "</div>";
        echo "</form>";
    }

    echo "</div>";
}

mysqli_free_result($result);
mysqli_close($link);

echo "<div class='foot'><a href='food.php'>繼續查詢</a></div>";
?>

</body>
</html>
