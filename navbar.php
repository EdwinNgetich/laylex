<style>
    /* ===========================
       NAVBAR — TRANSPARENT
    =========================== */
    .custom-navbar {
        background: transparent !important;
        border-bottom: 1px solid transparent;
        padding-top: 1rem;
        padding-bottom: 1rem;
        transition: background 0.4s ease,
                    padding 0.4s ease,
                    border-color 0.4s ease,
                    backdrop-filter 0.4s ease;
    }

    /* Scrolled: dark frosted glass */
    .custom-navbar.scrolled {
        background: rgba(10, 10, 10, 0.93) !important;
        backdrop-filter: blur(14px);
        -webkit-backdrop-filter: blur(14px);
        border-bottom-color: rgba(200, 169, 110, 0.2) !important;
        padding-top: 0.55rem;
        padding-bottom: 0.55rem;
    }

    /* Brand */
    .custom-navbar .navbar-brand {
        text-decoration: none;
        line-height: 1.2;
        display: flex !important;
        flex-direction: row !important;
        align-items: center !important;
        gap: 0.65rem;
    }

    /* Logo image */
    .navbar-logo {
        height: 46px;
        width: 46px;
        object-fit: cover;
        border-radius: 50%;
        border: 2px solid rgba(200, 169, 110, 0.5);
        transition: border-color 0.3s ease, transform 0.3s ease;
        flex-shrink: 0;
        display: block;
    }

    .custom-navbar .navbar-brand:hover .navbar-logo {
        border-color: #C8A96E;
        transform: scale(1.05);
    }

    .brand-text {
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .brand-main {
        font-family: 'Cormorant Garamond', serif;
        font-size: 1.8rem;
        font-weight: 600;
        color: #FAFAF8 !important;
        letter-spacing: 0.04em;
        line-height: 1;
        display: block;
    }

    .brand-accent {
        font-size: 0.7rem;
        font-weight: 300;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        color: #C8A96E !important;
        margin-top: 3px;
        display: block;
    }

    /* Nav links */
    .custom-navbar .nav-link {
        font-size: 0.82rem;
        font-weight: 400;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        color: rgba(255,255,255,0.85) !important;
        padding: 0.4rem 0.8rem !important;
        position: relative;
        transition: color 0.3s;
    }

    .custom-navbar .nav-link::after {
        content: '';
        position: absolute;
        bottom: -2px; left: 0.8rem; right: 0.8rem;
        height: 1px;
        background: #C8A96E;
        transform: scaleX(0);
        transition: transform 0.3s ease;
    }

    .custom-navbar .nav-link:hover,
    .custom-navbar .nav-link.active {
        color: #C8A96E !important;
    }

    .custom-navbar .nav-link:hover::after,
    .custom-navbar .nav-link.active::after {
        transform: scaleX(1);
    }

    /* WhatsApp icon button */
    .whatsapp-icon-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: transform 0.25s ease, filter 0.25s ease;
        line-height: 1;
    }

    .whatsapp-icon-btn:hover {
        transform: scale(1.15);
        filter: drop-shadow(0 4px 10px rgba(37,211,102,0.5));
    }

    .whatsapp-icon-btn svg {
        display: block;
    }

    /* Dark mode toggle */
    .dark-toggle {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        background: transparent;
        border: 1px solid rgba(200,169,110,0.35);
        border-radius: 50%;
        color: #C8A96E;
        cursor: pointer;
        transition: background 0.3s, border-color 0.3s, transform 0.2s;
        padding: 0;
    }

    .dark-toggle:hover {
        background: rgba(200,169,110,0.15);
        border-color: #C8A96E;
        transform: rotate(20deg);
    }

    /* Custom hamburger toggler */
    .navbar-toggler {
        border: 1px solid rgba(200,169,110,0.4) !important;
        border-radius: 2px;
        padding: 0.45rem 0.6rem;
        background: transparent !important;
        box-shadow: none !important;
    }

    .navbar-toggler:focus { box-shadow: none !important; }

    .navbar-toggler-icon {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28200%2C169%2C110%2C1%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e") !important;
    }

    /* Mobile open menu */
    .custom-navbar .navbar-collapse.show,
    .custom-navbar .navbar-collapse.collapsing {
        background: rgba(10,10,10,0.97);
        padding: 1rem 1rem 1.4rem;
        border-top: 1px solid rgba(200,169,110,0.15);
        margin-top: 0.6rem;
        border-radius: 2px;
    }

    .custom-navbar .navbar-collapse .nav-link {
        padding: 0.75rem 0.5rem !important;
        border-bottom: 1px solid rgba(255,255,255,0.06);
    }

    .custom-navbar .navbar-collapse .nav-link::after { display: none; }

    .custom-navbar .navbar-collapse .ms-lg-3 { margin-left: 0 !important; }

    .custom-navbar .navbar-collapse .whatsapp-icon-btn {
        margin-top: 0.8rem;
    }

    .custom-navbar .navbar-collapse .dark-toggle {
        width: 100%;
        margin-top: 0.5rem;
    }

    /* Hide nav-space on homepage (hero already has padding) */
    .nav-space { display: none; }
</style>

<nav class="navbar navbar-expand-lg navbar-dark fixed-top custom-navbar" id="mainNavbar">
    <div class="container">

        <!-- BRAND -->
        <a class="navbar-brand" href="index.php">
            <img
                src="assets/images/logo.png"
                alt="Laylex Logo"
                class="navbar-logo"
            >
            <div class="brand-text">
                <span class="brand-main">Laylex</span>
                <small class="brand-accent">Aluminium Systems and Glass Fabrication</small>
            </div>
        </a>

        <!-- TOGGLER -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- MENU -->
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item">
                    <a class="nav-link active" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php#about">About Us</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#featured">Products</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php#contact">Contact</a>
                </li>
                <li class="nav-item ms-lg-5">
                    <a class="whatsapp-icon-btn" href="https://wa.me/254710945675" title="Chat on WhatsApp" target="_blank">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48" width="38" height="38">
                            <circle cx="24" cy="24" r="24" fill="#25D366"/>
                            <path fill="#fff" d="M24 10.5C16.544 10.5 10.5 16.544 10.5 24c0 2.388.638 4.63 1.752 6.566L10.5 37.5l7.186-1.724A13.44 13.44 0 0 0 24 37.5c7.456 0 13.5-6.044 13.5-13.5S31.456 10.5 24 10.5zm6.617 18.675c-.274.772-1.605 1.474-2.2 1.524-.566.048-1.1.254-3.705-.772-3.127-1.226-5.13-4.42-5.285-4.625-.154-.204-1.26-1.676-1.26-3.198s.797-2.27 1.08-2.582c.282-.312.616-.39.82-.39l.59.011c.19.009.444-.072.694.53.26.625.882 2.158.96 2.314.077.155.128.337.026.543-.103.206-.155.334-.308.514-.154.18-.323.402-.462.54-.154.154-.315.32-.135.628.18.308.8 1.32 1.717 2.137 1.18 1.052 2.174 1.378 2.482 1.532.308.155.488.129.668-.077.18-.206.771-.9.977-1.208.205-.308.41-.257.693-.154.282.103 1.796.848 2.104 1.002.308.155.514.232.59.36.077.128.077.74-.197 1.511z"/>
                        </svg>
                    </a>
                </li>
<!--
                <li class="nav-item ms-lg-2">
                    <button id="darkToggle" class="dark-toggle" title="Toggle dark mode">
                        <svg id="icon-moon" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>
                        </svg>
                        <svg id="icon-sun" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none;">
                            <circle cx="12" cy="12" r="5"/>
                            <line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/>
                            <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/>
                            <line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/>
                            <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/>
                        </svg>
                    </button>
                </li>
-->
            </ul>
        </div>

    </div>
</nav>

<!-- SPACER -->
<div class="nav-space"></div>

<script>
    // Transparent → solid on scroll
    const navbar = document.getElementById('mainNavbar');
    window.addEventListener('scroll', () => {
        navbar.classList.toggle('scrolled', window.scrollY > 50);
    });

    // Dark mode toggle with icon swap
    const darkToggle = document.getElementById('darkToggle');
    const iconMoon   = document.getElementById('icon-moon');
    const iconSun    = document.getElementById('icon-sun');

    if (darkToggle) {
        darkToggle.addEventListener('click', () => {
            document.body.classList.toggle('dark-mode');
            const isDark = document.body.classList.contains('dark-mode');
            iconMoon.style.display = isDark ? 'none'  : 'block';
            iconSun.style.display  = isDark ? 'block' : 'none';
        });
    }
</script>