<?php
require_once '../functions.php';
if(!is_logged_in() || !current_user()['is_staff']) { die("Access denied"); }

$orders = fetch_all("SELECT o.*, u.username 
                     FROM `order` o 
                     LEFT JOIN user u ON o.user_ID=u.ID 
                     ORDER BY o.created_at DESC");
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Admin - Orders</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
  <h2>🛒 Manage Orders</h2>
  <table class="table table-bordered table-striped">
    <thead><tr><th>ID</th><th>User</th><th>Total Price</th><th>Status</th><th>Date</th></tr></thead>
    <tbody>
      <?php foreach($orders as $o): ?>
        <tr>
          <td><?= $o['order_ID'] ?></td>
          <td><?= htmlspecialchars($o['username']) ?></td>
          <td>KES <?= number_format($o['total_price'],2) ?></td>
          <td><?= htmlspecialchars($o['status']) ?></td>
          <td><?= $o['created_at'] ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
</body>
</html>
