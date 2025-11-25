<?php
include 'config.php';
session_start();

if (isset($_POST['submit'])) {

    $name   = $_POST['fname'];
    $phone  = $_POST['phone'];
    $email  = $_POST['email'];
    $pass   = $_POST['password'];
    $role   = $_POST['role'];  // 👈 Role select

    $hash = password_hash($pass, PASSWORD_BCRYPT);

    $check = mysqli_query($conn, "SELECT * FROM test_db WHERE phone='$phone' OR email='$email'");

    if (mysqli_num_rows($check) > 0) {
        $_SESSION['message'] = "Phone ya Email pehle se registered hai!";
        header("location:create_account.php");
        exit;
    }

    $insert = mysqli_query($conn, "INSERT INTO test_db (fname, phone, email, password, role) VALUES('$name','$phone','$email','$hash', '$role')");

    if ($insert) {
        $_SESSION['message'] = "Registration Successful!";
        header("location:account_login.php");
        exit;
    } else {
        $_SESSION['message'] = "Registration Failed!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<form method="post">
    <h2>Register</h2>

    <label>Select Account Type</label>
    <select name="role" required>
        <option value="user">Normal User</option>
        <option value="admin">Admin User</option>
    </select>

    <label>Full Name</label>
    <input type="text" name="fname" required>

    <label>Phone</label>
    <input type="text" name="phone" required>

    <label>Email</label>
    <input type="email" name="email" required>

    <label>Password</label>
    <input type="password" name="password" required>

    <button type="submit" name="submit">Signup</button>
    <a href="account_login.php">Already have account? Login</a>
</form>

</body>
</html>
