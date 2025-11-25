<?php
require_once 'functions.php';
$id = intval($_GET['id'] ?? 0);
$order = fetch_one("SELECT * FROM `order` WHERE order_ID=$id AND user_ID={$_SESSION['user_id']}");
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Order Success</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'partials/header.php'; ?>
<div class="container mt-4">
  <?php if($order): ?>
    <h2>🎉 Order Placed Successfully!</h2>
    <p>Your order #<?= $order['order_ID'] ?> has been recorded with status <strong><?= $order['status'] ?></strong>.</p>
    <a href="index.php" class="btn btn-primary">Back to Catalog</a>
  <?php else: ?>
    <p>Order not found.</p>
  <?php endif; ?>
</div>
<?php include 'partials/footer.php'; ?>
</body>
</html>
