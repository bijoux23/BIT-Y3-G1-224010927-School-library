<?php
require_once __DIR__ . '/config/config.php';

if (is_logged_in()) {
    redirect('dashboard.php');
}

$error = '';
$success = '';
$fullName = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $fullName = trim($_POST['full_name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if ($fullName === '' || strlen($fullName) > 120) {
        $error = 'Please enter your full name (maximum 120 characters).';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 160) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 8) {
        $error = 'Your password must contain at least 8 characters.';
    } elseif ($password !== $confirmPassword) {
        $error = 'The passwords do not match.';
    } else {
        try {
            $check = db()->prepare('SELECT user_id FROM users WHERE email = ? LIMIT 1');
            $check->execute([$email]);
            if ($check->fetch()) {
                $error = 'An account with this email address already exists.';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                // Public registration can create librarian accounts only. Admin access is assigned separately.
                $insert = db()->prepare("INSERT INTO users (full_name, email, password_hash, role) VALUES (?, ?, ?, 'librarian')");
                $insert->execute([$fullName, $email, $hash]);
                flash('Your account has been created. You can now sign in.');
                redirect('login.php');
            }
        } catch (PDOException $e) {
            $error = 'Registration could not be completed. Please try again.';
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Register | LibraSchool</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="login-page">
<div class="login-wrap">
  <a class="brand dark-brand" href="home.php"><span class="brand-mark">L</span><span>Libra<span class="brand-light">School</span></span></a>
  <div class="login-card">
    <span class="eyebrow">CREATE AN ACCOUNT</span>
    <h1>Register as a librarian</h1>
    <p>Enter your details to create your school library account.</p>
    <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
    <form method="post" class="form-stack">
      <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
      <label>Full name
        <input type="text" name="full_name" value="<?= e($fullName) ?>" required maxlength="120" autocomplete="name" placeholder="Enter your full name">
      </label>
      <label>Email address
        <input type="email" name="email" value="<?= e($email) ?>" required maxlength="160" autocomplete="email" placeholder="you@school.com">
      </label>
      <label>Password
        <input type="password" name="password" required minlength="8" autocomplete="new-password" placeholder="At least 8 characters">
      </label>
      <label>Confirm password
        <input type="password" name="confirm_password" required minlength="8" autocomplete="new-password" placeholder="Enter your password again">
      </label>
      <button class="btn btn-primary full" type="submit">Create account <span>→</span></button>
    </form>
    <p class="muted">Already have an account? <a href="login.php">Sign in</a></p>
    <a class="back-link" href="home.php">← Back to homepage</a>
  </div>
  <small class="login-foot">Secure school library access</small>
</div>
</body>
</html>
