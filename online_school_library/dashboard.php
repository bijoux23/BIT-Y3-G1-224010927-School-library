<?php
require_once __DIR__ . '/config/config.php'; require_login();
$stats = [
 'books' => (int)db()->query('SELECT COALESCE(SUM(copies),0) FROM books')->fetchColumn(),
 'students' => (int)db()->query('SELECT COUNT(*) FROM students')->fetchColumn(),
 'borrowed' => (int)db()->query("SELECT COUNT(*) FROM loans WHERE status='borrowed'")->fetchColumn(),
 'overdue' => (int)db()->query("SELECT COUNT(*) FROM loans WHERE status='borrowed' AND due_date<CURDATE()")->fetchColumn()
];
$recent = db()->query("SELECT l.loan_id,l.borrow_date,l.due_date,l.status,s.full_name,b.title FROM loans l JOIN students s ON s.student_id=l.student_id JOIN books b ON b.book_id=l.book_id ORDER BY l.loan_id DESC LIMIT 6")->fetchAll();
$pageTitle='Dashboard'; $active='dashboard'; require 'includes/header.php';
?>
<div class="welcome-banner"><div><span class="eyebrow light">YOUR LIBRARY AT A GLANCE</span><h2>Good day, <?= e(current_user()) ?> 👋</h2><p>Here is what is happening in your school library today.</p></div><a class="btn btn-white" href="loans.php">Record a loan <span>→</span></a><div class="banner-decoration">L</div></div>
<div class="stats-grid">
<div class="stat-card"><div class="stat-top"><span>Total book copies</span><span class="stat-icon blue">▤</span></div><strong><?= $stats['books'] ?></strong><small>Across your collection</small></div>
<div class="stat-card"><div class="stat-top"><span>Registered students</span><span class="stat-icon purple">♙</span></div><strong><?= $stats['students'] ?></strong><small>Student records</small></div>
<div class="stat-card"><div class="stat-top"><span>Books on loan</span><span class="stat-icon orange">⇄</span></div><strong><?= $stats['borrowed'] ?></strong><small>Currently borrowed</small></div>
<div class="stat-card"><div class="stat-top"><span>Overdue loans</span><span class="stat-icon red">◷</span></div><strong><?= $stats['overdue'] ?></strong><small>Need follow-up</small></div>
</div>
<section class="panel"><div class="panel-heading"><div><h3>Recent borrowing activity</h3><p>Latest transactions recorded in the system</p></div><a class="text-link" href="loans.php">View all →</a></div>
<div class="table-wrap"><table><thead><tr><th>Student</th><th>Book</th><th>Borrowed</th><th>Due date</th><th>Status</th></tr></thead><tbody>
<?php if (!$recent): ?><tr><td colspan="5" class="empty">No borrowing activity yet. Record your first loan.</td></tr><?php endif; ?>
<?php foreach($recent as $r): ?><tr><td><strong><?= e($r['full_name']) ?></strong></td><td><?= e($r['title']) ?></td><td><?= e($r['borrow_date']) ?></td><td><?= e($r['due_date']) ?></td><td><span class="status <?= $r['status']==='returned'?'returned':($r['due_date']<date('Y-m-d')?'overdue':'borrowed') ?>"><?= $r['status']==='returned'?'Returned':($r['due_date']<date('Y-m-d')?'Overdue':'Borrowed') ?></span></td></tr><?php endforeach; ?>
</tbody></table></div></section>
<?php require 'includes/footer.php'; ?>
