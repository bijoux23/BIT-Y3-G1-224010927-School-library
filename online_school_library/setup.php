<?php
require_once __DIR__ . '/config/config.php';
$message = '';
try {
    $sql = file_get_contents(__DIR__ . '/database/schema.sql');
    $pdo = new PDO('mysql:host=' . DB_HOST . ';charset=utf8mb4', DB_USER, DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `" . DB_NAME . "`");
    $pdo->exec($sql);
    $check = db()->query("SELECT COUNT(*) FROM users WHERE email='admin@school.com'")->fetchColumn();
    if (!$check) {
        $hash = password_hash('Admin@123', PASSWORD_DEFAULT);
        $stmt = db()->prepare("INSERT INTO users (full_name,email,password_hash,role) VALUES (?,?,?,'admin')");
        $stmt->execute(['Library Administrator','admin@school.com',$hash]);
    }
    $message = 'Setup completed successfully. Your database and administrator account are ready.';
} catch (Throwable $e) {
    $message = 'Setup failed: ' . $e->getMessage();
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Project setup</title><link rel="stylesheet" href="assets/css/style.css"></head><body class="login-page"><div class="login-wrap"><div class="login-card"><span class="eyebrow">INSTALLATION</span><h1>Library setup</h1><p><?= e($message) ?></p><div class="credentials"><b>Default administrator login</b><br>Email: admin@school.com<br>Password: Admin@123</div><p class="muted">For security, delete or rename setup.php after successful installation and change the default password before using the system.</p><a class="btn btn-primary full" href="login.php">Go to login →</a></div></div></body></html>
