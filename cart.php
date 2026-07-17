<?php
include("includes/auth.php");
include("includes/db.php");

$user_id = $_SESSION['user_id'];

$sql = "SELECT cart.id AS cart_id, cart.quantity, foods.food_name, foods.price, foods.image
FROM cart
JOIN foods ON cart.food_id = foods.id
WHERE cart.user_id = ?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$total = 0;
$cartItems = [];

while($row = mysqli_fetch_assoc($result)){
    $row['item_total'] = $row['price'] * $row['quantity'];
    $total += $row['item_total'];
    $cartItems[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Cart - FoodExpress</title>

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

.cart-wrapper{
    max-width:650px;
    margin:0 auto;
    background:white;
    border-radius:20px;
    box-shadow:0 20px 50px rgba(0,0,0,.15);
    position:relative;
    overflow:hidden;
}

.cart-wrapper::before{
    content:'';
    position:absolute;
    top:-60px;
    right:-60px;
    width:150px;
    height:150px;
    background:linear-gradient(135deg,#ff5722,#ff8a50);
    border-radius:50%;
    opacity:.12;
    pointer-events:none;
}

.cart-items{
    padding:30px 30px 10px;
}

.cart-item{
    display:flex;
    align-items:center;
    gap:16px;
    padding:16px 0;
    border-bottom:1px solid #f0f0f0;
}

.cart-item:last-child{
    border-bottom:none;
}

.cart-item img{
    width:70px;
    height:70px;
    border-radius:12px;
    object-fit:cover;
    flex-shrink:0;
}

.item-details{
    flex:1;
}

.item-details h3{
    font-size:16px;
    color:#222;
    margin-bottom:4px;
}

.item-details .item-price{
    font-size:13px;
    color:#999;
}

.qty-control{
    display:flex;
    align-items:center;
    gap:10px;
}

.qty-btn{
    width:30px;
    height:30px;
    border:none;
    border-radius:50%;
    background:linear-gradient(135deg,#ff5722,#ff8a50);
    color:white;
    font-size:18px;
    font-weight:bold;
    cursor:pointer;
    display:flex;
    align-items:center;
    justify-content:center;
    line-height:1;
    transition:.2s;
    box-shadow:0 4px 10px rgba(255,87,34,.3);
}

.qty-btn:hover{
    transform:scale(1.1);
}

.qty-value{
    font-size:15px;
    font-weight:600;
    min-width:18px;
    text-align:center;
}

.item-total{
    min-width:70px;
    text-align:right;
    font-weight:700;
    color:#ff5722;
    font-size:15px;
}

.cart-summary{
    background:#fafafa;
    padding:20px 30px;
    margin:20px 30px 0;
    border-radius:12px;
}

.summary-row{
    display:flex;
    justify-content:space-between;
    font-size:15px;
    color:#555;
    padding:5px 0;
}

.summary-row.total{
    border-top:2px solid #ff5722;
    margin-top:10px;
    padding-top:12px;
    font-weight:700;
    font-size:19px;
    color:#222;
}

.checkout-btn{
    display:block;
    margin:25px 30px 30px;
    padding:15px;
    background:linear-gradient(135deg,#ff5722,#ff8a50);
    color:white;
    text-align:center;
    text-decoration:none;
    font-size:16px;
    font-weight:600;
    letter-spacing:.5px;
    border-radius:10px;
    box-shadow:0 8px 20px rgba(255,87,34,.35);
    transition:.3s;
}

.checkout-btn:hover{
    transform:translateY(-2px);
    box-shadow:0 12px 25px rgba(255,87,34,.45);
}

.empty-cart{
    text-align:center;
    padding:60px 30px;
}

.empty-cart .icon{
    font-size:50px;
    margin-bottom:15px;
}

.empty-cart h3{
    color:#333;
    margin-bottom:8px;
}

.empty-cart p{
    color:#888;
    font-size:14px;
    margin-bottom:25px;
}

.empty-cart a{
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
    margin-top:25px;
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

</style>
</head>

<body>

<div class="page-header">
    <div class="icon">🛒</div>
    <h1>My Cart</h1>
    <p>Review your items before checkout</p>
</div>

<div class="cart-wrapper">

    <?php if(count($cartItems) == 0): ?>

        <div class="empty-cart">
            <div class="icon">🍽️</div>
            <h3>Your cart is empty</h3>
            <p>Looks like you haven't added anything yet.</p>
            <a href="index.php">Browse Menu</a>
        </div>

    <?php else: ?>

        <div class="cart-items" id="cartItems">

        <?php foreach($cartItems as $item): ?>

            <div class="cart-item" id="row-<?= $item['cart_id'] ?>">

                <img src="admin/upload/<?= $item['image']; ?>">

                <div class="item-details">
                    <h3><?= $item['food_name']; ?></h3>
                    <div class="item-price">₹<?= $item['price']; ?> each</div>
                </div>

                <div class="qty-control">
                    <button class="qty-btn" onclick="updateQty(<?= $item['cart_id'] ?>, 'decrease')">−</button>
                    <span class="qty-value" id="qty-<?= $item['cart_id'] ?>"><?= $item['quantity']; ?></span>
                    <button class="qty-btn" onclick="updateQty(<?= $item['cart_id'] ?>, 'increase')">+</button>
                </div>

                <div class="item-total" id="itemtotal-<?= $item['cart_id'] ?>">₹<?= $item['item_total']; ?></div>

            </div>

        <?php endforeach; ?>

        </div>

        <div class="cart-summary">
            <div class="summary-row total">
                <span>Grand Total</span>
                <span>₹<span id="grandTotal"><?= $total; ?></span></span>
            </div>
        </div>

        <a href="checkout.php" class="checkout-btn">Proceed to Checkout</a>

    <?php endif; ?>

</div>

<a href="index.php" class="back-home">
    <i class="fa-solid fa-arrow-left"></i> Back to Home
</a>

<script>

function updateQty(cartId, action){

    fetch('update_cart.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `cart_id=${cartId}&action=${action}`
    })
    .then(res => res.json())
    .then(data => {

        if(!data.success){
            alert(data.message || 'Something went wrong');
            return;
        }

        if(data.removed){
            const row = document.getElementById('row-' + cartId);
            if(row) row.remove();
        } else {
            document.getElementById('qty-' + cartId).innerText = data.new_quantity;
            document.getElementById('itemtotal-' + cartId).innerText = '₹' + data.item_total;
        }

        document.getElementById('grandTotal').innerText = data.grand_total;

        const remainingRows = document.querySelectorAll('.cart-item');
        if(remainingRows.length === 0){
            location.reload();
        }
    })
    .catch(err => {
        console.error(err);
        alert('Failed to update cart. Please try again.');
    });
}

</script>

</body>
</html>