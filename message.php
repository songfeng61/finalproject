<!DOCTYPE html>
<html lang="zh">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>無標題文件</title>
<link rel="stylesheet" href="./style/style1.css">
<style>
/* ===== 整體容器 ===== */
.container {
    max-width: 900px;
    margin: 30px auto;
    padding: 10px;
    font-family: "微軟正黑體", sans-serif;
}

/* ===== 留言列表表格 ===== */
table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    margin-bottom: 30px;
}

th {
    background: linear-gradient(135deg, #ffcc99, #ff9966);
    color: #333;
    font-weight: bold;
    padding: 12px;
    text-align: center;
}

td {
    background-color: #fff8f0;
    padding: 10px;
    vertical-align: top;
    word-break: break-word;
}

/* 交替行顏色 */
tr:nth-child(even) td {
    background-color: #fff2e6;
}

/* ===== 分頁按鈕 ===== */
p a {
    display: inline-block;
    margin: 3px 5px;
    padding: 6px 12px;
    text-decoration: none;
    background-color: #ff9966;
    color: white;
    border-radius: 6px;
    transition: 0.3s;
}

p a:hover {
    background-color: #ff6600;
}

p strong {
    display: inline-block;
    margin: 3px 5px;
    padding: 6px 12px;
    background-color: #cccccc;
    border-radius: 6px;
}

/* ===== 公司資料表格 ===== */
.aa {
    padding: 10px;
    border: 1px solid #ddd;
    background-color: #fff0f0;
    border-radius: 6px;
}

.bb {
    vertical-align: middle;
    padding: 10px;
    border: 1px solid #ddd;
    background-color: #fff9cc;
    border-radius: 6px;
}

/* ===== 留言輸入表單 ===== */
input[type="text"],
textarea {
    width: 95%;
    padding: 8px;
    border-radius: 6px;
    border: 1px solid #ccc;
    box-shadow: inset 0 1px 3px rgba(0,0,0,0.1);
    font-size: 16px;
    margin-top: 4px;
}

input[type="button"],
input[type="reset"] {
    width: 130px;
    padding: 8px;
    font-size: 16px;
    margin: 5px;
    border-radius: 6px;
    border: none;
    cursor: pointer;
    background: linear-gradient(135deg,#ffcc99,#ff9966);
    color: white;
    transition: 0.3s;
}

input[type="button"]:hover,
input[type="reset"]:hover {
    background: linear-gradient(135deg,#ff9966,#ff6600);
}

/* ===== 手機版調整 ===== */
@media screen and (max-width: 768px) {
    table {
        width: 95%;
        font-size: 14px;
    }
    th, td {
        padding: 6px;
    }
}
</style>
<script>
function check_data()
{
	if(document.form1.name.value.length==0)
	{
		alert("請填上您的姓名！");
		return false;
	}
	if(document.form1.phone.value.length==0)
	{
		alert("請填上您的聯絡電話！");
		return false;
	}
	if(document.form1.content.value.length==0)
	{
		alert("請輸入您的內容！");
		return false;
	}
	form1.submit();
}
</script>
</head>

<body>
	<header>
        <div class="logo">
            <img src="images/title.png" alt="Logo" title="四川美食旅遊網">
        </div>
        <div class="logo1">
            <img src="images/4r.gif" alt="Logo1" title="四川美食旅遊網">
        </div>

        <nav>
            <ul>
                <li><a href="index.html">首頁</a></li>
                <li><a href="ticket/select.php">旅遊行程</a></li>
                <li><a href="food/food.php">特產購買</a></li>
                <li><a href="message.php" target="_top" class="contact">聯絡我們</a></li>
                <li><a href="../dins/login.html">員工登入</a></li>
            </ul>
        </nav>
    </header>

<?php
$records_per_page = 5;
if(isset($_GET["page"]))
{
	$page=$_GET["page"];
}
else
{
	$page=1;
}
$link = mysqli_connect("localhost","root","");
mysqli_query($link, "SET NAMES UTF8");
$db_selected = mysqli_select_db($link, "kuma");
$sql ="select * from message order by date DESC ";
$result = mysqli_query($link, $sql);

$total_records = mysqli_num_rows($result);
$total_pages = ceil($total_records/$records_per_page);
$start_record = $records_per_page*($page - 1);
mysqli_data_seek($result, $start_record);
?>

<div class="container">
<table>
<tr>
    <th>姓名</th>
    <th style="text-align: center">意見內容</th>
    <th>時間</th>
</tr>
<?php while($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?= $row["name"];?></td>
    <td style="text-align: left;">
        <br><?= $row["content"]; ?>
    </td>
    <td><?= $row["date"]; ?></td>
</tr>
<?php } ?>
</table>

<p>
<?php if($page > 1) { ?>
    <a href="message.php?page=<?= $page-1 ?>">上一頁</a>&nbsp;
<?php } ?>

<?php for($i=1; $i <= $total_pages; $i++) { ?>
    <?php if($i == $page) { ?>
        <strong><?= $i ?></strong>&nbsp;
    <?php } else { ?>
        <a href="message.php?page=<?= $i ?>"><?= $i ?></a>&nbsp;
    <?php } ?>
<?php } ?>

<?php if($page < $total_pages) { ?>
    <a href="message.php?page=<?= $page+1 ?>">下一頁</a>&nbsp;
<?php } ?>
</p>

<table>
<tr>
    <td class="aa">公司名稱</td>
    <td class="aa">熊貓旅遊股份有限公司</td>
</tr>
<tr>
    <td class="aa">公司電子信箱</td>
    <td class="aa">kuma@gmail.com</td>
</tr>
<tr>
    <td class="aa">服務項目</td>
    <td class="aa">旅遊介紹、訂票服務</td>
</tr>
</table>

<form id="form1" name="form1" method="post" action="post.php">
<table>
<tr>
    <td class="bb">姓名</td>
    <td class="bb">
        <input name="name" type="text" size="20">
    </td>
</tr>
<tr>
    <td class="bb">連絡電話</td>
    <td class="bb">
        <input name="phone" type="text" size="30">
    </td>
</tr>
<tr>
    <td class="bb">意見留言</td>
    <td class="bb">
        <textarea name="content" cols="30" rows="5"></textarea>
    </td>
</tr>
</table>

<p>
    <input name="button" type="button" value="送出" onClick="check_data()">
    <input type="reset" name="button2" value="重新輸入">
</p>
</form>

</div>

<?php
	mysqli_free_result($result);
	mysqli_close($link);
?>

</body>
</html>