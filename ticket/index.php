<!DOCTYPE html>
<html lang="zh">
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/bootstrap-reboot.css">
    <link rel="stylesheet" href="css/swiper.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
      header nav ul li a {
        color: #09777d;
        text-decoration: none;
        font-size: 1.35rem;
    }
    </style>
    <title>旅遊景點</title>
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
  //接收資料
  $oneID = $_GET['oneID'];
  //連結資料庫
  $link = mysqli_connect('localhost', 'root', '');
  $selsct_db = mysqli_select_db($link, 'kuma');
  //引入中文字碼，避免出現亂碼
  mysqli_query($link, "SET NAMES UTF8");
  //SQL指令
  $sql = "SELECT * FROM `one_day` WHERE `oneID` = '$oneID' ";
  $result = mysqli_query($link, $sql);
  //加入偵錯機制
  if (!$result) {
    printf("Error: %s\n", mysqli_error($link));
    exit();
  }
  //列成陣列
  $data = array();
  while ($row = mysqli_fetch_array($result, MYSQLI_NUM)) {
    $data[] = $row;
  }
  //關閉資料庫
  mysqli_close($link);
  ?>

    <div class="weap container my-5">
      <h1 class="font-weight-bolder mb-5"><?php echo $data[0][1] ?></h1>
      <div class="row">
        <main class="col-6">
          <div class="introduction">
            <h3 class="font-weight-bolder mb-3 border-left border-success pl-2">行程介紹</h3>
            <p><?php echo $data[0][2] ?></p>
            <p><?php echo $data[0][3] ?></p>
          </div>
          <div class="photo swiper-container">
            <div class="swiper-wrapper img-content">
              <div class="swiper-slide">
                <img src="images/<?php echo $data[0][5] ?>" alt="<?php echo $data[0][5] ?>">
              </div>
              <div class="swiper-slide">
                <img src="images/<?php echo $data[0][6] ?>" alt="<?php echo $data[0][6] ?>">
              </div>
              <div class="swiper-slide">
                <img src="images/<?php echo $data[0][7] ?>" alt="<?php echo $data[0][7] ?>">
              </div>
            </div>
        </main>

        <aside class="col-6">
          <h3 class="font-weight-bolder mb-3 border-left border-success pl-2">行程概述</h3>
          <div class="Booking timeline-section">
            <?php for ($b = 8; $b < count($data[0]); $b++) {
              if ($data[0][$b] != "") {
                if ($b % 2 == 0) {
                  echo '<ul class="row list-unstyled timeline-pointer">';
                  echo '<li class="col-3">' . $data[0][$b] . '</li>';
                } else {
                  echo '<li class="col-9">' . $data[0][$b] . '</li>';
                  echo '</ul>';
                }
              }
            } ?>
          </div>

          <div class="buy-ticket mt-5">
            <form action="" method="post">
              <p class="font-weight-bold h1 mb-5">價格： NT$ <?php echo $data[0][4] ?></p>
              <a href="Buy.php?oneID=<?php echo $data[0][0] ?>&name=<?php echo $data[0][1]; $data[0][4]; ?>&price=<?php echo $data[0][4]; ?>" class="btn btn-outline-success btn-block btn-lg">點我購票</a>
            </form>
          </div>
      </div>
      </aside>
    </div>
    </div>

  <script src="js/jquery-3.3.1.js"></script>
  <script src="js/bootstrap.min.js"></script>
  <script src="js/bootstrap.bundle.min.js"></script>
  <script src="js/swiper.min.js"></script>
  <script src="js/all.js"></script>
</body>

</html>