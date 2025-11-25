<?php
require_once 'functions.php';
require_login(); // ensure only logged-in users can see

$user_id = $_SESSION['user_id'] ?? null;

// If staff/admin, show all orders
if (is_staff()) {
    $orders = fetch_all("SELECT o.ID, u.username, o.total, o.created_at 
                         FROM orders o 
                         JOIN user u ON o.user_id = u.ID
                         ORDER BY o.created_at DESC");
} else {
    // Normal user: only their orders
    $orders = fetch_all("SELECT ID, total, created_at 
                         FROM orders 
                         WHERE user_id = ? 
                         ORDER BY created_at DESC", [$user_id]);
}
?>
<!doctype html>
<html>
<head>
  <title>My Orders</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
  <h1>My Orders</h1>
  <table class="table table-bordered">
    <thead>
      <tr>
        <?php if(is_staff()): ?><th>User</th><?php endif; ?>
        <th>Total (KES)</th>
        <th>Date</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach($orders as $o): ?>
        <tr>
          <?php if(is_staff()): ?><td><?= htmlspecialchars($o['username']) ?></td><?php endif; ?>
          <td><?= number_format($o['total'],2) ?></td>
          <td><?= htmlspecialchars($o['created_at']) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
</body>
</html>
