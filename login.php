
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Login</title>
        <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
</head>
<body>
    <div class="container">
        <div class="form-box" id="login-form">
            <?php
            session_start();
            include "connect.php";
            
            if(isset($_POST['login'])){
                $email    = $_POST['email'];
                $password = $_POST['password'];


                $result = $conn->query("SELECT * FROM users WHERE email='$email'");

                if($result->num_rows > 0){
                    $user = $result->fetch_assoc();
                    if(password_verify($password,$user['password'])){
                        $_SESSION['username'] = $user['username'];
                        $_SESSION['email']    = $user['email'];

                        if($user['role'] ==='Admin'){
                            header("Location: admin/posts/index.php");
                        } elseif($user['role'] ==='Agent'){
                            header("Location: agent_index.php");
                        }else{
                            header("Location: index.php");
                        }
                        exit();

                    }
                }
                // FIX: redirect back so the page reloads and can display the error
                $_SESSION['login_error'] = 'Incorrect email or password.';
                header("Location: login.php");
                exit();
            }

            // FIX: read and immediately clear the error so it only shows once
            $login_error = $_SESSION['login_error'] ?? '';
            unset($_SESSION['login_error']);
            
            /*
            $errors = 'login'=> $_SESSION['login_error'] ?? '',
            session_unset();

            function showError($error){
                return !empty($error) ? "<p class='error-message'>$error</p>":'';
            }*/
            ?>

            <form action="" method="POST">
                <h2>Login</h2>
                <?php if (!empty($login_error)): ?>
                    <p class="error-message"><?php echo htmlspecialchars($login_error); ?></p>
                <?php endif; ?>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" name="login">Login</button>
                <p>Don't have an account? <a href="signup.php">Register</a></p>

            </form>
                
        </div>
    </div>
</body>


</html>
