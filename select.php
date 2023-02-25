<?php
    $link = mysqli_connect("localhost","root","1234");
    mysqli_set_charset($link,'utf8');
    $sql = "use test";
    $result = mysqli_query($link,$sql);
    $sql = "select * from testtable;";
    $result = mysqli_query($link,$sql);
    while($dbarr = mysqli_fetch_array($result)){
        echo "รหัสพนักงาน : ".$dbarr['id'] ."ชื่อ - สกุล : " . $dbarr['name'] . "อายุ : " . $dbarr['age'] . "<p>"; 
    }
    echo "<a href=home.html>กลับหน้าจอหลัก</a>";
    mysqli_close($link);
?>