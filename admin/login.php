<?php
session_start();
include("../includes/db.php");

$message = "";

if(isset($_POST['admin_login'])){

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = mysqli_prepare($conn, "SELECT id, username, password FROM admins WHERE username=?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if(mysqli_num_rows($result) == 1){

        $admin = mysqli_fetch_assoc($result);

        if(password_verify($password, $admin['password'])){
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];

            header("Location: orders.php");
            exit;
        } else {
            $message = "Wrong Password!";
        }

    } else {
        $message = "Admin not found!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login - FoodExpress</title>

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
    background: linear-gradient(-45deg, #1a1a2e, #16213e, #0f3460, #1a1a2e);
    background-size:400% 400%;
    animation:gradientShift 15s ease infinite;
    padding:20px;
}

@keyframes gradientShift {
    0%{ background-position:0% 50%; }
    50%{ background-position:100% 50%; }
    100%{ background-position:0% 50%; }
}

.login-wrapper{
    background:white;
    width:100%;
    max-width:400px;
    padding:45px 40px;
    border-radius:20px;
    box-shadow:0 20px 50px rgba(0,0,0,.3);
    position:relative;
    overflow:hidden;
}

.login-wrapper::before{
    content:'';
    position:absolute;
    top:-60px;
    right:-60px;
    width:150px;
    height:150px;
    background:linear-gradient(135deg,#0f3460,#16213e);
    border-radius:50%;
    opacity:.15;
}

.brand{
    text-align:center;
    margin-bottom:10px;
}

.brand .icon{
    font-size:40px;
    color:#0f3460;
}

.brand h1{
    font-size:22px;
    font-weight:700;
    color:#16213e;
    margin-top:8px;
}

.subtitle{
    text-align:center;
    color:#888;
    font-size:13px;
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
    color:#0f3460;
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
    border-color:#0f3460;
    background:white;
    box-shadow:0 0 0 4px rgba(15,52,96,.1);
}

button.login-submit{
    width:100%;
    padding:14px;
    background:linear-gradient(135deg,#0f3460,#16213e);
    color:white;
    border:none;
    border-radius:10px;
    font-size:16px;
    font-weight:600;
    letter-spacing:.5px;
    cursor:pointer;
    box-shadow:0 8px 20px rgba(15,52,96,.35);
    transition:.3s;
    margin-top:5px;
}

button.login-submit:hover{
    transform:translateY(-2px);
    box-shadow:0 12px 25px rgba(15,52,96,.45);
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

</style>
</head>

<body>

<div class="login-wrapper">

    <div class="brand">
        <div class="icon"><i class="fa-solid fa-user-shield"></i></div>
        <h1>Admin Panel</h1>
    </div>

    <p class="subtitle">FoodExpress Administration</p>

    <?php if($message != ""): ?>
        <div class="error-msg"><?= $message ?></div>
    <?php endif; ?>

    <form method="POST">

        <div class="input-group">
            <i class="fa-solid fa-user"></i>
            <input type="text" name="username" placeholder="Username" required>
        </div>

        <div class="input-group">
            <i class="fa-solid fa-lock"></i>
            <input type="password" name="password" placeholder="Password" required>
        </div>

        <button type="submit" name="admin_login" class="login-submit">Login</button>

    </form>

</div>

</body>
</html>