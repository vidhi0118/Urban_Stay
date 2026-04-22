<?php
session_start();
if (!isset($_SESSION['admin_email'])) {
    header("location:index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Admin Panel</title>
</head>
<style>
    /* Frameset itself cannot be styled directly */
    body {
        margin: 0;
        font-family: Arial, sans-serif;
        background: lightcyan;
        /* fallback background for older frames */
    }

    /* Optional: give frame borders some style */
    frame {
        border: none;
    }
</style>
<frameset rows="15%,75%,10%">

    <frame src="header.php" name="header" noresize scrolling="no">

    <frameset cols="25%,75%">
        <frame src="menu.php" name="menu" noresize>
        <frame src="welcome.php" name="welcome">
    </frameset>

    <frame src="footer.php" name="footer" noresize scrolling="no">
</frameset>

</html>
