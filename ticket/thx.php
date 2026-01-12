<?php require_once('Connections/cnstore.php'); ?>
<?php
if (!function_exists("GetSQLValueString")) {
function GetSQLValueString($theValue, $theType, $theDefinedValue = "", $theNotDefinedValue = "") 
{
  // if (PHP_VERSION < 6) {
  //   $theValue = get_magic_quotes_gpc() ? stripslashes($theValue) : $theValue;
  // }

  $theValue = function_exists("mysql_real_escape_string") ? mysqli_real_escape_string($theValue) : mysqli_escape_string($theValue);

  switch ($theType) {
    case "text":
      $theValue = ($theValue != "") ? "'" . $theValue . "'" : "NULL";
      break;    
    case "long":
    case "int":
      $theValue = ($theValue != "") ? intval($theValue) : "NULL";
      break;
    case "double":
      $theValue = ($theValue != "") ? doubleval($theValue) : "NULL";
      break;
    case "date":
      $theValue = ($theValue != "") ? "'" . $theValue . "'" : "NULL";
      break;
    case "defined":
      $theValue = ($theValue != "") ? $theDefinedValue : $theNotDefinedValue;
      break;
  }
  return $theValue;
}
}

mysqli_select_db($cnstore, $database_cnstore);
$query_rsMember = "SELECT * FROM member ORDER BY create_date DESC";
$rsMember = mysqli_query($cnstore, $query_rsMember) or die(mysqli_error($cnstore));
$row_rsMember = mysqli_fetch_assoc($rsMember);
$totalRows_rsMember = mysqli_num_rows($rsMember);

mysqli_select_db($cnstore, $database_cnstore);
$query_rsOrder = "SELECT * FROM cart ORDER BY ordtime DESC";
$rsOrder = mysqli_query($cnstore, $query_rsOrder) or die(mysqli_error($cnstore));
$row_rsOrder = mysqli_fetch_assoc($rsOrder);
$totalRows_rsOrder = mysqli_num_rows($rsOrder);
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>membership</title>
<link rel="stylesheet" href="../style/style1.css">

<style>
body{
    font-family: "微軟正黑體";
    background: #fff;
    margin:0;
    padding:20px;
}

/* 主容器 */
.container{
    max-width: 600px;
    margin: 10px auto;
    border: 4px dashed #FFF;
    background: #008000;
    color:#FFF;
    border-radius: 10px;
    overflow: hidden;
}

/* 標題 */
.head1{
    background:#008000;
    text-align:center;
    padding:20px;
    font-size:30px;
    font-weight:900;
    width: 100%; /* 確保占滿容器寬度 */
    box-sizing: border-box;
}

/* 區塊 */
.section, .sub-section{
    display:flex;
    flex-direction:column;
    padding:20px;
}

.sub-section{
    background:#99CC00;
}

/* 每行資料 */
.item{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:15px;
    font-size:20px;
}

.item label{
    width:40%;
    text-align:right;
    padding-right:10px;
}

.item div{
    width:60%;
}

/* RWD 手機版 */
@media (max-width: 480px){
    .item{
        flex-direction:column;
        align-items:flex-start;
    }
    .item label{
        width:100%;
        text-align:left;
        padding:0;
        margin-bottom:5px;
        font-weight:700;
    }
    .item div{
        width:100%;
    }
    .head1{
        font-size:24px;
    }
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
                <li><a href="select.php">旅遊行程</a></li>
                <li><a href="../food/food.php">特產購買</a></li>
                <li><a href="../message.php" target="_top" class="contact">聯絡我們</a></li>
                <li><a href="../../dins/login.html">員工登入</a></li>
            </ul>
        </nav>
    </header>

<div class="container">

    <div class="head1">期待與您的旅程</div>

    <div class="section">
        <div class="item">
            <label>姓名</label>
            <div><?php echo $row_rsMember['uname']; ?></div>
        </div>

        <div class="item">
            <label>Email</label>
            <div><?php echo $row_rsMember['email']; ?></div>
        </div>

        <div class="item">
            <label>手機</label>
            <div><?php echo $row_rsMember['tel']; ?></div>
        </div>
    </div>

    <div class="sub-section">
        <div class="item">
            <label>訂購商品</label>
            <div><?php echo $row_rsOrder['name']; ?></div>
        </div>

        <div class="item">
            <label>人數</label>
            <div><?php echo $row_rsOrder['qty']; ?>人</div>
        </div>

        <div class="item">
            <label>總金額</label>
            <div><?php echo $row_rsOrder['qty'] * $row_rsOrder['price']; ?>元</div>
        </div>
    </div>

</div>

<a href="../index.html">回首頁</a>

</body>
</html>
<?php
mysqli_free_result($rsMember);

mysqli_free_result($rsOrder);
?>
