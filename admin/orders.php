<?php
include("../includes/admin_auth.php");
include("../includes/db.php");

$orders = mysqli_query($conn, "SELECT * FROM orders ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>All Orders - Admin</title>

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

.dashboard-container{
    max-width:1100px;
    margin:0 auto;
    padding:35px 20px;
}

.stats-row{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:20px;
    margin-bottom:30px;
}

.stat-card{
    background:white;
    border-radius:14px;
    padding:22px;
    box-shadow:0 8px 20px rgba(0,0,0,.06);
    display:flex;
    align-items:center;
    gap:15px;
}

.stat-card .icon{
    width:50px;
    height:50px;
    border-radius:12px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:20px;
    color:white;
}

.stat-card:nth-child(1) .icon{ background:linear-gradient(135deg,#ff5722,#ff8a50); }
.stat-card:nth-child(2) .icon{ background:linear-gradient(135deg,#28a745,#4cd965); }
.stat-card:nth-child(3) .icon{ background:linear-gradient(135deg,#0f3460,#16213e); }

.stat-card .value{
    font-size:22px;
    font-weight:700;
    color:#222;
}

.stat-card .label{
    font-size:12px;
    color:#888;
}

.orders-table-wrapper{
    background:white;
    border-radius:16px;
    box-shadow:0 8px 25px rgba(0,0,0,.06);
    overflow:hidden;
}

.orders-table-wrapper h2{
    padding:22px 25px;
    font-size:17px;
    color:#222;
    border-bottom:1px solid #f0f0f0;
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#fafafa;
    color:#888;
    text-transform:uppercase;
    font-size:12px;
    letter-spacing:.5px;
    padding:14px 20px;
    text-align:left;
}

td{
    padding:16px 20px;
    border-top:1px solid #f5f5f5;
    font-size:14px;
    color:#444;
}

tr:hover td{
    background:#fafafa;
}

.order-id-badge{
    background:#fff3e0;
    color:#ff5722;
    padding:4px 12px;
    border-radius:15px;
    font-weight:600;
    font-size:13px;
}

.view-btn{
    background:linear-gradient(135deg,#0f3460,#16213e);
    color:white;
    padding:7px 16px;
    border-radius:20px;
    font-size:12px;
    text-decoration:none;
    font-weight:600;
}

.no-orders{
    text-align:center;
    padding:60px 20px;
    color:#999;
}

.no-orders .icon{
    font-size:40px;
    margin-bottom:10px;
}
@media (max-width: 768px){
    .stats-row{
        grid-template-columns:1fr;
    }

    .orders-table-wrapper,
    .foods-table-wrapper{
        overflow-x:auto;
    }

    table{
        min-width:600px;
    }

    .admin-header{
        padding:15px 20px;
        flex-direction:column;
        align-items:flex-start;
    }
}
</style>
</head>

<body>

<div class="admin-header">
    <h1><i class="fa-solid fa-user-shield"></i> Admin Dashboard</h1>
    <div style="display:flex;gap:10px;">
        <a href="add_food.php"><i class="fa-solid fa-plus"></i> Add Food</a>
        <a href="manage_foods.php"><i class="fa-solid fa-list-check"></i> Manage Foods</a>
        <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
    </div>
</div>
<div class="dashboard-container">

    <?php
    $orderCountRes = mysqli_query($conn, "SELECT COUNT(*) as c FROM orders");
    $orderCount = mysqli_fetch_assoc($orderCountRes)['c'];

    $revenueRes = mysqli_query($conn, "SELECT SUM(total_amount) as r FROM orders");
    $revenue = mysqli_fetch_assoc($revenueRes)['r'];
    $revenue = $revenue ? $revenue : 0;

    $todayRes = mysqli_query($conn, "SELECT COUNT(*) as t FROM orders WHERE DATE(created_at) = CURDATE()");
    $todayCount = 0;
    if($todayRes){
        $todayCount = mysqli_fetch_assoc($todayRes)['t'];
    }
    ?>

    <div class="stats-row">

        <div class="stat-card">
            <div class="icon"><i class="fa-solid fa-bag-shopping"></i></div>
            <div>
                <div class="value"><?= $orderCount ?></div>
                <div class="label">Total Orders</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="icon"><i class="fa-solid fa-indian-rupee-sign"></i></div>
            <div>
                <div class="value">₹<?= number_format($revenue,0) ?></div>
                <div class="label">Total Revenue</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="icon"><i class="fa-solid fa-clock"></i></div>
            <div>
                <div class="value"><?= $todayCount ?></div>
                <div class="label">Today's Orders</div>
            </div>
        </div>

    </div>

    <div class="orders-table-wrapper">

        <h2>All Orders</h2>

        <?php if(mysqli_num_rows($orders) == 0): ?>

            <div class="no-orders">
                <div class="icon">📭</div>
                <p>No orders placed yet.</p>
            </div>

        <?php else: ?>

        <table>
            <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Total</th>
                <th>Action</th>
            </tr>

            <?php while($order = mysqli_fetch_assoc($orders)): ?>
            <tr>
                <td><span class="order-id-badge">#<?= $order['id'] ?></span></td>
                <td><?= $order['customer_name'] ?></td>
                <td><?= $order['phone'] ?></td>
                <td><?= $order['address'] ?></td>
                <td><b>₹<?= $order['total_amount'] ?></b></td>
                <td><a href="order_details.php?id=<?= $order['id'] ?>" class="view-btn">View Items</a></td>
            </tr>
            <?php endwhile; ?>

        </table>

        <?php endif; ?>

    </div>

</div>

</body>
</html>