<?php
include '../config.php'; // Your database connection file

// Initialize variables
$search = isset($_GET['search']) ? $_GET['search'] : '';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;
$start = ($page - 1) * $limit;

// Fetch menu items with search functionality
$sql = "SELECT * FROM products 
        WHERE name LIKE '%$search%' 
        LIMIT $start, $limit";
$result = $db->query($sql);

// Check for query errors
if (!$result) {
    die("Query failed: " . $db->error);
}

// Count total menu items for pagination
$total_items = $db->query("SELECT COUNT(*) AS total FROM products WHERE name LIKE '%$search%'")->fetch_assoc()['total'];
$total_pages = ceil($total_items / $limit);

// Add product functionality
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_product'])) {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $category = $_POST ['category_id'];
    $stock = $_POST['stock'];
    $image = $_FILES['image']['name'];
    $image_temp = $_FILES['image']['tmp_name'];
    $created_at = date('Y-m-d H:i:s');
    
    // Move uploaded image to a folder
    move_uploaded_file($image_temp, "../image/$image");
    
    $sql = "INSERT INTO products (name, description, price, stock, image, created_at, category_id) 
            VALUES ('$name', '$description', '$price', '$stock', '$image', '$created_at', '$category')";
    $db->query($sql);
    
    header("Location: menu.php"); // Redirect to refresh the page
    exit;
}

// Edit product functionality
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit_product'])) {
    $product_id = $_POST['product_id'];
    $name = $_POST['name'];
    $description = $_POST['description'];
    $category = $_POST ['category_id'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $image = $_FILES['image']['name'] ? $_FILES['image']['name'] : $_POST['existing_image'];
    $image_temp = $_FILES['image']['tmp_name'] ? $_FILES['image']['tmp_name'] : null;
    
    if ($image_temp) {
        // Move uploaded image to a folder
        move_uploaded_file($image_temp, "../images$image");
    }
    
    $sql = "UPDATE products SET name='$name', description='$description', price='$price', stock='$stock', image='$image', category_id='$category' WHERE product_id='$product_id'";
    $db->query($sql);
    
    header("Location: menu.php"); // Redirect to refresh the page
    exit;
}

// Delete product functionality
if (isset($_GET['delete'])) {
    $product_id = $_GET['delete'];
    
    $sql = "DELETE FROM products WHERE product_id='$product_id'";
    $db->query($sql);
    
    header("Location: menu.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Menu - Admin Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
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
        }
        .sidebar h2 {
            text-align: center;
            margin-bottom: 20px;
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
        }
        .sidebar a:hover {
            background-color: #6d4c32;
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
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            margin-left: 30px;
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
        td button {
            padding: 5px;
            background-color: #6d4c32;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 5px;
            transition: 0.3s;
            margin-bottom: 10px;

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
        .form-container {
            margin-bottom: 30px;
            background-color: white;
            margin-left: 30px;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .form-container input, .form-container textarea, .form-container button {
            width: 100%;
            padding: 10px;
            margin: 5px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .form-container button {
            background-color: #6d4c32;
            color: white;
            cursor: pointer;
        }
        .form-container button:hover {
            background-color: #543d2a;
        }

        .form-container h3{
            color: #8b5e3c;
            font-size: 28px;
            margin-left: 30px;
        }

        h3 {
            color: #8b5e3c;
            font-size: 28px;
            margin-left: 30px;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>Coffee Shop Admin</h2>
        <a href="homepage.php"><i class="fas fa-home"></i> Dashboard</a>
        <a href="order.php"><i class="fas fa-clipboard-list"></i> Orders</a>
        <a href="menu.php"><i class="fas fa-coffee"></i> Menu</a>
        <a href="logout.php"><i class="fas fa-cog"></i> Logout</a>
    </div>

    <div class="main-content">
        <h1>Manage Menu</h1>

        <!-- Add Product Form -->
        <div class="form-container">
            <h3>Add New Product</h3>
            <form method="POST" enctype="multipart/form-data">
                <input type="text" name="name" placeholder="Product Name" required>
                <textarea name="description" placeholder="Product Description" required></textarea>
                <input type="number" name="category_id" placeholder="Category ID" required>
                <input type="number" name="price" placeholder="Price" step="0.01" required>
                <input type="number" name="stock" placeholder="Stock" required>
                <input type="file" name="image" required>
                <button type="submit" name="add_product">Add Product</button>
            </form>
        </div>

        <!-- Search Bar -->
        <h3>Item List</h3>
        <div class="search-bar">
            <form method="GET" action="menu.php">
                <input type="text" name="search" placeholder="Search menu items..." value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit"><i class="fas fa-search"></i> Search</button>
            </form>
        </div>

        <!-- Product Table -->
        <table>
            <tr>
                <th>Product ID</th>
                <th>Name</th>
                <th>Description</th>
                <th>Category</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Actions</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['product_id']; ?></td>
                <td><?php echo htmlspecialchars($row['name']); ?></td>
                <td><?php echo htmlspecialchars($row['description']); ?></td>
                <td><?php echo htmlspecialchars($row['category_id']); ?></td>
                <td><?php echo "$" . number_format($row['price'], 2); ?></td>
                <td><?php echo $row['stock']; ?></td>
                <td>
                    <a href="../edit.php?id=<?php echo $row['product_id']; ?>&type=product"><button>Edit</button></a>
                    <a href="?delete=<?php echo $row['product_id']; ?>" onclick="return confirm('Are you sure you want to delete this item?');" class="btn btn-danger">Delete</button></a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>

        <!-- Pagination -->
        <div class="pagination">
            <?php if ($page > 1): ?>
                <a href="?search=<?php echo urlencode($search); ?>&page=<?php echo $page - 1; ?>">Previous</a>
            <?php endif; ?>
            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <a href="?search=<?php echo urlencode($search); ?>&page=<?php echo $i; ?>"><?php echo $i; ?></a>
            <?php endfor; ?>
            <?php if ($page < $total_pages): ?>
                <a href="?search=<?php echo urlencode($search); ?>&page=<?php echo $page + 1; ?>">Next</a>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
