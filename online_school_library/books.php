<?php
require_once __DIR__ . '/config/config.php'; require_login();
if ($_SERVER['REQUEST_METHOD']==='POST') {
 verify_csrf(); $action=$_POST['action']??'';
 if ($action==='save') {
  $id=(int)($_POST['book_id']??0); $isbn=trim($_POST['isbn']??''); $title=trim($_POST['title']??''); $author=trim($_POST['author']??''); $category=trim($_POST['category']??''); $copies=max(1,(int)($_POST['copies']??1));
  if (!$isbn||!$title||!$author||!$category) { flash('Please complete all required book fields.','error'); }
  else {
   try {
    if ($id) { $old=db()->prepare('SELECT copies,available_copies FROM books WHERE book_id=?');$old->execute([$id]);$o=$old->fetch();$borrowed=$o['copies']-$o['available_copies'];if($copies<$borrowed) throw new RuntimeException('Copies cannot be less than the number currently on loan.');$available=$copies-$borrowed;db()->prepare('UPDATE books SET isbn=?,title=?,author=?,category=?,copies=?,available_copies=? WHERE book_id=?')->execute([$isbn,$title,$author,$category,$copies,$available,$id]); }
    else db()->prepare('INSERT INTO books(isbn,title,author,category,copies,available_copies) VALUES(?,?,?,?,?,?)')->execute([$isbn,$title,$author,$category,$copies,$copies]);
    flash('Book saved successfully.');
   } catch(Throwable $e) { flash($e instanceof PDOException?'ISBN may already exist. Please check the details.':$e->getMessage(),'error'); }
  }
  redirect('books.php');
 }
 if ($action==='delete') { $id=(int)$_POST['book_id'];$q=db()->prepare('SELECT COUNT(*) FROM loans WHERE book_id=?');$q->execute([$id]);if($q->fetchColumn()>0)flash('This book has loan history and cannot be deleted.','error');else{db()->prepare('DELETE FROM books WHERE book_id=?')->execute([$id]);flash('Book deleted.');}redirect('books.php');}
}
$edit=null;if(isset($_GET['edit'])){$q=db()->prepare('SELECT * FROM books WHERE book_id=?');$q->execute([(int)$_GET['edit']]);$edit=$q->fetch();}
$search=trim($_GET['q']??'');$stmt=db()->prepare('SELECT * FROM books WHERE title LIKE ? OR author LIKE ? OR isbn LIKE ? ORDER BY title');$like="%$search%";$stmt->execute([$like,$like,$like]);$books=$stmt->fetchAll();
$pageTitle='Books';$active='books';require 'includes/header.php';
?>
<div class="page-intro"><div><h2>Book collection</h2><p>Add and organise the books available in your school library.</p></div><span class="count-chip"><?= count($books) ?> records</span></div>
<div class="two-column">
<section class="panel form-panel"><div class="panel-heading"><div><h3><?= $edit?'Edit book':'Add a new book' ?></h3><p>Enter the book information below</p></div></div>
<form method="post" class="form-grid"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="save"><input type="hidden" name="book_id" value="<?= (int)($edit['book_id']??0) ?>">
<label>ISBN <input name="isbn" required value="<?= e($edit['isbn']??'') ?>" placeholder="978..."></label><label>Book title <input name="title" required value="<?= e($edit['title']??'') ?>" placeholder="Book title"></label><label>Author <input name="author" required value="<?= e($edit['author']??'') ?>" placeholder="Author name"></label><label>Category <input name="category" required value="<?= e($edit['category']??'') ?>" placeholder="e.g. Science"></label><label>Number of copies <input type="number" name="copies" min="1" required value="<?= e((string)($edit['copies']??1)) ?>"></label>
<div class="form-actions"><button class="btn btn-primary" type="submit"><?= $edit?'Update book':'Save book' ?></button><?php if($edit): ?><a class="btn btn-outline" href="books.php">Cancel</a><?php endif; ?></div></form></section>
<section class="panel list-panel"><div class="panel-heading"><div><h3>All books</h3><p>Search your catalogue</p></div></div><form class="search-form" method="get"><input name="q" value="<?= e($search) ?>" placeholder="Search title, author or ISBN"><button class="btn btn-outline">Search</button></form>
<div class="table-wrap"><table><thead><tr><th>Book</th><th>ISBN</th><th>Copies</th><th>Actions</th></tr></thead><tbody><?php if(!$books): ?><tr><td colspan="4" class="empty">No books found.</td></tr><?php endif; ?><?php foreach($books as $b): ?><tr><td><strong><?= e($b['title']) ?></strong><small class="cell-sub"><?= e($b['author']) ?> · <?= e($b['category']) ?></small></td><td><?= e($b['isbn']) ?></td><td><?= (int)$b['available_copies'] ?>/<?= (int)$b['copies'] ?></td><td class="actions"><a href="books.php?edit=<?= (int)$b['book_id'] ?>">Edit</a><form method="post" data-confirm="Delete this book?"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="book_id" value="<?= (int)$b['book_id'] ?>"><button class="link-danger">Delete</button></form></td></tr><?php endforeach; ?></tbody></table></div></section></div>
<?php require 'includes/footer.php'; ?>
