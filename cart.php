<?php
require_once 'functions.php';

// Handle add/remove/update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && is_logged_in()) {
    $book_id = intval($_POST['id'] ?? 0);
    $qty = intval($_POST['qty'] ?? 1);
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        // Check if item exists
        $existing = fetch_one("SELECT * FROM cartitem WHERE user_ID={$_SESSION['user_id']} AND book_ID=$book_id");
        if ($existing) {
            q("UPDATE cartitem SET quantity=quantity+$qty WHERE cartitem_ID={$existing['cartitem_ID']}");
        } else {
            $stmt = $conn->prepare("INSERT INTO cartitem (user_ID, book_ID, quantity) VALUES (?,?,?)");
            $stmt->bind_param('iii', $_SESSION['user_id'], $book_id, $qty);
            $stmt->execute();
        }
    } elseif ($action === 'update') {
        $cart_id = intval($_POST['cartitem_ID']);
        q("UPDATE cartitem SET quantity=$qty WHERE cartitem_ID=$cart_id AND user_ID={$_SESSION['user_id']}");
    } elseif ($action === 'remove') {
        $cart_id = intval($_POST['cartitem_ID']);
        q("DELETE FROM cartitem WHERE cartitem_ID=$cart_id AND user_ID={$_SESSION['user_id']}");
    }
    header("Location: cart.php");
    exit;
}

$items = fetch_all("
    SELECT ci.*, b.title, b.price 
    FROM cartitem ci 
    JOIN book b ON ci.book_ID=b.ID 
    WHERE ci.user_ID=".(is_logged_in() ? intval($_SESSION['user_id']) : 0)
);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Your Cart</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'partials/header.php'; ?>
<div class="container mt-4">
  <h2>Your Cart</h2>
  <?php if(!$items): ?>
    <p>No items in cart.</p>
  <?php else: ?>
    <form method="post">
      <table class="table table-bordered">
        <thead><tr><th>Book</th><th>Price</th><th>Quantity</th><th>Total</th><th>Action</th></tr></thead>
        <tbody>
        <?php $grand=0; foreach($items as $it): $total=$it['price']*$it['quantity']; $grand+=$total; ?>
          <tr>
            <td><?= htmlspecialchars($it['title']) ?></td>
            <td>KES <?= number_format($it['price'],2) ?></td>
            <td>
              <form method="post" class="d-inline">
                <input type="hidden" name="cartitem_ID" value="<?= $it['cartitem_ID'] ?>">
                <input type="number" name="qty" value="<?= $it['quantity'] ?>" min="1" style="width:70px">
                <button class="btn btn-sm btn-secondary" name="action" value="update">Update</button>
              </form>
            </td>
            <td>KES <?= number_format($total,2) ?></td>
            <td>
              <form method="post" class="d-inline">
                <input type="hidden" name="cartitem_ID" value="<?= $it['cartitem_ID'] ?>">
                <button class="btn btn-sm btn-danger" name="action" value="remove">Remove</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
      <h4>Grand Total: KES <?= number_format($grand,2) ?></h4>
      <a href="checkout.php" class="btn btn-success">Proceed to Checkout</a>
    </form>
  <?php endif; ?>
</div>
<?php include 'partials/footer.php'; ?>
</body>
</html>
