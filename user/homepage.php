<?php
session_start();

include '../config.php';


// Fetch categories
$categories = [];
$cat_query = "SELECT * FROM categories";
$cat_result = $db->query($cat_query);

if ($cat_result->num_rows > 0) {
    while($row = $cat_result->fetch_assoc()) {
        $categories[$row['category_id']] = $row;
    }
}


// Fetch featured products
$products = [];
$prod_query = "SELECT * FROM products ORDER BY RAND() LIMIT 4";
$prod_result = $db->query($prod_query);

if ($prod_result->num_rows > 0) {
    while($row = $prod_result->fetch_assoc()) {
        $products[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>La Villa del Cafe</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
   
    /* Hero Section */
    .hero-section {
        background: url('coffee-bg.jpg') center/cover;
        height: 400px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        background-color: #4e3629; /* Coffee brown background */
        margin-bottom: 20px;
    }

    /* Navigation Bar */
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

    /* Category Cards */
    .category-card {
        transition: transform 0.3s;
        border: 1px solid #d3bba3; /* Light coffee border */
        margin-bottom: 20px;
  
    }

    .category-card:hover {
        transform: translateY(-5px);
        box-shadow: 0px 10px 20px rgba(0,0,0,0.1); /* Soft shadow on hover */
    }

    .category-card img {
        height: 200px;
        object-fit: cover;
    }

    .category-card .card-body {
        background-color: #f7f1e1; /* Off-white cream color */
    }

    .category-card .card-title {
        color: #3e2b1f; /* Dark coffee color */
    }

    .category-card .card-text {
        color: #6f4f2f; /* Medium coffee color */
    }

    .category-card .btn {
        background-color: #6f4f2f; /* Coffee color */
        color: white;
    }

    .category-card .btn:hover {
        background-color: #3e2b1f; /* Dark coffee on hover */
    }

    /* Product Cards */
    .product-card img {
        height: 200px;
        object-fit: cover;
    }

    .product-card .card-body {
        background-color: #f7f1e1; /* Off-white cream color */
    }

    .product-card .card-title {
        color: #3e2b1f; /* Dark coffee color */
    }

    .product-card .card-text {
        color: #6f4f2f; /* Medium coffee color */
    }

    .product-card .btn {
        background-color: #6f4f2f; /* Coffee color */
        color: white;
    }

    .product-card .btn:hover {
        background-color: #3e2b1f; /* Dark coffee on hover */
    }

    /* Section Backgrounds */
    #categories {
        background-color: #d3bba3; /* Light coffee color */
    }

    #products {
        background-color: #f4e1d2; /* Light cream color */
    }

    /* Footer */
    footer {
        background-color: #3e2b1f; /* Dark coffee color */
    }

    footer p {
        color: #f4e1d2; /* Light cream color */
    }
</style>

</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">La Villa del Caffe</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="cart.php">Cart</a></li>
                    <li class="nav-item"><a class="nav-link" href="my_order.php">My Order</a></li>
                    <li class="nav-item"><a class="nav-link" href="profile.php">Profile</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="hero-section">
        <div class="text-center">
            <h1 class="display-1">LA VILLA DEL CAFFE</h1>
            <p class="lead">Where caffeine meets the sea!</p>
        </div>
    </div>

    <!-- Top Categories -->
    <section class="container py-5" id="categories">
    <h2 class="text-center mb-4">TOP CATEGORIES</h2>
    <div class="row g-4">
        <?php foreach ($categories as $category): ?>
        <div class="col-md-3">
            <div class="card category-card h-100">
                <img src="../image/<?= $category['image'] ?? 'default-category.jpg' ?>" class="card-img-top" alt="<?= $category['category_name'] ?>">
                <div class="card-body text-center">
                    <h5 class="card-title"><?= $category['category_name'] ?></h5>
                    <p class="card-text"><?= $category['description'] ?></p>

                    <!-- Check category and dynamically set the link -->
                    <?php if ($category['category_name'] == 'Juices'): ?>
                        <a href="juices.php" class="btn btn-dark">View Menu</a>
                    <?php elseif ($category['category_name'] == 'Pastries'): ?>
                        <a href="pastries.php" class="btn btn-dark">View Menu</a>
                    <?php elseif ($category['category_name'] == 'Drinks'): ?>
                        <a href="drinks.php" class="btn btn-dark">View Menu</a>
                    <?php elseif ($category['category_name'] == 'Breakfast'): ?>
                        <a href="breakfast.php" class="btn btn-dark">View Menu</a>
                    <?php else: ?>
                        <a href="category.php?id=<?= $category['category_id'] ?>" class="btn btn-dark">View Menu</a>
                    <?php endif; ?>
                    
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>


    <!-- Featured Products -->
    <section class="bg-light py-5" id="products">
        <div class="container">
            <h2 class="text-center mb-4">Featured Items</h2>
            <div class="row g-4">
                <?php foreach ($products as $product): ?>
                <div class="col-md-3">
                    <div class="card product-card h-100">
                        <img src="../image/<?= $product['image'] ?>" class="card-img-top" alt="<?= $product['name'] ?>">
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($product['name']) ?></h5>
                            <p class="card-text"><?= htmlspecialchars(substr($product['description'], 0, 50)) ?>...</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="h5">$<?= number_format($product['price'], 2) ?></span>
                                <form action="cart.php" method="POST">
                                    <input type="hidden" name="product_id" value="<?= htmlspecialchars($product['product_id']) ?>">
                                    <input type="hidden" name="product_name" value="<?= htmlspecialchars($product['name']) ?>">
                                    <input type="hidden" name="product_price" value="<?= htmlspecialchars($product['price']) ?>">
                                    <input type="hidden" name="product_image" value="<?= htmlspecialchars($product['image']) ?>">
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" name="add_to_cart" class="btn btn-dark">Add to Cart</button>
                                </form>
                            </div>
                        </div>

                    </div>
                </div>
                <?php endforeach; ?>
            </div>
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

