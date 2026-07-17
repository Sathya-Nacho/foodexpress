<?php

include("../includes/db.php");

$id = $_GET['id'];

// Get image name
$get = mysqli_query($conn,"SELECT image FROM foods WHERE id='$id'");
$row = mysqli_fetch_assoc($get);

if($row){
    $image = $row['image'];

    if(file_exists("upload/".$image)){
        unlink("upload/".$image);
    }

    mysqli_query($conn,"DELETE FROM foods WHERE id='$id'");
}

header("Location: manage_foods.php");
exit;
?>