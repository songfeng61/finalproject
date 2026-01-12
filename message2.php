<!DOCTYPE html>
<html lang="zh">
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>無標題文件</title>
<!-- <link rel="stylesheet" href="./style/style1.css"> -->
 <style>
 .mm2 {
	text-align: center;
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
                <li><a href="index1.html">首頁</a></li>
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

$total_records=mysqli_num_rows($result);
$total_pages=ceil($total_records/$records_per_page);
$start_record=$records_per_page*($page-1);
mysqli_data_seek($result,$start_record);

?>

<?php
echo "<table width='800' align='center' cellsapcing='3' border='solid'>";
while($row=mysqli_fetch_assoc($result))
{
	echo "<tr>";
	echo "<td width='200' align='center'>姓名:".$row["name"]."</td>";
	echo "<td width='400' align='left'>意見內容:<br>".$row["content"]."</td>";
	echo "<td width='200' align='center'>時間:".$row["date"]."</td></tr>";
}
echo "</table>";
echo "<p align='center'>";
if($page>1)
{
	echo "<a href='message.php?page=".($page-1)."'>上一頁</a>&nbsp;";
}
for($i=1;$i<=$total_pages;$i++)
{
	if($i==$page)
	{
		echo "$i";
	}
	else
	{
		echo "<a href='message.php?page=$i'>$i</a>&nbsp;";
	}
}
	if($page<$total_pages)
	{
		echo "<a href='message.php?page=".($page+1)."'>下一頁</a>&nbsp;";
	}

	echo "</p>";
	?>
	  <table width="500" border="1" align="center" cellspacing="0" cellpadding="0">
    <tr>
      <td width="500" height="32" align="center" bgcolor="#ffdddd" scope="col">公司名稱</td>
      <td width="500" height="32" align="center" bgcolor="#ffdddd" scope="col">熊熊旅遊網</td>
    </tr>
    <tr>
      <td width="500" height="32" align="center" bgcolor="#ffdddd">公司電子信箱</td>
      <td width="500" height="32" align="center" bgcolor="#ffdddd">kumasichuanpiay@test.com.tw</td>
    </tr>
    <tr>
      <td width="500" height="32" align="center" bgcolor="#ffdddd">服務項目</td>
      <td width="500" height="32" align="center" bgcolor="#ffdddd">旅遊介紹、訂票服務</td>
    </tr>
  </table>
<br />
<form id="form1" name="form1" method="post" action="post.php">
    <table width="500" border="1" align="center" cellspacing="0" cellpadding="0">
      <tr>
        <td width="150" height="32" align="center" bgcolor="#ffff99" scope="col">姓名</td>
        <td width="350" height="32" align="left" bgcolor="#ffff99" scope="col">&nbsp; <input name="name" type="text" size="20" /></td>
      </tr>
      <tr>
        <td width="150" height="32" align="center" bgcolor="#ffff99">連絡電話</td>
        <td width="350" height="32" align="left" bgcolor="#ffff99">&nbsp;
        <input name="phone" type="text" size="30" /></td>
      </tr>
      <tr>
        <td width="150" height="32" align="center" bgcolor="#ffff99">意見留言</td>
        <td width="350" height="32" align="left" bgcolor="#ffff99">&nbsp;
        <textarea name="content" cols="30" rows="5"></textarea></td>
      </tr>
    </table>
    <p class=mm2>
      <input name="button" type="button" value="送出" onClick="check_data()"/>
   &nbsp; 
   <input type="reset" name="button2" value="重新輸入" />
    </p>
  </form>
  <br />
<?php
	mysqli_free_result($result);
	mysqli_close($link);
?>

</body>
</html>