<?php
// Include database connection
include '../config.php';

$search = isset($_GET['search']) ? $_GET['search'] : "";
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$records_per_page = 10;
$offset = ($page - 1) * $records_per_page;

// Build query with search filter
$query = "SELECT * FROM orders WHERE order_id LIKE ? OR user_id LIKE ? OR status LIKE ? ORDER BY order_date DESC LIMIT ?, ?";
$stmt = $db->prepare($query);
$search_param = "%{$search}%";
$stmt->bind_param("sssii", $search_param, $search_param, $search_param, $offset, $records_per_page);
$stmt->execute();
$result = $stmt->get_result();

// Get total records for pagination
$countQuery = "SELECT COUNT(*) AS total FROM orders WHERE order_id LIKE ? OR user_id LIKE ? OR status LIKE ?";
$countStmt = $db->prepare($countQuery);
$countStmt->bind_param("sss", $search_param, $search_param, $search_param);
$countStmt->execute();
$countResult = $countStmt->get_result();
$total_rows = $countResult->fetch_assoc()['total'];
$total_pages = ceil($total_rows / $records_per_page);



// Handle order status update
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_status'])) {
    $order_id = $_POST['order_id'];
    $new_status = $_POST['order_status'];

    // Debugging output
    echo "Updating Order ID: $order_id to Status: $new_status"; 

    $updateQuery = "UPDATE orders SET status = ? WHERE order_id = ?";
    $stmt = $db->prepare($updateQuery);
    $stmt->bind_param("si", $new_status, $order_id);
    
    if ($stmt->execute()) {
        echo "<script>alert('Order status updated successfully!'); window.location.href='order.php';</script>";
    } else {
        echo "<script>alert('Failed to update order status.');</script>";
    }
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <title>Orders - Admin Panel</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5ebe0;
            margin: 0;
            padding: 0;
            display: flex;
        }
        .sidebar {
            width: 250px;
            background-color: #8b5e3c;
            color: white;
            height: 100vh;
            position: fixed;
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            transition: 0.3s;
        }
        .sidebar h2 {
            text-align: center;
            margin-bottom: 20px;
            font-size: 22px;
        }
        .sidebar a {
            display: flex;
            align-items: center;
            color: white;
            padding: 12px;
            text-decoration: none;
            width: 100%;
            border-radius: 5px;
            margin: 5px 0;
            transition: 0.3s;
            font-weight: 500;
        }
        .sidebar a:hover, .sidebar a.active {
            background-color: #6d4c32;
            transform: scale(1.05);
        }
        .sidebar a i {
            margin-right: 10px;
        }
        .main-content {
            margin-left: 260px;
            padding: 20px;
            width: calc(100% - 260px);
        }
        h1 {
            color: #8b5e3c;
            font-size: 28px;
            margin-left: 30px;
        }
        .search-bar {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            margin-left: 40px;
        }
        .search-bar input {
            flex: 1;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .search-bar button {
            padding: 10px;
            background-color: #6d4c32;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 5px;
            transition: 0.3s;
        }
        .search-bar button:hover {
            background-color: #543d2a;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            margin-left: 35px;

        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #8b5e3c;
            color: white;
            font-size: 16px;
        }
        td select, td button {
            padding: 5px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        td button {
            background-color: #6d4c32;
            color: white;
            margin-left: 5px;
            transition: 0.3s;
        }
        td button:hover {
            background-color: #543d2a;
        }
        .pagination {
            margin-top: 20px;
            text-align: center;
        }
        .pagination a {
            padding: 8px 12px;
            text-decoration: none;
            margin: 5px;
            background-color: #6d4c32;
            color: white;
            border-radius: 5px;
            transition: 0.3s;
        }
        .pagination a:hover {
            background-color: #543d2a;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>Coffee Shop Admin</h2>
        <a href="homepage.php"><i class="fas fa-home"></i> Dashboard</a>
        <a href="order.php" class="active"><i class="fas fa-clipboard-list"></i> Orders</a>
        <a href="menu.php"><i class="fas fa-coffee"></i> Menu</a>
        <a href="logout.php"><i class="fas fa-cog"></i> Logout</a>
    </div>
    <div class="main-content">
        <h1>Orders</h1>
        <div class="search-bar">
            <input type="text" name="search" placeholder="Search orders...">
            <button type="submit"><i class="fas fa-search"></i> Search</button>
        </div>
        <table>
            <tr>
                <th>Order ID</th>
                <th>User ID</th>
                <th>Price</th>
                <th>Order Status</th>
                <th>Order Date</th>
                <th>Action</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['order_id']; ?></td>
                <td><?php echo $row['user_id']; ?></td>
                <td>$<?php echo number_format($row['total_price'], 2); ?></td>
                <td><?php echo ucfirst($row['status']); ?></td>
                <td><?php echo date("M d, Y", strtotime($row['order_date'])); ?></td>
                <td>
                <form method="POST" action="">
                    <input type="hidden" name="order_id" value="<?php echo $row['order_id']; ?>">
                    <select name="order_status">
                        <option value="Pending" <?php if ($row['status'] == 'Pending') echo 'selected'; ?>>Pending</option>
                        <option value="Completed" <?php if ($row['status'] == 'Completed') echo 'selected'; ?>>Completed</option>
    
                        <option value="Canceled" <?php if ($row['status'] == 'Canceled') echo 'selected'; ?>>Canceled</option>
                    </select>
                     <button type="submit" name="update_status">Update</button>
                    </form>

                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>
</html>
