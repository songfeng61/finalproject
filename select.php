<!DOCTYPE html>
<html lang="zh">
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>一日遊行程選擇</title>
  <style>
    .container {
      width: 960px;
      margin: 10px auto;
    }

    p {
      text-align: center;
    }

    table {
      width: 300px;
      text-align: center;
      margin: 10px auto;
      border-collapse: collapse;
    }

    table td,
    table th {
      border: 1px solid #ccc;
      padding: 5px;
    }

    .btn {
      font-size: 1rem;
      border: 0;
      background-color: #fff;
      cursor: pointer;
    }

    .btn:hover {
      text-decoration: underline;
    }
  </style>
</head>

<body>
  <?php
  //連結資料庫
  $link = mysqli_connect('localhost', 'admin', '123456');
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

  //列成陣列
  // $data = array();
  // while ($row = mysqli_fetch_assoc($result)) {
  //   $data[] = $row;
  // }

  /*
  Array (
    [0] => Array ( [oneID] => 1 [name] => 導覽峨眉山一日遊 [price] => 2200 ) 
    [1] => Array ( [oneID] => 2 [name] => 九寨溝一日遊 [price] => 2200 ) 
    [2] => Array ( [oneID] => 3 [name] => 西岭雪山一日遊 [price] => 3100 ) 
    [3] => Array ( [oneID] => 4 [name] => 稻城亞丁一日遊 [price] => 2000 ) 
    [4] => Array ( [oneID] => 5 [name] => 蜀南竹海一日遊 [price] => 2300 ) 
    [5] => Array ( [oneID] => 6 [name] => 熊貓基地半日遊 [price] => 1800 ) )   
  */

  //關閉資料庫
  mysqli_close($link);
  ?>
  <div class="container">
    <p>請選擇方案: </p>
    <table>
      <tr>
        <th>旅遊名稱</th>
        <th>價格</th>
      </tr>
        <form action="index.php" method="get">
          <?php
          while ($row = mysqli_fetch_array($result, MYSQLI_BOTH)) {
            echo '<tr>';
            echo '<td><button class="btn" type="submit" name="oneID" value="'.$row['oneID'].'">'.$row['name'].'</button></td>';
            echo '<td>' . $row['price'] . '</td>';
            echo '</tr>';
          }

          // for ($i = 0; $i < count($data); $i++) {
          //   echo '<tr>';
          //   for ($b = 1; $b < count($data[$i]); $b++) {
          //     if ($b % 2 !== 0) {
          //       echo '<td><button class="btn" type="submit" value="' . $data[$i]['oneID'] . '">' . $data[$i][$b] . '</button></td>';
          //     } else {
          //       echo '<td>' . $data[$i][$b] . '</td>';
          //     }
          //   }
          // }
          // echo '</tr>';
          ?>
      </form>
    </table>
  </div>
</body>

</html>