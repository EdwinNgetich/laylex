<?php
include("config/db.php");
$cssPath = __DIR__ . '/assets/css/style.css';
$jsPath = __DIR__ . '/assets/js/app.js';
$v = file_exists($cssPath) ? filemtime($cssPath) : time();
$jsv = file_exists($jsPath) ? filemtime($jsPath) : time();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Home & Office Furniture</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo $v; ?>">
    <link rel="preload" href="assets/images/photo1.jpeg" as="image">


</head>
<body>

<?php include("navbar.php"); ?>

<!-- ================= HERO (REDESIGNED) ================= -->
<section class="hero-new text-white" id="hero">
    <div class="container">
        <div class="row">
            <div class="col-lg-7">
                <h1>Modern Home &amp; Office Fittings</h1>
                <p>Elegant designs. Premium quality. Furniture built to elevate your space.</p>
                <div class="hero-btns">
                    <a href="#featured" class="btn-hero-gold">View Collection</a>
                    <a href="#about"    class="btn-hero-outline">Our Story</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ================= MARQUEE STRIP ================= -->
<div class="marquee-strip" aria-hidden="true">
    <div class="marquee-inner">
        <?php
        $items = ['Aluminium Partitioning','Glass Curtain Walls','Sliding Doors & Windows','Kitchen Cabinets','Gypsum Fitting','Car Shades','Steel Windows','Modern Designs'];
        $repeated = array_merge($items, $items, $items);
        foreach($repeated as $item): ?>
            <span class="marquee-item"><?php echo $item; ?></span>
            <span class="marquee-item marquee-dot">◆</span>
        <?php endforeach; ?>
    </div>
</div>

<!-- ================= ABOUT SECTION ================= -->
<section class="about-section py-5" id="about">
    <div class="container">
        <div class="row align-items-center g-5">

            <!-- IMAGE -->
            <div class="col-lg-6">
                <div class="about-image">
                    <img src="assets/images/Moha.jpeg" class="img-fluid rounded-4 shadow" alt="About Furniture">
                </div>
            </div>

            <!-- TEXT -->
            <div class="col-lg-6">
                <h2 class="mb-4">
                    About <span class="text-accent">Our Brand</span>
                </h2>

                <p class="text-muted">
                    We specialize in designing and crafting premium home and office Alluminium partitioning , sliding windows and doors,
                    that blends comfort, durability, and modern elegance.
                </p>

                <p class="text-muted">
                    Our commitment is to deliver designs and installation that not only enhances your space
                    but also reflects your lifestyle and personality.
                </p>

                <ul class="about-list mt-4">
                    <li>✔ Gypsum fitting</li>
                    <li>✔ Alluminium Office Partitioning</li>
                    <li>✔ Alluminium Sliding windows and Doors</li>
                    <li>✔ Glass Curtain Walls</li>
                    <li>✔ Kitchen Cabinet Installation</li>
                    <li>✔ Car shades Installation</li>
                    <li>✔ Modern Steel Windows and Doors Installation</li>
                </ul>

                <a href="#featured" class="btn btn-warning mt-4">
                    Explore Our Collection
                </a>
            </div>

        </div>
    </div>
</section>

<!-- ================= WHY CHOOSE US ================= -->
<section class="why-us-new">
    <div class="container">

        <div class="text-center mb-5">
            <div class="why-section-eyebrow">
                <span></span>
                Our Services
                <span></span>
            </div>
            <h2 class="why-section-heading">
                Why <em>Choose Us</em>
            </h2>
            <p class="text-muted" style="font-size:0.9rem;margin-top:0.5rem;">Specialists in aluminium, glass and modern interior systems</p>
        </div>

        <div class="row g-4">

            <!-- Gypsum Fitting -->
            <div class="col-lg-4 col-md-6">
                <div class="why-new-card">
                    <div class="why-new-icon">
                        <i class="bi bi-house-gear"></i>
                    </div>
                    <h5>Gypsum Fitting</h5>
                    <p>Professional gypsum ceiling and partition installation for homes and offices — smooth, neat and durable finishes.</p>
                </div>
            </div>

            <!-- Aluminium Office Partitioning -->
            <div class="col-lg-4 col-md-6">
                <div class="why-new-card">
                    <div class="why-new-icon">
                        <i class="bi bi-building"></i>
                    </div>
                    <h5>Aluminium Office Partitioning</h5>
                    <p>Sleek aluminium-framed office partitions that maximise space, light and privacy without compromising aesthetics.</p>
                </div>
            </div>

            <!-- Sliding Windows & Doors -->
            <div class="col-lg-4 col-md-6">
                <div class="why-new-card">
                    <div class="why-new-icon">
                        <i class="bi bi-window-dash"></i>
                    </div>
                    <h5>Sliding Windows & Doors</h5>
                    <p>Precision-fitted aluminium sliding windows and doors — weather-tight, smooth-gliding and elegantly designed.</p>
                </div>
            </div>

            <!-- Glass Curtain Walls -->
            <div class="col-lg-4 col-md-6">
                <div class="why-new-card">
                    <div class="why-new-icon">
                        <i class="bi bi-grid-3x3-gap"></i>
                    </div>
                    <h5>Glass Curtain Walls</h5>
                    <p>Full-height structural glass facades that flood interiors with natural light while making a bold architectural statement.</p>
                </div>
            </div>

            <!-- Kitchen Cabinet Installation -->
            <div class="col-lg-4 col-md-6">
                <div class="why-new-card">
                    <div class="why-new-icon">
                        <i class="bi bi-columns-gap"></i>
                    </div>
                    <h5>Kitchen Cabinet Installation</h5>
                    <p>Custom kitchen cabinets built and installed to your exact layout — maximising storage, style and functionality.</p>
                </div>
            </div>

            <!-- Car Shade Installation -->
            <div class="col-lg-4 col-md-6">
                <div class="why-new-card">
                    <div class="why-new-icon">
                        <i class="bi bi-car-front"></i>
                    </div>
                    <h5>Car Shade Installation</h5>
                    <p>Heavy-duty steel and aluminium car shades built to withstand harsh weather while keeping your vehicles protected.</p>
                </div>
            </div>

            <!-- Steel Windows & Doors -->
            <div class="col-lg-4 col-md-6 offset-lg-2">
                <div class="why-new-card">
                    <div class="why-new-icon">
                        <i class="bi bi-door-open"></i>
                    </div>
                    <h5>Steel Windows & Doors</h5>
                    <p>Modern steel-framed windows and doors combining industrial strength with contemporary design for lasting security.</p>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- ================= FEATURED PRODUCTS ================= -->
<section class="featured-section" id="featured">
    <div class="container">

        <!-- Section header -->
        <div class="featured-header">
            <div>
                <div class="featured-eyebrow">Our Work</div>
                <h2 class="featured-heading">Featured <em>Collection</em></h2>
            </div>
            <a href="products.php" class="feat-view-all">
                View All <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <?php
        $feat = mysqli_query($conn, "SELECT * FROM products WHERE featured = 1 ORDER BY id DESC LIMIT 9");
        // Fallback: show latest 9 if none marked featured yet
        if (mysqli_num_rows($feat) == 0) {
            $feat = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC LIMIT 9");
        }
        $feat_count = mysqli_num_rows($feat);
        ?>

        <?php if ($feat_count > 0): ?>
        <div class="masonry-grid">
            <?php
            $is_first = true;
            while ($row = mysqli_fetch_assoc($feat)):
            ?>
            <?php
                $waNumber = '254710945675';
                $waText = urlencode("Hi, I'm interested in '{$row['name']}'");
                $waLink = "https://wa.me/{$waNumber}?text={$waText}";
            ?>
            <a href="<?php echo $waLink; ?>" class="masonry-item" target="_blank" rel="noopener noreferrer">
                <img
                    src="uploads/products/<?php echo htmlspecialchars($row['image']); ?>"
                    alt="<?php echo htmlspecialchars($row['name']); ?>"
                    loading="lazy"
                    decoding="async"
                >
                <div class="masonry-overlay">
                    <?php if ($is_first): ?>
                        <span class="masonry-badge">⭐ Featured</span>
                    <?php endif; ?>
                    <div class="masonry-name"><?php echo htmlspecialchars($row['name']); ?></div>
                    <span class="masonry-link">Inquire <i class="bi bi-arrow-right"></i></span>
                </div>
            </a>
            <?php $is_first = false; endwhile; ?>
        </div>

        <?php else: ?>
        <div class="no-featured">
            <p>No featured products yet. Mark products as featured in the admin panel.</p>
        </div>
        <?php endif; ?>

    </div>
</section>

<!-- ================= CTA ================= -->
<section class="py-5">
    <div class="container text-center">
        <h3 class="fw-bold">Looking for Custom Designs?</h3>
        <p class="text-muted">We design and build Aluminum and Glass fubrication that fits your lifestyle.</p>
        <a href="https://wa.me/254729678156" class="btn btn-dark mt-3">
            Contact Us on WhatsApp
        </a>
    </div>
</section>

<!-- ================= FOOTER ================= -->
<footer>
    <div class="container py-5">
        <div class="row g-5 mb-4">
            <!-- ABOUT -->
            <div class="col-md-3">
                <h5 class="footer-title">Laylex<span>Designs</span></h5>
                <p class="footer-text">Premium home and office Alluminium and Glass designed for comfort and style.</p>
                <div class="footer-social">
                    <a href="#" class="social-link"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="social-link"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="social-link"><i class="bi bi-twitter"></i></a>
                    <a href="#" class="social-link"><i class="bi bi-linkedin"></i></a>
                </div>
            </div>

            <!-- QUICK LINKS -->
            <div class="col-md-3">
                <h6 class="footer-subtitle">Quick Links</h6>
                <ul class="footer-list">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="#featured">Products</a></li>
                    <li><a href="index.php#about">About Us</a></li>
                    <li><a href="index.php#contact">Contact</a></li>
                </ul>
            </div>

            <!-- PRODUCTS -->
            <div class="col-md-3">
                <h6 class="footer-subtitle">Categories</h6>
                <ul class="footer-list">
                    <li><a href="#">Office Furniture</a></li>
                    <li><a href="#">Car Shades</a></li>
                    <li><a href="#">Gazibo Design</a></li>
                    <li><a href="#">Home Design Sets</a></li>
                </ul>
            </div>

            <!-- CONTACT -->
            <div class="col-md-3" id="contact">
                <h6 class="footer-subtitle">Contact Info</h6>
                <p class="footer-text">
                    <i class="bi bi-geo-alt"></i> Nairobi, Kenya
                </p>
                <p class="footer-text">
                    <i class="bi bi-telephone"></i> <a href="tel:+254710945675">+254 710945675</a>
                </p>
                <p class="footer-text">
                    <i class="bi bi-envelope"></i> <a href="mailto:laylexaluminiumexperts@gmail.com">laylexaluminiumexperts@gmail.com</a>
                </p>
                <p class="footer-text mt-2">
                    <a class="btn btn-sm btn-outline-light" href="https://mail.google.com/mail/?view=cm&fs=1&to=laylexaluminiumexperts@gmail.com&su=Hello&body=This+is+a+message">
                        Email us
                    </a>
                </p>
            </div>
        </div>

        <!-- DIVIDER -->
        <hr class="footer-divider">

        <!-- BOTTOM -->
        <div class="row">
            <div class="col-md-6 text-center text-md-start">
                <p class="footer-bottom">&copy; <?php echo date("Y"); ?> EdTech . All Rights Reserved.</p>
            </div>
            <div class="col-md-6 text-center text-md-end">
                <p class="footer-bottom">
                    <a href="#">Privacy Policy</a> | <a href="#">Terms & Conditions</a>
                </p>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/app.js?v=<?php echo $jsv; ?>"></script>
<script>
    // Transparent navbar — goes solid on scroll
    const navbar = document.getElementById('mainNavbar');
    window.addEventListener('scroll', () => {
        navbar.classList.toggle('scrolled', window.scrollY > 50);
    });
</script>
</body>
</html>