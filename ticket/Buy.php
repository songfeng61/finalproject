<?php require_once('Connections/cnstore.php'); ?>
<?php
if (!function_exists("GetSQLValueString")) {
function GetSQLValueString($theValue, $theType, $theDefinedValue = "", $theNotDefinedValue = "") 
{
  if (PHP_VERSION < 6) {
  //   $theValue = get_magic_quotes_gpc() ? stripslashes($theValue) : $theValue;
  // }

  $theValue = $_POST['theValue'];
  if (function_exists('get_magic_quotes_gpc') && get_magic_quotes_gpc()) {
    $theValue = stripslashes($theValue);
  }
}
  // $theValue = function_exists("mysqli_real_escape_string") ? mysqli_real_escape_string($theValue) : mysqli_real_escape_string($theValue);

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
$link = mysqli_connect('localhost', 'root', '');
$selsct_db = mysqli_select_db($link, 'kuma');

mysqli_query($link, "SET NAMES UTF8");

$editFormAction = $_SERVER['PHP_SELF'];
if (isset($_SERVER['QUERY_STRING'])) {
  $editFormAction .= "?" . htmlentities($_SERVER['QUERY_STRING']);
}

if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "form1")) {
  $insertSQL = sprintf("INSERT INTO member (uname, email, pw1, tel) VALUES (%s, %s, %s, %s)",
                       GetSQLValueString($_POST['uname'], "text"),
                       GetSQLValueString($_POST['email'], "text"),
                       GetSQLValueString($_POST['pw1'], "text"),
                       GetSQLValueString($_POST['tel'], "text"));
					   


              
  mysqli_select_db($cnstore, $database_cnstore);
  $Result1 = mysqli_query($cnstore, $insertSQL) or die(mysqli_error($cnstore));

  $insertGoTo = "thx.php";
  if (isset($_SERVER['QUERY_STRING'])) {
    $insertGoTo .= (strpos($insertGoTo, '?')) ? "&" : "?";
    $insertGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $insertGoTo));
}
if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "form1")) {
 
					   
 $insertSQL = sprintf("INSERT INTO cart (oneID, name, price, qty) VALUES (%s, %s, %s, %s)",
                       GetSQLValueString($_POST['oneID'], "text"),
                       GetSQLValueString($_POST['name'], "text"),
                       GetSQLValueString($_POST['price'], "text"),
                       GetSQLValueString($_POST['qty'], "text"));
 

              
  mysqli_select_db($cnstore, $database_cnstore);
  $Result1 = mysqli_query($cnstore, $insertSQL) or die(mysqli_error($cnstore));

  $insertGoTo = "thx.php";
  if (isset($_SERVER['QUERY_STRING'])) {
    $insertGoTo .= (strpos($insertGoTo, '?')) ? "&" : "?";
    $insertGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $insertGoTo));
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>ticket</title>
<link rel="stylesheet" href="../style/style1.css">
<style>
  .container{
    max-width: 440px;
    margin: 10px auto;
    border: 4px  #FFF;
    background: #008000;
    color:#FFF;
    border-radius: 10px;
    overflow: hidden;
}
.Ticket {
	font-family: "微軟正黑體";
	font-size: 30px;
	line-height: 30px;
	font-weight: 900;
	color: #FFF;
}
.items {
	font-family: "微軟正黑體";
	font-size: 20px;
	line-height: 20px;
	color: #FFF;
}
a:link {
	text-decoration: none;
}
a:visited {
	text-decoration: none;
}
a:hover {
	text-decoration: none;
}
.t {
	background-repeat: no-repeat;
	font-family: "微軟正黑體";
	color: #FFF;
	background-color: #008040;
}
a:active {
	text-decoration: none;
}
</style>
<link href="SpryAssets/SpryValidationTextField.css" rel="stylesheet" type="text/css">
<link href="SpryAssets/SpryValidationPassword.css" rel="stylesheet" type="text/css">
<link href="SpryAssets/SpryValidationConfirm.css" rel="stylesheet" type="text/css">
<script src="SpryAssets/SpryValidationTextField.js" type="text/javascript"></script>
<script src="SpryAssets/SpryValidationPassword.js" type="text/javascript"></script>
<script src="SpryAssets/SpryValidationConfirm.js" type="text/javascript"></script>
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
<form name="form1" method="POST" action="<?php echo $editFormAction; ?>">
  <table width="440" border="1" align="center" cellpadding="0" cellspacing="0" bordercolor="#99CC00">
    <tr>
      <td height="50" colspan="2" align="left" valign="middle" bgcolor="#008040" class="Ticket">&nbsp; 您的聯絡資料</td>
    </tr>
    <tr>
      <td width="20%" height="36" align="center" valign="middle" bgcolor="#008040" class="items">姓名</td>
      <td height="36" bgcolor="#008040">&nbsp; <label for="uname"></label>
        <span id="sprytextfield1">
        <input name="uname" type="text" id="uname" size="10">
      <span class="textfieldRequiredMsg">需要有一個值。</span></span></td>
    </tr>
    <tr>
      <td height="36" align="center" valign="middle" bgcolor="#008040" class="items">Email</td>
      <td height="36" bgcolor="#008040">&nbsp;
        <label for="email"></label>
        <span id="sprytextfield2">
        <input name="email" type="text" id="email" size="32">
        <span class="textfieldRequiredMsg">需要有一個值。</span><span class="textfieldInvalidFormatMsg">格式無效。</span></span></td>
    <tr>
      <td height="36" align="center" valign="middle" bgcolor="#008040" class="items">密碼</td>
      <td height="36" bgcolor="#008040">&nbsp;
        <label for="pw1"></label>
        <span id="sprypassword1">
        <input name="pw1" type="password" id="pw1" size="20">
        <span class="passwordRequiredMsg">需要有一個值。</span><span class="passwordMinCharsMsg">未達到字元數目的最小值。</span><span class="passwordMaxCharsMsg">已超出字元數目的最大值。</span></span></td>
    <tr>
      <td height="36" align="center" valign="middle" bgcolor="#008040" class="items">密碼確認</td>
      <td height="36" bgcolor="#008040">&nbsp;
        <label for="pw2"></label>
        <span id="spryconfirm1">
        <input name="pw2" type="password" id="pw2" size="20">
        <span class="confirmRequiredMsg">需要有一個值。</span><span class="confirmInvalidMsg">值不相符。</span></span></td>
    </tr>
      <tr>
      <td height="36" align="center" valign="middle" bgcolor="#008040" class="items">手機</td>
      <td height="36" bgcolor="#008040">&nbsp;
        <label for="tel"></label>
        <span id="sprytextfield3">
        <input name="tel" type="text" id="tel" size="32">
        <span class="textfieldRequiredMsg">需要有一個值。</span><span class="textfieldInvalidFormatMsg">格式無效。</span></span></td>
  </table>
  <table width="440" border="0" align="center" cellpadding="0" cellspacing="0" bordercolor="#000000">
   <tr>
    <td height="50" colspan="2" align="left" valign="middle" bgcolor="#99CC00" class="Ticket">&nbsp;</td>
  </tr>

      <td width="30%" height="36" align="right" valign="middle" bgcolor="#99CC00" class="items">訂購商品</td>
      <td width="50%" height="36" align="left" bgcolor="#99CC00">
        &nbsp;<span class="items"> <?php echo $_GET['name'] ?></span>
        <input name="name" type="hidden" id="name" value="<?php echo $_GET['name'] ?>">
        <input name="oneID" type="hidden" id="oneID" value="<?php echo $_GET['oneID'] ?>">
      <tr>
      <td width="30%" height="36" align="right" valign="middle" bgcolor="#99CC00" class="items">金額</td>
      <td width="50%" height="36" align="left" bgcolor="#99CC00" class="items">&nbsp; <?php echo $_GET['price'] ?>元/人
        <input name="price" type="hidden" id="price" value="<?php echo $_GET['price'] ?>"></td>
    <tr>
    <tr>
      <td width="30%" height="36" align="right" valign="middle" bgcolor="#99CC00" class="items">人數</td>
      <td width="50%" height="36" align="left" bgcolor="#99CC00" class="items">&nbsp; <label for="qty"></label>
        <span id="sprytextfield4">
         <input name="qty" type="text" id="qty" size="8">
      <span class="textfieldRequiredMsg">需要有一個值。</span><span class="textfieldInvalidFormatMsg">格式無效。</span></span>&nbsp; 人</td>
    <tr>
      <td height="36" colspan="2" align="right" valign="middle" bgcolor="#99CC00" class="items"><input name="button" type="submit" class="t" id="button" value="完成訂單">
    <tr>
</td>
  </tr>
  </table>
  <input type="hidden" name="MM_insert" value="form1">
</form>
<script>
var sprytextfield1 = new Spry.Widget.ValidationTextField("sprytextfield1", "none", {hint:"請輸入姓名"});
var sprytextfield2 = new Spry.Widget.ValidationTextField("sprytextfield2", "email", {hint:"請輸入電子郵件"});
var sprytextfield3 = new Spry.Widget.ValidationTextField("sprytextfield3", "phone_number", {hint:"請輸入手機號碼", format:"phone_custom"});
var sprypassword1 = new Spry.Widget.ValidationPassword("sprypassword1", {minChars:4, maxChars:8});
var spryconfirm1 = new Spry.Widget.ValidationConfirm("spryconfirm1", "pw1");
var sprytextfield4 = new Spry.Widget.ValidationTextField("sprytextfield4", "integer", {hint:"請輸入人數"});
</script>
</div>
</body>
</html>
