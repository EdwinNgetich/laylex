<?php
$conn = mysqli_connect("localhost", "root", " ", "furniture_db", 3307);

if ($conn) {
    echo "✅ Database connected on port 3307!";
} else {
    echo "❌ Connection failed: " . mysqli_connect_error();
}
?>
