<?php
require_once __DIR__ . '/config/config.php';
$pageTitle = 'Welcome';
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Online School Library</title><link rel="stylesheet" href="assets/css/style.css"></head>
<body class="landing">
<nav class="landing-nav"><a class="brand dark-brand" href="home.php"><span class="brand-mark">L</span><span>Libra<span class="brand-light">School</span></span></a><div class="landing-nav-actions"><?php if (is_logged_in()): ?><a class="btn btn-outline" href="dashboard.php">Dashboard</a><a class="btn btn-logout" href="logout.php" onclick="return confirm('Are you sure you want to log out?')">Log out ↗</a><?php else: ?><a class="btn btn-outline" href="login.php">Librarian login</a><?php endif; ?></div></nav>
<section class="hero">
<div class="hero-copy"><span class="pill">YOUR KNOWLEDGE HUB</span><h1>Every great journey<br>begins with a <em>book.</em></h1><p>Discover, borrow and manage learning resources with a simple, modern school library platform.</p><div class="hero-actions"><a class="btn btn-primary" href="login.php">Access library dashboard <span>→</span></a><a class="text-link" href="#features">Explore features</a></div><div class="hero-note"><span class="note-dot"></span> A smarter way to manage your school library</div></div>
<div class="hero-art"><div class="art-glow"></div><div class="book-stack"><div class="book book-one"><small>THE ART OF</small><b>LEARNING</b><span>Ideas for tomorrow</span></div><div class="book book-two"><small>DISCOVER</small><b>NEW<br>WORLDS</b></div><div class="book book-three"><small>KNOWLEDGE</small><b>IS POWER</b></div></div><div class="floating-card"><span>✦</span><div><b>Read. Learn. Grow.</b><small>One book at a time</small></div></div><div class="circle-stamp">READ<br>MORE<br>★</div></div>
</section>
<section class="feature-section" id="features"><div class="section-heading"><span class="eyebrow">BUILT FOR LEARNING</span><h2>Everything your library needs</h2><p>Keep your collection organised and your borrowing process running smoothly.</p></div><div class="feature-grid"><article class="feature-card"><div class="feature-icon">▤</div><h3>Book catalogue</h3><p>Store book details, ISBN numbers, categories and available copies.</p></article><article class="feature-card"><div class="feature-icon">♙</div><h3>Student records</h3><p>Maintain student registration details and class information.</p></article><article class="feature-card"><div class="feature-icon">⇄</div><h3>Loans & returns</h3><p>Track borrowed books, due dates, returned books and overdue fines.</p></article></div></section>
<footer class="landing-footer">LibraSchool · Online School Library System 224010927</footer>
</body></html>
