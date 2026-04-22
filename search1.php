<?php
if (isset($_POST['key'])) {


    $sn = $_POST['key'];
    $con = mysqli_connect("localhost", "root", "", "db1");

    $query = "select * from pgdetail where city like '%$ct%'";
    $result = mysqli_query($con, $query);
    if (mysqli_num_rows($result) > 0) {
        while ($ans = mysqli_fetch_array($result)) {
            echo $ans[0];
            echo "<br>" . $ans[1];
            echo "<br>" . $ans[2];
            echo "<br>" . $ans[3];
            echo "<br>" . $ans[4];
            echo "<br>" . $ans[5];
            echo "<br>" . $ans[5];
            echo "<br>" . $ans[6];
            echo "<br>" . $ans[7];
            echo "<br><img src='admin/PG/uploads/$ans[4]' width='200' height='200'><br>";
            echo "<hr>";
        }
    } else {
        echo "no record";
    }
    mysqli_close($con);
}
