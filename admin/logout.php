<?php
session_start();

// Destroy the session to log the user out
session_unset();
session_destroy();

// Set a logout success message
$logout_message = "You have been logged out successfully.";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f0f0f0;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .logout-container {
            background-color: #fff;
            padding: 20px;
            text-align: center;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            width: 300px;
        }
        .logout-container p{
            color: #6d4c32;
        }
        h1 {
            font-size: 24px;
            color: #333;
        }
        p {
            font-size: 16px;
            color: #555;
            margin-bottom: 20px;
        }
        .message {
            color: green;
            font-weight: bold;
        }
        .redirect-message {
            color: #888;
            font-size: 14px;
        }
        .btn {
            display: inline-block;
            background-color: #6d4c32;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
            font-size: 16px;
            transition: background 0.3s;
        }
        .btn:hover {
            background-color: #543d2a;
        }
    </style>
</head>
<body>

<div class="logout-container">
    <h1>Logout Successful</h1>
    <p class="message"><?php echo $logout_message; ?></p>
    <p class="redirect-message">You will be redirected to the login page shortly.</p>
    <a href="../login.php" class="btn">Go to Login</a>
</div>

<script>
    // Redirect to login page after 3 seconds
    setTimeout(function() {
        window.location.href = "../login.php";
    }, 3000);  // Redirect after 3 seconds
</script>

</body>
</html>
