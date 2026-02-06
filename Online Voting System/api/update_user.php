<?php
session_start();
include('connect.php');

// 1. Security Check: Only admins should be able to run this script
if(!isset($_SESSION['userdata']) || intval($_SESSION['userdata']['role']) !== 3){
    die("Unauthorized access");
}

// 2. Collect and Sanitize Inputs
$id = intval($_POST['id']);
$name = trim($_POST['name']);
$mobile = trim($_POST['mobile']);
$address = trim($_POST['address']);

// 3. Logic for updating (Group vs. Voter)
if(isset($_POST['votes'])){
    // Logic for Groups (includes the votes field)
    $votes = intval($_POST['votes']);
    $sql = "UPDATE users SET name=?, mobile=?, address=?, votes=? WHERE id=?";
    $stmt = mysqli_prepare($connect, $sql);
    mysqli_stmt_bind_param($stmt, "ssssi", $name, $mobile, $address, $votes, $id);
} else {
    // Logic for Voters (no votes field)
    $sql = "UPDATE users SET name=?, mobile=?, address=? WHERE id=?";
    $stmt = mysqli_prepare($connect, $sql);
    mysqli_stmt_bind_param($stmt, "sssi", $name, $mobile, $address, $id);
}

// 4. Execute and Redirect
if(mysqli_stmt_execute($stmt)){
    echo '
    <script>
        alert("Update Successful!");
        window.location="../routes/admin_dashboard.php";
    </script>';
} else {
    echo '
    <script>
        alert("Error updating record. Please try again.");
        window.location="../routes/admin_dashboard.php";
    </script>';
}

mysqli_stmt_close($stmt);
mysqli_close($connect);
?>