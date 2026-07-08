<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
include("../config/db.php");
$res = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; }
        .product-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 20px; }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-dark bg-dark shadow">
    <div class="container-fluid">
        <span class="navbar-brand fw-bold"><i class="bi bi-box-seam"></i> Moha Furniture - Products</span>
        <div>
            <a href="dashboard.php" class="btn btn-secondary btn-sm me-2"><i class="bi bi-house"></i> Dashboard</a>
            <a href="logout.php" class="btn btn-danger btn-sm"><i class="bi bi-box-arrow-right"></i> Logout</a>
        </div>
    </div>
</nav>

<div class="container my-5">
    <!-- HEADER -->
    <div class="mb-5">
        <h1 class="mb-2"><i class="bi bi-shop"></i> Manage Products</h1>
        <p class="text-muted">View, edit, or delete products from your inventory</p>
        <a href="add_product.php" class="btn btn-success btn-lg"><i class="bi bi-plus-circle"></i> Add New Product</a>
    </div>

    <!-- PRODUCTS GRID -->
    <div class="product-grid">
        <?php 
        $count = 0;
        while($row = mysqli_fetch_assoc($res)) { 
            $count++;
        ?>
            <div class="card shadow-sm h-100 hover-shadow transition">
                <img src="../uploads/products/<?php echo htmlspecialchars($row['image']); ?>" class="card-img-top" style="height:220px; object-fit:cover;" alt="<?php echo htmlspecialchars($row['name']); ?>">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title fw-bold"><?php echo htmlspecialchars($row['name']); ?></h5>
                    <p class="text-secondary small">ID: <?php echo $row['id']; ?></p>
                    <div class="mt-auto d-flex gap-2">
                        <a href="edit_product.php?id=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm flex-grow-1"><i class="bi bi-pencil"></i> Edit</a>
                        <a href="delete_product.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm flex-grow-1" onclick="return confirm('Are you sure you want to delete this product?');"><i class="bi bi-trash"></i> Delete</a>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>

    <!-- EMPTY STATE -->
    <?php if ($count == 0) { ?>
        <div class="alert alert-info text-center mt-5 p-5">
            <h4><i class="bi bi-exclamation-circle"></i> No Products Found</h4>
            <p class="mb-0">Start building your catalog by adding your first product.</p>
            <a href="add_product.php" class="btn btn-success mt-3">Add First Product</a>
        </div>
    <?php } ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
