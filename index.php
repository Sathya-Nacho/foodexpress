<?php
session_start();
include("includes/db.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodExpress</title>

    <link rel="stylesheet" href="css/style.css">

    <!-- Font Awesome -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>

<!-- Navbar -->
<header>
    <div class="logo">🍔 FoodExpress</div>
        <button class="menu-toggle" onclick="document.querySelector('nav').classList.toggle('active')">
        <span></span>
        <span></span>
        <span></span>
    </button>

    <nav>
        <a href="#">Home</a>
        <a href="#">Menu</a>
        <a href="offers.php">Offers</a>
        <a href="contact.php">Contact</a>

        <?php if(isset($_SESSION['user_id'])): ?>
            <a href="orders.php">My Orders</a>
        <?php endif; ?>

        <a href="cart.php" class="cart-btn">
            🛒 Cart
            <?php
            $cartCountQuery = mysqli_query($conn, "SELECT SUM(quantity) as total FROM cart WHERE user_id = " . intval($_SESSION['user_id'] ?? 0));
            $cartCountRow = mysqli_fetch_assoc($cartCountQuery);
            $cartCount = $cartCountRow['total'] ? $cartCountRow['total'] : 0;
            ?>
            <span class="cart-count"><?= $cartCount ?></span>
        </a>

        <?php if(isset($_SESSION['user_id'])): ?>
            <div class="user-profile">
                <div class="profile-avatar">
                    <?= strtoupper(substr($_SESSION['user_name'], 0, 1)) ?>
                </div>
                <span class="welcome-text"><?= htmlspecialchars($_SESSION['user_name']) ?></span>
            </div>
            <a href="logout.php" class="login-btn">Logout</a>
        <?php else: ?>
            <a href="login.php" class="login-btn">Login</a>
        <?php endif; ?>

    </nav>
</header>




<!-- Hero Section -->
<section class="hero">
    <div class="hero-bg" id="bg1"></div>
    <div class="hero-bg" id="bg2"></div>

    <div class="hero-overlay">
        <h1>Delicious Food Delivered To Your Door</h1>
        <p>Order your favourite food online</p>

        <div class="search-box">
    <input type="text" id="searchInput" placeholder="Search food...">
    <button>Search</button>
</div>
    </div>
</section>
<!-- Popular Foods -->
<section class="foods">

<h2>Popular Foods</h2>

<div class="food-container">

<?php

$sql="SELECT * FROM foods WHERE status='Available'";

$result=mysqli_query($conn,$sql);

while($row=mysqli_fetch_assoc($result))
{
    

?>
<p id="noResults" style="display:none;text-align:center;grid-column:1/-1;font-size:18px;color:#888;">
    No food items found 🍽️
</p>

<div class="food-card" data-name="<?php echo strtolower($row['food_name']); ?>">

<img src="admin/upload/<?php echo $row['image']; ?>">

<h3><?php echo $row['food_name']; ?></h3>

<p>₹<?php echo $row['price']; ?></p>

<a href="add_to_cart.php?id=<?= $row['id']; ?>">
    <button class="add-to-cart">Add to Cart</button>
</a>

</div>

<?php
}
?>

</div>

</div>

</section>
<a href="https://wa.me/917904513580?text=Hi!%20I%20have%20a%20question%20about%20FoodExpress" 
   target="_blank" 
   class="whatsapp-float">
    <i class="fa-brands fa-whatsapp"></i>
</a>

<footer>
    Copyright © 2026 FoodExpress
</footer>
<script src="script.js"></script>

</body>
</html>