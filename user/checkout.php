<?php
session_start();
include '../config.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Check if cart is empty
if (empty($_SESSION['cart'])) {
    echo "<script>alert('Your cart is empty!'); window.location.href='cart.php';</script>";
    exit();
}

// Calculate total price
$total_price = 0;
foreach ($_SESSION['cart'] as $item) {
    $total_price += $item['price'] * $item['quantity'];
}

// Place Order
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $status = "Pending";

    // Insert into orders table
    $query = "INSERT INTO orders (user_id, total_price, status, order_date) VALUES (?, ?, ?, NOW())";
    $stmt_order = $db->prepare($query);

    if (!$stmt_order) {
        die("Error preparing statement (orders): " . $db->error);
    }

    $stmt_order->bind_param("ids", $user_id, $total_price, $status);

    if ($stmt_order->execute()) {
        $order_id = $stmt_order->insert_id;
        $stmt_order->close();

        
        foreach ($_SESSION['cart'] as $item) {
            $query_item = "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)";
            $stmt_item = $db->prepare($query_item);


            if (!$stmt_item) {
                die("Error preparing statement (orders): " . $db->error);
            }

            $stmt_item->bind_param("iiid", $order_id, $item['id'], $item['quantity'], $item['price']);
            $stmt_item->execute();
            $stmt_item->close();
        }

        // Clear cart after order
        unset($_SESSION['cart']);

        echo "<script>alert('Order placed successfully! Order ID: $order_id'); window.location.href='my_order.php';</script>";
    } else {
        echo "<script>alert('Failed to place order. Please try again!');</script>";
    }
    $db->close();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<style>


/* General styles */
body {
    font-family: 'Arial', sans-serif;
    background-color: #F5F5F5; /* Soft cream background */
    margin: 0;
    padding: 0;
}

/* Checkout Container */
.checkout-container {
    width: 50%;
    margin: 50px auto;
    background: #D7CCC8; /* Latte Beige */
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.15);
    text-align: center;
}

/* Table Styles */
.cart-summary table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

.cart-summary th, .cart-summary td {
    border: 1px solid #BCAAA4; /* Light brown border */
    padding: 12px;
    text-align: center;
}

.cart-summary th {
    background-color: #6D4C41; /* Mocha Brown */
    color: white;
}

/* Total Section */
.total-section {
    margin: 20px 0;
    font-size: 20px;
    font-weight: bold;
    color: #4E342E; /* Espresso Brown */
}

/* Buttons */
.btn-confirm {
    background-color: #6D4C41; /* Mocha Brown */
    color: white;
    padding: 12px 20px;
    font-size: 16px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    transition: 0.3s;
}

.btn-confirm:hover {
    background-color: #4E342E; /* Espresso Brown */
}

.btn-back {
    display: inline-block;
    margin-top: 15px;
    text-decoration: none;
    font-size: 14px;
    color: #6D4C41;
    transition: 0.3s;
}

.btn-back:hover {
    text-decoration: underline;
}

/* Responsive Design */
@media (max-width: 768px) {
    .checkout-container {
        width: 90%;
    }
}

</style>
<body>
    <div class="checkout-container">
        <h2>☕ Checkout</h2>
        <p>Confirm your order before proceeding.</p>

        <div class="cart-summary">
            <table>
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($_SESSION['cart'] as $item): ?>
                    <tr>
                        <td><?= htmlspecialchars($item['name']) ?></td>
                        <td>₱<?= number_format($item['price'], 2) ?></td>
                        <td><?= $item['quantity'] ?></td>
                        <td>₱<?= number_format($item['price'] * $item['quantity'], 2) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="total-section">
            <h3>Total: ₱<?= number_format($total_price, 2) ?></h3>
        </div>

        <form method="POST" class="checkout-form">
            <button type="submit" class="btn-confirm">Confirm Order</button>
        </form>

        <a href="cart.php" class="btn-back">← Back to Cart</a>
    </div>
</body>
</html>
