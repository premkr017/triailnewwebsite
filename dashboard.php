<?php
session_start();
include 'config.php';

// Agar user login nahi hai to login page me redirect
if (!isset($_SESSION['login'])) {
    header("location: account_login.php");
    exit;
}

// Login id ko session se fetch kr rahe hain
// Phone unique hota h, isliye phone se fetch karenge
$loginid = $_SESSION['phone']; 

// Logged in user ka data fetch karna
$sql = "SELECT * FROM test_db WHERE phone='$loginid'";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    <link rel="stylesheet" href="dashboard.css">
</head>

<body>

<div class="dashboard-container">

    <!-- PROFILE CARD -->
    <div class="profile-card">
        <img src="uploads/<?php echo $user['profile']; ?>" class="profile-img">
        <!-- <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" class="profile-img"> -->
        <h2><?php echo $user['fname']; ?></h2>
        <p>📞 <?php echo $user['phone']; ?></p>
        <p>📧 <?php echo $user['email']; ?></p>
        <a href="logout.php" class="logout-btn">Logout</a>
        <a href="edit_profile.php" class="edit-btn">Edit Profile ✏️</a>
<a href="change_password.php" class="logout-btn">Change Password</a>

    </div>

</div>

</body>
</html>
