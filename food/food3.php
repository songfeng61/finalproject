<!DOCTYPE html>
<html lang="zh">
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>四川美食</title>
<style>
        .all {
            width:350px;
            height:600px;
			   padding: 10px;
            background-color: #ffffff00;
            text-align:center;
            float:center;
        }
        
        .nam {
            width: 100%;
            height: 5%;
            background-color: #ffffff00;
        text-align:center;
		}

        .det {
            width: 100%;
            height: 5%;
            background-color: #ffffff00;text-align: left;
        }
		.foot{
			width:100%;
			text-align:center;
			clear:both;
		}
</style>
</head>
<body>
<?php
         echo "<META HTTP-EQUIV='Content-Type' CONTENT='text/html; charset=big5'>";
         echo "<TITLE>顯示所有記錄</TITLE>";

			$cona = $_POST["cona"];
         $proitem = $_POST["proitem"];
         $lopa = $_POST["lopa"];
         $hipa = $_POST["hipa"];

       echo "<H1 ALIGN='CENTER'>菜色價錢單</H1>";
       echo "您設定的查詢條件如下:<p>";
       echo "分類:".$cona."   菜名:".$proitem."<p>";
       echo "價格區間: 自 ".$lopa." 至 ".$hipa."<p>"; 

       $link = mysqli_connect("localhost", "root", "");
			$db_selected = mysqli_select_db($link, "kuma");
			mysqli_query($link, "SET NAMES utf8");

    if(($cona == "全部") and ($proitem == "全部"))           //只設定價格區間
    {
       $sql = "SELECT * FROM food WHERE ((price >= '$lopa') and (price <= '$hipa'))";         
    }
    elseif(($cona == "全部") and ($proitem != "全部"))       //菜名 及 價格區間 設定
    {
       $sql = "SELECT * FROM food WHERE name='$proitem' and((price >= '$lopa') and (price <= '$hipa'))";   
    }
    elseif(($cona != "全部") and ($proitem == "全部"))       //分類 及 價格區間 設定
    {
       $sql = "SELECT * FROM food WHERE brand ='$cona' and((price >= '$lopa') and (price <= '$hipa'))";
    }
    else                                                 //分類 及 菜名 及 價格區間 三項條件設定
    {
       $sql = "SELECT * FROM food WHERE name = '$proitem' and name ='$cona' and((price >= '$lopa') and (price <= '$hipa'))";
    }

			$result = mysqli_query($link, $sql);

            if(mysqli_num_rows($result) == 0)
            {
               echo "<h1>查無符合條件資料";
            }
            else
            {
		
			   while ($row = mysqli_fetch_array($result, MYSQLI_BOTH))
			      {
					  echo "<form action='pay.php' name='form1' method='post' target='main'>";
                  echo "<div class='all'>";
                  echo "<img src=img/".$row[3]." width='100%' height='300' align='center'>";
                  echo "<div class='nam'>$row[1] $row[2] 元</div><input type='hidden' value='$row[1]' name='name'><input type='hidden' value='$row[2]' name='price'>";             
                  echo "<div class='det'>".$row[4]."<br>";
				  echo "<input type='number' min='0' max='50' name='pie'><br><input type='submit' value='購買'></div>";
                  echo "</div>";
				  echo "</form>";
			      }
         }

			mysqli_free_result($result);
			mysqli_close($link);

echo "<div class='foot'><a href='food.php'>繼續查詢</a></div>";

?> 
</body>
</html>