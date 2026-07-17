<?php
include("includes/auth.php");
include("includes/db.php");

$user_id = $_SESSION['user_id'];

// Get all orders for this user
$stmt = mysqli_prepare($conn, "
SELECT * FROM orders
WHERE user_id = ?
ORDER BY id DESC
");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$orders = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Orders - FoodExpress</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    min-height:100vh;
    background: linear-gradient(-45deg, #fff5e6, #ffe0cc, #ffd1b3, #ffe8d6);
    background-size:400% 400%;
    animation:gradientShift 15s ease infinite;
    padding:50px 20px;
}

@keyframes gradientShift {
    0%{ background-position:0% 50%; }
    50%{ background-position:100% 50%; }
    100%{ background-position:0% 50%; }
}

.page-header{
    text-align:center;
    margin-bottom:35px;
}

.page-header .icon{
    font-size:40px;
}

.page-header h1{
    font-size:28px;
    color:#222;
    margin-top:8px;
}

.page-header p{
    color:#888;
    font-size:14px;
    margin-top:5px;
}

.orders-container{
    max-width:800px;
    margin:0 auto;
    display:flex;
    flex-direction:column;
    gap:20px;
}

.order-card{
    background:white;
    border-radius:16px;
    box-shadow:0 10px 30px rgba(0,0,0,.08);
    overflow:hidden;
    transition:.3s;
}

.order-card:hover{
    box-shadow:0 15px 35px rgba(0,0,0,.12);
}

.order-card-header{
    background:linear-gradient(135deg,#ff5722,#ff8a50);
    color:white;
    padding:16px 24px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    flex-wrap:wrap;
    gap:8px;
}

.order-card-header .order-id{
    font-weight:700;
    font-size:16px;
}

.order-card-header .order-status{
    background:rgba(255,255,255,.25);
    padding:4px 14px;
    border-radius:20px;
    font-size:13px;
    font-weight:600;
}

.order-card-body{
    padding:20px 24px;
}

.order-info-row{
    display:flex;
    justify-content:space-between;
    font-size:14px;
    color:#555;
    padding:6px 0;
    border-bottom:1px dashed #eee;
}

.order-info-row:last-of-type{
    border-bottom:none;
}

.order-info-row i{
    color:#ff5722;
    margin-right:8px;
    width:16px;
}

.order-items-list{
    margin-top:15px;
    padding-top:15px;
    border-top:1px solid #f0f0f0;
}

.order-items-list h4{
    font-size:13px;
    color:#999;
    text-transform:uppercase;
    letter-spacing:.5px;
    margin-bottom:10px;
}

.order-item-row{
    display:flex;
    align-items:center;
    gap:12px;
    padding:8px 0;
}

.order-item-row img{
    width:50px;
    height:50px;
    border-radius:8px;
    object-fit:cover;
}

.order-item-row .item-name{
    flex:1;
    font-size:14px;
    color:#333;
}

.order-item-row .item-qty{
    font-size:13px;
    color:#999;
}

.order-item-row .item-price{
    font-weight:600;
    color:#ff5722;
    font-size:14px;
}

.order-total-row{
    display:flex;
    justify-content:space-between;
    margin-top:15px;
    padding-top:15px;
    border-top:2px solid #ff5722;
    font-weight:700;
    font-size:18px;
    color:#222;
}

.empty-state{
    text-align:center;
    background:white;
    border-radius:16px;
    padding:60px 30px;
    max-width:500px;
    margin:0 auto;
    box-shadow:0 10px 30px rgba(0,0,0,.08);
}

.empty-state .icon{
    font-size:50px;
    margin-bottom:15px;
}

.empty-state h3{
    color:#333;
    margin-bottom:8px;
}

.empty-state p{
    color:#888;
    font-size:14px;
    margin-bottom:25px;
}

.empty-state a{
    display:inline-block;
    padding:12px 30px;
    background:linear-gradient(135deg,#ff5722,#ff8a50);
    color:white;
    text-decoration:none;
    border-radius:25px;
    font-weight:600;
    box-shadow:0 8px 20px rgba(255,87,34,.35);
}

.back-home{
    display:block;
    text-align:center;
    margin-top:30px;
    font-size:14px;
    color:#888;
    text-decoration:none;
}

.back-home:hover{
    color:#ff5722;
}
@media (max-width: 480px){
    .login-wrapper,
    .register-wrapper,
    .checkout-wrapper,
    .cart-wrapper,
    .success-wrapper,
    .form-wrapper{
        padding:35px 25px;
    }

    .page-header h1{
        font-size:22px;
    }

    .cart-item{
        flex-wrap:wrap;
        gap:10px;
    }

    .cart-item img{
        width:55px;
        height:55px;
    }
}
@media (max-width: 480px){
    .order-card-header{
        flex-direction:column;
        align-items:flex-start;
        gap:8px;
    }

    .order-item-row{
        flex-wrap:wrap;
    }
}
</style>
</head>

<body>

<div class="page-header">
    <div class="icon">📦</div>
    <h1>My Orders</h1>
    <p>Track and review your past orders</p>
</div>

<?php if(mysqli_num_rows($orders) == 0): ?>

    <div class="empty-state">
        <div class="icon">🍽️</div>
        <h3>No orders yet</h3>
        <p>Looks like you haven't placed any orders. Start exploring our menu!</p>
        <a href="index.php">Browse Menu</a>
    </div>

<?php else: ?>

    <div class="orders-container">

    <?php while($order = mysqli_fetch_assoc($orders)): ?>

        <div class="order-card">

            <div class="order-card-header">
                <span class="order-id">Order #<?= $order['id'] ?></span>
                <span class="order-status">Placed</span>
            </div>

            <div class="order-card-body">

                <div class="order-info-row">
                    <span><i class="fa-solid fa-user"></i> <?= $order['customer_name'] ?></span>
                </div>

                <div class="order-info-row">
                    <span><i class="fa-solid fa-phone"></i> <?= $order['phone'] ?></span>
                </div>

                <div class="order-info-row">
                    <span><i class="fa-solid fa-location-dot"></i> <?= $order['address'] ?></span>
                </div>

                <div class="order-items-list">
                    <h4>Items Ordered</h4>

                    <?php
                    $itemStmt = mysqli_prepare($conn, "
                    SELECT order_items.*, foods.food_name, foods.image
                    FROM order_items
                    JOIN foods ON order_items.food_id = foods.id
                    WHERE order_items.order_id = ?
                    ");
                    mysqli_stmt_bind_param($itemStmt, "i", $order['id']);
                    mysqli_stmt_execute($itemStmt);
                    $items = mysqli_stmt_get_result($itemStmt);

                    while($item = mysqli_fetch_assoc($items)):
                    ?>

                    <div class="order-item-row">
                        <img src="admin/upload/<?= $item['image'] ?>">
                        <span class="item-name"><?= $item['food_name'] ?></span>
                        <span class="item-qty">× <?= $item['quantity'] ?></span>
                        <span class="item-price">₹<?= $item['price'] * $item['quantity'] ?></span>
                    </div>

                    <?php endwhile; ?>

                </div>

                <div class="order-total-row">
                    <span>Total</span>
                    <span>₹<?= $order['total_amount'] ?></span>
                </div>

            </div>

        </div>

    <?php endwhile; ?>

    </div>

<?php endif; ?>

<a href="index.php" class="back-home">
    <i class="fa-solid fa-arrow-left"></i> Back to Home
</a>

</body>
</html>