<?php
session_start();

// Initialize cart if not set
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Check if "Add to Cart" button is clicked
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    $product_name = $_POST['product_name'];
    $product_price = $_POST['product_price'];
    $product_image = $_POST['product_image'];
    $product_stock = $_POST['product_stock']; // ✅ Get stock from form
    $quantity = 1; // Default quantity

    // Check if product exists in the cart
    if (isset($_SESSION['cart'][$product_id])) {
        // Ensure stock is not exceeded
        if ($_SESSION['cart'][$product_id]['quantity'] < $_SESSION['cart'][$product_id]['stock']) {
            $_SESSION['cart'][$product_id]['quantity'] += 1;
        } else {
            echo "<script>alert('Maximum stock reached!');</script>";
        }
    } else {
        // ✅ Include stock when adding to the cart
        $_SESSION['cart'][$product_id] = [
            'id' => $product_id,
            'name' => $product_name,
            'price' => $product_price,
            'quantity' => $quantity,
            'image' => $product_image,
            'stock' => $product_stock // ✅ Added stock
        ];
    }

    // Redirect back to the menu page
    header("Location: homepage.php");
    exit();
}

// Update Cart
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_cart'])) {
    $product_id = intval($_POST['product_id']);
    $quantity = intval($_POST['quantity']);

    // Check if product exists in the cart
    if (isset($_SESSION['cart'][$product_id])) {
        // ✅ Ensure stock validation before updating quantity
        if ($quantity > 0 && $quantity <= $_SESSION['cart'][$product_id]['stock']) {
            $_SESSION['cart'][$product_id]['quantity'] = $quantity;
        } else {
            echo "<script>alert('Invalid quantity!');</script>";
        }
    }

    header("Location: cart.php");
    exit();
}

// Remove from Cart
if (isset($_GET['remove'])) {
    $product_id = intval($_GET['remove']);
    unset($_SESSION['cart'][$product_id]);
    header("Location: cart.php");
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css"> <!-- Link to your uniform CSS -->
</head>

<style>

    /* General Page Styling */
body {
    font-family: 'Poppins', sans-serif;
    background-color: #f8f9fa;
    color: #333;
    margin: 0;
    padding: 0;
}

nav {
        background-color: #3e2b1f; /* Dark coffee color */
    }

    nav .navbar-brand {
        color: #f4e1d2; /* Light cream color */
    }

    nav .navbar-nav .nav-link {
        color: #f4e1d2;
    }

    nav .navbar-nav .nav-link:hover {
        color: #d3bba3; /* Lighter coffee color */
    }

/* Container Styling */
.container {
    max-width: 1100px;
    margin: auto;
    padding: 20px;
}

/* Header */
h2 {
    font-weight: bold;
    color: #5a3e2b; /* Dark brown */
}

/* Cart Table Styling */
.table {
    background: #f5ebe0; /* Light beige */
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0px 4px 10px rgba(90, 62, 43, 0.2); /* Brown shadow */
}

.table th {
    background: #8b5e3b; /* Medium brown */
    color: white;
    text-align: center;
    padding: 12px;
}

.table td {
    vertical-align: middle;
    text-align: center;
    padding: 10px;
}

.table tbody tr:hover {
    background: #e5d5c5; /* Soft beige */
}

/* Product Image */
.table img {
    border-radius: 5px;
    width: 50px;
    height: 50px;
    object-fit: cover;
}

/* Order Summary Card */
.card {
    border-radius: 10px;
    box-shadow: 0px 4px 10px rgba(90, 62, 43, 0.2);
    background: #f5ebe0; /* Light beige */
}

.card-title {
    font-weight: bold;
    color: #5a3e2b; /* Dark brown */
}

.card-body {
    background: #faedcd; /* Light cream */
    border-radius: 8px;
}

/* Buttons */
.btn {
    font-weight: bold;
    border-radius: 5px;
    transition: all 0.3s ease;
}

.btn-warning {
    background: #d4a373; /* Warm beige */
    color: white;
}

.btn-warning:hover {
    background: #c38154; /* Deeper warm brown */
}

.btn-danger {
    background: #a64b2a; /* Reddish brown */
    color: white;
}

.btn-danger:hover {
    background: #7f331a; /* Darker reddish brown */
}

.btn-success {
    background: #795548; /* Coffee brown */
    color: white;
}

.btn-success:hover {
    background: #5d4037; /* Dark coffee */
}

.btn-outline-secondary {
    border-color: #8b5e3b; /* Medium brown */
    color: #8b5e3b;
}

.btn-outline-secondary:hover {
    background: #8b5e3b;
    color: white;
}
.btn-primary{
    background: #795548; /* Coffee brown */
    color: white;
}
.btn-primary:hover {
    background: #5d4037;
}

/* Alert Box */
.alert {
    font-size: 14px;
    border-radius: 5px;
    background: #f5ebe0; /* Light beige */
    color: #5a3e2b; /* Dark brown */
    border: 1px solid #8b5e3b; /* Medium brown */
}

.input .quantity {
    align-items: center;
}

/* Responsive Design */
@media (max-width: 768px) {
    .container {
        padding: 15px;
    }

    .table th, .table td {
        font-size: 14px;
    }

    .btn {
        font-size: 14px;
        padding: 8px 12px;
    }
}


</style>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">La Villa del Caffe</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="homepage.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="cart.php">Cart</a></li>
                    <li class="nav-item"><a class="nav-link" href="my_order.php">My Order</a></li>
                    <li class="nav-item"><a class="nav-link" href="profile.php">Profile</a></li>
                </ul>
            </div>
        </div>
    </nav>


    <div class="container mt-5">
        <h2 class="text-center">Your Cart</h2>
        <div class="cart-container">
            <?php if (!empty($_SESSION['cart'])): ?>
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Total</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $total = 0; ?>
                        <?php foreach ($_SESSION['cart'] as $item): ?>
                            <?php $subtotal = $item['price'] * $item['quantity']; ?>
                            <?php $total += $subtotal; ?>
                            <tr>
                                <td>
                                    <img src="../image/<?= $item['image'] ?>" width="50" class="me-3">
                                    <?= $item['name'] ?>
                                </td>
                                <td>$<?= number_format($item['price'], 2) ?></td>
                                <td>
                                <form action="cart.php" method="POST" class="d-flex align-items-center">
                                    <input type="hidden" name="product_id" value="<?= $item['id'] ?>">
                                    <input type="number" name="quantity" value="<?= $item['quantity'] ?>" 
                                    min="1" max="<?= isset($item['stock']) ? $item['stock'] : 10 ?>" 
                                    class="form-control me-2" style="width: 80px">
                                    <button type="submit" name="update_cart" class="btn btn-warning btn-sm">Update</button>
                                </form>




                                </td>
                                <td>$<?= number_format($subtotal, 2) ?></td>
                                <td>
                                    <a href="cart.php?remove=<?= $item['id'] ?>" class="btn btn-danger btn-sm">Remove</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <div class="text-end">
                    <h4>Total: $<?= number_format($total, 2) ?></h4>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="checkout.php" class="btn btn-success">Proceed to Checkout</a>
                    <?php else: ?>
                        <div class="alert alert-warning mt-3">
                            <a href="../login.php" class="alert-link">Login</a> to checkout.
                        </div>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="alert alert-info text-center">Your cart is empty.</div>
            <?php endif; ?>
        </div>
        <div class="text-center mt-4">
            <a href="homepage.php" class="btn btn-primary">Continue Shopping</a>
        </div>
    </div>
</body>
</html>
