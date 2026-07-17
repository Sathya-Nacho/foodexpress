<?php
include("../includes/admin_auth.php");
include("../includes/db.php");

$order_id = intval($_GET['id']);

$stmt = mysqli_prepare($conn, "SELECT * FROM orders WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $order_id);
mysqli_stmt_execute($stmt);
$order = mysqli_stmt_get_result($stmt);
$order = mysqli_fetch_assoc($order);

$itemStmt = mysqli_prepare($conn, "
SELECT order_items.*, foods.food_name, foods.image
FROM order_items
JOIN foods ON order_items.food_id = foods.id
WHERE order_items.order_id = ?
");
mysqli_stmt_bind_param($itemStmt, "i", $order_id);
mysqli_stmt_execute($itemStmt);
$items = mysqli_stmt_get_result($itemStmt);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Order #<?= $order_id ?> - Admin</title>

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
    background:#f4f6f9;
    min-height:100vh;
}

.admin-header{
    background:linear-gradient(135deg,#0f3460,#16213e);
    color:white;
    padding:20px 40px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    flex-wrap:wrap;
    gap:10px;
}

.admin-header h1{
    font-size:20px;
    display:flex;
    align-items:center;
    gap:10px;
}

.admin-header a{
    color:white;
    text-decoration:none;
    background:rgba(255,255,255,.15);
    padding:8px 18px;
    border-radius:20px;
    font-size:13px;
    transition:.3s;
}

.admin-header a:hover{
    background:rgba(255,255,255,.25);
}

.container{
    max-width:700px;
    margin:0 auto;
    padding:35px 20px;
}

.order-card{
    background:white;
    border-radius:16px;
    box-shadow:0 8px 25px rgba(0,0,0,.06);
    overflow:hidden;
}

.order-card-header{
    background:linear-gradient(135deg,#ff5722,#ff8a50);
    color:white;
    padding:22px 28px;
}

.order-card-header .order-id{
    font-size:18px;
    font-weight:700;
}

.order-card-body{
    padding:25px 28px;
}

.customer-info{
    background:#fafafa;
    border-radius:12px;
    padding:18px 20px;
    margin-bottom:22px;
}

.customer-info-row{
    display:flex;
    align-items:center;
    gap:10px;
    font-size:14px;
    color:#444;
    padding:6px 0;
}

.customer-info-row i{
    color:#ff5722;
    width:16px;
}

.items-list h3{
    font-size:14px;
    color:#999;
    text-transform:uppercase;
    letter-spacing:.5px;
    margin-bottom:15px;
}

.item-row{
    display:flex;
    align-items:center;
    gap:15px;
    padding:12px 0;
    border-bottom:1px solid #f5f5f5;
}

.item-row img{
    width:55px;
    height:55px;
    border-radius:10px;
    object-fit:cover;
}

.item-row .item-name{
    flex:1;
    font-size:15px;
    color:#333;
    font-weight:500;
}

.item-row .item-qty{
    font-size:13px;
    color:#999;
}

.item-row .item-price{
    font-weight:700;
    color:#ff5722;
    font-size:15px;
}

.total-row{
    display:flex;
    justify-content:space-between;
    margin-top:18px;
    padding-top:18px;
    border-top:2px solid #ff5722;
    font-weight:700;
    font-size:19px;
    color:#222;
}

.back-link{
    display:inline-block;
    margin-top:20px;
    color:#888;
    text-decoration:none;
    font-size:14px;
}

.back-link:hover{
    color:#ff5722;
}

</style>
</head>

<body>

<div class="admin-header">
    <h1><i class="fa-solid fa-user-shield"></i> Admin Dashboard</h1>
    <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
</div>

<div class="container">

    <div class="order-card">

        <div class="order-card-header">
            <div class="order-id">Order #<?= $order['id'] ?></div>
        </div>

        <div class="order-card-body">

            <div class="customer-info">
                <div class="customer-info-row"><i class="fa-solid fa-user"></i> <?= $order['customer_name'] ?></div>
                <div class="customer-info-row"><i class="fa-solid fa-phone"></i> <?= $order['phone'] ?></div>
                <div class="customer-info-row"><i class="fa-solid fa-location-dot"></i> <?= $order['address'] ?></div>
            </div>

            <div class="items-list">
                <h3>Items Ordered</h3>

                <?php while($item = mysqli_fetch_assoc($items)): ?>
                <div class="item-row">
                    <img src="../admin/upload/<?= $item['image'] ?>">
                    <span class="item-name"><?= $item['food_name'] ?></span>
                    <span class="item-qty">× <?= $item['quantity'] ?></span>
                    <span class="item-price">₹<?= $item['price'] * $item['quantity'] ?></span>
                </div>
                <?php endwhile; ?>

                <div class="total-row">
                    <span>Total</span>
                    <span>₹<?= $order['total_amount'] ?></span>
                </div>
            </div>

        </div>

    </div>

    <a href="orders.php" class="back-link"><i class="fa-solid fa-arrow-left"></i> Back to All Orders</a>

</div>

</body>
</html>