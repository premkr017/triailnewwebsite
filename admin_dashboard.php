<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
    header("location:account_login.php");
    exit;
}

include 'config.php';
?>
<?php
$search = isset($_GET['search']) ? $_GET['search'] : '';

if($search != ''){
    $sql2 = "SELECT id, fname, phone, email, role, status 
             FROM test_db 
             WHERE fname LIKE '%$search%' 
             OR phone LIKE '%$search%' 
             OR email LIKE '%$search%' 
             ORDER BY id DESC";
} else {
    $sql2 = "SELECT id, fname, phone, email, role, status FROM test_db ORDER BY id DESC";
}

$result2 = mysqli_query($conn, $sql2);

$highlight = function($text) use ($search){
    return $search ? str_ireplace($search, "<mark>$search</mark>", $text) : $text;
};

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="admin_dashboard.css">
    <style>
        
    </style>
</head>

<body>
    <form method="get" style="margin-bottom:20px;">
    <input type="text" name="search" placeholder="Search by Name, Phone, or Email" 
           value="<?= isset($_GET['search']) ? $_GET['search'] : '' ?>" style="padding:8px; width:300px;">
    <button type="submit" style="padding:8px;">Search</button>
</form>


    <div class="header">
        <h2>Welcome Admin <?php echo $_SESSION['name']; ?> 👑</h2>
        <a class="logout-btn" href="logout.php">Logout</a>
    </div>

    <hr>

    <h3>📌 Registered Users List</h3>

    <table>
        <table>
            <tr>
                <th>S.No</th>
                <th>Full Name</th>
                <th>Phone</th>
                <th>Email</th>
                <th>Role</th>
                <th>Status</th>
                <th>Action</th>
            </tr>

            <?php
            $i = 1;
            $users = mysqli_query($conn, "SELECT * FROM test_db ORDER BY role ASC");

            while ($row = mysqli_fetch_assoc($users)) {
                echo "<tr>
                <td>" . $i++ . "</td>
                <td>" . $row['fname'] . "</td>
                <td>" . $row['phone'] . "</td>
                <td>" . $row['email'] . "</td>
                <td>" . strtoupper($row['role']) . "</td>
                <td>" . strtoupper($row['status']) . "</td>
             <td>
    <a class='delete-btn' href='user_action.php?delete=".$row['id']."'>Delete</a> |
    <a class='block-btn' href='user_action.php?block=".$row['id']."'>Block</a> |
    <a class='active-btn' href='user_action.php?active=".$row['id']."'>Active</a> |
    <a class='edit-btn' href='edit_user.php?id=".$row['id']."'>Edit</a> 
</td>

             </tr>";
            }
            ?>
        </table>


</body>

</html>