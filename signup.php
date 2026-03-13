<?php
session_start();
include "db.php";


if (isset($_POST['signup'])) {
    $identifier = mysqli_real_escape_string($conn, $_POST['identifier']);
    $role = $_POST['role'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $name = isset($_POST['name']) ? mysqli_real_escape_string($conn, $_POST['name']) : '';

    if ($password !== $confirm_password) {
        $error = "Passwords do not match!";
    }
    else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        if ($role === 'user') {
            // User Signup
            if (!filter_var($identifier, FILTER_VALIDATE_EMAIL)) {
                $error = "Invalid email format. Please enter a valid email address.";
            }
            else {
                $check = mysqli_query($conn, "SELECT * FROM user_login WHERE email='$identifier'");
                if (mysqli_num_rows($check) > 0) {
                    $error = "Email already registered!";
                }
                else {
                    $query = "INSERT INTO user_login (name, email, password) VALUES ('$name', '$identifier', '$hashed_password')";
                    if (mysqli_query($conn, $query)) {
                        $_SESSION['user_id'] = mysqli_insert_id($conn);
                        $_SESSION['name'] = $name;
                        header("Location: user/index.php");
                        exit();
                    }
                    else {
                        $error = "Signup failed. Please try again!";
                    }
                }
            }
        }
        else if ($role === 'admin') {
            // Admin Signup
            $check = mysqli_query($conn, "SELECT admin_id FROM admin_login WHERE username='$identifier'");
            if (mysqli_num_rows($check) > 0) {
                $error = "Admin username already exists!";
            }
            else {
                $insert = "INSERT INTO admin_login (username, password) VALUES ('$identifier', '$hashed_password')";
                if (mysqli_query($conn, $insert)) {
                    $_SESSION['admin_id'] = mysqli_insert_id($conn);
                    $_SESSION['username'] = $identifier;
                    header("Location: admin_dashboard.php");
                    exit();
                }
                else {
                    $error = "Signup failed: " . mysqli_error($conn);
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Account | ElectroMart</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');
        
        * { box-sizing: border-box; }
        body { font-family: 'Poppins', Arial, sans-serif; background: linear-gradient(135deg, #0a1a2f 0%, #1a365d 100%); min-height: 100vh; display: flex; justify-content: center; align-items: center; margin: 0; padding: 40px 20px; }
        .signup-container { background-color: #ffffff; padding: 50px 40px; border-radius: 16px; width: 100%; max-width: 450px; box-shadow: 0 15px 40px rgba(0,0,0,0.4); }
        h2 { text-align: center; color: #0a1a2f; margin-bottom: 5px; font-size: 28px; font-weight: 700; }
        p.subtitle { text-align: center; color: #666; margin-bottom: 30px; font-size: 15px; }
        
        .input-group { position: relative; margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; color: #444; font-weight: 600; font-size: 14px; }
        
        input[type="text"], input[type="email"], input[type="password"], select { width: 100%; padding: 15px 15px 15px 45px; border-radius: 12px; border: 1px solid #e2e8f0; font-size: 15px; font-family: 'Poppins'; background: #f8fafc; transition: all 0.3s; appearance: none; }
        select { padding-left: 45px; cursor: pointer; }
        
        .input-group i { position: absolute; left: 16px; top: 44px; color: #888; font-size: 16px; }
        
        input[type="text"]:focus, input[type="email"]:focus, input[type="password"]:focus, select:focus { border-color: #0a1a2f; outline: none; background: #fff; box-shadow: 0 4px 15px rgba(10, 26, 47, 0.08); }
        
        button { width: 100%; padding: 16px; background-color: #0a1a2f; color: white; border: none; border-radius: 12px; font-size: 16px; font-weight: 600; cursor: pointer; margin-top: 10px; transition: all 0.3s ease; text-transform: uppercase; letter-spacing: 0.5px; font-family: 'Poppins'; }
        button:hover { background-color: #1a365d; transform: translateY(-2px); box-shadow: 0 8px 20px rgba(10, 26, 47, 0.3); }
        
        .error { background-color: #fee2e2; color: #dc2626; padding: 12px; border-radius: 8px; text-align: center; margin-bottom: 20px; font-size: 14px; font-weight: 500; }
        .footer-text { text-align: center; margin-top: 30px; font-size: 15px; color: #666; font-weight: 500; }
        .footer-text a { color: #ff9800; text-decoration: none; font-weight: 600; transition: color 0.3s; }
        .footer-text a:hover { color: #e68900; text-decoration: underline; }
        
        #name_group { display: block; }
    </style>
    <script>
        function toggleFields() {
            var role = document.getElementById("role").value;
            var identifierLabel = document.getElementById("identifier_label");
            var identifierInput = document.getElementById("identifier");
            var nameGroup = document.getElementById("name_group");
            var identifierIcon = document.getElementById("identifier_icon");

            if (role === "admin") {
                identifierLabel.innerText = "Username";
                identifierInput.placeholder = "Choose a unique username";
                identifierInput.type = "text";
                identifierIcon.className = "fas fa-user-shield";
                nameGroup.style.display = "none";
            } else {
                identifierLabel.innerText = "Email Address";
                identifierInput.placeholder = "Enter your email";
                identifierInput.type = "email";
                identifierIcon.className = "fas fa-envelope";
                nameGroup.style.display = "block";
            }
        }
    </script>
</head>
<body>
    <div class="signup-container">
        <h2>Create Account</h2>
        <p class="subtitle">Join ElectroMart today</p>

        <?php if (isset($error)) {
    echo "<div class='error'>$error</div>";
}?>

        <form method="POST">
            <div class="input-group">
                <label for="role">Account Type</label>
                <i class="fas fa-users-cog"></i>
                <select name="role" id="role" onchange="toggleFields()">
                    <option value="user">Customer (User)</option>
                    <option value="admin">Store Manager (Admin)</option>
                </select>
            </div>

            <div class="input-group" id="name_group">
                <label for="name">Full Name</label>
                <input type="text" name="name" id="name" placeholder="Enter Your Name" style="padding-left: 15px;">
            </div>

            <div class="input-group">
                <label id="identifier_label" for="identifier">Email Address</label>
                <i class="fas fa-envelope" id="identifier_icon"></i>
                <input type="email" name="identifier" id="identifier" placeholder="Enter your email" required>
            </div>

            <div class="input-group">
                <label for="password">Password</label>
                <i class="fas fa-lock"></i>
                <input type="password" name="password" id="password" required>
            </div>

            <div class="input-group">
                <label for="confirm_password">Confirm Password</label>
                <i class="fas fa-key"></i>
                <input type="password" name="confirm_password" id="confirm_password" required>
            </div>

            <button type="submit" name="signup"><i class="fas fa-user-plus"></i> Sign Up</button>
        </form>

        <p class="footer-text">Already have an account? <a href="login.php">Log in here</a></p>
    </div>
</body>
</html>

