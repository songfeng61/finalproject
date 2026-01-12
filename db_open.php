<?php
// 建立MySQL的資料庫連接 
        $link = mysqli_connect(
                "localhost",
                "root",      
                "",
                "mian")
        or die("Can not open MySQL database!<br/>");
        mysqli_query($link, "set names 'UTF8' ");

        $result=mysqli_query($link, "select * from city");
        while($row=mysqli_fetch_assoc($result)){ ?>
                <div class ="card">
                        <div class="card title">
                                <?=$row['city'] ?>
                        </div>
                        <ul>
                                <li>
                                        <?=$row['num'] ?>
                                </li>
                        </ul>
                </div>
        <?php } 
?>