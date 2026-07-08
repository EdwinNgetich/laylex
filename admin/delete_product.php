<?php
include("../config/db.php");

$id = $_GET['id'];

// Get the image name
$res = mysqli_query($conn, "SELECT image FROM products WHERE id=$id");
$row = mysqli_fetch_assoc($res);

if($row) {
    $image_path = "../uploads/products/".$row['image'];
    if(file_exists($image_path)) unlink($image_path);
}

// Delete product record
mysqli_query($conn, "DELETE FROM products WHERE id=$id");

header("Location: products.php");
exit;
