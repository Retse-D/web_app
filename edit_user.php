<?php
session_start();
include "connect.php";

// Check if user is logged in
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

$email = $_SESSION['email'];

// Fetch current user data
$result = $conn->query("SELECT * FROM users WHERE email='$email'");
$user = $result->fetch_assoc();

// Handle form submission
if (isset($_POST['edit'])) {
    $new_username = $_POST['username'];
    $new_email = $_POST['email'];
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Verify current password
    if (!password_verify($current_password, $user['password'])) {
        $_SESSION['edit_error'] = 'Current password is incorrect.';
        header("Location: edit_user.php");
        exit();
    }
    
    // Check if email is being changed and if it's already taken
    if ($new_email !== $email) {
        $checkEmail = $conn->query("SELECT email FROM users WHERE email='$new_email'");
        if ($checkEmail->num_rows > 0) {
            $_SESSION['edit_error'] = 'Email is already taken.';
            header("Location: edit_user.php");
            exit();
        }
    }
    
    // If new password is provided, validate it
    if (!empty($new_password)) {
        if ($new_password !== $confirm_password) {
            $_SESSION['edit_error'] = 'New passwords do not match.';
            header("Location: edit_user.php");
            exit();
        }
        $hashed = password_hash($new_password, PASSWORD_DEFAULT);
        $conn->query("UPDATE users SET username='$new_username', email='$new_email', password='$hashed' WHERE email='$email'");
    } else {
        // Update without changing password
        $conn->query("UPDATE users SET username='$new_username', email='$new_email' WHERE email='$email'");
    }
    
    // Update session data
    $_SESSION['username'] = $new_username;
    $_SESSION['email'] = $new_email;
    $_SESSION['edit_success'] = 'Profile updated successfully!';
    
    header("Location: edit_user.php");
    exit();
}

$edit_error = $_SESSION['edit_error'] ?? '';
$edit_success = $_SESSION['edit_success'] ?? '';
unset($_SESSION['edit_error']);
unset($_SESSION['edit_success']);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, inicial-scale=1.0">
    <title>Edit Profile</title>
    <link rel="stylesheet" href="assets/css/user.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="assets/css/style1.css">
    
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
            <li><a href="index.php">Homepage</a></li>
            <li><a href="edit_user.php">Edit Profile</a></li>
            <!--<li><a href="#">Login</a></li>
            <li><a href="#">Sign Up</a></li>
            -->
            <li>
                <a href="#">
                    <i class="fa fa-user"></i>
                    <?php echo htmlspecialchars($user['username']); ?>
                    <i class="fa fa-chevron-down" style="font-size: .8em"></i>
                </a>
                <ul>
                    <li><a href="#">Saved properties</a></li>
                    <li><a href="logout.php" class="logout">Logout</a></li>
                </ul>
            </li>
        </ul>
    </header>
        <div class="profile-container">
        <h2><i class="fa fa-user-edit"></i> Edit Your Profile</h2>
        
        <?php if (!empty($edit_error)): ?>
            <div class="message error-message"><?php echo htmlspecialchars($edit_error); ?></div>
        <?php endif; ?>
        
        <?php if (!empty($edit_success)): ?>
            <div class="message success-message"><?php echo htmlspecialchars($edit_success); ?></div>
        <?php endif; ?>
        
        <form action="" method="POST">
            <div class="form-group">
                <label for="username"><i class="fa fa-user"></i> Username</label>
                <input type="text" name="username" id="username" value="<?php echo htmlspecialchars($user['username']); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="email"><i class="fa fa-envelope"></i> Email</label>
                <input type="email" name="email" id="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="role"><i class="fa fa-user-tag"></i> Role</label>
                <input type="text" value="<?php echo htmlspecialchars(ucfirst($user['role'])); ?>" disabled>
                <p class="info-text">Role cannot be changed by users</p>
            </div>
            
            <div class="password-section">
                <h3><i class="fa fa-lock"></i> Change Password (Optional)</h3>
                <p class="info-text" style="margin-bottom: 20px;">Leave password fields empty if you don't want to change your password</p>
                
                <div class="form-group">
                    <label for="current_password"><i class="fa fa-key"></i> Current Password *</label>
                    <input type="password" name="current_password" id="current_password" placeholder="Enter your current password" required>
                    <p class="info-text">Required to save any changes</p>
                </div>
                
                <div class="form-group">
                    <label for="new_password"><i class="fa fa-lock"></i> New Password</label>
                    <input type="password" name="new_password" id="new_password" placeholder="Enter new password (optional)">
                </div>
                
                <div class="form-group">
                    <label for="confirm_password"><i class="fa fa-lock"></i> Confirm New Password</label>
                    <input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm new password">
                </div>
            </div>
            
            <button type="submit" name="edit" class="btn-submit">
                <i class="fa fa-save"></i> Save Changes
            </button>
        </form>
    </div>





    <!-- FOOTER -->
    
    <?php include("footer.php");?>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
    
    <script src="assets/js/scripts.js"></script>
    
</body>
</html>