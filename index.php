<?php
// index.php - Homepage

// Include necessary files
include 'config/config.php';

// Fetch products from database
$products = fetchProducts();

// Display HTML
?>
<!DOCTYPE html>
<html>
<head>
    <title>Home</title>
    <link rel='stylesheet' type='text/css' href='css/style.css'>
</head>
<body>
    <h1>Welcome to E-Commerce Site</h1>
    <h2>Products</h2>
    <ul>
        <?php foreach($products as $product): ?>
            <li><a href='product-detail.php?id=<?php echo $product['id']; ?>'><?php echo $product['name']; ?></a></li>
        <?php endforeach; ?>
    </ul>
</body>
</html>