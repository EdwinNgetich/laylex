<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
include("../config/db.php");

if(isset($_POST['add'])) {
    $name     = mysqli_real_escape_string($conn, $_POST['name']);
    $featured = isset($_POST['featured']) ? 1 : 0;

    if(!empty($_FILES['image']['name'])) {
        $image = basename($_FILES['image']['name']);
        $tmp   = $_FILES['image']['tmp_name'];
        move_uploaded_file($tmp, "../uploads/products/" . $image);

        mysqli_query($conn, "INSERT INTO products (name, image, featured) VALUES ('$name', '$image', $featured)");
        header("Location: products.php");
        exit;
    } else {
        $error = "Please upload a product image to continue.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Product | Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Cormorant+Garamond:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary:       #b88917;
            --primary-light: #d4a82a;
            --dark:          #0f0f0f;
            --sidebar-bg:    #141414;
            --card-bg:       #1a1a1a;
            --border:        rgba(184,137,23,0.2);
            --text-muted:    #888;
        }

        * { font-family: 'Poppins', sans-serif; }

        body {
            background: #111;
            color: #e0e0e0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ======== TOPBAR ======== */
        .admin-topbar {
            background: #141414;
            border-bottom: 1px solid var(--border);
            padding: 0.75rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .topbar-brand {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.5rem;
            font-weight: 600;
            color: #fff;
            letter-spacing: 0.04em;
            text-decoration: none;
        }

        .topbar-brand span { color: var(--primary); }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .admin-badge {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(184,137,23,0.1);
            border: 1px solid var(--border);
            border-radius: 50px;
            padding: 0.35rem 0.9rem;
            font-size: 0.8rem;
            color: #ccc;
        }

        .admin-badge .avatar {
            width: 26px; height: 26px;
            background: var(--primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.7rem;
            color: #000;
            font-weight: 700;
        }

        .btn-logout {
            background: transparent;
            border: 1px solid rgba(255,255,255,0.15);
            color: #bbb;
            font-size: 0.78rem;
            padding: 0.38rem 0.9rem;
            border-radius: 4px;
            text-decoration: none;
            transition: border-color 0.3s, color 0.3s;
        }

        .btn-logout:hover {
            border-color: #e05555;
            color: #e05555;
        }

        /* ======== LAYOUT ======== */
        .admin-wrapper {
            display: flex;
            flex: 1;
        }

        /* ======== SIDEBAR ======== */
        .admin-sidebar {
            width: 220px;
            min-width: 220px;
            background: var(--sidebar-bg);
            border-right: 1px solid var(--border);
            padding: 1.5rem 0;
            display: flex;
            flex-direction: column;
        }

        .sidebar-label {
            font-size: 0.62rem;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            color: var(--text-muted);
            padding: 0 1.2rem;
            margin: 1.2rem 0 0.5rem;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 0.7rem;
            padding: 0.65rem 1.2rem;
            color: #aaa;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 400;
            border-left: 2px solid transparent;
            transition: all 0.25s;
        }

        .sidebar-link:hover,
        .sidebar-link.active {
            color: #fff;
            background: rgba(184,137,23,0.08);
            border-left-color: var(--primary);
        }

        .sidebar-link i { font-size: 1rem; color: var(--primary); }

        /* ======== MAIN ======== */
        .admin-main {
            flex: 1;
            padding: 2rem;
            overflow-x: hidden;
        }

        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 2rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .page-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.9rem;
            font-weight: 300;
            color: #fff;
            margin: 0;
        }

        .page-title em { font-style: italic; color: var(--primary); }

        .btn-back-header {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: transparent;
            color: #aaa;
            font-size: 0.82rem;
            font-weight: 500;
            padding: 0.6rem 1.2rem;
            border-radius: 3px;
            text-decoration: none;
            border: 1px solid rgba(255,255,255,0.12);
            transition: border-color 0.3s, color 0.3s;
        }

        .btn-back-header:hover {
            border-color: rgba(255,255,255,0.3);
            color: #fff;
        }

        /* ======== FORM CARD ======== */
        .admin-card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 6px;
            overflow: hidden;
            max-width: 640px;
        }

        .admin-card-header {
            padding: 1rem 1.4rem;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .admin-card-header h6 {
            font-size: 0.82rem;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #ccc;
            margin: 0;
        }

        .admin-card-header i { color: var(--primary); }

        .admin-card-body { padding: 1.8rem; }

        /* ======== ALERT ======== */
        .alert-custom {
            background: rgba(224,85,85,0.08);
            border: 1px solid rgba(224,85,85,0.25);
            border-radius: 4px;
            color: #e05555;
            padding: 0.7rem 1rem;
            font-size: 0.83rem;
            display: flex;
            align-items: center;
            gap: 0.6rem;
            margin-bottom: 1.5rem;
        }

        /* ======== FIELDS ======== */
        .field-label {
            display: block;
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--text-muted);
            margin-bottom: 0.5rem;
        }

        .field-input {
            width: 100%;
            background: #111;
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 3px;
            color: #e0e0e0;
            padding: 0.7rem 0.95rem;
            font-family: 'Poppins', sans-serif;
            font-size: 0.87rem;
            transition: border-color 0.25s, box-shadow 0.25s;
            outline: none;
        }

        .field-input::placeholder { color: #555; }

        .field-input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(184,137,23,0.12);
        }

        /* ======== UPLOAD ZONE ======== */
        .upload-zone {
            position: relative;
            border: 1px dashed rgba(184,137,23,0.35);
            border-radius: 4px;
            padding: 2rem 1rem;
            text-align: center;
            cursor: pointer;
            background: #111;
            transition: border-color 0.25s, background 0.25s;
        }

        .upload-zone:hover,
        .upload-zone.drag-over {
            border-color: var(--primary);
            background: rgba(184,137,23,0.04);
        }

        .upload-zone input[type="file"] {
            position: absolute; inset: 0;
            opacity: 0; cursor: pointer;
            width: 100%; height: 100%;
        }

        .upload-icon {
            color: var(--primary);
            font-size: 1.8rem;
            margin-bottom: 0.5rem;
            display: block;
        }

        .upload-text {
            font-size: 0.83rem;
            color: var(--text-muted);
        }

        .upload-text span {
            color: var(--primary);
            font-weight: 600;
        }

        .file-name {
            display: none;
            font-size: 0.78rem;
            color: #4ade80;
            margin-top: 0.5rem;
            font-weight: 500;
        }

        #imgPreview {
            display: none;
            width: 72px; height: 72px;
            object-fit: cover;
            border-radius: 4px;
            border: 1px solid var(--border);
            margin: 0.75rem auto 0;
        }

        /* ======== FEATURED TOGGLE ======== */
        .toggle-row {
            background: #111;
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 4px;
            padding: 0.9rem 1.1rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            cursor: pointer;
            transition: border-color 0.25s, background 0.25s;
        }

        .toggle-row:has(input:checked) {
            border-color: rgba(184,137,23,0.4);
            background: rgba(184,137,23,0.05);
        }

        .toggle-row input[type="checkbox"] { display: none; }

        .t-title {
            font-size: 0.87rem;
            font-weight: 500;
            color: #ddd;
        }

        .t-desc {
            font-size: 0.73rem;
            color: var(--text-muted);
            margin-top: 0.1rem;
        }

        .pill {
            width: 40px; height: 22px;
            background: #333;
            border-radius: 999px;
            position: relative;
            flex-shrink: 0;
            transition: background 0.25s;
        }

        .pill::after {
            content: '';
            position: absolute;
            top: 3px; left: 3px;
            width: 16px; height: 16px;
            background: #666;
            border-radius: 50%;
            transition: transform 0.25s, background 0.25s;
        }

        .toggle-row:has(input:checked) .pill { background: rgba(184,137,23,0.25); }
        .toggle-row:has(input:checked) .pill::after {
            background: var(--primary);
            transform: translateX(18px);
        }

        /* ======== DIVIDER ======== */
        .form-divider {
            height: 1px;
            background: var(--border);
            margin: 1.5rem 0;
        }

        /* ======== BUTTONS ======== */
        .btn-submit {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: var(--primary);
            color: #000;
            font-size: 0.82rem;
            font-weight: 600;
            padding: 0.65rem 1.6rem;
            border-radius: 3px;
            border: none;
            cursor: pointer;
            transition: background 0.3s, transform 0.2s;
        }

        .btn-submit:hover {
            background: var(--primary-light);
            transform: translateY(-1px);
        }

        .btn-cancel {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: transparent;
            color: #aaa;
            font-size: 0.82rem;
            font-weight: 500;
            padding: 0.65rem 1.3rem;
            border-radius: 3px;
            border: 1px solid rgba(255,255,255,0.1);
            text-decoration: none;
            transition: border-color 0.25s, color 0.25s;
        }

        .btn-cancel:hover {
            border-color: rgba(255,255,255,0.25);
            color: #fff;
        }

        .field-group { margin-bottom: 1.25rem; }

        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #111; }
        ::-webkit-scrollbar-thumb { background: #333; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--primary); }

        @media (max-width: 768px) {
            .admin-sidebar { display: none; }
            .admin-main { padding: 1rem; }
        }
    </style>
</head>
<body>

<!-- TOPBAR -->
<header class="admin-topbar">
    <a href="dashboard.php" class="topbar-brand">Laylex<span>Designs</span></a>
    <div class="topbar-right">
        <div class="admin-badge">
            <div class="avatar"><?php echo strtoupper(substr($_SESSION['admin'], 0, 1)); ?></div>
            <?php echo htmlspecialchars($_SESSION['admin']); ?>
        </div>
        <a href="logout.php" class="btn-logout"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </div>
</header>

<div class="admin-wrapper">

    <!-- SIDEBAR -->
    <aside class="admin-sidebar">
        <span class="sidebar-label">Main</span>
        <a href="dashboard.php" class="sidebar-link">
            <i class="bi bi-grid-1x2"></i> Dashboard
        </a>
        <a href="add_product.php" class="sidebar-link active">
            <i class="bi bi-plus-circle"></i> Add Product
        </a>

        <span class="sidebar-label">Site</span>
        <a href="../index.php" class="sidebar-link" target="_blank">
            <i class="bi bi-eye"></i> View Site
        </a>
        <a href="../products.php" class="sidebar-link" target="_blank">
            <i class="bi bi-grid"></i> Products Page
        </a>

        <span class="sidebar-label">Account</span>
        <a href="logout.php" class="sidebar-link">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </aside>

    <!-- MAIN -->
    <main class="admin-main">

        <div class="page-header">
            <h1 class="page-title">Add New <em>Product</em></h1>
            <a href="dashboard.php" class="btn-back-header">
                <i class="bi bi-arrow-left"></i> Back to Dashboard
            </a>
        </div>

        <div class="admin-card">
            <div class="admin-card-header">
                <i class="bi bi-box-seam"></i>
                <h6>Product Details</h6>
            </div>

            <div class="admin-card-body">

                <?php if(isset($error)): ?>
                    <div class="alert-custom">
                        <i class="bi bi-exclamation-circle"></i>
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>

                <form method="POST" enctype="multipart/form-data">

                    <div class="field-group">
                        <label class="field-label" for="productName">Product Name</label>
                        <input
                            type="text"
                            id="productName"
                            name="name"
                            class="field-input"
                            placeholder="e.g. Office Gazibo"
                            required
                        >
                    </div>

                    <div class="field-group">
                        <label class="field-label">Product Image</label>
                        <div class="upload-zone" id="uploadZone">
                            <input type="file" name="image" id="imageInput" accept="image/*" required>
                            <i class="bi bi-cloud-arrow-up upload-icon"></i>
                            <div class="upload-text">Drag & drop or <span>browse file</span></div>
                            <div class="upload-text" style="font-size:.72rem;margin-top:.25rem;">PNG, JPG, WEBP — max 5MB</div>
                            <div class="file-name" id="fileName"></div>
                            <img id="imgPreview" src="" alt="Preview">
                        </div>
                    </div>

                    <div class="form-divider"></div>

                    <div class="field-group">
                        <label class="field-label">Visibility</label>
                        <label class="toggle-row" for="featuredCheck">
                            <div>
                                <div class="t-title">
                                    <i class="bi bi-star me-1" style="color:var(--primary);"></i> Mark as Featured
                                </div>
                                <div class="t-desc">Featured products appear in the homepage gallery (max 9 shown)</div>
                            </div>
                            <div class="pill"></div>
                            <input type="checkbox" name="featured" id="featuredCheck" value="1">
                        </label>
                    </div>

                    <div class="form-divider"></div>

                    <div class="d-flex align-items-center gap-3">
                        <button type="submit" name="add" class="btn-submit">
                            <i class="bi bi-plus-lg"></i> Add Product
                        </button>
                        <a href="dashboard.php" class="btn-cancel">
                            <i class="bi bi-x"></i> Cancel
                        </a>
                    </div>

                </form>
            </div>
        </div>

    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const input    = document.getElementById('imageInput');
    const zone     = document.getElementById('uploadZone');
    const fileName = document.getElementById('fileName');
    const preview  = document.getElementById('imgPreview');

    input.addEventListener('change', function() {
        const file = this.files[0];
        if (!file) return;
        fileName.textContent = '✔ ' + file.name;
        fileName.style.display = 'block';
        const reader = new FileReader();
        reader.onload = e => {
            preview.src = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(file);
    });

    zone.addEventListener('dragover',  e => { e.preventDefault(); zone.classList.add('drag-over'); });
    zone.addEventListener('dragleave', ()  => zone.classList.remove('drag-over'));
    zone.addEventListener('drop',      e => { e.preventDefault(); zone.classList.remove('drag-over'); });
</script>
</body>
</html>