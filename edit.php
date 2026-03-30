<?php
// Include database connection
include('config.php');

// Check if ID and type are set and retrieve the record to edit
if (isset($_GET['id']) && isset($_GET['type'])) {
    $id = $_GET['id'];
    $type = $_GET['type'];

    // Fetch user or product data based on type
    if ($type == 'user') {
        // Fetch user data from the database
        $query = "SELECT * FROM users WHERE user_id = ?";
        $stmt = $db->prepare($query);
        if ($stmt === false) {
            die("Error preparing query: " . $db->error); // Capture error if prepare fails
        }

        $stmt->bind_param("i", $id); // Bind the user_id
        if (!$stmt->execute()) {
            die("Error executing query: " . $stmt->error); // Capture error if execute fails
        }

        $result = $stmt->get_result();
        if ($result && $result->num_rows > 0) {
            $user = $result->fetch_assoc(); // Fetch user data
        } else {
            echo "No user found with the provided ID.";
        }
    } elseif ($type == 'product') {
        // Fetch product data from the database
        $query = "SELECT * FROM products WHERE product_id = ?";
        $stmt = $db->prepare($query);
        if ($stmt === false) {
            die("Error preparing query: " . $db->error); // Capture error if prepare fails
        }

        $stmt->bind_param("i", $id); // Bind the product_id
        if (!$stmt->execute()) {
            die("Error executing query: " . $stmt->error); // Capture error if execute fails
        }

        $result = $stmt->get_result();
        if ($result && $result->num_rows > 0) {
            $product = $result->fetch_assoc(); // Fetch product data
        } else {
            echo "No product found with the provided ID.";
        }
    }
}

// Update user or product data
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $type = $_POST['type'];

    if ($type == 'user') {
        // Update user data
        $firstname = $_POST['firstname'];
        $lastname = $_POST['lastname'];
        $email = $_POST['email'];

        $updateQuery = "UPDATE users SET firstname = ?, lastname = ?, email = ? WHERE user_id = ?";
        $stmt = $db->prepare($updateQuery);
        if ($stmt === false) {
            die("Error preparing update query: " . $db->error); // Capture error if prepare fails
        }

        $stmt->bind_param("sssi", $firstname, $lastname, $email, $id); // Bind user fields and id
        if (!$stmt->execute()) {
            die("Error executing update query: " . $stmt->error); // Capture error if execute fails
        }

        echo "<script>alert('User Updated Successfully!'); location.href='admin/homepage.php';</script>";

    } elseif ($type == 'product') {
        // Update product data
        $product_name = $_POST['product_name'];
        $price = $_POST['price'];
        $stock = $_POST['stock'];

        $updateQuery = "UPDATE products SET name = ?, price = ?, stock = ? WHERE product_id = ?";
        $stmt = $db->prepare($updateQuery);
        if ($stmt === false) {
            die("Error preparing update query: " . $db->error); // Capture error if prepare fails
        }

        $stmt->bind_param("ssii", $product_name, $price, $stock, $id); // Bind product fields and id
        if (!$stmt->execute()) {
            die("Error executing update query: " . $stmt->error); // Capture error if execute fails
        }

        echo "<script>alert('Product Updated Successfully!!'); location.href='admin/menu.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit <?php echo ($type == 'user' ? "User" : "Product"); ?></title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5ebe0;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .container {
            background-color: #fff;
            padding: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            width: 400px;
        }
        h1 {
            color: #8b5e3c;
            text-align: center;
            margin-bottom: 20px;
        }
        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        label {
            font-weight: bold;
            color: #333;
        }
        input[type="text"], input[type="email"], input[type="number"] {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
        }
        button {
            background-color: #8b5e3c;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s ease;
        }
        button:hover {
            background-color: #6d4c32;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group input {
            width: 100%;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Edit <?php echo ($type == 'user' ? "User" : "Product"); ?></h1>
        <form method="POST">
            <input type="hidden" name="type" value="<?php echo $type; ?>">

            <?php if ($type == 'user'): ?>
                <!-- User Edit Form -->
                <div class="form-group">
                    <label for="firstname">First Name</label>
                    <input type="text" name="firstname" id="firstname" value="<?php echo htmlspecialchars($user['firstname']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="lastname">Last Name</label>
                    <input type="text" name="lastname" id="lastname" value="<?php echo htmlspecialchars($user['lastname']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                </div>

            <?php elseif ($type == 'product'): ?>
                <!-- Product Edit Form -->
                <div class="form-group">
                    <label for="product_name">Product Name</label>
                    <input type="text" name="product_name" id="product_name" value="<?php echo htmlspecialchars($product['name']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="price">Price</label>
                    <input type="text" name="price" id="price" value="<?php echo htmlspecialchars($product['price']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="stock">Stock</label>
                    <input type="number" name="stock" id="stock" value="<?php echo htmlspecialchars($product['stock']); ?>" required>
                </div>

            <?php endif; ?>

            <button type="submit">Save Changes</button>
        </form>
    </div>
</body>
</html>
