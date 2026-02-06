<?php
session_start();
include('connect.php');

// 1. Security Check: Is the user logged in?
if (!isset($_SESSION['userdata'])) {
    header("location: ../");
    exit();
}

$uid = $_SESSION['userdata']['id'];
$gid = $_POST['gid'];

// 2. Double-Voting Check: Check if the user has already voted (status 1)
if (intval($_SESSION['userdata']['status']) === 1) {
    echo '
    <script>
    alert("You have already voted!");
    window.location="../routes/dashboard.php";
    </script> ';
    exit(); 
}

// 3. Update Group Votes: Increment votes by 1 using a Prepared Statement
$update_votes_query = "UPDATE users SET votes = votes + 1 WHERE id = ?";
$stmt1 = mysqli_prepare($connect, $update_votes_query);
mysqli_stmt_bind_param($stmt1, "i", $gid);
$exec1 = mysqli_stmt_execute($stmt1);

// 4. Update User Status: Mark voter as 'voted' (status 1) using a Prepared Statement
$update_status_query = "UPDATE users SET status = 1 WHERE id = ?";
$stmt2 = mysqli_prepare($connect, $update_status_query);
mysqli_stmt_bind_param($stmt2, "i", $uid);
$exec2 = mysqli_stmt_execute($stmt2);

// 5. Success/Failure Logic
if ($exec1 && $exec2) {
    // Vote successful: Refresh session data so the UI updates immediately
    
    // Fetch updated groups list
    $groups = mysqli_query($connect, "SELECT * FROM users WHERE role=2");
    $groupsdata = mysqli_fetch_all($groups, MYSQLI_ASSOC);
    $_SESSION['groupsdata'] = $groupsdata;

    // Fetch updated current user data to set status to 1 in Session
    $user_sql = "SELECT * FROM users WHERE id = ?";
    $stmt3 = mysqli_prepare($connect, $user_sql);
    mysqli_stmt_bind_param($stmt3, "i", $uid);
    mysqli_stmt_execute($stmt3);
    $result = mysqli_stmt_get_result($stmt3);
    $_SESSION['userdata'] = mysqli_fetch_assoc($result);

    echo '
    <script>
    alert("Voting successful!");
    window.location="../routes/dashboard.php";
    </script> ';
} else {
    // If something went wrong
    echo '
    <script>
    alert("Voting failed. Please try again.");
    window.location="../routes/dashboard.php";
    </script> ';
}

// Close statements and connection
mysqli_stmt_close($stmt1);
mysqli_stmt_close($stmt2);
mysqli_close($connect);
?>