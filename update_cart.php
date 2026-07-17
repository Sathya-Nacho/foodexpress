<?php
session_start();
include("includes/db.php");

header('Content-Type: application/json');

if(!isset($_SESSION['user_id'])){
    echo json_encode(["success" => false, "message" => "Not logged in"]);
    exit;
}

$user_id = $_SESSION['user_id'];
$cart_id = intval($_POST['cart_id']);
$action = $_POST['action']; // "increase" or "decrease"

// Verify this cart item belongs to the logged-in user
$check = mysqli_prepare($conn, "SELECT quantity FROM cart WHERE id = ? AND user_id = ?");
mysqli_stmt_bind_param($check, "ii", $cart_id, $user_id);
mysqli_stmt_execute($check);
$result = mysqli_stmt_get_result($check);

if(mysqli_num_rows($result) == 0){
    echo json_encode(["success" => false, "message" => "Item not found"]);
    exit;
}

$row = mysqli_fetch_assoc($result);
$currentQty = $row['quantity'];

if($action == "increase"){
    $newQty = $currentQty + 1;
    $stmt = mysqli_prepare($conn, "UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?");
    mysqli_stmt_bind_param($stmt, "iii", $newQty, $cart_id, $user_id);
    mysqli_stmt_execute($stmt);
} elseif($action == "decrease"){
    if($currentQty <= 1){
        // Remove item from cart if quantity would go to 0
        $stmt = mysqli_prepare($conn, "DELETE FROM cart WHERE id = ? AND user_id = ?");
        mysqli_stmt_bind_param($stmt, "ii", $cart_id, $user_id);
        mysqli_stmt_execute($stmt);
        echo json_encode(["success" => true, "removed" => true]);
        exit;
    } else {
        $newQty = $currentQty - 1;
        $stmt = mysqli_prepare($conn, "UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?");
        mysqli_stmt_bind_param($stmt, "iii", $newQty, $cart_id, $user_id);
        mysqli_stmt_execute($stmt);
    }
}

// Get updated cart totals
$totalRes = mysqli_query($conn, "
SELECT SUM(cart.quantity * foods.price) as grand_total
FROM cart
JOIN foods ON cart.food_id = foods.id
WHERE cart.user_id = $user_id
");
$grandTotal = mysqli_fetch_assoc($totalRes)['grand_total'];
$grandTotal = $grandTotal ? $grandTotal : 0;

// Get this item's price to calculate new item total
$priceRes = mysqli_query($conn, "
SELECT foods.price FROM cart
JOIN foods ON cart.food_id = foods.id
WHERE cart.id = $cart_id
");
$priceRow = mysqli_fetch_assoc($priceRes);
$itemTotal = $priceRow ? $priceRow['price'] * $newQty : 0;

echo json_encode([
    "success" => true,
    "removed" => false,
    "new_quantity" => $newQty,
    "item_total" => $itemTotal,
    "grand_total" => $grandTotal
]);
?>