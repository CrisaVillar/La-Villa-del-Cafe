<?php
session_start();
include 'config.php'; // Ensure this file properly connects to your database

if (isset($_POST['login'])) {
    // Sanitize user input
    $login_email = mysqli_real_escape_string($db, $_POST['login_email']);
    $login_pass = $_POST['login_pass']; // No need to escape, it's not used directly in SQL

    // Fetch user data based on email
    $query = "SELECT * FROM users WHERE email = ?";
    $stmt = $db->prepare($query);
    $stmt->bind_param("s", $login_email);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if user exists
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $hashed_pass = $row['password']; // Fetch hashed password from database

        // Verify the password
        

        if (password_verify($login_pass, $hashed_pass)) {
            $_SESSION['user_id'] = (int) $row['user_id'];
            $_SESSION['email'] = $login_email;
            $_SESSION['role'] = $row['role']; // Store role in session

            // ✅ Redirect based on user role
            if ($row['role'] == 'admin') {
                echo "<script>alert('Login Success!'); location.href='admin/homepage.php';</script>";
            } elseif ($row['role'] == 'user') {
                echo "<script>alert('Login Success!'); location.href='user/homepage.php';</script>";
            } else {
                echo "<script>alert('Unknown role!'); location.href='login.php';</script>";
            }
        } else {
            echo "<script>alert('Wrong Email or Password!'); location.href='login.php';</script>";
        }
    } else {
        echo "<script>alert('No account found with this email!'); location.href='login.php';</script>";
    }

    $stmt->close();
    $config->close();
}
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #eaeae5;  
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            padding: 20px; 
        }

        .container {
            background-color: #f5f0e6; 
            border-radius: 20px;
            padding: 32px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            width: 100%; 
            max-width: 400px; 
            text-align: center; 
            display: flex; 
            flex-direction: column; 
            align-items: center; 
        }

        h1 {
            margin-bottom: 24px;
            color: #4e3b31; 
        }

        img.logo {
            max-width: 50%; 
            height: auto; 
            margin: 20px auto; 
        }

        input[type="email"],
        input[type="password"] {
            width: 100%; 
            padding: 12px;
            margin: 12px 0;
            border: 1px solid #ccc;
            border-radius: 8px;
            box-sizing: border-box; 
        }

        .next-btn {
            width: 100%;
            padding: 12px;
            background-color: #996633; 
            color: #fff;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            margin: 12px 0;
            transition: background-color 0.3s;
        }

        .next-btn:hover {
            background-color: #7d522f; 
        }

        .continue-with {
            text-align: center;
            margin: 12px 0; 
            color: #996633; 
            font-size: 14px; 
        }

        .forgot-password {
            color: #996633;
            text-decoration: none; 
            font-size: 14px; 
            margin-top: 5px; 
            align-self: flex-end; 
            margin-right: 10px; 
        }

        .forgot-password:hover {
            text-decoration: underline; 
        }

        .social-login {
            text-align: center;
            margin-top: 12px;
        }

        .social-btn {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 8px;
            cursor: pointer;
            margin: 5px 0;
            display: flex; 
            justify-content: center;
            align-items: center;
        }

        .social-btn img {
            width: 20px; 
            height: 20px; 
            margin-right: 8px; 
        }

        .social-btn.google {
            background-color: #8B5A2B;
            color: #fff; 
        }
        
        .social-btn.facebook {
            background-color: #A0522D; 
            color: #fff;
        }

        .signup-message {
            margin-top: 16px; 
            font-size: 14px;
            color: #996633; 
        }

        @media (max-width: 600px) {
            .container {
                padding: 20px;
            }
            h1 {
                font-size: 24px; 
            }
            input[type="email"],
            input[type="password"], 
            .next-btn, 
            .social-btn {
                font-size: 14px; 
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <img src="img/logo.jpg" alt="Logo" class="logo"> 
        <div class="login-form">
            <h1>Login</h1>
            <form method="POST" action="login.php">
            <input type="email" name="login_email" placeholder="Email" required>
            <input type="password" name="login_pass" placeholder="Password" required>
            <button type="submit" name="login" class="next-btn">Login</button>
            </form>
            <a href="forgotpass.html" type="submit" name="forgot" class="forgot-password">Forgot Password?</a> 
            
            <div class="social-login">
                <p>or</p>
                <p class="continue-with">Continue with</p> 
                <button class="social-btn google">
                    <img src="img/google_icon.png" alt="Google Icon"> 
                    Login with Google
                </button>
                <button class="social-btn facebook">
                    <img src="img/fb_icon.png" alt="Facebook Icon"> 
                    Login with Facebook
                </button>
            </div>
            <div class="signup-message">
                Don't have an account? <a href="signup.php" style="color: #996633; text-decoration: none;">Sign Up</a>
            </div>
        </div>
    </div>
</body>
</html>