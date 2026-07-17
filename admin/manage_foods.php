<?php
include("../includes/admin_auth.php");
include("../includes/db.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Foods - Admin</title>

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

.page-title{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:22px;
    flex-wrap:wrap;
    gap:10px;
}

.page-title h2{
    font-size:22px;
    color:#222;
}

.add-btn{
    background:linear-gradient(135deg,#ff5722,#ff8a50);
    color:white;
    padding:10px 20px;
    border-radius:25px;
    text-decoration:none;
    font-size:14px;
    font-weight:600;
    box-shadow:0 6px 15px rgba(255,87,34,.3);
    transition:.3s;
}

.add-btn:hover{
    transform:translateY(-2px);
    box-shadow:0 10px 20px rgba(255,87,34,.4);
}

.foods-table-wrapper{
    background:white;
    border-radius:16px;
    box-shadow:0 8px 25px rgba(0,0,0,.06);
    overflow:hidden;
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
    padding:14px 18px;
    text-align:left;
}

td{
    padding:14px 18px;
    border-top:1px solid #f5f5f5;
    font-size:14px;
    color:#444;
}

tr:hover td{
    background:#fafafa;
}

td img{
    width:60px;
    height:60px;
    object-fit:cover;
    border-radius:10px;
}

.id-badge{
    background:#f0f0f0;
    color:#666;
    padding:3px 10px;
    border-radius:12px;
    font-size:12px;
    font-weight:600;
}

.category-badge{
    background:#fff3e0;
    color:#ff5722;
    padding:4px 12px;
    border-radius:15px;
    font-size:12px;
    font-weight:600;
}

.food-price{
    font-weight:700;
    color:#222;
}

.action-buttons{
    display:flex;
    gap:8px;
}

.action-buttons a{
    text-decoration:none;
    padding:7px 16px;
    border-radius:20px;
    color:white;
    font-size:12px;
    font-weight:600;
    transition:.3s;
}

.edit{
    background:linear-gradient(135deg,#28a745,#4cd965);
}

.edit:hover{
    transform:translateY(-2px);
    box-shadow:0 6px 15px rgba(40,167,69,.35);
}

.delete{
    background:linear-gradient(135deg,#e53935,#ff6b6b);
}

.delete:hover{
    transform:translateY(-2px);
    box-shadow:0 6px 15px rgba(229,57,53,.35);
}

.no-foods{
    text-align:center;
    padding:60px 20px;
    color:#999;
}

.no-foods .icon{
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
        <a href="orders.php"><i class="fa-solid fa-list"></i> All Orders</a>
        <a href="add_food.php"><i class="fa-solid fa-plus"></i> Add Food</a>
        <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
    </div>
</div>

<div class="dashboard-container">

    <div class="page-title">
        <h2><i class="fa-solid fa-bowl-food"></i> Manage Foods</h2>
        <a href="add_food.php" class="add-btn"><i class="fa-solid fa-plus"></i> Add New Food</a>
    </div>

    <div class="foods-table-wrapper">

        <?php
        $result = mysqli_query($conn, "SELECT * FROM foods ORDER BY id DESC");
        ?>

        <?php if(mysqli_num_rows($result) == 0): ?>

            <div class="no-foods">
                <div class="icon">🍽️</div>
                <p>No food items added yet.</p>
            </div>

        <?php else: ?>

        <table>
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Food Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Action</th>
            </tr>

            <?php while($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><span class="id-badge">#<?= $row['id']; ?></span></td>

                <td><img src="upload/<?= $row['image']; ?>"></td>

                <td><?= $row['food_name']; ?></td>

                <td><span class="category-badge"><?= $row['category']; ?></span></td>

                <td><span class="food-price">₹<?= $row['price']; ?></span></td>

                <td>
                    <div class="action-buttons">
                        <a class="edit" href="edit_food.php?id=<?= $row['id']; ?>">
                            <i class="fa-solid fa-pen"></i> Edit
                        </a>
                        <a class="delete"
                           href="delete_food.php?id=<?= $row['id']; ?>"
                           onclick="return confirm('Delete this food?')">
                            <i class="fa-solid fa-trash"></i> Delete
                        </a>
                    </div>
                </td>
            </tr>
            <?php endwhile; ?>

        </table>

        <?php endif; ?>

    </div>

</div>

</body>
</html>