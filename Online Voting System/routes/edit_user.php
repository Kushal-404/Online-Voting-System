<?php
session_start();
include('../api/connect.php');

// 1. Security Check: Admin only
if(!isset($_SESSION['userdata']) || intval($_SESSION['userdata']['role']) !== 3){
    header("location: ../");
    exit();
}

// 2. Safely get the user data using Prepared Statement
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$sql = "SELECT * FROM users WHERE id = ?";
$stmt = mysqli_prepare($connect, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

if(!$data){
    echo "User not found.";
    exit();
}
?>

<html>
<head>
    <title>Edit User - Admin Panel</title>
    <link rel="stylesheet" href="../css/stylesheet.css">
    <style>
        body { font-family: sans-serif; background-color: #f4f7f6; padding: 50px; }
        .edit-card { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); max-width: 400px; margin: auto; }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; }
        .update-btn { background-color: #27ae60; color: white; border: none; padding: 10px; width: 100%; border-radius: 5px; cursor: pointer; font-size: 16px; }
        .update-btn:hover { background-color: #219150; }
        .back-link { display: block; text-align: center; margin-top: 15px; text-decoration: none; color: #34495e; }
    </style>
</head>
<body>

    <div class="edit-card">
        <center><h2>Edit Profile</h2></center>
        <hr><br>
        
        <form action="../api/update_user.php" method="POST">
            <input type="hidden" name="id" value="<?php echo $data['id']; ?>">
            
            <label>Full Name</label>
            <input type="text" name="name" value="<?php echo $row['name'] ?? $data['name']; ?>" required>
            
            <label>Mobile Number</label>
            <input type="text" name="mobile" value="<?php echo $data['mobile']; ?>" required>
            
            <label>Address</label>
            <input type="text" name="address" value="<?php echo $data['address']; ?>" required>
            
            <?php if(intval($data['role']) === 2) { ?>
                <label>Current Votes (Admin Override)</label>
                <input type="number" name="votes" value="<?php echo $data['votes']; ?>">
            <?php } ?>

            <button type="submit" class="update-btn">Save Changes</button>
        </form>
        
        <a href="admin_dashboard.php" class="back-link">← Cancel and Go Back</a>
    </div>

</body>
</html>