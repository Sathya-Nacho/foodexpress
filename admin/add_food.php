<?php
include("../includes/admin_auth.php");
include("../includes/db.php");

$message = "";
$success = false;

if(isset($_POST['submit'])){

    $name = trim($_POST['food_name']);
    $price = $_POST['price'];
    $description = trim($_POST['description']);
    $category = trim($_POST['category']);

    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    move_uploaded_file($tmp, "upload/" . $image);

    $stmt = mysqli_prepare($conn, "
    INSERT INTO foods(food_name, price, image, description, category)
    VALUES(?,?,?,?,?)
    ");
    mysqli_stmt_bind_param($stmt, "sdsss", $name, $price, $image, $description, $category);

    if(mysqli_stmt_execute($stmt)){
        $message = "Food item added successfully!";
        $success = true;
    } else {
        $message = "Something went wrong. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Food - Admin</title>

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
    background:#f4f6f9;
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

.page-body{
    display:flex;
    align-items:center;
    justify-content:center;
    padding:50px 20px;
}

.form-wrapper{
    background:white;
    width:100%;
    max-width:460px;
    padding:45px 40px;
    border-radius:20px;
    box-shadow:0 20px 50px rgba(0,0,0,.1);
    position:relative;
    overflow:hidden;
}

.form-wrapper::before{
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

.brand{
    text-align:center;
    margin-bottom:10px;
}

.brand .icon{
    font-size:40px;
}

.brand h1{
    font-size:22px;
    font-weight:700;
    color:#222;
    margin-top:8px;
}

.subtitle{
    text-align:center;
    color:#888;
    font-size:13px;
    margin-bottom:30px;
}

.success-msg{
    background:#e6f7ec;
    color:#28a745;
    padding:10px 15px;
    border-radius:8px;
    font-size:14px;
    text-align:center;
    margin-bottom:20px;
    border:1px solid #b8e6c5;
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

.file-input-wrapper{
    position:relative;
    margin-bottom:20px;
}

.file-input-wrapper label{
    display:flex;
    align-items:center;
    gap:10px;
    padding:14px 16px;
    border:1.5px dashed #ff5722;
    border-radius:10px;
    background:#fff8f5;
    color:#ff5722;
    font-size:14px;
    font-weight:600;
    cursor:pointer;
    transition:.3s;
}

.file-input-wrapper label:hover{
    background:#ffede4;
}

.file-input-wrapper input[type="file"]{
    position:absolute;
    opacity:0;
    width:0;
    height:0;
}

.file-name{
    font-size:12px;
    color:#999;
    margin-top:6px;
    margin-left:2px;
}

button.submit-btn{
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

button.submit-btn:hover{
    transform:translateY(-2px);
    box-shadow:0 12px 25px rgba(255,87,34,.45);
}

.back-link{
    display:block;
    text-align:center;
    margin-top:20px;
    font-size:13px;
    color:#aaa;
    text-decoration:none;
}

.back-link:hover{
    color:#ff5722;
}

</style>
</head>

<body>

<div class="admin-header">
    <h1><i class="fa-solid fa-user-shield"></i> Admin Dashboard</h1>
    <div style="display:flex;gap:10px;">
        <a href="orders.php"><i class="fa-solid fa-list"></i> All Orders</a>
        <a href="manage_foods.php"><i class="fa-solid fa-list-check"></i> Manage Foods</a>
        <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
    </div>

</div>

<div class="page-body">

<div class="form-wrapper">

    <div class="brand">
        <div class="icon">🍔</div>
        <h1>Add New Food</h1>
    </div>

    <p class="subtitle">Add a delicious item to your menu</p>

    <?php if($message != ""): ?>
        <div class="<?= $success ? 'success-msg' : 'error-msg' ?>"><?= $message ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">

        <div class="input-group">
            <i class="fa-solid fa-utensils"></i>
            <input type="text" name="food_name" placeholder="Food Name" required>
        </div>

        <div class="input-group">
            <i class="fa-solid fa-indian-rupee-sign"></i>
            <input type="number" name="price" placeholder="Price" step="0.01" required>
        </div>

        <div class="input-group">
            <i class="fa-solid fa-tags"></i>
            <input type="text" name="category" placeholder="Category (e.g. Rice, Pizza, Burger)">
        </div>

        <div class="input-group">
            <i class="fa-solid fa-align-left"></i>
            <textarea name="description" placeholder="Description"></textarea>
        </div>

        <div class="file-input-wrapper">
            <label for="foodImage">
                <i class="fa-solid fa-image"></i>
                <span id="fileLabel">Choose Food Image</span>
            </label>
            <input type="file" name="image" id="foodImage" required
                onchange="document.getElementById('fileLabel').innerText = this.files[0] ? this.files[0].name : 'Choose Food Image'">
        </div>

        <button type="submit" name="submit" class="submit-btn">
            <i class="fa-solid fa-plus"></i> Add Food
        </button>

    </form>

</div>

</div>

<a href="orders.php" class="back-link" style="margin-top:0;">
    <i class="fa-solid fa-arrow-left"></i> Back to Dashboard
</a>

</body>
</html>