<?php
    $link = mysqli_connect("localhost","root","1234");
    mysqli_set_charset($link,'utf8');
    mysqli_query($link,"Use dust;");
    $sql = "Select * from dustposition;";
    $result = mysqli_query($link,$sql);
    $arr2 = array();
    while ($dbarr = mysqli_fetch_array($result)){
        $pname = "$dbarr[position_name]";
        $lat = "$dbarr[latitude]";
        $lng = "$dbarr[longitude]";
        $gs = "$dbarr[gsheet]";
        
        $arr = array();
        $arr["pname"] = $pname;
        $arr["lat"] = $lat;
        $arr["lng"] = $lng;

        array_push($arr2,$arr);
    }
    echo json_encode($arr2);

    mysqli_close($link);
?>