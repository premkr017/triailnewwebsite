<?php
include 'config.php';
session_start();

// Only admin access
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: account_login.php");
    exit();
}

$id = $_GET['id'];
$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM test_db WHERE id='$id'"));

if (isset($_POST['update'])) {

    $name = $_POST['fname'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    $status = $_POST['status'];

    mysqli_query($conn, "UPDATE test_db SET fname='$name', phone='$phone', email='$email', role='$role', status='$status' WHERE id='$id'");

    echo "<script>alert('User Updated Successfully');window.location.href='admin_dashboard.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit User</title>
<link rel="stylesheet" href="edit_user.css">
</head>
<body>

<h2>Edit User</h2>

<form method="post">
    <label>Full Name</label>
    <input type="text" name="fname" value="<?= $user['fname']; ?>">

    <label>Phone</label>
    <input type="text" name="phone" value="<?= $user['phone']; ?>">

    <label>Email</label>
    <input type="email" name="email" value="<?= $user['email']; ?>">

    <label>User Role</label>
    <select name="role">
        <option value="user"  <?= $user['role']=='user'?'selected':''; ?>>Normal User</option>
        <option value="admin" <?= $user['role']=='admin'?'selected':''; ?>>Admin User</option>
    </select>

    <label>Status</label>
    <select name="status">
        <option value="active"  <?= $user['status']=='active'?'selected':''; ?>>Active</option>
        <option value="blocked" <?= $user['status']=='blocked'?'selected':''; ?>>Blocked</option>
    </select>

    <button type="submit" name="update">Update User</button><br><br>
    <a href="admin_dashboard.php">Back</a>
</form>

</body>
</html>
