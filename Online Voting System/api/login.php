<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

include __DIR__ . '/connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die('Invalid request method');
}

$mobile = trim($_POST['mobile'] ?? '');
$password = $_POST['password'] ?? '';
$role = intval($_POST['role'] ?? 0); 

if (empty($mobile) || empty($password)) {
    echo "<script>alert('Please enter both mobile and password'); window.location='../index.html';</script>";
    exit;
}

// 1. Fetch user (Added is_approved to the SELECT query)
$sql = "SELECT id, name, mobile, password, address, role, status, photo, is_approved FROM users WHERE mobile = ? LIMIT 1";
$stmt = mysqli_prepare($connect, $sql);
if (!$stmt) {
    echo "<script>alert('Database error'); window.location='../index.html';</script>";
    exit;
}

mysqli_stmt_bind_param($stmt, "s", $mobile);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (!$result || mysqli_num_rows($result) === 0) {
    echo "<script>alert('No user found with this mobile number'); window.location='../index.html';</script>";
    exit;
}

$user = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

// 2. Password Verification Logic
$stored = $user['password'];
$login_ok = false;

if (password_verify($password, $stored)) {
    $login_ok = true;
} else {
    // Fallback for plain-text passwords
    if ($password === $stored) {
        $login_ok = true;
        $newhash = password_hash($password, PASSWORD_DEFAULT);
        $update_stmt = mysqli_prepare($connect, "UPDATE users SET password = ? WHERE id = ?");
        if ($update_stmt) {
            mysqli_stmt_bind_param($update_stmt, "si", $newhash, $user['id']);
            mysqli_stmt_execute($update_stmt);
            mysqli_stmt_close($update_stmt);
        }
    }
}

if (!$login_ok) {
    echo "<script>alert('Incorrect password'); window.location='../index.html';</script>";
    exit;
}

// --- NEW: ADMIN APPROVAL GATE ---
// If the user is NOT an admin (Role 3) and is NOT approved (is_approved 0), block login.
if (intval($user['role']) !== 3 && intval($user['is_approved']) === 0) {
    echo "<script>
            alert('Your account is pending approval from the Admin. Please try again later.'); 
            window.location='../index.html';
          </script>";
    exit;
}
// -------------------------------

// 3. Set Session Data
$_SESSION['userdata'] = $user;

// Fetch groups list for the dashboard
$groups = mysqli_query($connect, "SELECT * FROM users WHERE role=2");
$groupsdata = mysqli_fetch_all($groups, MYSQLI_ASSOC);
$_SESSION['groupsdata'] = $groupsdata;

// Redirection Logic
$userRole = intval($user['role']);

if ($userRole === 3) {
    echo "<script>window.location='../routes/admin_dashboard.php';</script>";
} else {
    echo "<script>window.location='../routes/dashboard.php';</script>";
}

mysqli_close($connect);
?>