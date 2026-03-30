<?php

include '../config.php';

// Fetch Total Orders
$total_orders_query = "SELECT COUNT(order_id) AS total_orders FROM orders";
$total_orders_result = $db->query($total_orders_query);
$total_orders = $total_orders_result->fetch_assoc()['total_orders'];

// Fetch Total Customers (Unique Users Who Placed Orders)
$total_customers_query = "SELECT COUNT(DISTINCT user_id) AS total_customers FROM users WHERE role = 'user'";
$total_customers_result = $db->query($total_customers_query);
$total_customers = $total_customers_result->fetch_assoc()['total_customers'];

// Fetch Total Revenue
$total_revenue_query = "SELECT SUM(total_price) AS total_revenue FROM orders";
$total_revenue_result = $db->query($total_revenue_query);
$total_revenue = $total_revenue_result->fetch_assoc()['total_revenue'];

// Fetch Pending Orders
$pending_orders_query = "SELECT COUNT(order_id) AS pending_orders FROM orders WHERE status = 'Pending'";
$pending_orders_result = $db->query($pending_orders_query);
$pending_orders = $pending_orders_result->fetch_assoc()['pending_orders'];

// Delete product functionality
// Delete user functionality
if (isset($_GET['delete'])) {
    $user_id = $_GET['delete'];
    
    // Prepare the SQL to delete the user with the given user_id
    $sql = "DELETE FROM users WHERE user_id = ?";
    $stmt = $db->prepare($sql);

    if ($stmt === false) {
        die("Error preparing query: " . $db->error);
    }

    // Bind the user_id and execute the query
    $stmt->bind_param("i", $user_id);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        // Redirect after successful deletion
        header("Location: homepage.php");
        exit();
    } else {
        echo "Error deleting record.";
    }
}



// Initialize search and pagination
$search = isset($_GET['search']) ? $_GET['search'] : '';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;
$start = ($page - 1) * $limit;

// Fetch only customers (users with role = 'user')
$sql = "SELECT * FROM users 
        WHERE (firstname LIKE '%$search%' OR email LIKE '%$search%') 
        AND role = 'user' 
        LIMIT $start, $limit";
$result = $db->query($sql);

// Count total customers for pagination
$total_customers_count = $db->query("SELECT COUNT(*) AS total FROM users 
        WHERE (firstname LIKE '%$search%' OR email LIKE '%$search%') 
        AND role = 'user'")->fetch_assoc()['total'];
$total_pages = ceil($total_customers_count / $limit);

$db->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <script src="https://kit.fontawesome.com/your-kit-id.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body {
    font-family: 'Poppins', sans-serif;
    background-color: #f5ebe0;
    margin: 0;
    padding: 0;
    display: flex;
}

/* Sidebar Styling */
.sidebar {
    width: 260px;
    background-color: #8b5e3c;
    color: white;
    height: 100vh;
    position: fixed;
    padding: 20px;
    display: flex;
    flex-direction: column;
    align-items: center;
    transition: 0.3s ease-in-out;
}
.sidebar h2 {
    text-align:justify;
    margin-bottom: 30px;
    font-size: 22px;
    font-weight: bold;
    color: antiquewhite;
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
    transition: background 0.3s ease-in-out;
}
.sidebar a i {
    margin-right: 10px;
    font-size: 18px;
}
.sidebar a:hover {
    background-color: #6d4c32;
    padding-left: 15px;
}

/* Main Content */
/* Main Content */
.main-content {
            margin-left: 280px;
            padding: 20px;
        }
        .main-content h1 {
            font-size: 26px;
            margin-bottom: 20px;
            margin-left: 30px;
            color: #8b5e3c
        }

        /* Dashboard Container */
        .dashboard-container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
            margin-left: 35px;
        }

        /* Cards */
        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
            text-align: center;
            flex: 1;
            min-width: 250px;
            transition: transform 0.3s ease-in-out;

        }
        .card:hover {
            transform: scale(1.05);
        }
        .card h3 {
            margin: 0;
            font-size: 18px;
            color: #333;
        }
        .card p {
            font-size: 22px;
            font-weight: bold;
            color: #8b5e3c;
            margin-top: 10px;
        }
        .card i {
            font-size: 30px;
            color: #6d4c32;
            margin-bottom: 10px;
        }

/* Search Bar */
.search-bar {
    display: flex;
    gap: 10px;
    margin-bottom: 20px;
    margin-left: 30px;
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

/* Table Styling */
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
}

h2{
    font-size: 26px;
    margin-bottom: 20px;
    margin-left: 30px;
    color: #8b5e3c
}

/* Pagination */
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

td button {
            padding: 5px;
            background-color: #6d4c32;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 5px;
            transition: 0.3s;
        }
        td button:hover {
            background-color: #543d2a;
        }
    td a {
        padding: 5px;
            background-color: #6d4c32;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 5px;
            transition: 0.3s;
    }

    td a:hover {
        background-color: #543d2a;   
    }

/* Responsive Design */
@media (max-width: 768px) {
    .sidebar {
        width: 220px;
    }
    .main-content {
        margin-left: 240px;
        padding: 15px;
    }
    .search-bar {
        margin-left: 15px;
    }
    table {
        margin-left: 15px;
    }
}

@media (max-width: 480px) {
    .sidebar {
        width: 200px;
    }
    .main-content {
        margin-left: 220px;
    }
    .search-bar {
        margin-left: 10px;
        gap: 5px;
    }
    table {
        margin-left: 10px;
    }
}

    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <h2>Coffee Shop Admin</h2>
        <a href="homepage.php"><i class="fas fa-home"></i> Dashboard</a>
        <a href="order.php"><i class="fas fa-clipboard-list"></i> Orders</a>
        <a href="menu.php"><i class="fas fa-coffee"></i> Menu</a>
        <a href="logout.php"><i class="fas fa-cog"></i> Logout</a>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <h1>Dashboard</h1>
        <div class="dashboard-container">
            <div class="card">
                <i class="fas fa-box"></i>
                <h3>Total Orders</h3>
                <p><?php echo $total_orders; ?></p>
            </div>
            <div class="card">
                <i class="fas fa-users"></i>
                <h3>Total Customers</h3>
                <p><?php echo $total_customers; ?></p>
            </div>
            <div class="card">
                <i class="fas fa-dollar-sign"></i>
                <h3>Revenue</h3>
                <p>$<?php echo number_format($total_revenue, 2); ?></p>
            </div>
            <div class="card">
                <i class="fas fa-clock"></i>
                <h3>Pending Orders</h3>
                <p><?php echo $pending_orders; ?></p>
            </div>
        </div>

        <!-- Customer List -->
        <h2>Customer List</h2>
        <div class="search-bar">
            <form method="GET" action="">
                <input type="text" name="search" placeholder="Search customers..." value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit"><i class="fas fa-search"></i> Search</button>
            </form>
        </div>

        <table>
            <tr>
                <th>User ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Email</th>
                <th>Registered Date</th>
                <th>Action</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
    <td><?php echo $row['user_id']; ?></td>
    <td><?php echo htmlspecialchars($row['firstname']); ?></td>
    <td><?php echo htmlspecialchars($row['lastname']); ?></td>
    <td><?php echo htmlspecialchars($row['email']); ?></td>
    <td><?php echo date("M d, Y", strtotime($row['created_at'])); ?></td>
    <td>
        <!-- Corrected Edit link with user_id as a query parameter -->
        <a href="../edit.php?id=<?php echo $row['user_id']; ?>&type=user"><button>Edit</button></a>
        <a href="?delete=<?php echo $row['user_id']; ?>" onclick="return confirm('Are you sure you want to delete this Account?');" class="btn btn-danger">Delete</></a>
    </td>
</tr>

            </tr>
            <?php endwhile; ?>
        </table>

        <!-- Pagination -->
        <div class="pagination">
            <?php if ($page > 1): ?>
                <a href="?search=<?php echo urlencode($search); ?>&page=<?php echo $page - 1; ?>">Prev</a>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <a href="?search=<?php echo urlencode($search); ?>&page=<?php echo $i; ?>" <?php if ($i == $page) echo 'style="background:#543d2a;"'; ?>><?php echo $i; ?></a>
            <?php endfor; ?>

            <?php if ($page < $total_pages): ?>
                <a href="?search=<?php echo urlencode($search); ?>&page=<?php echo $page + 1; ?>">Next</a>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
