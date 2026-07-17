<?php
session_start();
include("includes/db.php");

$message = "";

if(isset($_POST['register'])){

    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = $_POST['password'];

    // Check if email already exists
    $check = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
    mysqli_stmt_bind_param($check, "s", $email);
    mysqli_stmt_execute($check);
    mysqli_stmt_store_result($check);

    if(mysqli_stmt_num_rows($check) > 0){
        $message = "Email already registered!";
    } else {

        // Secure password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = mysqli_prepare($conn, "INSERT INTO users(fullname,email,phone,password) VALUES(?,?,?,?)");
        mysqli_stmt_bind_param($stmt, "ssss", $fullname, $email, $phone, $hashedPassword);

        if(mysqli_stmt_execute($stmt)){
            header("Location: login.php");
            exit;
        } else {
            $message = "Registration failed.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register - FoodExpress</title>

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

.register-wrapper{
    background:white;
    width:100%;
    max-width:420px;
    padding:45px 40px;
    border-radius:20px;
    box-shadow:0 20px 50px rgba(0,0,0,.15);
    position:relative;
    overflow:hidden;
}

.register-wrapper::before{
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
    margin-bottom:30px;
}

.input-group{
    position:relative;
    margin-bottom:20px;
}

.input-group i{
    position:absolute;
    left:16px;
    top:50%;
    transform:translateY(-50%);
    color:#ff5722;
    font-size:15px;
}

.input-group input{
    width:100%;
    padding:14px 16px 14px 45px;
    border:1.5px solid #eee;
    border-radius:10px;
    font-size:15px;
    outline:none;
    transition:.3s;
    background:#fafafa;
}

.input-group input:focus{
    border-color:#ff5722;
    background:white;
    box-shadow:0 0 0 4px rgba(255,87,34,.1);
}

button.register-submit{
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

button.register-submit:hover{
    transform:translateY(-2px);
    box-shadow:0 12px 25px rgba(255,87,34,.45);
}

.error-msg{
    background:#fdecea;
    color:#e53935;
    padding:10px 15px;
    border-radius:8px;
    font-size:14px;
    text-align:center;
    margin-bottom:20px;
    border:1px solid #f5c6cb;
}

.login-link{
    text-align:center;
    margin-top:25px;
    font-size:14px;
    color:#666;
}

.login-link a{
    color:#ff5722;
    font-weight:600;
    text-decoration:none;
}

.login-link a:hover{
    text-decoration:underline;
}

.back-home{
    display:block;
    text-align:center;
    margin-top:15px;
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

<div class="register-wrapper">

    <div class="brand">
        <div class="icon">🍔</div>
        <h1>FoodExpress</h1>
    </div>

    <p class="subtitle">Create an account to get started</p>

    <?php if($message != ""): ?>
        <div class="error-msg"><?= $message ?></div>
    <?php endif; ?>

    <form method="POST">

        <div class="input-group">
            <i class="fa-solid fa-user"></i>
            <input type="text" name="fullname" placeholder="Full Name" required>
        </div>

        <div class="input-group">
            <i class="fa-solid fa-envelope"></i>
            <input type="email" name="email" placeholder="Email Address" required>
        </div>

        <div class="input-group">
            <i class="fa-solid fa-phone"></i>
            <input type="text" name="phone" placeholder="Phone Number" required>
        </div>

        <div class="input-group">
            <i class="fa-solid fa-lock"></i>
            <input type="password" name="password" placeholder="Password" required>
        </div>

        <button type="submit" name="register" class="register-submit">Register</button>

    </form>

    <p class="login-link">
        Already have an account? <a href="login.php">Login</a>
    </p>

    <a href="index.php" class="back-home">
        <i class="fa-solid fa-arrow-left"></i> Back to Home
    </a>

</div>

</body>
</html>