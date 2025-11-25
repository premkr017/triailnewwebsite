<?php
include 'config.php';
session_start();

if (isset($_POST['submit'])) {

    $login = $_POST['loginid'];
    $pass  = $_POST['password'];
    $role  = $_POST['role'];   // 👈 Selected role

    $check = mysqli_query($conn, "SELECT * FROM test_db WHERE (email='$login' OR phone='$login') AND role='$role'");

    if (mysqli_num_rows($check) > 0) {

        $user = mysqli_fetch_assoc($check);

        // ⚠️ Block user check yaha karo
        if ($user['status'] == 'blocked') {
            echo "<script>alert('Your account is blocked. Contact Admin!');</script>";
            exit;
        }

        if (password_verify($pass, $user['password'])) {

            $_SESSION['login'] = true;
            $_SESSION['name']  = $user['fname'];
            $_SESSION['phone'] = $user['phone'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role']  = $user['role'];

            // Redirect based on role
            if ($user['role'] == "admin") {
                header("location:admin_dashboard.php");
            } else {
                header("location:dashboard.php");
            }
            exit;
        } else {
            echo "<script>alert('Wrong Password');</script>";
        }
    } else {
        echo "<script>alert('No account found OR Role mismatch');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<form method="post">
    <h2>Login</h2>

    <label>Login As</label>
    <select name="role" required>
        <option value="user">Normal User</option>
        <option value="admin">Admin User</option>
    </select>

    <label>Phone Or Email</label>
    <input type="text" name="loginid" placeholder="Phone or Email" required>

    <label>Password</label>
    <input type="password" name="password" placeholder="Enter Password" required>

    <button type="submit" name="submit">Login</button>
    <a href="create_account.php">Create new account</a>
</form>

</body>
</html>
