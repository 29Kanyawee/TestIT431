<?php
    if(!isset($_POST['send'])){
        ?>
        <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>">
            แบบฟอร์มเพิ่มข้อมูล<p>
            <!--รหัสพนักงาน : <input type="text" name="id"><p>
            ชื่อพนักงาน : <input type="text" name="name"><p>
            อายุ : <input type="text" name="age"><p>-->
            ชื่อตำแหน่ง : <input type="text" name="pname"><p>
            ตำแหน่ง : <input type="text" name="location"><p>
            gsheet : <input type="text" name="gsheet"><p>
            <input type="submit" name="send" value="Submit">
            <input type="reset" name="cancel" value="Reset">
        </form>
        <?php
    }else{
        //$id = $_POST['id'];
        //$name = $_POST['name'];
        //$age = $_POST['age'];
        $pname = $_POST['pname'];
        $location = $_POST['location'];
        $gsheet = $_POST['gsheet'];

        //$link = mysqli_connect("localhost","root","1234");
        //mysqli_set_charset($link,'utf8');
        //mysqli_query($link,"Use test;");

        //$conn = mysqli_connect("localhost", "root", "1234", "test");
        //mysqli_query( $conn, "SET NAMES UTF8" );
        //$sql = "Insert into testtable values('$id','$name',$age);";
        //mysqli_query( $conn, $sql );
        
        $conn = mysqli_connect("localhost", "root", "1234", "dust");
        mysqli_query( $conn, "SET NAMES UTF8" );
        $sql = "Insert into dustposition values(NULL,'$pname','$location','$gsheet');";
        mysqli_query( $conn, $sql );
        //$result = mysqli_query($link,$sql);
        //if($result){
        if( mysqli_affected_rows( $conn ) ) {
            echo "เพิ่มข้อมูลลงในฐานข้อมูลสำเร็จ<br>";
            //mysqli_close($link);
            mysqli_close( $conn );
        }else{
            echo "ไม่สามารถเพิ่มข้อมูลลงในฐานข้อมูลได้<br>";
        }
        echo "<a href=insert.php>กลับหน้าเพิ่มข้อมูล</a><br>";
        echo "<a href=home.html>กลับหน้าหลัก</a><br>";
    }
?>