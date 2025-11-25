<?php
require_once 'functions.php';
$id = intval($_GET['id'] ?? 0);
$product = fetch_one("SELECT b.*, c.name AS category, s.name AS supplier 
                      FROM book b 
                      LEFT JOIN category c ON b.category_ID=c.ID 
                      LEFT JOIN supplier s ON b.supplier_ID=s.supplier_ID 
                      WHERE b.ID=$id");
if (!$product) { header("Location: index.php"); exit; }

// Fetch reviews for this book
$reviews = fetch_all("
    SELECT r.*, u.username 
    FROM review r 
    JOIN user u ON r.user_ID = u.ID 
    WHERE r.book_ID = $id 
    ORDER BY r.created_at DESC
");
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title><?= htmlspecialchars($product['title']) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'partials/header.php'; ?>
<div class="container mt-4">
  <div class="row">
    <div class="col-md-5">
      <img src="<?= $product['cover_image'] ? 'uploads/'.$product['cover_image'] : 'https://via.placeholder.com/400x500?text=No+Image' ?>" class="img-fluid rounded">
    </div>
    <div class="col-md-7">
      <h2><?= htmlspecialchars($product['title']) ?></h2>
      <p class="text-muted"><?= htmlspecialchars($product['author']) ?> · <?= htmlspecialchars($product['category']) ?></p>
      <p class="fw-bold text-success">KES <?= number_format($product['price'],2) ?></p>
      <p><?= nl2br(htmlspecialchars($product['description'])) ?></p>
      <form method="post" action="cart.php">
        <input type="hidden" name="id" value="<?= $product['ID'] ?>">
        <div class="mb-3">
          <label class="form-label">Quantity</label>
          <input type="number" name="qty" value="1" min="1" class="form-control" style="width:100px">
        </div>
        <button class="btn btn-primary" name="action" value="add">Add to Cart</button>
      </form>
    </div>
  </div>

  <!-- Reviews Section -->
  <div class="row mt-5">
    <div class="col-md-12">
      <h4>Reviews</h4>
      <?php if($reviews): ?>
        <?php foreach($reviews as $rev): ?>
          <div class="border p-2 mb-2">
            <strong><?= htmlspecialchars($rev['username']) ?></strong> 
            (<?= $rev['rating'] ?>/5)
            <p><?= nl2br(htmlspecialchars($rev['comment'])) ?></p>
            <small class="text-muted"><?= $rev['created_at'] ?></small>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <p>No reviews yet.</p>
      <?php endif; ?>

      <?php if(is_logged_in()): ?>
        <form method="post" action="review_add.php" class="mt-3">
          <input type="hidden" name="book_ID" value="<?= $product['ID'] ?>">
          <div class="mb-3">
            <label class="form-label">Rating (1–5)</label>
            <input type="number" name="rating" min="1" max="5" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Comment</label>
            <textarea name="comment" class="form-control" required></textarea>
          </div>
          <button class="btn btn-success">Submit Review</button>
        </form>
      <?php else: ?>
        <p><a href="login.php">Login</a> to leave a review.</p>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php include 'partials/footer.php'; ?>
</body>
</html>
