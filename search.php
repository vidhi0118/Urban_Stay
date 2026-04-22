<?php
if (isset($_POST['key'])) {
    $ct = $_POST['key'];
    $con = mysqli_connect("localhost", "root", "", "project");

    // Search in pgname, city, AND state
    $query = "SELECT * FROM pgdetail 
              WHERE pgname LIKE '%$ct%' 
                 OR city LIKE '%$ct%' 
                 OR state LIKE '%$ct%'";

    $result = mysqli_query($con, $query);

    if (mysqli_num_rows($result) > 0) {
        while ($ans = mysqli_fetch_assoc($result)) {
            echo "<a href='pgdetails.php?id=" . $ans['PGId'] . "' class='list-group-item list-group-item-action'>
                    <strong>" . $ans['pgname'] . "</strong><br>
                    <small>" . $ans['address'] . ", " . $ans['city'] . ", " . $ans['state'] . "</small>
                  </a>";
        }
    } else {
        echo "<div class='list-group-item text-muted'>No record found</div>";
    }
    mysqli_close($con);
}
