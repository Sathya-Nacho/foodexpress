<?php
$conn = mysqli_connect("localhost", "root", "", "foodexpress");

if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}
?>