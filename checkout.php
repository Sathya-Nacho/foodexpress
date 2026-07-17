<?php
use Twilio\Rest\Client;
include("includes/auth.php");
include("includes/db.php");


$user_id = $_SESSION['user_id'];
$total = 0;

$stmt = mysqli_prepare($conn, "
SELECT cart.*, foods.*
FROM cart
JOIN foods ON cart.food_id = foods.id
WHERE cart.user_id = ?
");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$cartRows = [];
while($row = mysqli_fetch_assoc($result)){
    $total += $row['price'] * $row['quantity'];
    $cartRows[] = $row;
}

if(isset($_POST['place_order'])){

    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    $stmt2 = mysqli_prepare($conn, "
INSERT INTO orders(customer_name, phone, address, total_amount, user_id)
VALUES(?,?,?,?,?)
");
mysqli_stmt_bind_param($stmt2, "sssdi", $name, $phone, $address, $total, $user_id);
mysqli_stmt_execute($stmt2);

    $order_id = mysqli_insert_id($conn);

    $stmt3 = mysqli_prepare($conn, "
    SELECT cart.*, foods.*
    FROM cart
    JOIN foods ON cart.food_id = foods.id
    WHERE cart.user_id = ?
    ");
    mysqli_stmt_bind_param($stmt3, "i", $user_id);
    mysqli_stmt_execute($stmt3);
    $cartItems = mysqli_stmt_get_result($stmt3);

    while($item = mysqli_fetch_assoc($cartItems)){
        $stmt4 = mysqli_prepare($conn, "
        INSERT INTO order_items(order_id, food_id, quantity, price)
        VALUES(?,?,?,?)
        ");
        mysqli_stmt_bind_param($stmt4, "iiid", $order_id, $item['food_id'], $item['quantity'], $item['price']);
        mysqli_stmt_execute($stmt4);
    }

    $stmt5 = mysqli_prepare($conn, "DELETE FROM cart WHERE user_id = ?");
    mysqli_stmt_bind_param($stmt5, "i", $user_id);
    mysqli_stmt_execute($stmt5);

    // WhatsApp Notification via Twilio
    require 'vendor/autoload.php';
    
    $sid = getenv('TWILIO_ACCOUNT_SID');
    $token = getenv('TWILIO_AUTH_TOKEN');
    $twilio_whatsapp = "whatsapp:+14155238886";
    $your_whatsapp = "whatsapp:+917904513580";

    $client = new Client($sid, $token);

    $waMessage = "🍔 New Order Received!\n";
    $waMessage .= "Name: $name\n";
    $waMessage .= "Phone: $phone\n";
    $waMessage .= "Address: $address\n";
    $waMessage .= "Total: ₹$total\n";
    $waMessage .= "Order ID: $order_id";

    try {
        $client->messages->create(
            $your_whatsapp,
            [
                "from" => $twilio_whatsapp,
                "body" => $waMessage
            ]
        );
    } catch (Exception $e) {
        error_log("WhatsApp notification failed: " . $e->getMessage());
    }

    header("Location: success.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Checkout - FoodExpress</title>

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
    display:flex;
    align-items:center;
    justify-content:center;
    background: linear-gradient(-45deg, #fff5e6, #ffe0cc, #ffd1b3, #ffe8d6);
    background-size:400% 400%;
    animation:gradientShift 15s ease infinite;
    padding:40px 20px;
}

@keyframes gradientShift {
    0%{ background-position:0% 50%; }
    50%{ background-position:100% 50%; }
    100%{ background-position:0% 50%; }
}

.checkout-wrapper{
    background:white;
    width:100%;
    max-width:480px;
    padding:45px 40px;
    border-radius:20px;
    box-shadow:0 20px 50px rgba(0,0,0,.15);
    position:relative;
    overflow:hidden;
}

.checkout-wrapper::before{
    content:'';
    position:absolute;
    top:-60px;
    right:-60px;
    width:150px;
    height:150px;
    background:linear-gradient(135deg,#ff5722,#ff8a50);
    border-radius:50%;
    opacity:.15;
}

.brand{
    text-align:center;
    margin-bottom:10px;
}

.brand .icon{
    font-size:40px;
}

.brand h1{
    font-size:24px;
    font-weight:700;
    color:#ff5722;
    margin-top:5px;
}

.subtitle{
    text-align:center;
    color:#888;
    font-size:14px;
    margin-bottom:25px;
}

.order-summary{
    background:#fafafa;
    border:1px solid #eee;
    border-radius:12px;
    padding:18px 20px;
    margin-bottom:25px;
}

.order-summary h3{
    font-size:15px;
    color:#555;
    margin-bottom:12px;
    display:flex;
    align-items:center;
    gap:8px;
}

.order-item{
    display:flex;
    justify-content:space-between;
    font-size:14px;
    color:#444;
    padding:6px 0;
    border-bottom:1px dashed #e5e5e5;
}

.order-item:last-child{
    border-bottom:none;
}

.order-total{
    display:flex;
    justify-content:space-between;
    margin-top:12px;
    padding-top:12px;
    border-top:2px solid #ff5722;
    font-weight:700;
    font-size:17px;
    color:#222;
}

.input-group{
    position:relative;
    margin-bottom:20px;
}

.input-group i{
    position:absolute;
    left:16px;
    top:18px;
    color:#ff5722;
    font-size:15px;
}

.input-group input,
.input-group textarea{
    width:100%;
    padding:14px 16px 14px 45px;
    border:1.5px solid #eee;
    border-radius:10px;
    font-size:15px;
    outline:none;
    transition:.3s;
    background:#fafafa;
    font-family:'Poppins',sans-serif;
}

.input-group textarea{
    min-height:90px;
    resize:vertical;
    padding-top:14px;
}

.input-group input:focus,
.input-group textarea:focus{
    border-color:#ff5722;
    background:white;
    box-shadow:0 0 0 4px rgba(255,87,34,.1);
}

button.place-order-btn{
    width:100%;
    padding:14px;
    background:linear-gradient(135deg,#ff5722,#ff8a50);
    color:white;
    border:none;
    border-radius:10px;
    font-size:16px;
    font-weight:600;
    letter-spacing:.5px;
    cursor:pointer;
    box-shadow:0 8px 20px rgba(255,87,34,.35);
    transition:.3s;
    margin-top:5px;
}

button.place-order-btn:hover{
    transform:translateY(-2px);
    box-shadow:0 12px 25px rgba(255,87,34,.45);
}

.back-home{
    display:block;
    text-align:center;
    margin-top:20px;
    font-size:13px;
    color:#aaa;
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

<div class="checkout-wrapper">

    <div class="brand">
        <div class="icon">🧾</div>
        <h1>Checkout</h1>
    </div>

    <p class="subtitle">Review your order and confirm details</p>

    <div class="order-summary">
        <h3><i class="fa-solid fa-bag-shopping"></i> Order Summary</h3>

        <?php foreach($cartRows as $item): ?>
        <div class="order-item">
            <span><?= $item['food_name']; ?> × <?= $item['quantity']; ?></span>
            <span>₹<?= $item['price'] * $item['quantity']; ?></span>
        </div>
        <?php endforeach; ?>

        <div class="order-total">
            <span>Total</span>
            <span>₹<?= $total ?></span>
        </div>
    </div>

    <form method="POST">

        <div class="input-group">
            <i class="fa-solid fa-user"></i>
            <input type="text" name="name" placeholder="Full Name" required>
        </div>

        <div class="input-group">
            <i class="fa-solid fa-phone"></i>
            <input type="text" name="phone" placeholder="Phone Number" required>
        </div>

        <div class="input-group">
            <i class="fa-solid fa-location-dot"></i>
            <textarea name="address" placeholder="Delivery Address" required></textarea>
        </div>

        <button type="submit" name="place_order" class="place-order-btn">
            Place Order · ₹<?= $total ?>
        </button>

    </form>

    <a href="cart.php" class="back-home">
        <i class="fa-solid fa-arrow-left"></i> Back to Cart
    </a>

</div>

</body>
</html>