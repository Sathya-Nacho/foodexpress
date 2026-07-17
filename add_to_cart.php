<?php
session_start();
include("includes/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$food_id = intval($_GET['id']);

$stmt = mysqli_prepare($conn, "INSERT INTO cart(food_id, quantity, user_id) VALUES(?,1,?)");
mysqli_stmt_bind_param($stmt, "ii", $food_id, $user_id);
mysqli_stmt_execute($stmt);

header("Location: cart.php");
exit;
?>