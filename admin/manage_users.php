<?php
// admin/manage_users.php — Superuser only
require_once '../config/auth.php';
superuser_only();
require_once '../config/db.php';

$success = '';
$error   = '';
$mode    = 'list'; // 'list' or 'edit'
$edit_user = null;

// ── Load user for editing ────────────────────────────────────────────────────
if (isset($_GET['edit'])) {
    $edit_id = (int) $_GET['edit'];
    $stmt = $conn->prepare("SELECT id, username, role FROM users WHERE id = ?");
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res->num_rows === 1) {
        $edit_user = $res->fetch_assoc();
        $mode = 'edit';
    }
    $stmt->close();
}

// ── Save edited user ─────────────────────────────────────────────────────────
if (isset($_POST['save_user'])) {
    $edit_id      = (int) $_POST['edit_id'];
    $new_username = trim($_POST['username']);
    $new_password = trim($_POST['password']);
    $new_role     = $_POST['role'];
    $allowed_roles = ['admin', 'superuser'];

    if (empty($new_username)) {
        $error = 'Username cannot be empty.';
        $mode  = 'edit';
        $stmt = $conn->prepare("SELECT id, username, role FROM users WHERE id = ?");
        $stmt->bind_param("i", $edit_id);
        $stmt->execute();
        $edit_user = $stmt->get_result()->fetch_assoc();
        $stmt->close();
    } elseif (!in_array($new_role, $allowed_roles)) {
        $error = 'Invalid role.';
        $mode  = 'edit';
    } elseif ($edit_id === (int) $_SESSION['user_id'] && $new_role !== 'superuser') {
        $error = 'You cannot remove your own superuser role.';
        $mode  = 'edit';
        $stmt = $conn->prepare("SELECT id, username, role FROM users WHERE id = ?");
        $stmt->bind_param("i", $edit_id);
        $stmt->execute();
        $edit_user = $stmt->get_result()->fetch_assoc();
        $stmt->close();
    } else {
        if (!empty($new_password)) {
            $hashed = password_hash($new_password, PASSWORD_BCRYPT);
            $stmt = $conn->prepare("UPDATE users SET username=?, password=?, role=? WHERE id=?");
            $stmt->bind_param("sssi", $new_username, $hashed, $new_role, $edit_id);
        } else {
            $stmt = $conn->prepare("UPDATE users SET username=?, role=? WHERE id=?");
            $stmt->bind_param("ssi", $new_username, $new_role, $edit_id);
        }
        if ($stmt->execute()) {
            $success = "User <strong>" . htmlspecialchars($new_username) . "</strong> updated successfully.";
            if ($edit_id === (int) $_SESSION['user_id']) {
                $_SESSION['admin'] = $new_username;
                $_SESSION['role']  = $new_role;
            }
        } else {
            $error = 'Username already taken or database error.';
            $mode  = 'edit';
            $edit_user = ['id' => $edit_id, 'username' => $new_username, 'role' => $new_role];
        }
        $stmt->close();
    }
}

// ── Create new user ──────────────────────────────────────────────────────────
if (isset($_POST['create_user'])) {
    $new_username = trim($_POST['new_username']);
    $new_password = $_POST['new_password'];
    $new_role     = $_POST['new_role'];
    $allowed_roles = ['admin', 'superuser'];

    if (empty($new_username) || empty($new_password)) {
        $error = 'Username and password are required.';
    } elseif (!in_array($new_role, $allowed_roles)) {
        $error = 'Invalid role selected.';
    } else {
        $hashed = password_hash($new_password, PASSWORD_BCRYPT);
        $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $new_username, $hashed, $new_role);
        if ($stmt->execute()) {
            $success = "User <strong>$new_username</strong> created successfully.";
        } else {
            $error = 'Username already exists or database error.';
        }
        $stmt->close();
    }
}

// ── Delete user ──────────────────────────────────────────────────────────────
if (isset($_POST['delete_user'])) {
    $del_id = (int) $_POST['delete_id'];
    if ($del_id === (int) $_SESSION['user_id']) {
        $error = 'You cannot delete your own account.';
    } else {
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $del_id);
        $stmt->execute();
        $stmt->close();
        $success = 'User deleted successfully.';
    }
}

// ── Fetch all users ──────────────────────────────────────────────────────────
$users = $conn->query("SELECT id, username, role FROM users ORDER BY id ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users — Admin</title>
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

        /* TOPBAR */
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

        .admin-badge {
            display: flex; align-items: center; gap: 0.5rem;
            background: rgba(184,137,23,0.1);
            border: 1px solid var(--border);
            border-radius: 50px;
            padding: 0.35rem 0.9rem;
            font-size: 0.8rem; color: #ccc;
        }

        .admin-badge .avatar {
            width: 26px; height: 26px;
            background: var(--primary); border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 0.7rem; color: #000; font-weight: 700;
        }

        .role-pill {
            font-size: 0.6rem; font-weight: 700;
            letter-spacing: 0.1em; text-transform: uppercase;
            padding: 0.15rem 0.5rem; border-radius: 20px;
        }

        .role-pill.superuser {
            background: rgba(184,137,23,0.25); color: var(--primary);
            border: 1px solid rgba(184,137,23,0.4);
        }

        .role-pill.admin {
            background: rgba(255,255,255,0.07); color: #aaa;
            border: 1px solid rgba(255,255,255,0.12);
        }

        .btn-logout {
            background: transparent;
            border: 1px solid rgba(255,255,255,0.15);
            color: #bbb; font-size: 0.78rem;
            padding: 0.38rem 0.9rem; border-radius: 4px;
            text-decoration: none;
            transition: border-color 0.3s, color 0.3s;
        }

        .btn-logout:hover { border-color: #e05555; color: #e05555; }

        /* LAYOUT */
        .page-layout { display: flex; min-height: calc(100vh - 57px); }

        /* SIDEBAR */
        .admin-sidebar {
            width: 220px; min-width: 220px;
            background: var(--sidebar-bg);
            border-right: 1px solid var(--border);
            padding: 1.5rem 0;
        }

        .sidebar-label {
            font-size: 0.62rem; letter-spacing: 0.18em;
            text-transform: uppercase; color: var(--text-muted);
            padding: 0 1.2rem; margin: 1.2rem 0 0.5rem; display: block;
        }

        .sidebar-link {
            display: flex; align-items: center; gap: 0.7rem;
            padding: 0.65rem 1.2rem; color: #aaa;
            text-decoration: none; font-size: 0.85rem;
            border-left: 2px solid transparent;
            transition: all 0.25s;
        }

        .sidebar-link:hover, .sidebar-link.active {
            color: #fff; background: rgba(184,137,23,0.08);
            border-left-color: var(--primary);
        }

        .sidebar-link i { font-size: 1rem; color: var(--primary); }

        /* MAIN */
        .admin-main { flex: 1; padding: 2rem; overflow-x: hidden; }

        .page-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.9rem; font-weight: 300; color: #fff; margin: 0 0 0.2rem;
        }

        .page-title em { font-style: italic; color: var(--primary); }

        /* CARDS */
        .admin-card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 8px; overflow: hidden; margin-bottom: 1.5rem;
        }

        .admin-card-header {
            padding: 1rem 1.4rem;
            border-bottom: 1px solid var(--border);
            display: flex; align-items: center; justify-content: space-between;
        }

        .admin-card-header h6 {
            font-size: 0.82rem; font-weight: 600;
            letter-spacing: 0.08em; text-transform: uppercase;
            color: #ccc; margin: 0;
        }

        .admin-card-body { padding: 1.4rem; }

        .count-badge {
            background: rgba(184,137,23,0.15); color: var(--primary);
            font-size: 0.72rem; font-weight: 600;
            padding: 0.2rem 0.6rem; border-radius: 20px;
        }

        /* TABLE */
        .users-table { width: 100%; border-collapse: collapse; }

        .users-table thead th {
            background: #111; color: var(--text-muted);
            font-size: 0.7rem; font-weight: 600;
            letter-spacing: 0.12em; text-transform: uppercase;
            padding: 0.75rem 1rem;
            border-bottom: 1px solid var(--border);
        }

        .users-table tbody tr {
            border-bottom: 1px solid rgba(255,255,255,0.04);
            transition: background 0.2s;
        }

        .users-table tbody tr:hover { background: rgba(255,255,255,0.03); }
        .users-table tbody tr:last-child { border-bottom: none; }

        .users-table td {
            padding: 0.8rem 1rem; vertical-align: middle;
            color: #ccc; font-size: 0.87rem;
        }

        .user-avatar-sm {
            width: 34px; height: 34px;
            background: rgba(184,137,23,0.15);
            border: 1px solid var(--border); border-radius: 50%;
            display: inline-flex; align-items: center; justify-content: center;
            font-size: 0.8rem; font-weight: 700; color: var(--primary);
        }

        /* Action buttons */
        .btn-action {
            display: inline-flex; align-items: center; gap: 0.3rem;
            font-size: 0.75rem; font-weight: 500;
            padding: 0.32rem 0.7rem; border-radius: 3px;
            text-decoration: none; transition: all 0.25s;
            border: 1px solid; cursor: pointer; background: transparent;
        }

        .btn-action.edit { color: var(--primary); border-color: rgba(184,137,23,0.35); }
        .btn-action.edit:hover { background: var(--primary); color: #000; border-color: var(--primary); }

        .btn-action.delete { color: #e05555; border-color: rgba(224,85,85,0.3); }
        .btn-action.delete:hover { background: #e05555; color: #fff; border-color: #e05555; }

        .btn-action.cancel { color: #888; border-color: rgba(255,255,255,0.1); }
        .btn-action.cancel:hover { color: #ccc; border-color: #aaa; }

        /* EDIT PANEL */
        .edit-panel {
            background: rgba(184,137,23,0.04);
            border: 1px solid rgba(184,137,23,0.3);
            border-radius: 8px; padding: 1.6rem; margin-bottom: 1.5rem;
        }

        .edit-panel-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.4rem; font-weight: 400; color: #fff; margin-bottom: 0.2rem;
        }

        .edit-panel-title em { font-style: italic; color: var(--primary); }

        /* Form controls */
        .form-label {
            font-size: 0.7rem; letter-spacing: 0.1em;
            text-transform: uppercase; color: var(--text-muted);
            margin-bottom: 0.35rem; display: block;
        }

        .form-control, .form-select {
            background: #111 !important;
            border: 1px solid rgba(255,255,255,0.08) !important;
            color: #e0e0e0 !important; border-radius: 4px;
            padding: 0.65rem 1rem; font-size: 0.85rem; width: 100%;
            transition: border-color 0.3s, box-shadow 0.3s;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary) !important;
            box-shadow: 0 0 0 3px rgba(184,137,23,0.12) !important;
            color: #fff !important; outline: none;
        }

        .form-control::placeholder { color: #444; }
        .form-select option { background: #1a1a1a; color: #e0e0e0; }

        .input-wrap { position: relative; }

        .toggle-pw {
            position: absolute; right: 0.9rem; top: 50%;
            transform: translateY(-50%); color: #555; cursor: pointer;
            font-size: 0.85rem; background: none; border: none; padding: 0;
            transition: color 0.3s;
        }

        .toggle-pw:hover { color: var(--primary); }

        .field-hint { font-size: 0.68rem; color: #555; margin-top: 0.25rem; }

        .role-desc {
            font-size: 0.7rem; color: var(--text-muted);
            margin-top: 0.3rem; display: flex; align-items: center; gap: 0.4rem;
        }

        .role-dot { width: 7px; height: 7px; border-radius: 50%; flex-shrink: 0; }
        .role-dot.superuser { background: var(--primary); }
        .role-dot.admin     { background: #555; }

        /* Save btn */
        .btn-save {
            background: var(--primary); color: #000;
            font-size: 0.8rem; font-weight: 600;
            letter-spacing: 0.1em; text-transform: uppercase;
            padding: 0.65rem 1.5rem; border: none; border-radius: 4px;
            cursor: pointer; transition: background 0.3s, transform 0.2s;
        }

        .btn-save:hover { background: var(--primary-light); transform: translateY(-1px); }

        /* Add btn */
        .btn-add-user {
            background: var(--primary); color: #000;
            font-size: 0.78rem; font-weight: 600;
            padding: 0.6rem 1.2rem; border: none; border-radius: 3px;
            cursor: pointer; transition: background 0.3s; white-space: nowrap;
        }

        .btn-add-user:hover { background: var(--primary-light); }

        /* Alerts */
        .alert-custom {
            border-radius: 4px; padding: 0.65rem 0.9rem;
            font-size: 0.82rem; display: flex;
            align-items: center; gap: 0.5rem; margin-bottom: 1.2rem;
        }

        .alert-success-custom {
            background: rgba(34,197,94,0.1);
            border: 1px solid rgba(34,197,94,0.25); color: #6ee7a0;
        }

        .alert-danger-custom {
            background: rgba(224,85,85,0.1);
            border: 1px solid rgba(224,85,85,0.3); color: #e07070;
        }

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
    <div class="d-flex align-items-center gap-3">
        <div class="admin-badge">
            <div class="avatar"><?= strtoupper(substr($_SESSION['admin'], 0, 1)) ?></div>
            <?= htmlspecialchars($_SESSION['admin']) ?>
            <span class="role-pill superuser">Superuser</span>
        </div>
        <a href="logout.php" class="btn-logout"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </div>
</header>

<div class="page-layout">

    <!-- SIDEBAR -->
    <aside class="admin-sidebar">
        <span class="sidebar-label">Main</span>
        <a href="dashboard.php" class="sidebar-link"><i class="bi bi-grid-1x2"></i> Dashboard</a>
        <a href="add_product.php" class="sidebar-link"><i class="bi bi-plus-circle"></i> Add Product</a>

        <span class="sidebar-label">Media</span>
        <a href="hero_images.php" class="sidebar-link"><i class="bi bi-image"></i> Hero Images</a>

        <span class="sidebar-label">Site</span>
        <a href="../index.php" class="sidebar-link" target="_blank"><i class="bi bi-eye"></i> View Site</a>

        <span class="sidebar-label">Settings</span>
        <a href="manage_users.php" class="sidebar-link active"><i class="bi bi-people"></i> Manage Users</a>

        <span class="sidebar-label">Account</span>
        <a href="logout.php" class="sidebar-link"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </aside>

    <!-- MAIN -->
    <main class="admin-main">

        <div class="mb-4">
            <h1 class="page-title">Manage <em>Users</em></h1>
            <p style="font-size:0.78rem;color:var(--text-muted);margin:0;">Superuser access only</p>
        </div>

        <!-- ALERTS -->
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

        <!-- ── EDIT PANEL ── -->
        <?php if ($mode === 'edit' && $edit_user): ?>
        <div class="edit-panel">
            <div class="d-flex align-items-center gap-3 mb-3">
                <div style="width:44px;height:44px;background:rgba(184,137,23,0.15);border:1px solid var(--border);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.1rem;font-weight:700;color:var(--primary);">
                    <?= strtoupper(substr($edit_user['username'], 0, 1)) ?>
                </div>
                <div>
                    <h3 class="edit-panel-title">Edit <em>User</em></h3>
                    <p style="font-size:0.72rem;color:var(--text-muted);margin:0;">
                        Editing: <strong style="color:#ccc;"><?= htmlspecialchars($edit_user['username']) ?></strong>
                        <?php if ($edit_user['id'] == $_SESSION['user_id']): ?>
                            <span style="color:var(--primary);"> (your account)</span>
                        <?php endif; ?>
                    </p>
                </div>
            </div>

            <form method="POST">
                <input type="hidden" name="edit_id" value="<?= $edit_user['id'] ?>">
                <div class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control"
                            value="<?= htmlspecialchars($edit_user['username']) ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">New Password</label>
                        <div class="input-wrap">
                            <input type="password" name="password" id="editPwInput"
                                class="form-control" placeholder="Leave blank to keep current">
                            <button type="button" class="toggle-pw" onclick="toggleEditPw()">
                                <i class="bi bi-eye-slash" id="editPwIcon"></i>
                            </button>
                        </div>
                        <p class="field-hint"><i class="bi bi-info-circle"></i> Leave blank to keep existing password.</p>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Role</label>
                        <select name="role" class="form-select" id="editRoleSelect" onchange="updateRoleDesc(this.value)">
                            <option value="admin"     <?= $edit_user['role'] === 'admin'     ? 'selected' : '' ?>>Admin</option>
                            <option value="superuser" <?= $edit_user['role'] === 'superuser' ? 'selected' : '' ?>>Superuser</option>
                        </select>
                        <div class="role-desc">
                            <span class="role-dot <?= $edit_user['role'] ?>" id="editRoleDot"></span>
                            <span id="editRoleDesc">
                                <?= $edit_user['role'] === 'superuser'
                                    ? 'Full access — manage users & delete products.'
                                    : 'Standard access — add & edit products.' ?>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-1 d-flex flex-column gap-2">
                        <button type="submit" name="save_user" class="btn-save w-100">
                            <i class="bi bi-check-lg"></i> Save
                        </button>
                        <a href="manage_users.php" class="btn-action cancel w-100 justify-content-center">
                            Cancel
                        </a>
                    </div>
                </div>
            </form>
        </div>
        <?php endif; ?>

        <!-- ── USERS TABLE ── -->
        <div class="admin-card">
            <div class="admin-card-header">
                <h6><i class="bi bi-people me-2"></i>All Users</h6>
                <span class="count-badge"><?= $users->num_rows ?> users</span>
            </div>
            <table class="users-table">
                <thead>
                    <tr>
                        <th style="width:40px;">#</th>
                        <th>User</th>
                        <th>Role</th>
                        <th style="text-align:right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($u = $users->fetch_assoc()): ?>
                    <tr <?= ($mode === 'edit' && $edit_user && $u['id'] == $edit_user['id']) ? 'style="background:rgba(184,137,23,0.06);"' : '' ?>>
                        <td style="color:var(--text-muted);font-size:0.75rem;"><?= $u['id'] ?></td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="user-avatar-sm"><?= strtoupper(substr($u['username'], 0, 1)) ?></div>
                                <span style="font-weight:500;color:#e8e8e8;">
                                    <?= htmlspecialchars($u['username']) ?>
                                    <?php if ($u['id'] == $_SESSION['user_id']): ?>
                                        <span style="color:var(--primary);font-size:0.68rem;"> (you)</span>
                                    <?php endif; ?>
                                </span>
                            </div>
                        </td>
                        <td><span class="role-pill <?= $u['role'] ?>"><?= ucfirst($u['role']) ?></span></td>
                        <td style="text-align:right;">
                            <div class="d-flex gap-2 justify-content-end">
                                <a href="manage_users.php?edit=<?= $u['id'] ?>" class="btn-action edit">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <?php if ($u['id'] != $_SESSION['user_id']): ?>
                                <form method="POST" class="d-inline"
                                    onsubmit="return confirm('Delete <?= htmlspecialchars($u['username']) ?>? This cannot be undone.')">
                                    <input type="hidden" name="delete_id" value="<?= $u['id'] ?>">
                                    <button name="delete_user" class="btn-action delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <!-- ── CREATE NEW USER ── -->
        <div class="admin-card">
            <div class="admin-card-header">
                <h6><i class="bi bi-person-plus me-2"></i>Create New User</h6>
            </div>
            <div class="admin-card-body">
                <form method="POST">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-4">
                            <label class="form-label">Username</label>
                            <input type="text" name="new_username" class="form-control" placeholder="Enter username" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Password</label>
                            <input type="password" name="new_password" class="form-control" placeholder="Enter password" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Role</label>
                            <select name="new_role" class="form-select">
                                <option value="admin">Admin</option>
                                <option value="superuser">Superuser</option>
                            </select>
                        </div>
                        <div class="col-md-1">
                            <button name="create_user" class="btn-add-user w-100">
                                <i class="bi bi-plus-lg"></i> Add
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    </main>
</div>

<script>
function toggleEditPw() {
    const input = document.getElementById('editPwInput');
    const icon  = document.getElementById('editPwIcon');
    input.type  = input.type === 'password' ? 'text' : 'password';
    icon.className = input.type === 'password' ? 'bi bi-eye-slash' : 'bi bi-eye';
}

function updateRoleDesc(role) {
    document.getElementById('editRoleDot').className = 'role-dot ' + role;
    document.getElementById('editRoleDesc').textContent = role === 'superuser'
        ? 'Full access — manage users & delete products.'
        : 'Standard access — add & edit products.';
}
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>