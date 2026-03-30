<?php
session_start();
include '../config.php';

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user data
$query = "SELECT firstname, email FROM users WHERE user_id = ?";
$stmt = $db->prepare($query);

if (!$stmt) {
    die("SQL Error: " . $db->error);  // Show exact SQL error
}

$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    die("Error: User not found.");
}

$stmt->close();
$db->close();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f7f1e3;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .profile-container {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            text-align: center;
            max-width: 400px;
            width: 100%;
        }
        .profile-container img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #8d6e63;
        }
        h2 {
            color: #5d4037;
            margin-top: 10px;
        }
        p {
            color: #6d4c41;
            font-size: 16px;
            margin: 8px 0;
        }
        .btn {
            display: block;
            width: 100%;
            padding: 10px;
            margin-top: 10px;
            text-align: center;
            font-weight: bold;
            border-radius: 5px;
            text-decoration: none;
            transition: 0.3s;
        }
        .edit-btn {
            background: #8d6e63;
            color: white;
        }
        .edit-btn:hover {
            background: #5d4037;
        }
        .logout-btn {
            background: #d32f2f;
            color: white;
        }
        .logout-btn:hover {
            background: #b71c1c;
        }
    </style>
</head>
<body>

<div class="profile-container">
    
    <h2><?= htmlspecialchars($user['firstname']) ?></h2>
    <p>Email: <?= htmlspecialchars($user['email']) ?></p>
    
    <a href="edit_profile.php" class="btn edit-btn">Edit Profile</a>
    <a href="logout.php" class="btn logout-btn">Logout</a>
</div>

</body>
</html>
