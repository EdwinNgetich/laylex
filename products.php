<?php
include("config/db.php");

// PAGINATION SETUP
$items_per_page = 12;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? intval($_GET['page']) : 1;
$offset = ($page - 1) * $items_per_page;

// GET TOTAL PRODUCT COUNT
$count_res = mysqli_query($conn, "SELECT COUNT(*) as total FROM products");
$count_row = mysqli_fetch_assoc($count_res);
$total_products = $count_row['total'];
$total_pages = ceil($total_products / $items_per_page);

// Validate page number
if ($page < 1) $page = 1;
if ($page > $total_pages && $total_pages > 0) $page = $total_pages;

// GET PAGINATED PRODUCTS
$res = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC LIMIT $items_per_page OFFSET $offset");

$cssPath = __DIR__ . '/assets/css/style.css';
$jsPath  = __DIR__ . '/assets/js/app.js';
$v   = file_exists($cssPath) ? filemtime($cssPath) : time();
$jsv = file_exists($jsPath)  ? filemtime($jsPath)  : time();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>All Products | Laylex Designs</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo $v; ?>">

    <style>
        /* ===========================
           PRODUCTS HERO
        =========================== */
        .products-hero {
            background:
                linear-gradient(rgba(10,10,10,0.70) 0%, rgba(10,10,10,0.55) 100%),
                url('assets/images/photo1.jpeg') center/cover no-repeat;
            padding: 120px 0 60px;
            color: white;
            text-align: center;
        }

        .products-hero h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(2rem, 5vw, 3.5rem);
            font-weight: 300;
        }

        .products-hero h1 em { font-style: italic; color: #C8A96E; }

        .products-hero p {
            font-family: 'DM Sans', sans-serif;
            font-size: 1rem;
            color: rgba(255,255,255,0.75);
            margin-top: 0.5rem;
        }

        /* ===========================
           PRODUCTS SECTION
        =========================== */
        .products-container {
            padding: 60px 0;
            min-height: 70vh;
            background: #f8f8f6;
        }

        .product-info {
            text-align: center;
            margin-bottom: 2rem;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.85rem;
            color: #888;
            letter-spacing: 0.05em;
        }

        /* ===========================
           PRODUCT CARD — IMAGE FIX
        =========================== */
        .product-card {
            border: none;
            border-radius: 4px;
            overflow: hidden;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
            transition: transform 0.35s ease, box-shadow 0.35s ease;
            background: #fff;
        }

        .product-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 8px 28px rgba(0,0,0,0.14);
        }

        /* ---- THE KEY FIX: consistent image container ---- */
        .product-img-wrap {
            width: 100%;
            aspect-ratio: 4 / 3;      /* every image same proportional height */
            overflow: hidden;
            background: #f0ede8;       /* placeholder colour while loading */
        }

        .product-img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;         /* fill the box, crop neatly — no stretch */
            object-position: center;
            display: block;
            transition: transform 0.5s ease;
        }

        .product-card:hover .product-img-wrap img {
            transform: scale(1.06);    /* subtle zoom on hover */
        }

        .product-card .card-body {
            padding: 1rem 1.2rem 1.3rem;
        }

        .product-card .card-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.15rem;
            font-weight: 400;
            color: #1a1a1a;
            margin-bottom: 0.8rem;
        }

        .product-card .btn-view {
            display: block;
            width: 100%;
            background: #C8A96E;
            color: #0a0a0a;
            border: none;
            border-radius: 2px;
            padding: 0.5rem;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.78rem;
            font-weight: 500;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            text-decoration: none;
            text-align: center;
            transition: background 0.3s;
        }

        .product-card .btn-view:hover { background: #E8D5A3; }

        /* ===========================
           PAGINATION
        =========================== */
        .pagination-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            margin-top: 50px;
            flex-wrap: wrap;
        }

        .pagination-wrapper a,
        .pagination-wrapper span {
            padding: 8px 13px;
            border: 1px solid #ddd;
            border-radius: 3px;
            text-decoration: none;
            color: #333;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.82rem;
            transition: all 0.3s ease;
        }

        .pagination-wrapper a:hover {
            background: #C8A96E;
            color: #fff;
            border-color: #C8A96E;
        }

        .pagination-wrapper span.current {
            background: #C8A96E;
            color: #fff;
            border-color: #C8A96E;
            font-weight: 600;
        }

        .pagination-wrapper span.disabled {
            color: #bbb;
            cursor: not-allowed;
            opacity: 0.5;
        }

        /* ===========================
           NO PRODUCTS
        =========================== */
        .no-products {
            text-align: center;
            padding: 60px 0;
            color: #999;
        }

        /* ===========================
           DARK MODE
        =========================== */
        body.dark-mode .products-container { background: #121212; }
        body.dark-mode .product-info       { color: #aaa; }
        body.dark-mode .product-card       { background: #1e1e1e; box-shadow: 0 2px 12px rgba(0,0,0,0.4); }
        body.dark-mode .product-card .card-title { color: #f0f0f0; }
        body.dark-mode .product-img-wrap   { background: #2a2a2a; }

        body.dark-mode .pagination-wrapper a,
        body.dark-mode .pagination-wrapper span {
            border-color: #444;
            color: #e0e0e0;
            background: #1f1f1f;
        }

        body.dark-mode .pagination-wrapper a:hover {
            background: #C8A96E;
            color: #fff;
            border-color: #C8A96E;
        }

        body.dark-mode .pagination-wrapper span.disabled { color: #555; opacity: 0.4; }

        /* ===========================
           RESPONSIVE
        =========================== */
        @media (max-width: 576px) {
            .products-hero { padding: 100px 0 40px; }
        }
    </style>
</head>
<body>

<?php include("navbar.php"); ?>

<!-- PRODUCTS HERO -->
<div class="products-hero">
    <div class="container">
        <h1>Our Complete <em>Design Collection</em></h1>
        <p>Browse <?php echo $total_products; ?> premium aluminium &amp; glass installations</p>
    </div>
</div>

<!-- PRODUCTS SECTION -->
<section class="products-container">
    <div class="container">

        <?php if ($total_products > 0) { ?>

            <div class="product-info">
                Page <?php echo $page; ?> of <?php echo $total_pages; ?> &nbsp;·&nbsp;
                Showing <?php echo ($offset + 1); ?>–<?php echo min(($offset + $items_per_page), $total_products); ?>
                of <?php echo $total_products; ?> products
            </div>

            <!-- PRODUCTS GRID -->
            <div class="row g-4">
                <?php while ($row = mysqli_fetch_assoc($res)) { ?>
                <div class="col-lg-4 col-md-6">
                    <div class="product-card card">

                        <!-- Image wrapper — ensures every image is same size -->
                        <div class="product-img-wrap">
                            <img
                                src="uploads/products/<?php echo htmlspecialchars($row['image']); ?>"
                                alt="<?php echo htmlspecialchars($row['name']); ?>"
                                loading="lazy"
                                decoding="async"
                            >
                        </div>

                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($row['name']); ?></h5>
                            <?php
                                $waNumber = '254710945675';
                                $waText = urlencode("Hi, I'm interested in '{$row['name']}'");
                                $waLink = "https://wa.me/{$waNumber}?text={$waText}";
                            ?>
                            <a href="<?php echo $waLink; ?>" class="btn-view" target="_blank" rel="noopener noreferrer">
                                Inquire
                            </a>
                        </div>

                    </div>
                </div>
                <?php } ?>
            </div>

            <!-- PAGINATION -->
            <?php if ($total_pages > 1) { ?>
            <div class="pagination-wrapper">

                <?php if ($page > 1) { ?>
                    <a href="products.php?page=1" title="First"><i class="bi bi-chevron-double-left"></i></a>
                    <a href="products.php?page=<?php echo ($page - 1); ?>" title="Previous"><i class="bi bi-chevron-left"></i> Prev</a>
                <?php } else { ?>
                    <span class="disabled"><i class="bi bi-chevron-double-left"></i></span>
                    <span class="disabled"><i class="bi bi-chevron-left"></i> Prev</span>
                <?php } ?>

                <?php
                $start = max(1, $page - 2);
                $end   = min($total_pages, $page + 2);
                if ($start > 1) echo '<span>...</span>';
                for ($i = $start; $i <= $end; $i++) {
                    if ($i == $page) echo '<span class="current">' . $i . '</span>';
                    else echo '<a href="products.php?page=' . $i . '">' . $i . '</a>';
                }
                if ($end < $total_pages) echo '<span>...</span>';
                ?>

                <?php if ($page < $total_pages) { ?>
                    <a href="products.php?page=<?php echo ($page + 1); ?>" title="Next">Next <i class="bi bi-chevron-right"></i></a>
                    <a href="products.php?page=<?php echo $total_pages; ?>" title="Last"><i class="bi bi-chevron-double-right"></i></a>
                <?php } else { ?>
                    <span class="disabled">Next <i class="bi bi-chevron-right"></i></span>
                    <span class="disabled"><i class="bi bi-chevron-double-right"></i></span>
                <?php } ?>

            </div>
            <?php } ?>

        <?php } else { ?>
            <div class="no-products">
                <h3>No Products Found</h3>
                <p>We're currently updating our inventory. Please check back soon!</p>
                <a href="index.php" class="btn btn-warning mt-3">Back to Home</a>
            </div>
        <?php } ?>

    </div>
</section>



<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/app.js?v=<?php echo $jsv; ?>"></script>

</body>
</html>