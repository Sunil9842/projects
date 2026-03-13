<?php
session_start();
include "db.php";

if(isset($_POST['login'])) {
    $identifier = mysqli_real_escape_string($conn, $_POST['identifier']);
    $password = $_POST['password'];

    // 1. Check if it's an admin first
    $admin_query = "SELECT * FROM admin_login WHERE username='$identifier'";
    $admin_result = mysqli_query($conn, $admin_query);

    if (mysqli_num_rows($admin_result) == 1) {
        $admin = mysqli_fetch_assoc($admin_result);
        if (password_verify($password, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['admin_id'];
            $_SESSION['username'] = $admin['username'];
            header("Location: admin_dashboard.php");
            exit();
        } else {
            $error = "Incorrect password.";
        }
    } else {
        // 2. If not admin, check if it's a regular user
        $user_query = "SELECT * FROM user_login WHERE email='$identifier'";
        $user_result = mysqli_query($conn, $user_query);

        if (mysqli_num_rows($user_result) == 1) {
            $user = mysqli_fetch_assoc($user_result);
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['name'] = $user['name'];
                header("Location: user/index.php"); 
                exit();
            } else {
                $error = "Incorrect password.";
            }
        } else {
            $error = "Account not found. Please check your username/email.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | ElectroMart</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');
        
        * { box-sizing: border-box; }
        body { font-family: 'Poppins', Arial, sans-serif; background: linear-gradient(135deg, #0a1a2f 0%, #1a365d 100%); min-height: 100vh; display: flex; justify-content: center; align-items: center; margin: 0; padding: 20px; }
        .login-container { background-color: #ffffff; padding: 50px 40px; border-radius: 16px; width: 100%; max-width: 420px; box-shadow: 0 15px 40px rgba(0,0,0,0.4); text-align: center; }
        h2 { color: #0a1a2f; margin-bottom: 5px; font-size: 28px; font-weight: 700; }
        p.subtitle { color: #666; margin-bottom: 30px; font-size: 15px; }
        
        .input-group { position: relative; margin-bottom: 20px; }
        .input-group i { position: absolute; left: 16px; top: 50%; transform: translateY(-50%); color: #888; font-size: 18px; }
        input[type="text"], input[type="password"] { width: 100%; padding: 16px 20px 16px 50px; border-radius: 12px; border: 1px solid #e2e8f0; font-size: 15px; font-family: 'Poppins'; background: #f8fafc; transition: all 0.3s; }
        input[type="text"]:focus, input[type="password"]:focus { border-color: #0a1a2f; outline: none; background: #fff; box-shadow: 0 4px 15px rgba(10, 26, 47, 0.08); }
        
        button { width: 100%; padding: 16px; background-color: #ff9800; color: white; border: none; border-radius: 12px; font-size: 16px; font-weight: 600; cursor: pointer; margin-top: 10px; transition: all 0.3s ease; text-transform: uppercase; letter-spacing: 0.5px; font-family: 'Poppins'; }
        button:hover { background-color: #e68900; transform: translateY(-2px); box-shadow: 0 8px 20px rgba(255, 152, 0, 0.3); }
        
        .error { background-color: #fee2e2; color: #dc2626; padding: 12px; border-radius: 8px; text-align: center; margin-bottom: 20px; font-size: 14px; font-weight: 500; }
        .footer-text { margin-top: 30px; font-size: 15px; color: #666; font-weight: 500; }
        .footer-text a { color: #0a1a2f; text-decoration: none; font-weight: 600; transition: color 0.3s; }
        .footer-text a:hover { color: #ff9800; }
        
        .home-link { display: inline-flex; align-items: center; gap: 8px; margin-bottom: 30px; text-decoration: none; color: #666; font-weight: 600; font-size: 14px; padding: 8px 16px; border-radius: 30px; background: #f1f5f9; transition: all 0.3s; }
        .home-link:hover { color: #0a1a2f; background: #e2e8f0; transform: translateX(-3px); }
    </style>
</head>
<body>
    <div class="login-container">
        <a href="user/index.php" class="home-link"><i class="fas fa-arrow-left"></i> Back to Shop</a>
        <h2>Welcome Back</h2>
        <p class="subtitle">Login to your ElectroMart account</p>

        <?php if(isset($error)) { echo "<div class='error'><i class='fas fa-exclamation-circle'></i> $error</div>"; } ?>

        <form method="POST">
            <div class="input-group">
                <i class="fas fa-user"></i>
                <input type="text" name="identifier" placeholder="Email or Username" required>
            </div>
            
            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" placeholder="Password" required>
            </div>
            
            <button type="submit" name="login"><i class="fas fa-sign-in-alt"></i> Login Securely</button>
        </form>

        <p class="footer-text">Don't have an account? <a href="signup.php">Create one here</a></p>
    </div>
</body>
</html>
