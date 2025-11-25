<?php
// DATABASE CONNECT karne ka code
$conn = mysqli_connect("localhost","root","","test_db");

// Agar connection fail ho jaye to error show ho
if(!$conn){
    die("Database Connection Failed!");
}
?>
