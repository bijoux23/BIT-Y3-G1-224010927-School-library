<?php
require_once __DIR__ . '/config/config.php';
if (is_logged_in()) redirect('dashboard.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = db()->prepare('SELECT user_id, full_name, email, password_hash, role FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$user['user_id'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['role'] = $user['role'];
        redirect('dashboard.php');
    }
    $error = 'Incorrect email or password.';
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Login | LibraSchool</title><link rel="stylesheet" href="assets/css/style.css"></head>
<body class="login-page"><div class="login-wrap"><a class="brand dark-brand" href="home.php"><span class="brand-mark">L</span><span>Libra<span class="brand-light">School</span></span></a><div class="login-card"><span class="eyebrow">WELCOME BACK</span><h1>Sign in to your library</h1><p>Enter your librarian account details to continue.</p>
<?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form method="post" class="form-stack"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><label>Email address<input type="email" name="email" required autocomplete="username" placeholder="admin@school.com"></label><label>Password<input type="password" name="password" required autocomplete="current-password" placeholder="Enter your password"></label><button class="btn btn-primary full" type="submit">Sign in <span>→</span></button></form><p class="muted">Don't have an account? <a href="register.php">Register here</a></p><a class="back-link" href="home.php">← Back to homepage</a></div><small class="login-foot">Secure school library access</small></div></body></html>
