<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Sign Up</title>
        <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
</head>
<body>
    <div class="container">
        <div class="form-box" id="login-form">
            <?php
            session_start();
            include "connect.php";
            if(isset($_POST['register'])){
                $username = $_POST['username'];
                $email    = $_POST['email'];
                $role     = $_POST['role'];
                $password = $_POST['password'];
                $confirm  = $_POST['confirm_password']; 

                
                if ($password !== $confirm) {
                    $_SESSION['register_error'] = 'Passwords do not match.';
                    header("Location: signup.php");
                    exit();
                }

                $checkEmail = $conn->query("SELECT email FROM users WHERE email = '$email'");
                if ($checkEmail->num_rows > 0) {
                    $_SESSION['register_error'] = 'Email is already registered.';
                    header("Location: signup.php");
                    exit();
                }

                $hashed = password_hash($password, PASSWORD_DEFAULT);
                $conn->query("INSERT INTO users (username, email, role, password) VALUES ('$username','$email','$role','$hashed')");

                header("Location: login.php");
                exit();
            }

            $register_error = $_SESSION['register_error'] ?? '';
            unset($_SESSION['register_error']);
            /*
            $errors = 'login'=> $_SESSION['register_error'] ?? '',
            session_unset();

            function showError($error){
                return !empty($error) ? "<p class='error-message'>$error</p>":'';
            }*/
            ?>





            <form action="" method="POST">
                <h2>Register</h2>
                <?php if (!empty($register_error)): ?>
                    <p class="error-message"><?php echo htmlspecialchars($register_error); ?></p>
                <?php endif; ?>
                <input type="text" name="username" placeholder="Username" required>
                <input type="email" name="email" placeholder="E-mail" required>
                <select name="role" required>
                    <option value="">--Select Role</option>
                    <option value="user">User</option>
                    <option value="agent">Agent</option>
                    <option value="admin">Admin</option>
                </select>
                <input type="password" name="password" placeholder="Password" required>
                <input type="password" name="confirm_password" placeholder="Confirm Password" required>
                
                <button type="submit" name="register">Sign up</button>
                <p>Have an account? <a href="login.php">Login Now</a></p>

            </form>
                
        </div>
    </div>
</body>


</html>
