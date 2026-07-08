<?php
session_start();
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
include("../config/db.php");

// Stats
$total_products  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM products"))['c'];
$featured_count  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM products WHERE featured = 1"))['c'];
$latest_products = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
$all_count       = mysqli_num_rows($latest_products);
$total_users     = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM users"))['c'];

$is_superuser = isset($_SESSION['role']) && $_SESSION['role'] === 'superuser';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Laylex Designs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Cormorant+Garamond:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #b88917;
            --primary-light: #d4a82a;
            --dark: #0f0f0f;
            --sidebar-bg: #141414;
            --card-bg: #1a1a1a;
            --border: rgba(184,137,23,0.2);
            --text-muted: #888;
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

        /* Role pill */
        .role-pill {
            font-size: 0.6rem;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            padding: 0.15rem 0.5rem;
            border-radius: 20px;
        }

        .role-pill.superuser {
            background: rgba(184,137,23,0.25);
            color: var(--primary);
            border: 1px solid rgba(184,137,23,0.4);
        }

        .role-pill.admin {
            background: rgba(255,255,255,0.07);
            color: #aaa;
            border: 1px solid rgba(255,255,255,0.12);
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

        .sidebar-link .superuser-only-badge {
            margin-left: auto;
            font-size: 0.55rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            background: rgba(184,137,23,0.2);
            color: var(--primary);
            padding: 0.1rem 0.4rem;
            border-radius: 3px;
        }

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

        .btn-add {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: var(--primary);
            color: #000;
            font-size: 0.82rem;
            font-weight: 600;
            padding: 0.6rem 1.4rem;
            border-radius: 3px;
            text-decoration: none;
            border: none;
            transition: background 0.3s, transform 0.2s;
        }

        .btn-add:hover {
            background: var(--primary-light);
            color: #000;
            transform: translateY(-1px);
        }

        /* ======== STAT CARDS ======== */
        .stat-card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 6px;
            padding: 1.4rem 1.6rem;
            display: flex;
            align-items: center;
            gap: 1.2rem;
            transition: border-color 0.3s, transform 0.3s;
        }

        .stat-card:hover {
            border-color: var(--primary);
            transform: translateY(-3px);
        }

        .stat-icon {
            width: 50px; height: 50px;
            background: rgba(184,137,23,0.12);
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            color: var(--primary);
            flex-shrink: 0;
        }

        .stat-value {
            font-size: 1.8rem;
            font-weight: 700;
            color: #fff;
            line-height: 1;
        }

        .stat-label {
            font-size: 0.75rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.1em;
            margin-top: 0.2rem;
        }

        /* ======== TABLE CARD ======== */
        .admin-card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 6px;
            overflow: hidden;
        }

        .admin-card-header {
            padding: 1rem 1.4rem;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .admin-card-header h6 {
            font-size: 0.82rem;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #ccc;
            margin: 0;
        }

        .product-count-badge {
            background: rgba(184,137,23,0.15);
            color: var(--primary);
            font-size: 0.72rem;
            font-weight: 600;
            padding: 0.2rem 0.6rem;
            border-radius: 20px;
        }

        .admin-table {
            width: 100%;
            border-collapse: collapse;
        }

        .admin-table thead th {
            background: #111;
            color: var(--text-muted);
            font-size: 0.7rem;
            font-weight: 600;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            padding: 0.75rem 1rem;
            border-bottom: 1px solid var(--border);
        }

        .admin-table tbody tr {
            border-bottom: 1px solid rgba(255,255,255,0.04);
            transition: background 0.2s;
        }

        .admin-table tbody tr:hover { background: rgba(255,255,255,0.03); }
        .admin-table tbody tr:last-child { border-bottom: none; }

        .admin-table td {
            padding: 0.75rem 1rem;
            vertical-align: middle;
            color: #ccc;
            font-size: 0.87rem;
        }

        .product-thumb {
            width: 48px; height: 48px;
            object-fit: cover;
            border-radius: 4px;
            border: 1px solid var(--border);
        }

        .product-name { font-weight: 500; color: #e8e8e8; }

        .badge-featured {
            background: rgba(184,137,23,0.15);
            color: var(--primary);
            border: 1px solid rgba(184,137,23,0.3);
            font-size: 0.65rem;
            font-weight: 600;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            padding: 0.18rem 0.55rem;
            border-radius: 20px;
        }

        .btn-edit, .btn-delete {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            font-size: 0.75rem;
            font-weight: 500;
            padding: 0.35rem 0.75rem;
            border-radius: 3px;
            text-decoration: none;
            transition: all 0.25s;
            border: 1px solid;
        }

        .btn-edit {
            color: var(--primary);
            border-color: rgba(184,137,23,0.35);
            background: transparent;
        }

        .btn-edit:hover {
            background: var(--primary);
            color: #000;
            border-color: var(--primary);
        }

        .btn-delete {
            color: #e05555;
            border-color: rgba(224,85,85,0.3);
            background: transparent;
        }

        .btn-delete:hover {
            background: #e05555;
            color: #fff;
            border-color: #e05555;
        }

        .empty-state {
            text-align: center;
            padding: 3rem;
            color: var(--text-muted);
        }

        .empty-state i {
            font-size: 2.5rem;
            color: rgba(184,137,23,0.3);
            margin-bottom: 1rem;
            display: block;
        }

        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #111; }
        ::-webkit-scrollbar-thumb { background: #333; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--primary); }

        @media (max-width: 768px) {
            .admin-sidebar { display: none; }
            .admin-main { padding: 1rem; }
            .stat-value { font-size: 1.4rem; }
            .role-pill { display: none; }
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
            <span class="role-pill <?php echo $is_superuser ? 'superuser' : 'admin'; ?>">
                <?php echo $is_superuser ? 'Superuser' : 'Admin'; ?>
            </span>
        </div>
        <a href="logout.php" class="btn-logout"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </div>
</header>

<div class="admin-wrapper">

    <!-- SIDEBAR -->
    <aside class="admin-sidebar">
        <span class="sidebar-label">Main</span>
        <a href="dashboard.php" class="sidebar-link active">
            <i class="bi bi-grid-1x2"></i> Dashboard
        </a>
        <a href="add_product.php" class="sidebar-link">
            <i class="bi bi-plus-circle"></i> Add Product
        </a>

        <span class="sidebar-label">Media</span>
        <a href="../hero_images.php" class="sidebar-link">
            <i class="bi bi-image"></i> Hero Images
        </a>

        <span class="sidebar-label">Site</span>
        <a href="../index.php" class="sidebar-link" target="_blank">
            <i class="bi bi-eye"></i> View Site
        </a>
        <a href="../products.php" class="sidebar-link" target="_blank">
            <i class="bi bi-grid"></i> Products Page
        </a>

        <?php if ($is_superuser): ?>
        <span class="sidebar-label">Settings</span>
        <a href="manage_users.php" class="sidebar-link">
            <i class="bi bi-people"></i> Manage Users
            <span class="superuser-only-badge">Super</span>
        </a>
        <?php endif; ?>

        <span class="sidebar-label">Account</span>
        <a href="logout.php" class="sidebar-link">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </aside>

    <!-- MAIN -->
    <main class="admin-main">

        <!-- PAGE HEADER -->
        <div class="page-header">
            <h1 class="page-title">Product <em>Management</em></h1>
            <a href="add_product.php" class="btn-add">
                <i class="bi bi-plus-lg"></i> Add New Product
            </a>
        </div>

        <!-- STAT CARDS -->
        <div class="row g-3 mb-4">
            <div class="col-md-3 col-6">
                <div class="stat-card">
                    <div class="stat-icon"><i class="bi bi-grid"></i></div>
                    <div>
                        <div class="stat-value"><?php echo $total_products; ?></div>
                        <div class="stat-label">Total Products</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-card">
                    <div class="stat-icon"><i class="bi bi-star"></i></div>
                    <div>
                        <div class="stat-value"><?php echo $featured_count; ?></div>
                        <div class="stat-label">Featured</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-card">
                    <div class="stat-icon"><i class="bi bi-eye"></i></div>
                    <div>
                        <div class="stat-value"><?php echo max(0, 9 - $featured_count); ?></div>
                        <div class="stat-label">Slots Left</div>
                    </div>
                </div>
            </div>
            <?php if ($is_superuser): ?>
            <div class="col-md-3 col-6">
                <div class="stat-card">
                    <div class="stat-icon"><i class="bi bi-people"></i></div>
                    <div>
                        <div class="stat-value"><?php echo $total_users; ?></div>
                        <div class="stat-label">Admin Users</div>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- PRODUCTS TABLE -->
        <div class="admin-card">
            <div class="admin-card-header">
                <h6><i class="bi bi-box-seam me-2"></i>All Products</h6>
                <span class="product-count-badge"><?php echo $total_products; ?> items</span>
            </div>

            <?php if ($all_count > 0): ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Image</th>
                        <th>Product Name</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $count = 0;
                    mysqli_data_seek($latest_products, 0);
                    while ($row = mysqli_fetch_assoc($latest_products)):
                        $count++;
                    ?>
                    <tr>
                        <td style="color:var(--text-muted);font-size:0.75rem;"><?php echo $count; ?></td>
                        <td>
                            <img
                                src="../uploads/products/<?php echo htmlspecialchars($row['image']); ?>"
                                class="product-thumb"
                                alt="<?php echo htmlspecialchars($row['name']); ?>"
                            >
                        </td>
                        <td class="product-name"><?php echo htmlspecialchars($row['name']); ?></td>
                        <td>
                            <?php if (!empty($row['featured']) && $row['featured'] == 1): ?>
                                <span class="badge-featured">⭐ Featured</span>
                            <?php else: ?>
                                <span style="color:var(--text-muted);font-size:0.75rem;">—</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="edit_product.php?id=<?php echo $row['id']; ?>" class="btn-edit">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <?php if ($is_superuser): ?>
                                <a href="delete_product.php?id=<?php echo $row['id']; ?>"
                                   class="btn-delete"
                                   onclick="return confirm('Delete \'<?php echo addslashes($row['name']); ?>\'? This cannot be undone.');">
                                    <i class="bi bi-trash"></i> Delete
                                </a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <?php else: ?>
            <div class="empty-state">
                <i class="bi bi-inbox"></i>
                <p class="mb-2">No products yet.</p>
                <a href="add_product.php" class="btn-add">Add your first product</a>
            </div>
            <?php endif; ?>
        </div>

    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>