<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
include("../config/db.php");

$id = intval($_GET['id']);

// Fetch existing product
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
$product = $res->fetch_assoc();

if (!$product) {
    header("Location: products.php");
    exit();
}

$message = "";
$message_type = "";

if(isset($_POST['update'])) {
    $name     = htmlspecialchars(trim($_POST['name']));
    $featured = isset($_POST['featured']) ? 1 : 0;

    if (empty($name)) {
        $message = "All fields are required!";
        $message_type = "danger";
    } else {
        // Check if new image is uploaded
        if(!empty($_FILES['image']['name'])) {
            $image_name = time() . "_" . basename($_FILES['image']['name']);
            $tmp        = $_FILES['image']['tmp_name'];
            $allowed    = ["jpg", "jpeg", "png", "gif"];
            $ext        = strtolower(pathinfo($image_name, PATHINFO_EXTENSION));

            if (in_array($ext, $allowed) && $_FILES['image']['size'] < 5000000) {
                move_uploaded_file($tmp, "../uploads/products/" . $image_name);

                // Delete old image
                $old_image = "../uploads/products/" . $product['image'];
                if(file_exists($old_image)) unlink($old_image);

                $update_stmt = $conn->prepare("UPDATE products SET name=?, image=?, featured=? WHERE id=?");
                $update_stmt->bind_param("ssii", $name, $image_name, $featured, $id);
            } else {
                $message = "Invalid file type or size too large. Allowed: JPG, PNG, GIF (max 5MB)";
                $message_type = "danger";
            }
        } else {
            $update_stmt = $conn->prepare("UPDATE products SET name=?, featured=? WHERE id=?");
            $update_stmt->bind_param("sii", $name, $featured, $id);
        }

        if (isset($update_stmt) && $update_stmt->execute()) {
            $message = "Product updated successfully!";
            $message_type = "success";
            // Refresh product data
            $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $res     = $stmt->get_result();
            $product = $res->fetch_assoc();
        } else {
            if (!isset($update_stmt)) {
                // Error was already set above (invalid file)
            } else {
                $message = "Error updating product. Please try again.";
                $message_type = "danger";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; }
        .form-container { max-width: 700px; }
        .preview-img { max-width: 100%; max-height: 300px; border-radius: 8px; object-fit: cover; }

        /* Featured toggle styling */
        .featured-box {
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 1rem 1.2rem;
            background: #fffdf7;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }

        .featured-box.active {
            border-color: #C8A96E;
            background: #fffaf0;
        }

        .featured-label {
            font-weight: 600;
            font-size: 0.95rem;
            color: #333;
        }

        .featured-hint {
            font-size: 0.78rem;
            color: #888;
            margin-top: 2px;
        }

        .form-check-input:checked {
            background-color: #C8A96E;
            border-color: #C8A96E;
        }

        .form-check-input:focus {
            box-shadow: 0 0 0 0.2rem rgba(200,169,110,0.3);
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-dark bg-dark shadow">
    <div class="container-fluid">
        <span class="navbar-brand fw-bold"><i class="bi bi-pencil-square"></i> Edit Product</span>
        <div>
            <a href="dashboard.php" class="btn btn-secondary btn-sm me-2"><i class="bi bi-house"></i> Dashboard</a>
            <a href="logout.php" class="btn btn-danger btn-sm"><i class="bi bi-box-arrow-right"></i> Logout</a>
        </div>
    </div>
</nav>

<div class="container form-container mt-5">

    <!-- MESSAGE -->
    <?php if ($message): ?>
        <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
            <?php echo $message; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- FORM CARD -->
    <div class="card shadow">
        <div class="card-body p-4">
            <h5 class="card-title mb-4"><i class="bi bi-pencil"></i> Update Product Information</h5>

            <form method="POST" enctype="multipart/form-data">

                <!-- NAME -->
                <div class="mb-3">
                    <label for="name" class="form-label">Product Name <span class="text-danger">*</span></label>
                    <input type="text" id="name" name="name" class="form-control"
                           value="<?php echo htmlspecialchars($product['name']); ?>" required>
                </div>

                <!-- CURRENT IMAGE -->
                <div class="mb-4">
                    <label class="form-label fw-bold">Current Image</label>
                    <div class="border rounded p-3 bg-light">
                        <img src="../uploads/products/<?php echo htmlspecialchars($product['image']); ?>"
                             alt="<?php echo htmlspecialchars($product['name']); ?>"
                             class="preview-img">
                    </div>
                </div>

                <!-- NEW IMAGE UPLOAD -->
                <div class="mb-4">
                    <label for="image" class="form-label">Upload New Image <span class="text-muted">(optional)</span></label>
                    <input type="file" id="image" name="image" class="form-control" accept="image/*">
                    <small class="text-muted d-block mt-2">
                        <i class="bi bi-info-circle"></i> Supported: JPG, PNG, GIF (Max 5MB)
                    </small>
                </div>

                <!-- FEATURED TOGGLE -->
                <div class="mb-4">
                    <label class="form-label fw-bold">Homepage Visibility</label>
                    <div class="featured-box <?php echo $product['featured'] ? 'active' : ''; ?>" id="featuredBox">
                        <div>
                            <div class="featured-label">⭐ Mark as Featured</div>
                            <div class="featured-hint">Featured products appear in the homepage masonry gallery (max 9 shown).</div>
                        </div>
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" name="featured"
                                   id="featuredCheck" value="1" role="switch"
                                   <?php echo $product['featured'] ? 'checked' : ''; ?>>
                        </div>
                    </div>
                </div>

                <!-- FORM ACTIONS -->
                <div class="d-flex gap-2">
                    <button type="submit" name="update" class="btn btn-primary">
                        <i class="bi bi-check-circle"></i> Update Product
                    </button>
                    <a href="products.php" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Cancel
                    </a>
                </div>

            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Highlight the featured box when toggled
    const toggle  = document.getElementById('featuredCheck');
    const box     = document.getElementById('featuredBox');

    toggle.addEventListener('change', () => {
        box.classList.toggle('active', toggle.checked);
    });
</script>
</body>
</html>