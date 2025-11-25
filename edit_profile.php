<?php
session_start();
include "config.php";

// Agar login nahi to redirect
if(!isset($_SESSION['login'])){
    header("location: account_login.php");
    exit;
}

// Active user phone le rahe hain
$phone = $_SESSION['phone'];

// User ka data fetch
$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM test_db WHERE phone='$phone'"));

// Form submit
if(isset($_POST['update'])){

    $name  = $_POST['fname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    // Profile photo update optional
    if(!empty($_FILES['profile']['name'])){
        $image = $_FILES['profile']['name'];
        $tmp   = $_FILES['profile']['tmp_name'];

        move_uploaded_file($tmp,"uploads/".$image);

        mysqli_query($conn,"UPDATE test_db SET profile='$image' WHERE phone='$phone'");
    }

    // Basic info update
    mysqli_query($conn,"UPDATE test_db SET fname='$name', email='$email' WHERE phone='$phone'");

    // Session update
    $_SESSION['name']  = $name;
    $_SESSION['email'] = $email;

    echo "<script>alert('Profile Updated Successfully!'); window.location='dashboard.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Profile</title>
    <link rel="stylesheet" href="edit.css">
</head>

<body>

<form method="post" enctype="multipart/form-data" class="edit-form">
    <h2>Edit Profile</h2>

    <label>Full Name</label>
    <input type="text" name="fname" value="<?php echo $user['fname'] ?>" required>

    <label>Email</label>
    <input type="email" name="email" value="<?php echo $user['email'] ?>" required>

    <label>Phone (Not Editable)</label>
    <input type="text" name="phone" value="<?php echo $user['phone'] ?>" disabled>

    <label>Change Profile Photo</label>
    <input type="file" name="profile">

    <button type="submit" name="update">Save Changes</button>
    <a href="dashboard.php" class="cancel-btn">Cancel</a>
</form>

</body>
</html>
