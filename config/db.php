<?php
$conn = mysqli_connect(
    "localhost",   // host
    "root",        // username
    "", // password (leave "" if none)
    "furniture_db", // database
    3307            // MySQL PORT
);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
