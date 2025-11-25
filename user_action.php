<?php
include 'config.php';

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM test_db WHERE id='$id'");
    header("location:admin_dashboard.php");
}

if (isset($_GET['block'])) {
    $id = $_GET['block'];
    mysqli_query($conn, "UPDATE test_db SET status='blocked' WHERE id='$id'");
    header("location:admin_dashboard.php");
}

if (isset($_GET['active'])) {
    $id = $_GET['active'];
    mysqli_query($conn, "UPDATE test_db SET status='active' WHERE id='$id'");
    header("location:admin_dashboard.php");
}
?>
