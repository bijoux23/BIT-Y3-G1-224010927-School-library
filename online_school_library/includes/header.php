<?php
$pageTitle = $pageTitle ?? 'Dashboard';
$flashMessage = get_flash();
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?> | <?= APP_NAME ?></title>
<link rel="stylesheet" href="assets/css/style.css">
<script defer src="assets/js/app.js"></script>
</head>
<body>
<div class="app-shell">
<aside class="sidebar" id="sidebar">
  <a class="brand" href="dashboard.php"><span class="brand-mark">L</span><span>Libra<span class="brand-light">School</span></span></a>
  <div class="side-label">WORKSPACE</div>
  <nav>
    <a href="dashboard.php" class="<?= ($active ?? '')==='dashboard'?'active':'' ?>">▦ <span>Dashboard</span></a>
    <a href="books.php" class="<?= ($active ?? '')==='books'?'active':'' ?>">▤ <span>Books</span></a>
    <a href="students.php" class="<?= ($active ?? '')==='students'?'active':'' ?>">♙ <span>Students</span></a>
    <a href="loans.php" class="<?= ($active ?? '')==='loans'?'active':'' ?>">⇄ <span>Book loans</span></a>
    <a href="returns.php" class="<?= ($active ?? '')==='returns'?'active':'' ?>">↩ <span>Returns & fines</span></a>
  </nav>
  <div class="sidebar-bottom"><div class="avatar"><?= e(strtoupper(substr(current_user(),0,1))) ?></div><div><strong><?= e(current_user()) ?></strong><small>Librarian</small></div><a class="logout-icon" href="logout.php" title="Sign out">↗</a></div>
</aside>
<main class="main-area">
<header class="topbar">
  <button class="menu-toggle" id="menuToggle" aria-label="Toggle menu">☰</button>
  <div><div class="eyebrow">SCHOOL LIBRARY MANAGEMENT</div><h1><?= e($pageTitle) ?></h1></div>
  <div class="topbar-right"><span class="date-chip"><?= date('D, d M Y') ?></span><div class="avatar small"><?= e(strtoupper(substr(current_user(),0,1))) ?></div></div>
</header>
<div class="content">
<?php if ($flashMessage): ?><div class="alert <?= e($flashMessage['type']) ?>"><?= e($flashMessage['message']) ?></div><?php endif; ?>
