<?php
session_start();
include('../api/connect.php');

// 1. SECURITY: Only allow Role 3 (Admin)
if(!isset($_SESSION['userdata']) || intval($_SESSION['userdata']['role']) !== 3){
    header("location: ../");
    exit();
}

// 2. LOGIC: Handle Approval Action
if(isset($_GET['approve_id'])){
    $aid = intval($_GET['approve_id']);
    // Update the is_approved column to 1
    $update = mysqli_query($connect, "UPDATE users SET is_approved=1 WHERE id='$aid'");
    if($update){
        echo '<script>alert("User approved successfully!"); window.location="admin_dashboard.php";</script>';
    } else {
        echo '<script>alert("Error updating status.");</script>';
    }
}

// 3. DATA: Fetch all users from the database
$get_users = mysqli_query($connect, "SELECT * FROM users");
$all_users = mysqli_fetch_all($get_users, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Online Voting System</title>
    <link rel="stylesheet" href="../css/stylesheet.css">
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background-color: #f4f7f6; margin: 0; padding: 20px; }
        .admin-container { max-width: 1200px; margin: auto; background: white; padding: 25px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        
        header { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            border-bottom: 3px solid #3498db; 
            padding-bottom: 15px; 
            margin-bottom: 25px; 
        }

        table { width: 100%; border-collapse: collapse; background: white; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
        th { background-color: #3498db; color: white; font-weight: 600; text-transform: uppercase; font-size: 13px; }
        tr:hover { background-color: #f9f9f9; }

        .btn { 
            padding: 7px 14px; 
            border: none; 
            border-radius: 5px; 
            cursor: pointer; 
            text-decoration: none; 
            color: white; 
            font-size: 13px; 
            display: inline-block;
            transition: 0.3s;
        }
        .edit-btn { background-color: #f39c12; }
        .edit-btn:hover { background-color: #e67e22; }
        
        .delete-btn { background-color: #e74c3c; }
        .delete-btn:hover { background-color: #c0392b; }
        
        .approve-btn { background-color: #27ae60; }
        .approve-btn:hover { background-color: #219150; }
        
        .view-btn { background: #7f8c8d; }

        .status-badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }
        .voted { background: #d4edda; color: #155724; }
        .not-voted { background: #f8d7da; color: #721c24; }
        .approved-text { color: #27ae60; font-weight: bold; }
        
        .user-img { border-radius: 50%; object-fit: cover; border: 1px solid #ddd; }
    </style>
</head>
<body>

<div class="admin-container">
    <header>
        <div>
            <h2 style="margin:0;">Voting System Admin</h2>
            <small style="color: #666;">Manage users, groups, and approval status</small>
        </div>
        <div>
            <a href="dashboard.php" class="btn view-btn">User View</a>
            <a href="logout.php" class="btn delete-btn">Logout</a>
        </div>
    </header>

    <table>
        <thead>
            <tr>
                <th>Profile</th>
                <th>User Details</th>
                <th>Role</th>
                <th>Voting Status</th>
                <th>Admin Approval</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($all_users as $user): ?>
            <tr>
                <td>
                    <img src="../api/upload/<?php echo $user['photo']; ?>" class="user-img" width="50" height="50">
                </td>

                <td>
                    <strong><?php echo $user['name']; ?></strong><br>
                    <span style="font-size: 12px; color: #777;"><?php echo $user['mobile']; ?></span>
                </td>

                <td>
                    <?php 
                        if($user['role'] == 1) echo "Voter";
                        elseif($user['role'] == 2) echo "Group";
                        elseif($user['role'] == 3) echo "Admin";
                    ?>
                </td>

                <td>
                    <?php if($user['role'] == 1): ?>
                        <span class="status-badge <?php echo ($user['status'] == 1) ? 'voted' : 'not-voted'; ?>">
                            <?php echo ($user['status'] == 1) ? 'Voted' : 'Not Voted'; ?>
                        </span>
                    <?php elseif($user['role'] == 2): ?>
                        <b>Votes:</b> <?php echo $user['votes']; ?>
                    <?php else: ?>
                        -
                    <?php endif; ?>
                </td>

                <td>
                    <?php if($user['role'] == 3): ?>
                        <span style="color: #3498db;">System Admin</span>
                    <?php elseif($user['is_approved'] == 0): ?>
                        <a href="admin_dashboard.php?approve_id=<?php echo $user['id']; ?>" 
                           class="btn approve-btn" 
                           onclick="return confirm('Allow this user to login?')">Approve</a>
                    <?php else: ?>
                        <span class="approved-text">✓ Approved</span>
                    <?php endif; ?>
                </td>

                <td>
                    <a href="edit_user.php?id=<?php echo $user['id']; ?>" class="btn edit-btn">Edit</a>
                    <a href="../api/delete_user.php?id=<?php echo $user['id']; ?>" 
                       class="btn delete-btn" 
                       onclick="return confirm('Permanently delete this user?')">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>
</html>