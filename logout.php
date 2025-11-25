<?php
session_start();  // Session open
session_destroy(); // Sab data clear kar diya
header("location:account_login.php"); // Login page par bhej diya
?>
