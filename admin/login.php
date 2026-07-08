<?php
session_start();
include("../config/db.php");

if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            $_SESSION['admin']   = $user['username'];
            $_SESSION['role']    = $user['role'];
            $_SESSION['user_id'] = $user['id'];
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Invalid username or password.";
        }
    } else {
        $error = "Invalid username or password.";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Laylex Designs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&family=Cormorant+Garamond:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root { --primary: #b88917; --primary-light: #d4a82a; --gold: #C8A96E; }
        * { font-family: 'Poppins', sans-serif; box-sizing: border-box; }
        body { background: #0f0f0f; min-height: 100vh; display: flex; align-items: center; justify-content: center; position: relative; overflow: hidden; }
        body::before { content: ''; position: fixed; inset: 0; background: radial-gradient(ellipse at 20% 50%, rgba(184,137,23,0.06) 0%, transparent 60%), radial-gradient(ellipse at 80% 20%, rgba(184,137,23,0.04) 0%, transparent 50%); pointer-events: none; }
        .login-topbar { position: fixed; top: 0; left: 0; right: 0; height: 3px; background: linear-gradient(90deg, var(--primary), var(--gold), var(--primary)); }
        .login-card { background: #1a1a1a; border: 1px solid rgba(184,137,23,0.2); border-radius: 8px; padding: 2.8rem 2.4rem; width: 100%; max-width: 400px; position: relative; z-index: 1; }
        .login-brand { text-align: center; margin-bottom: 2rem; }
        .login-brand-name { font-family: 'Cormorant Garamond', serif; font-size: 2.2rem; font-weight: 600; color: #fff; letter-spacing: 0.04em; line-height: 1; }
        .login-brand-name span { color: var(--primary); }
        .login-brand-sub { font-size: 0.68rem; letter-spacing: 0.2em; text-transform: uppercase; color: #666; margin-top: 0.4rem; }
        .login-divider { width: 40px; height: 1px; background: var(--primary); margin: 1rem auto 0; opacity: 0.6; }
        .login-title { font-size: 0.72rem; letter-spacing: 0.18em; text-transform: uppercase; color: #666; text-align: center; margin-bottom: 1.8rem; }
        .form-group { margin-bottom: 1.1rem; }
        .form-label { font-size: 0.72rem; letter-spacing: 0.1em; text-transform: uppercase; color: #888; margin-bottom: 0.4rem; display: block; }
        .form-control { background: #111; border: 1px solid rgba(255,255,255,0.08); color: #e0e0e0; border-radius: 4px; padding: 0.7rem 1rem; font-size: 0.88rem; width: 100%; transition: border-color 0.3s, box-shadow 0.3s; }
        .form-control:focus { background: #111; border-color: var(--primary); box-shadow: 0 0 0 3px rgba(184,137,23,0.12); color: #fff; outline: none; }
        .form-control::placeholder { color: #444; }
        .input-wrap { position: relative; }
        .input-wrap .input-icon { position: absolute; left: 0.9rem; top: 50%; transform: translateY(-50%); color: #555; font-size: 0.9rem; pointer-events: none; transition: color 0.3s; }
        .input-wrap .form-control { padding-left: 2.4rem; }
        .input-wrap:focus-within .input-icon { color: var(--primary); }
        .toggle-password { position: absolute; right: 0.9rem; top: 50%; transform: translateY(-50%); color: #555; cursor: pointer; font-size: 0.9rem; background: none; border: none; padding: 0; transition: color 0.3s; }
        .toggle-password:hover { color: var(--primary); }
        .login-error { background: rgba(224,85,85,0.1); border: 1px solid rgba(224,85,85,0.3); border-radius: 4px; color: #e07070; font-size: 0.82rem; padding: 0.65rem 0.9rem; margin-bottom: 1.2rem; display: flex; align-items: center; gap: 0.5rem; }
        .btn-login { width: 100%; background: var(--primary); color: #000; font-size: 0.82rem; font-weight: 600; letter-spacing: 0.12em; text-transform: uppercase; padding: 0.75rem; border: none; border-radius: 4px; cursor: pointer; margin-top: 0.5rem; transition: background 0.3s, transform 0.2s; display: flex; align-items: center; justify-content: center; gap: 0.5rem; }
        .btn-login:hover { background: var(--primary-light); transform: translateY(-1px); }
        .back-link { text-align: center; margin-top: 1.5rem; font-size: 0.78rem; color: #555; }
        .back-link a { color: #777; text-decoration: none; transition: color 0.3s; }
        .back-link a:hover { color: var(--primary); }
    </style>
</head>
<body>
<div class="login-topbar"></div>
<div class="login-card">
    <div class="login-brand">
        <div class="login-brand-name">Laylex<span>Designs</span></div>
        <div class="login-brand-sub">Admin Portal</div>
        <div class="login-divider"></div>
    </div>
    <p class="login-title">Sign in to continue</p>
    <?php if (isset($error)): ?>
        <div class="login-error"><i class="bi bi-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    <form method="POST" autocomplete="off">
        <div class="form-group">
            <label class="form-label">Username</label>
            <div class="input-wrap">
                <input type="text" name="username" class="form-control" placeholder="Enter username"
                    value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>" required autofocus>
                <i class="bi bi-person input-icon"></i>
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">Password</label>
            <div class="input-wrap">
                <input type="password" name="password" id="passwordInput" class="form-control" placeholder="Enter password" required>
                <i class="bi bi-eye-slash input-icon"></i>
                <button type="button" class="toggle-password" onclick="togglePassword()">
                    <i class="bi bi-eye-slash" id="toggleIcon"></i>
                </button>
            </div>
        </div>
        <button type="submit" name="login" class="btn-login">
            <i class="bi bi-shield-lock"></i> Sign In
        </button>
    </form>
    <div class="back-link">
        <a href="../index.php"><i class="bi bi-arrow-left"></i> Back to site</a>
    </div>
</div>
<script>
function togglePassword() {
    const input = document.getElementById('passwordInput');
    const icon  = document.getElementById('toggleIcon');
    input.type  = input.type === 'password' ? 'text' : 'password';
    icon.className = input.type === 'password' ? 'bi bi-eye-slash' : 'bi bi-eye';
}
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>