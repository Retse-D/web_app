<?php
session_start();
include "../../connect.php";

// Check if user is logged in and is admin
if (!isset($_SESSION['email'])) {
    header("Location: ../../login.php");
    exit();
}

$email = $_SESSION['email'];

// Fetch current user data
$result = $conn->query("SELECT * FROM users WHERE email='$email'");
$user = $result->fetch_assoc();

// Check if user is admin
if ($user['role'] !== 'Admin') {
    header("Location: index.php");
    exit();
}

// Handle form submission
if (isset($_POST['add_user'])) {
    $username = $_POST['username'];
    $email_new = $_POST['email'];
    $role = $_POST['role'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validate passwords match
    if ($password !== $confirm_password) {
        $_SESSION['create_error'] = 'Passwords do not match.';
        header("Location: create.php");
        exit();
    }
    
    // Check if email already exists
    $checkEmail = $conn->query("SELECT email FROM users WHERE email='$email_new'");
    if ($checkEmail->num_rows > 0) {
        $_SESSION['create_error'] = 'Email is already registered.';
        header("Location: create.php");
        exit();
    }
    
    // Insert new user
    $hashed = password_hash($password, PASSWORD_DEFAULT);
    $conn->query("INSERT INTO users (username, email, role, password) VALUES ('$username', '$email_new', '$role', '$hashed')");
    
    $_SESSION['create_success'] = 'User created successfully!';
    header("Location: index.php");
    exit();
}

$create_error = $_SESSION['create_error'] ?? '';
unset($_SESSION['create_error']);
?>


<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, inicial-scale=1.0">
    <title>Admin - Add Users</title>
    <link rel="stylesheet" href="../../assets/css/style1.css">
    <link rel="stylesheet" href="../../assets/css/admin.css?v=<?php echo time(); ?>">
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
                    <?php echo htmlspecialchars($user['username']); ?>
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
                    <!--<li><a href="../topics/index.html">Manage Topics</a></li>    NUK DUHET / MENDO GJE TJ - MBASE PER TE PARE POSTIMET AKA INDEX.HTML-->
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
                    <h2 class="page-title">Add User</h2>
                    
                    
                   
                    <form action="create.php" method="POST">
                        <div>
                            <label>Username</label>
                            <input type="text" name="username" placeholder="Userame" class="text-input" required>
                        </div>
                        <div>
                            <label>E-mail</label>
                            <input type="email" name="email" placeholder="Email" class="text-input"required>
                        </div>
                        <div>
                             <label>Role</label>
                            <select name="role" class="text-input" required>
                                <option value="">--Select Role</option>
                                <option value="user">User</option>
                                <option value="agent">Agent</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>
                        
                        <div>
                            <label>Password</label>
                            <input type="password" name="password" placeholder="Password" class="text-input" required>
                        </div>
                        <div>
                            <label>Confirm Password</label>
                            <input type="password" name="confirm_password" placeholder="Confirm Password" class="text-input" required>
                        </div>
                        <?php if (!empty($create_error)): ?>
                            <div class="msg error">
                                <?php echo htmlspecialchars($create_error); ?>
                            </div>
                        <?php endif; ?>
                        
                        <div>
                            <button class="btn btn-big" type="submit" name="add_user">Add User</button>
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