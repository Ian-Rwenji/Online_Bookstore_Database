<?php
require_once 'functions.php';
if(!is_logged_in()) { header("Location: login.php"); exit; }
$user = current_user();
$orders = fetch_all("SELECT * FROM `order` WHERE user_ID={$user['ID']} ORDER BY created_at DESC");
$reviews = fetch_all("SELECT r.*, b.title FROM review r JOIN book b ON r.book_ID=b.ID WHERE r.user_ID={$user['ID']} ORDER BY r.created_at DESC");
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Profile</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body>
<?php include 'partials/header.php'; ?>
<div class="container mt-4">
  <h2>Profile: <?= htmlspecialchars($user['username']) ?></h2>
  <h4 class="mt-4">Orders</h4>
  <?php foreach($orders as $o): ?>
    <div class="border p-2 mb-2">Order #<?= $o['order_ID'] ?> — <?= $o['status'] ?> — KES <?= number_format($o['total_price'],2) ?></div>
  <?php endforeach; ?>
  <h4 class="mt-4">Reviews</h4>
  <?php foreach($reviews as $r): ?>
    <div class="border p-2 mb-2"><?= htmlspecialchars($r['title']) ?> — <?= $r['rating'] ?>/5<br><?= htmlspecialchars($r['comment']) ?></div>
  <?php endforeach; ?>
</div>
<?php include 'partials/footer.php'; ?>
</body>
</html>
