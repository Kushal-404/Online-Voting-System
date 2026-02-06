<?php
session_start();
include('connect.php');

// 1. Security check: Is user logged in and is an Admin?
if(!isset($_SESSION['userdata']) || intval($_SESSION['userdata']['role']) !== 3){
    die("Unauthorized access");
}

// 2. Get ID and ensure it's a number
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$admin_id = $_SESSION['userdata']['id'];

// 3. Prevent self-deletion
if($id === $admin_id) {
    echo '<script>alert("Error: You cannot delete your own admin account!"); window.location="../routes/admin_dashboard.php";</script>';
    exit();
}

if($id > 0){
    // 4. Use Prepared Statement for deletion
    $sql = "DELETE FROM users WHERE id = ?";
    $stmt = mysqli_prepare($connect, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    $result = mysqli_stmt_execute($stmt);

    if($result){
        echo '<script>alert("User deleted successfully!"); window.location="../routes/admin_dashboard.php";</script>';
    } else {
        echo '<script>alert("Error deleting user: ' . mysqli_error($connect) . '"); window.location="../routes/admin_dashboard.php";</script>';
    }
    mysqli_stmt_close($stmt);
} else {
    echo '<script>alert("Invalid User ID."); window.location="../routes/admin_dashboard.php";</script>';
}

mysqli_close($connect);
?>