<?php
require_once 'functions.php';
require_once 'mail.php'; // <-- add this
if(!is_logged_in()) { header("Location: login.php"); exit; }

$items = fetch_all("
    SELECT ci.*, b.title, b.price 
    FROM cartitem ci 
    JOIN book b ON ci.book_ID=b.ID 
    WHERE ci.user_ID={$_SESSION['user_id']}
");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $items) {
    $grand=0;
    foreach($items as $it) $grand += $it['price']*$it['quantity'];

    // Create order
    $stmt = $conn->prepare("INSERT INTO `order` (user_ID,total_price,status) VALUES (?,?,?)");
    $status = 'pending';
    $stmt->bind_param('ids', $_SESSION['user_id'], $grand, $status);
    $stmt->execute();
    $order_id = $stmt->insert_id;

    // Add order items
    foreach($items as $it) {
        $stmt2 = $conn->prepare("INSERT INTO orderitem (order_ID,book_ID,quantity,price) VALUES (?,?,?,?)");
        $stmt2->bind_param('iiid', $order_id, $it['book_ID'], $it['quantity'], $it['price']);
        $stmt2->execute();
    }

    // Clear cart
    q("DELETE FROM cartitem WHERE user_ID={$_SESSION['user_id']}");

    // Send confirmation email
    $user = current_user(); // expects ['email'] available
    // If email is missing, you can guard with: if (!empty($user['email'])) { ... }
    send_order_email($user['email'], $order_id, $grand);

    header("Location: order_success.php?id=$order_id");
    exit;
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Checkout</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'partials/header.php'; ?>
<div class="container mt-4">
  <h2>Checkout</h2>
  <?php if(!$items): ?>
    <p>Your cart is empty.</p>
  <?php else: ?>
    <ul class="list-group mb-3">
      <?php $grand=0; foreach($items as $it): $total=$it['price']*$it['quantity']; $grand+=$total; ?>
        <li class="list-group-item d-flex justify-content-between">
          <span><?= htmlspecialchars($it['title']) ?> (x<?= $it['quantity'] ?>)</span>
          <strong>KES <?= number_format($total,2) ?></strong>
        </li>
      <?php endforeach; ?>
      <li class="list-group-item d-flex justify-content-between">
        <span>Total</span>
        <strong>KES <?= number_format($grand,2) ?></strong>
      </li>
    </ul>
    <form method="post">
      <button class="btn btn-success">Place Order</button>
    </form>
  <?php endif; ?>
</div>
<?php include 'partials/footer.php'; ?>
</body>
</html>
