<?php
session_start();
include 'config.php'; // Ensure this is the correct path

if(isset($_POST['signup'])) {

    // Check if $config is properly set
    if (!$db) {
        die("Database connection failed.");
    }

    $ln = mysqli_real_escape_string($db, $_POST['ln']);
    $fn = mysqli_real_escape_string($db, $_POST['fn']);
    $email = mysqli_real_escape_string($db, $_POST['email']);
    $pass = mysqli_real_escape_string($db, $_POST['pass']);
    $role = mysqli_real_escape_string($db, $_POST['role']);

    // Hash the password
    $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);

    // Generate unique user_id
    $user_id = uniqid('USR_');

    // Check if email already exists
    $check = mysqli_query($db, "SELECT * FROM users WHERE email='$email'");
    if (mysqli_num_rows($check) >= 1) {
        echo "<script>alert('This email is already used!'); location.href='signup.php';</script>";
    } else {
        $insert = mysqli_query($db, "INSERT INTO users (user_id, lastname, firstname, email, password, role) 
                                         VALUES ('$user_id', '$ln', '$fn', '$email', '$hashed_pass', '$role')");

        if ($insert) {
            echo "<script>alert('Account Created Successfully!'); location.href='login.php';</script>";
        } else {
            die("Error: " . mysqli_error($config)); // Debugging output
        }
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(to bottom, #f0e8d6, #d1c4b4);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh; 
            margin: 0;
        }

        .container {
            background-color: #f9f2ec; 
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
            width: 300px;
            border: 2px solid #b39c7d; 
        }

        h2 {
            color: #6d4c41; 
            margin-bottom: 20px;
        }

        img.logo {
            width: 100%;
            max-width: 150px; 
            margin-bottom: 20px; 
        }

        form {
            display: flex;
            flex-direction: column; 
            align-items: stretch; 
        }

        input[type="text"],
        input[type="email"],
        input[type="password"] {
            padding: 12px; 
            margin: 10px 0; 
            border: 1px solid #bcaaa4; 
            border-radius: 5px;
            transition: border-color 0.3s;
            font-size: 16px; 
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="password"]:focus {
            border-color: #8d6e63; 
        }

        input[type="submit"] {
            background-color: #8B5A2B; 
            color: white;
            border: none;
            padding: 12px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            margin-top: 10px;
            transition: background-color 0.3s;
        }

        input[type="submit"]:hover {
            background-color: #8B5A2B; 
        }
        select{
            padding: 12px; 
            margin: 10px 0; 
            border: 1px solid #bcaaa4; 
            border-radius: 5px;
            transition: border-color 0.3s;
            font-size: 16px; 
        }


        .social-login {
            margin-top: 20px;
        }

        .social-btn {
            width: 100%;
            padding: 10px;
            border: 1px solid #bcaaa4;
            border-radius: 5px;
            cursor: pointer;
            margin: 5px 0;
            display: flex;
            justify-content: center;
            align-items: center;
            transition: background-color 0.3s;
        }

        .social-btn.google {
            background-color: #8B5A2B; 
            color: white; 
        }

        .social-btn.facebook {
            background-color: #A0522D; 
            color: white; 
        }

        .social-btn:hover {
            opacity: 0.8; 
        }

        .social-btn img {
            width: 20px; 
            height: 20px; 
            margin-right: 8px; 
        }
    </style>
</head>
<body>

    <div class="container">
        <img src="img/logo.jpg" alt="Logo" class="logo"> 
        <h2>Sign Up</h2>
        <form method="POST" action="signup.php">
        <input type="text" name="ln" placeholder="Last Name" required>
        <input type="text" name="fn" placeholder="First Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="pass" placeholder="Password (8+ characters)" required>
        <select name="role" required>
        <option value="user">User</option>
        <option value="admin">Admin</option>
      </select>
      <input type="submit" name="signup" value="Sign Up">
     </form>
        
        <div class="social-login">
            <p>or</p>
            <p>Continue with</p>
            <button class="social-btn google">
                <img src="img/google_icon.png" alt="Google Icon"> 
                Google
            </button>
            <button class="social-btn facebook">
                <img src="img/fb_icon.png" alt="Facebook Icon"> 
                Facebook
            </button>
        </div>
    </div>
    
</body>
</html>