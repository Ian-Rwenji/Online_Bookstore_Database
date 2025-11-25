<?php
require_once 'functions.php';
require_login(); // or allow guests if you want

// Fetch all books
$books = fetch_all("SELECT b.ID, b.title, b.author, b.price, b.cover_image, c.name AS category, s.name AS supplier
                    FROM book b
                    LEFT JOIN category c ON b.category_ID = c.ID
                    LEFT JOIN supplier s ON b.supplier_ID = s.supplier_id
                    ORDER BY b.title ASC");
?>
<!doctype html>
<html>
<head>
  <title>Catalog</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
  <h1>Catalog</h1>
  <div class="row">
    <?php foreach($books as $b): ?>
      <div class="col-md-3 mb-4">
        <div class="card h-100">
          <?php if($b['cover_image']): ?>
            <img src="uploads/<?= htmlspecialchars($b['cover_image']) ?>" class="card-img-top">
          <?php endif; ?>
          <div class="card-body">
            <h5 class="card-title"><?= htmlspecialchars($b['title']) ?></h5>
            <p class="card-text"><?= htmlspecialchars($b['author']) ?></p>
            <p class="card-text"><strong>KES <?= number_format($b['price'],2) ?></strong></p>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>
</body>
</html>
