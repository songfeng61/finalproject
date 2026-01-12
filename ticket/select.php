<!DOCTYPE html>
<html lang="zh">
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>一日遊行程選擇</title>
  <link rel="stylesheet" href="../style/style1.css">
  <style>
    body {
  margin: 0;
  font-family: "Segoe UI", "Microsoft JhengHei", sans-serif;
  background: linear-gradient(135deg, #fdfbfb, #ebedee);
}

.container {
  max-width: 960px;
  margin: 30px auto;
  padding: 20px;
}

p {
  text-align: center;
  font-size: 1.4rem;
  font-weight: bold;
  color: #333;
  margin-bottom: 20px;
}

/* 卡片列表 */
.table-wrapper {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
  gap: 20px;
}

/* 單一方案卡片 */
.card {
  background: #fff;
  border-radius: 12px;
  padding: 20px;
  box-shadow: 0 8px 20px rgba(0,0,0,0.08);
  transition: transform .2s, box-shadow .2s;
}

.card:hover {
  transform: translateY(-5px);
  box-shadow: 0 12px 30px rgba(0,0,0,0.15);
}

.card h3 {
  margin: 0 0 15px;
  font-size: 1.2rem;
  color: #444;
}

/* 價格 */
.price {
  font-size: 1.4rem;
  font-weight: bold;
  color: #e63946;
  margin-bottom: 15px;
}

/* 按鈕 */
.btn {
  width: 100%;
  padding: 10px 0;
  font-size: 1rem;
  border: none;
  border-radius: 6px;
  background: linear-gradient(135deg, #ff9a9e, #fad0c4);
  color: #fff;
  cursor: pointer;
}

.btn:hover {
  opacity: 0.9;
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
  <?php
  //連結資料庫
  $link = mysqli_connect('localhost', 'root', '');
  $selsct_db = mysqli_select_db($link, 'travel');

  //引入中文字碼，避免出現亂碼
  mysqli_query($link, "SET NAMES UTF8");

  //SQL指令
  $sql = "SELECT `oneID`, `name`,`price` FROM `place` WHERE 1";
  $result = mysqli_query($link, $sql);

  //加入偵錯機制
  if (!$result) {
    printf("Error: %s\n", mysqli_error($link));
    exit();
  }

  mysqli_close($link);
  ?>
  <div class="container">
  <p>請選擇一日遊方案</p>

  <form action="index.php" method="get">
    <div class="table-wrapper">
      <?php
      while ($row = mysqli_fetch_array($result, MYSQLI_BOTH)) {
        echo '
        <div class="card">
          <h3>'.$row['name'].'</h3>
          <div class="price">$ '.$row['price'].'</div>
          <button class="btn" type="submit" name="oneID" value="'.$row['oneID'].'">
            選擇此行程
          </button>
        </div>';
      }
      ?>
    </div>
  </form>
</div>

</body>

</html>