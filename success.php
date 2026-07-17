<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Order Successful - FoodExpress</title>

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
    padding:20px;
}

@keyframes gradientShift {
    0%{ background-position:0% 50%; }
    50%{ background-position:100% 50%; }
    100%{ background-position:0% 50%; }
}

.success-wrapper{
    background:white;
    width:100%;
    max-width:440px;
    padding:50px 40px;
    border-radius:20px;
    box-shadow:0 20px 50px rgba(0,0,0,.15);
    position:relative;
    overflow:hidden;
    text-align:center;
}

.success-wrapper::before{
    content:'';
    position:absolute;
    top:-60px;
    right:-60px;
    width:150px;
    height:150px;
    background:linear-gradient(135deg,#28a745,#4cd965);
    border-radius:50%;
    opacity:.15;
}

.success-wrapper::after{
    content:'';
    position:absolute;
    bottom:-60px;
    left:-60px;
    width:150px;
    height:150px;
    background:linear-gradient(135deg,#ff5722,#ff8a50);
    border-radius:50%;
    opacity:.1;
}

.check-circle{
    width:90px;
    height:90px;
    background:linear-gradient(135deg,#28a745,#4cd965);
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    margin:0 auto 25px;
    box-shadow:0 10px 25px rgba(40,167,69,.35);
    animation:popIn .5s ease;
}

.check-circle i{
    font-size:42px;
    color:white;
}

@keyframes popIn{
    0%{ transform:scale(0); opacity:0; }
    70%{ transform:scale(1.1); }
    100%{ transform:scale(1); opacity:1; }
}

.success-wrapper h1{
    font-size:24px;
    color:#222;
    margin-bottom:12px;
    position:relative;
}

.success-wrapper p{
    color:#888;
    font-size:14px;
    line-height:1.6;
    margin-bottom:30px;
    position:relative;
}

.action-buttons{
    display:flex;
    flex-direction:column;
    gap:12px;
    position:relative;
}

.btn-primary{
    display:block;
    padding:14px;
    background:linear-gradient(135deg,#ff5722,#ff8a50);
    color:white;
    border:none;
    border-radius:10px;
    font-size:15px;
    font-weight:600;
    letter-spacing:.5px;
    cursor:pointer;
    text-decoration:none;
    box-shadow:0 8px 20px rgba(255,87,34,.35);
    transition:.3s;
}

.btn-primary:hover{
    transform:translateY(-2px);
    box-shadow:0 12px 25px rgba(255,87,34,.45);
}

.btn-secondary{
    display:block;
    padding:14px;
    background:#fafafa;
    color:#555;
    border:1.5px solid #eee;
    border-radius:10px;
    font-size:15px;
    font-weight:600;
    letter-spacing:.5px;
    cursor:pointer;
    text-decoration:none;
    transition:.3s;
}

.btn-secondary:hover{
    background:#f0f0f0;
    border-color:#ddd;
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

<div class="success-wrapper">

    <div class="check-circle">
        <i class="fa-solid fa-check"></i>
    </div>

    <h1>Order Placed Successfully!</h1>
    <p>Thank you for ordering with FoodExpress. Your delicious food is being prepared and will be on its way soon.</p>

    <div class="action-buttons">
        <a href="orders.php" class="btn-primary">View My Orders</a>
        <a href="index.php" class="btn-secondary">Back to Home</a>
    </div>

</div>

</body>
</html>