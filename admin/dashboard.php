<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        body{
            font-family:Arial;
            background:#f5f5f5;
            margin:0;
        }
        .header{
            background:#ff5722;
            color:white;
            padding:20px;
            text-align:center;
        }
        .container{
            width:90%;
            margin:30px auto;
        }
        .card{
            display:inline-block;
            width:250px;
            padding:25px;
            margin:15px;
            background:white;
            text-align:center;
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,.2);
        }
        a{
            text-decoration:none;
            color:#ff5722;
            font-weight:bold;
        }
    </style>
</head>
<body>

<div class="header">
<h1>FoodExpress Admin Panel</h1>
</div>

<div class="container">

<div class="card">
<h2>Add Food</h2>
<a href="add_food.php">Open</a>
</div>

<div class="card">
<h2>Manage Foods</h2>
<a href="manage_foods.php">Open</a>
</div>

</div>

</body>
</html>