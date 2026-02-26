<?php
session_start();
include "../../connect.php";

// Check if user is logged in and is admin
if (!isset($_SESSION['email'])) {
    header("Location: ../../login.php");
    exit();
}

$email = $_SESSION['email'];

// Fetch current admin user data
$result = $conn->query("SELECT * FROM users WHERE email='$email'");
$admin_user = $result->fetch_assoc();

// Check if user is admin
if ($admin_user['role'] !== 'Admin') {
    header("Location: index.php");
    exit();
}

// Check if user ID is provided
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_GET['id'];

// Fetch user to edit
$result = $conn->query("SELECT * FROM users WHERE id='$user_id'");
if ($result->num_rows == 0) {
    $_SESSION['manage_error'] = 'User not found.';
    header("Location: index.php");
    exit();
}
$user_to_edit = $result->fetch_assoc();

// Handle form submission
if (isset($_POST['edit_user'])) {
    $new_username = $_POST['username'];
    $new_email = $_POST['email'];
    $new_role = $_POST['role'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Check if email is being changed and if it's already taken
    if ($new_email !== $user_to_edit['email']) {
        $checkEmail = $conn->query("SELECT email FROM users WHERE email='$new_email'");
        if ($checkEmail->num_rows > 0) {
            $_SESSION['edit_error'] = 'Email is already taken.';
            header("Location: edit.php?id=$user_id");
            exit();
        }
    }
    
    // If new password is provided, validate it
    if (!empty($new_password)) {
        if ($new_password !== $confirm_password) {
            $_SESSION['edit_error'] = 'Passwords do not match.';
            header("Location: edit.php?id=$user_id");
            exit();
        }
        $hashed = password_hash($new_password, PASSWORD_DEFAULT);
        $conn->query("UPDATE users SET username='$new_username', email='$new_email', role='$new_role', password='$hashed' WHERE id='$user_id'");
    } else {
        // Update without changing password
        $conn->query("UPDATE users SET username='$new_username', email='$new_email', role='$new_role' WHERE id='$user_id'");
    }
    
    $_SESSION['manage_success'] = 'User updated successfully!';
    header("Location: index.php");
    exit();
}

$edit_error = $_SESSION['edit_error'] ?? '';
unset($_SESSION['edit_error']);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Edit User</title>
    <link rel="stylesheet" href="../../assets/css/style1.css">
    <link rel="stylesheet" href="../../assets/css/admin.css">
    <!--Font Awesome-->
    <script src="https://kit.fontawesome.com/f670640913.js" crossorigin="anonymous"></script>

</head>
<body>
    <header>
        <div class="logo">
            <h1 class="logo-text"><span>In</span>Herit</h1>
        </div>
        <i class="fa-sharp fa-solid fa-bars menu-toggle"></i>
        <ul class="nav">
            <li>
                <a href="#">
                    <i class="fa fa-user"></i>
                    <?php echo htmlspecialchars($admin_user['username']); ?>
                    <i class="fa fa-chevron-down" style="font-size: .8em"></i>
                </a>
                <ul>
                    <li><a href="../../logout.php" class="logout">Logout</a></li>
                </ul>
            </li>
        </ul>
    </header>

    <!-- ADMIN WRAPPER -->
    <div class="admin-wrapper">
       
        <!--LEFT SIDEBAR-->
           <div class="left-sidebar">
                <ul>
                    <li><a href="../../index.php">Homepage</a></li>
                    <li><a href="../posts/index.php">Manage Posts</a></li>
                    <li><a href="index.php">Manage Users</a></li>
                </ul>
           </div>
         <!--//LEFT SIDEBAR-->
           
           
        <!--ADMIN CONTENT-->
           <div class="admin-content">
                <div class="button-group">
                    <a href="create.php" class="btn btn-big">Add User</a>
                    <a href="index.php" class="btn btn-big">Manage Users</a>
                </div>
                <div class="content">
                    <h2 class="page-title">Edit User</h2>
                    
                    <?php if (!empty($edit_error)): ?>
                        <div class="msg error">
                            <?php echo htmlspecialchars($edit_error); ?>
                        </div>
                    <?php endif; ?>
                    
                    <form action="" method="post">
                        <div>
                            <label>Username</label>
                            <input type="text" name="username" value="<?php echo htmlspecialchars($user_to_edit['username']); ?>" class="text-input" required>
                        </div>
                        <div>
                            <label>E-mail</label>
                            <input type="email" name="email" value="<?php echo htmlspecialchars($user_to_edit['email']); ?>" class="text-input" required>
                        </div>
                        <div>
                             <label>Role</label>
                            <select name="role" class="text-input" required>
                                <option value="user" <?php echo $user_to_edit['role'] == 'user' ? 'selected' : ''; ?>>User</option>
                                <option value="agent" <?php echo $user_to_edit['role'] == 'agent' ? 'selected' : ''; ?>>Agent</option>
                                <option value="admin" <?php echo $user_to_edit['role'] == 'admin' ? 'selected' : ''; ?>>Admin</option>
                            </select>
                        </div>
                        
                        <div>
                            <label>New Password (leave empty to keep current)</label>
                            <input type="password" name="new_password" placeholder="New Password (optional)" class="text-input">
                        </div>
                        <div>
                            <label>Confirm New Password</label>
                            <input type="password" name="confirm_password" placeholder="Confirm Password" class="text-input">
                        </div>
                        
                        <div>
                            <button class="btn btn-big" type="submit" name="edit_user">Update User</button>
                        </div>
                    
                    </form>
                    
                </div>
    <!--//ADMIN CONTENT-->
           </div>

       

    <!-- //ADMIN WRAPPER -->
    </div>

    

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <script src="../../assets/js/scripts.js"></script>
    
    
</body>
</html>
