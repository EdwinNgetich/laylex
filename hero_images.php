<?php
// admin/hero_images.php — Any logged-in admin
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
require_once 'config/db.php';

// Public image serving endpoint (used by the admin preview and optionally the front-end).
// Example: hero_images.php?serve=1&slot=photo1&t=...
if (isset($_GET['serve']) && isset($_GET['slot'])) {
    $slot = $_GET['slot'];
    $allowed = ['photo1', 'photo2', 'photo3', 'photo4'];
    if (!in_array($slot, $allowed, true)) {
        http_response_code(400);
        exit('Invalid slot.');
    }

    $stmt = $conn->prepare("SELECT image_data, mime_type FROM hero_images WHERE slot = ? LIMIT 1");
    $stmt->bind_param('s', $slot);
    $stmt->execute();
    $stmt->bind_result($imageData, $mime);
    if (!$stmt->fetch() || !$imageData) {
        http_response_code(404);
        exit;
    }
    $stmt->close();

    $allowedMimes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
    if (!in_array($mime, $allowedMimes, true)) {
        $mime = 'image/jpeg';
    }

    header('Content-Type: ' . $mime);
    header('Cache-Control: public, max-age=3600');
    echo $imageData;
    exit;
}

$success = '';
$error   = '';
$slots   = ['photo1', 'photo2', 'photo3', 'photo4'];

// ── Upload / Replace ─────────────────────────────────────────────────────────
if (isset($_POST['upload_image'])) {
    $slot = $_POST['slot'] ?? '';

    if (!in_array($slot, $slots)) {
        $error = 'Invalid slot selected.';
    } elseif (!isset($_FILES['hero_image']) || $_FILES['hero_image']['error'] !== UPLOAD_ERR_OK) {
        $error = 'Please select a valid image file.';
    } else {
        $file  = $_FILES['hero_image'];
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime  = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        $allowed = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];

        if (!in_array($mime, $allowed)) {
            $error = 'Only JPEG, PNG and WebP images are allowed.';
        } elseif ($file['size'] > 5 * 1024 * 1024) {
            $error = 'Image must be under 5 MB.';
        } else {
            $imageData = file_get_contents($file['tmp_name']);
            $stmt = $conn->prepare("
                INSERT INTO hero_images (slot, image_data, mime_type)
                VALUES (?, ?, ?)
                ON DUPLICATE KEY UPDATE image_data = VALUES(image_data), mime_type = VALUES(mime_type)
            ");
            $null = null;
            $stmt->bind_param("sbs", $slot, $null, $mime);
            $stmt->send_long_data(1, $imageData);
            if ($stmt->execute()) {
                $success = "Slot <strong>$slot</strong> updated successfully.";
            } else {
                $error = 'Database error: ' . htmlspecialchars($stmt->error);
            }
            $stmt->close();
        }
    }
}

// ── Delete ───────────────────────────────────────────────────────────────────
if (isset($_POST['delete_image'])) {
    $slot = $_POST['slot'] ?? '';
    if (!in_array($slot, $slots)) {
        $error = 'Invalid slot.';
    } else {
        $stmt = $conn->prepare("UPDATE hero_images SET image_data = '', mime_type = 'image/jpeg' WHERE slot = ?");
        $stmt->bind_param("s", $slot);
        if ($stmt->execute()) {
            $success = "Image in slot <strong>$slot</strong> deleted.";
        } else {
            $error = 'Could not delete image.';
        }
        $stmt->close();
    }
}

// ── Fetch metadata ───────────────────────────────────────────────────────────
$existing = [];
$res = $conn->query("SELECT slot, mime_type, updated_at, LENGTH(image_data) AS size FROM hero_images");
while ($row = $res->fetch_assoc()) {
    $existing[$row['slot']] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hero Images — Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Cormorant+Garamond:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #b88917;
            --primary-light: #d4a82a;
            --border: rgba(184,137,23,0.2);
            --card-bg: #1a1a1a;
            --sidebar-bg: #141414;
            --text-muted: #888;
        }

        * { font-family: 'Poppins', sans-serif; box-sizing: border-box; }
        body { background: #111; color: #e0e0e0; min-height: 100vh; margin: 0; }

        .admin-topbar {
            background: #141414; border-bottom: 1px solid var(--border);
            padding: 0.75rem 1.5rem; display: flex; align-items: center;
            justify-content: space-between; position: sticky; top: 0; z-index: 100;
        }

        .topbar-brand {
            font-family: 'Cormorant Garamond', serif; font-size: 1.5rem;
            font-weight: 600; color: #fff; letter-spacing: 0.04em; text-decoration: none;
        }

        .topbar-brand span { color: var(--primary); }

        .admin-badge {
            display: flex; align-items: center; gap: 0.5rem;
            background: rgba(184,137,23,0.1); border: 1px solid var(--border);
            border-radius: 50px; padding: 0.35rem 0.9rem; font-size: 0.8rem; color: #ccc;
        }

        .admin-badge .avatar {
            width: 26px; height: 26px; background: var(--primary); border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 0.7rem; color: #000; font-weight: 700;
        }

        .role-pill {
            font-size: 0.6rem; font-weight: 700; letter-spacing: 0.1em;
            text-transform: uppercase; padding: 0.15rem 0.5rem; border-radius: 20px;
        }

        .role-pill.superuser { background: rgba(184,137,23,0.25); color: var(--primary); border: 1px solid rgba(184,137,23,0.4); }
        .role-pill.admin     { background: rgba(255,255,255,0.07); color: #aaa; border: 1px solid rgba(255,255,255,0.12); }

        .btn-logout {
            background: transparent; border: 1px solid rgba(255,255,255,0.15); color: #bbb;
            font-size: 0.78rem; padding: 0.38rem 0.9rem; border-radius: 4px;
            text-decoration: none; transition: border-color 0.3s, color 0.3s;
        }

        .btn-logout:hover { border-color: #e05555; color: #e05555; }

        .page-layout { display: flex; min-height: calc(100vh - 57px); }

        .admin-sidebar {
            width: 220px; min-width: 220px; background: var(--sidebar-bg);
            border-right: 1px solid var(--border); padding: 1.5rem 0;
        }

        .sidebar-label {
            font-size: 0.62rem; letter-spacing: 0.18em; text-transform: uppercase;
            color: var(--text-muted); padding: 0 1.2rem; margin: 1.2rem 0 0.5rem; display: block;
        }

        .sidebar-link {
            display: flex; align-items: center; gap: 0.7rem; padding: 0.65rem 1.2rem;
            color: #aaa; text-decoration: none; font-size: 0.85rem;
            border-left: 2px solid transparent; transition: all 0.25s;
        }

        .sidebar-link:hover, .sidebar-link.active {
            color: #fff; background: rgba(184,137,23,0.08); border-left-color: var(--primary);
        }

        .sidebar-link i { font-size: 1rem; color: var(--primary); }

        .admin-main { flex: 1; padding: 2rem; overflow-x: hidden; }

        .page-title {
            font-family: 'Cormorant Garamond', serif; font-size: 1.9rem;
            font-weight: 300; color: #fff; margin: 0 0 0.2rem;
        }

        .page-title em { font-style: italic; color: var(--primary); }

        .hero-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1.5rem; margin-top: 1.5rem;
        }

        .image-card {
            background: var(--card-bg); border: 1px solid var(--border);
            border-radius: 10px; overflow: hidden;
            transition: border-color 0.3s, transform 0.3s;
        }

        .image-card:hover { border-color: rgba(184,137,23,0.5); transform: translateY(-3px); }

        .thumb-area {
            position: relative; width: 100%; height: 180px;
            background: #0d0d0d; overflow: hidden;
        }

        .thumb-area img {
            width: 100%; height: 100%; object-fit: cover; transition: transform 0.4s ease;
        }

        .image-card:hover .thumb-area img { transform: scale(1.04); }

        .thumb-placeholder {
            width: 100%; height: 100%; display: flex; flex-direction: column;
            align-items: center; justify-content: center; color: #333; gap: 0.5rem;
        }

        .thumb-placeholder i { font-size: 2rem; }
        .thumb-placeholder span { font-size: 0.75rem; color: #444; }

        .slot-badge {
            position: absolute; top: 10px; left: 10px;
            background: rgba(0,0,0,0.7); border: 1px solid rgba(184,137,23,0.4);
            color: var(--primary); font-size: 0.65rem; font-weight: 700;
            letter-spacing: 0.1em; text-transform: uppercase;
            padding: 0.2rem 0.6rem; border-radius: 3px; backdrop-filter: blur(4px);
        }

        .preview-overlay {
            position: absolute; inset: 0; background: rgba(0,0,0,0.55);
            display: none; align-items: center; justify-content: center;
            flex-direction: column; gap: 0.4rem;
        }

        .preview-overlay.active { display: flex; }
        .preview-overlay span { font-size: 0.72rem; color: #fff; opacity: 0.8; }

        .card-body-inner { padding: 1rem 1.2rem; }

        .card-meta {
            font-size: 0.72rem; color: var(--text-muted); margin-bottom: 0.9rem;
            display: flex; align-items: center; gap: 0.5rem; flex-wrap: wrap;
        }

        .meta-dot { width: 5px; height: 5px; border-radius: 50%; background: #333; }

        .file-label {
            display: flex; align-items: center; gap: 0.6rem;
            background: #111; border: 1px dashed rgba(255,255,255,0.12);
            border-radius: 5px; padding: 0.6rem 0.9rem; cursor: pointer;
            transition: border-color 0.3s; font-size: 0.8rem; color: #666;
        }

        .file-label:hover { border-color: var(--primary); color: #ccc; }
        .file-label i { color: var(--primary); font-size: 1rem; }
        .file-label input { display: none; }

        .file-name {
            font-size: 0.72rem; color: var(--primary); margin-top: 0.3rem;
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis; display: none;
        }

        .btn-upload {
            width: 100%; background: var(--primary); color: #000;
            font-size: 0.78rem; font-weight: 600; letter-spacing: 0.08em;
            text-transform: uppercase; padding: 0.6rem; border: none; border-radius: 4px;
            cursor: pointer; margin-top: 0.75rem; transition: background 0.3s, transform 0.2s;
            display: flex; align-items: center; justify-content: center; gap: 0.4rem;
        }

        .btn-upload:hover { background: var(--primary-light); transform: translateY(-1px); }

        .btn-delete {
            width: 100%; background: transparent; color: #e05555; font-size: 0.75rem;
            font-weight: 500; padding: 0.5rem; border: 1px solid rgba(224,85,85,0.3);
            border-radius: 4px; cursor: pointer; margin-top: 0.5rem;
            transition: background 0.3s, border-color 0.3s;
            display: flex; align-items: center; justify-content: center; gap: 0.4rem;
        }

        .btn-delete:hover { background: rgba(224,85,85,0.1); border-color: #e05555; }

        .alert-custom {
            border-radius: 4px; padding: 0.65rem 0.9rem; font-size: 0.82rem;
            display: flex; align-items: center; gap: 0.5rem; margin-bottom: 1.5rem;
        }

        .alert-success-custom { background: rgba(34,197,94,0.1); border: 1px solid rgba(34,197,94,0.25); color: #6ee7a0; }
        .alert-danger-custom  { background: rgba(224,85,85,0.1);  border: 1px solid rgba(224,85,85,0.3);  color: #e07070; }

        .info-bar {
            background: rgba(184,137,23,0.06); border: 1px solid rgba(184,137,23,0.2);
            border-radius: 6px; padding: 0.75rem 1rem; font-size: 0.78rem; color: #888;
            display: flex; align-items: center; gap: 0.6rem; margin-bottom: 0.5rem;
        }

        .info-bar i { color: var(--primary); font-size: 1rem; }

        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #111; }
        ::-webkit-scrollbar-thumb { background: #333; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--primary); }

        @media (max-width: 768px) {
            .admin-sidebar { display: none; }
            .admin-main { padding: 1rem; }
            .hero-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<header class="admin-topbar">
    <a href="dashboard.php" class="topbar-brand">Laylex<span>Designs</span></a>
    <div class="d-flex align-items-center gap-3">
        <div class="admin-badge">
            <div class="avatar"><?= strtoupper(substr($_SESSION['admin'], 0, 1)) ?></div>
            <?= htmlspecialchars($_SESSION['admin']) ?>
            <?php if (isset($_SESSION['role'])): ?>
                <span class="role-pill <?= $_SESSION['role'] ?>"><?= ucfirst($_SESSION['role']) ?></span>
            <?php endif; ?>
        </div>
        <a href="logout.php" class="btn-logout"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </div>
</header>

<div class="page-layout">

    <aside class="admin-sidebar">
        <span class="sidebar-label">Main</span>
        <a href="dashboard.php" class="sidebar-link"><i class="bi bi-grid-1x2"></i> Dashboard</a>
        <a href="add_product.php" class="sidebar-link"><i class="bi bi-plus-circle"></i> Add Product</a>

        <span class="sidebar-label">Media</span>
        <a href="hero_images.php" class="sidebar-link active"><i class="bi bi-image"></i> Hero Images</a>

        <span class="sidebar-label">Site</span>
        <a href="../index.php" class="sidebar-link" target="_blank"><i class="bi bi-eye"></i> View Site</a>

        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'superuser'): ?>
        <span class="sidebar-label">Settings</span>
        <a href="manage_users.php" class="sidebar-link"><i class="bi bi-people"></i> Manage Users</a>
        <?php endif; ?>

        <span class="sidebar-label">Account</span>
        <a href="logout.php" class="sidebar-link"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </aside>

    <main class="admin-main">

        <div class="mb-3">
            <h1 class="page-title">Hero <em>Images</em></h1>
            <p style="font-size:0.78rem;color:var(--text-muted);margin:0;">
                Manage the 4 rotating background images on the homepage hero section.
            </p>
        </div>

        <?php if ($success): ?>
            <div class="alert-custom alert-success-custom">
                <i class="bi bi-check-circle"></i> <?= $success ?>
            </div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert-custom alert-danger-custom">
                <i class="bi bi-exclamation-circle"></i> <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <div class="info-bar">
            <i class="bi bi-info-circle"></i>
            Images stored in database, served via <code>hero_images.php?serve=1</code>. Max 5 MB · JPEG, PNG, WebP supported.
        </div>

        <div class="hero-grid">
            <?php foreach ($slots as $slot):
                $info     = $existing[$slot] ?? null;
                $hasImage = $info && $info['size'] > 0;
                $imgSrc   = "hero_images.php?serve=1&slot=$slot&t=" . urlencode($info['updated_at'] ?? '0');
            ?>
            <div class="image-card">
                <div class="thumb-area">
                    <?php if ($hasImage): ?>
                        <img src="<?= $imgSrc ?>" alt="<?= $slot ?>" id="thumb-<?= $slot ?>">
                    <?php else: ?>
                        <div class="thumb-placeholder" id="thumb-<?= $slot ?>">
                            <i class="bi bi-image"></i>
                            <span>No image uploaded</span>
                        </div>
                    <?php endif; ?>
                    <span class="slot-badge"><?= $slot ?></span>
                    <div class="preview-overlay" id="overlay-<?= $slot ?>">
                        <i class="bi bi-eye" style="font-size:1.8rem;color:#fff;"></i>
                        <span>New image preview</span>
                    </div>
                </div>

                <div class="card-body-inner">
                    <?php if ($hasImage): ?>
                    <div class="card-meta">
                        <i class="bi bi-clock" style="font-size:0.75rem;"></i>
                        <?= date('d M Y, H:i', strtotime($info['updated_at'])) ?>
                        <span class="meta-dot"></span>
                        <?= round($info['size'] / 1024) ?> KB
                        <span class="meta-dot"></span>
                        <?= strtoupper(str_replace('image/', '', $info['mime_type'])) ?>
                    </div>
                    <?php else: ?>
                    <div class="card-meta">
                        <i class="bi bi-dash-circle" style="color:#444;"></i> Not uploaded yet
                    </div>
                    <?php endif; ?>

                    <form method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="slot" value="<?= $slot ?>">
                        <label class="file-label" for="file-<?= $slot ?>">
                            <i class="bi bi-upload"></i>
                            <span id="label-text-<?= $slot ?>">Choose image…</span>
                            <input
                                type="file"
                                id="file-<?= $slot ?>"
                                name="hero_image"
                                accept="image/jpeg,image/png,image/webp"
                                onchange="previewImage(this, '<?= $slot ?>')"
                                required
                            >
                        </label>
                        <div class="file-name" id="fname-<?= $slot ?>"></div>
                        <button type="submit" name="upload_image" class="btn-upload">
                            <i class="bi bi-cloud-upload"></i>
                            <?= $hasImage ? 'Replace Image' : 'Upload Image' ?>
                        </button>
                    </form>

                    <?php if ($hasImage): ?>
                    <form method="POST"
                        onsubmit="return confirm('Delete the image in <?= $slot ?>? It will appear empty on the homepage.')">
                        <input type="hidden" name="slot" value="<?= $slot ?>">
                        <button type="submit" name="delete_image" class="btn-delete">
                            <i class="bi bi-trash"></i> Delete Image
                        </button>
                    </form>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

    </main>
</div>

<script>
function previewImage(input, slot) {
    const fname   = document.getElementById('fname-'      + slot);
    const overlay = document.getElementById('overlay-'    + slot);
    const label   = document.getElementById('label-text-' + slot);
    const thumb   = document.getElementById('thumb-'      + slot);

    if (input.files && input.files[0]) {
        const reader = new FileReader();
        fname.textContent   = input.files[0].name;
        fname.style.display = 'block';
        label.textContent   = 'Change selection…';

        reader.onload = e => {
            if (thumb.tagName === 'IMG') {
                thumb.src = e.target.result;
            } else {
                const img = document.createElement('img');
                img.src   = e.target.result;
                img.id    = 'thumb-' + slot;
                img.style.cssText = 'width:100%;height:100%;object-fit:cover;transition:transform 0.4s ease;';
                thumb.replaceWith(img);
            }
            overlay.classList.add('active');
        };

        reader.readAsDataURL(input.files[0]);
    }
}
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>