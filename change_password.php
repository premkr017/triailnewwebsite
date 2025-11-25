<?php
session_start();
include 'config.php';

// ❌ Agar logged in nahi hai → Login page par bhej do
if (!isset($_SESSION['login'])) {
    header("location: account_login.php");
    exit;
}

// 🧾 Current user ka phone ya email
$loginid = $_SESSION['phone']; 

// ⚙️ PASSWORD CHANGE PROCESS
if (isset($_POST['change'])) {

    $oldpass = $_POST['oldpass'];  // user typed
    $newpass = $_POST['newpass'];
    $cpass   = $_POST['cpass'];

    // 1) Confirm password check
    if ($newpass != $cpass) {
        echo "<script>alert('Confirm password not matched!');</script>";
    } else {

        // 2) Database se current password fetch
        $query = mysqli_query($conn, "SELECT password FROM test_db WHERE phone='$loginid'");
        $row = mysqli_fetch_assoc($query);

        // 3) Old password verify
        if (password_verify($oldpass, $row['password'])) {

            // 4) New password hash karke update
            $hash = password_hash($newpass, PASSWORD_BCRYPT);
            mysqli_query($conn, "UPDATE test_db SET password='$hash' WHERE phone='$loginid'");

            echo "<script>alert('Password Changed Successfully! Please login again');</script>";
            header("refresh:1; url=logout.php");  // Logout after change
        } else {
            echo "<script>alert('Old Password is Incorrect!');</script>";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Change Password</title>
    <link rel="stylesheet" href="dashboard.css">
</head>
<body>

<div class="profile-card">
    <h2>Change Password 🔐</h2>

    <form method="post">
        <label>Enter Old Password</label>
        <input type="password" name="oldpass" required>

        <label>Enter New Password</label>
        <input type="password" name="newpass" required>

        <label>Confirm New Password</label>
        <input type="password" name="cpass" required>

        <button type="submit" name="change">Update Password</button>
        <a href="dashboard.php">⬅ Back to Dashboard</a>
    </form>
</div>

</body>
</html>
