<?php
session_start();
include '../config.php';

// Fetch products with category_id 4 (Breakfast)
$products = [];
$prod_query = "SELECT * FROM products WHERE category_id = 4";
$prod_result = $db->query($prod_query);

if ($prod_result->num_rows > 0) {
    while ($row = $prod_result->fetch_assoc()) {
        $products[] = $row;
    }
} else {
    $message = "No products available in this category.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Breakfast - La Villa del Cafe</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
                /* Existing Styles */
                .product-card img {
            height: 200px;
            object-fit: cover;
        }
        .product-card .card-body {
            background-color: #f7f1e1;
        }
        .product-card .card-title {
            color: #3e2b1f;
        }
        .product-card .card-text {
            color: #6f4f2f;
        }

        /* Button Styling */
        .product-card .btn, 
        input[type="submit"], 
        button {
            background-color: #6f4f2f;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 5px;
            transition: background-color 0.3s ease, transform 0.2s;
        }
        
        .product-card .btn:hover, 
        input[type="submit"]:hover, 
        button:hover {
            background-color: #3e2b1f;
            transform: scale(1.05);
        }

        /* Input Fields */
        input[type="text"], 
        input[type="number"], 
        input[type="email"], 
        input[type="password"], 
        textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #6f4f2f;
            border-radius: 5px;
            background-color: #f7f1e1;
            color: #3e2b1f;
            outline: none;
        }

        input[type="text"]:focus, 
        input[type="number"]:focus, 
        input[type="email"]:focus, 
        input[type="password"]:focus, 
        textarea:focus {
            border-color: #3e2b1f;
            box-shadow: 0 0 5px rgba(63, 43, 31, 0.5);
        }

    </style>
</head>
<body>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">La Villa del Cafe</a>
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

    <!-- Breakfast Menu -->
    <section class="container py-5">
        <h2 class="text-center mb-4">Breakfast Menu</h2>
        <div class="row g-4">
            <?php if (!empty($products)): ?>
                <?php foreach ($products as $product): ?>
                <div class="col-md-3">
                    <div class="card product-card h-100">
                        <img src="../image/<?= htmlspecialchars($product['image']) ?>" class="card-img-top" alt="<?= htmlspecialchars($product['name']) ?>">
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($product['name']) ?></h5>
                            <p class="card-text"><?= htmlspecialchars(substr($product['description'], 0, 50)) ?>...</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="h5">$<?= number_format($product['price'], 2) ?></span>
                                <form action="cart.php" method="POST">
                                    <input type="hidden" name="product_id" value="<?= $product['product_id'] ?>">
                                    <input type="hidden" name="product_name" value="<?= $product['name'] ?>">
                                    <input type="hidden" name="product_price" value="<?= $product['price'] ?>">
                                    <input type="hidden" name="product_image" value="<?= $product['image'] ?>">
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" name="add_to_cart" class="btn btn-dark">Add to Cart</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <p class="text-center"><?= $message ?? 'No products available in this category.' ?></p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <div class="container text-center">
            <p>&copy; 2025 LA VILLA DEL CAFE. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php $db->close(); ?>
