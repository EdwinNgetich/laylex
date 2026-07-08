document.addEventListener("DOMContentLoaded", () => {

    const hero = document.getElementById("hero");

    // Slots — try disk first (fast), fall back to DB if file missing
    const slots = ['photo1', 'photo2', 'photo3', 'photo4'];
    const extensions = ['jpeg', 'jpg', 'png', 'webp'];

    let images = [];
    let loaded = 0;

    // For each slot, probe disk first — if 404, use DB endpoint
    slots.forEach((slot, i) => {
        const diskPath = `assets/images/${slot}.jpeg`;
        const dbPath   = `hero_images.php?serve=1&slot=${slot}`;

        const img = new Image();
        img.onload = () => {
            images[i] = diskPath;
            loaded++;
            if (loaded === slots.length) startSlideshow();
        };
        img.onerror = () => {
            // Disk file not found — use DB
            images[i] = dbPath;
            loaded++;
            if (loaded === slots.length) startSlideshow();
        };
        img.src = diskPath;
    });

    let index = 0;

    function startSlideshow() {
        // Filter out any slots with no image at all
        images = images.filter(Boolean);
        if (!images.length || !hero) return;
        changeBackground();
        setInterval(changeBackground, 5000);
    }

    function changeBackground() {
        if (!hero) return;
        hero.style.backgroundImage = `url('${images[index]}')`;
        index = (index + 1) % images.length;
    }

});

window.addEventListener("scroll", () => {
    const navbar = document.querySelector(".custom-navbar");
    if (!navbar) return;
    if (window.scrollY > 40) {
        navbar.classList.add("scrolled");
    } else {
        navbar.classList.remove("scrolled");
    }
});

const toggleBtn = document.getElementById("darkToggle");

if (localStorage.getItem("darkMode") === "enabled") {
    document.body.classList.add("dark-mode");
    if (toggleBtn) toggleBtn.textContent = "☀️";
}

if (toggleBtn) {
    toggleBtn.addEventListener("click", () => {
        document.body.classList.toggle("dark-mode");
        if (document.body.classList.contains("dark-mode")) {
            localStorage.setItem("darkMode", "enabled");
            toggleBtn.textContent = "☀️";
        } else {
            localStorage.setItem("darkMode", "disabled");
            toggleBtn.textContent = "🌙";
        }
    });
}

document.addEventListener("DOMContentLoaded", () => {
    const navCollapse = document.getElementById('mainNav');
    if (!navCollapse) return;
    const navLinks = document.querySelectorAll('.navbar-collapse .nav-link');
    navLinks.forEach(link => {
        link.addEventListener('click', () => {
            if (navCollapse.classList.contains('show') && typeof bootstrap !== 'undefined') {
                const bsCollapse = new bootstrap.Collapse(navCollapse);
                bsCollapse.hide();
            }
        });
    });
});