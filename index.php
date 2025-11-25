<?php
require_once 'functions.php';

// Handle search/filter
$search = esc($_GET['search'] ?? '');
$category_id = intval($_GET['category'] ?? 0);

$sql = "SELECT b.*, c.name AS category, s.name AS supplier,
               (SELECT AVG(r.rating) FROM review r WHERE r.book_ID=b.ID) AS avg_rating,
               (SELECT COUNT(*) FROM review r WHERE r.book_ID=b.ID) AS review_count
        FROM book b 
        LEFT JOIN category c ON b.category_ID=c.ID 
        LEFT JOIN supplier s ON b.supplier_ID=s.supplier_ID 
        WHERE 1";

if ($search) {
    $sql .= " AND (b.title LIKE '%$search%' OR b.author LIKE '%$search%')";
}
if ($category_id) {
    $sql .= " AND b.category_ID=$category_id";
}

$sql .= " ORDER BY b.ID DESC";
$books = fetch_all($sql);

// Fetch categories for dropdown
$categories = fetch_all("SELECT * FROM category ORDER BY name ASC");
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Garang Bookstore Catalog</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'partials/header.php'; ?>

<div class="container mt-4">
  <h1 class="mb-4">Available Books</h1>

  <!-- Search & Filter Form -->
  <form method="get" class="row mb-4">
    <div class="col-md-5">
      <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" 
             class="form-control" placeholder="Search by title or author">
    </div>
    <div class="col-md-4">
      <select name="category" class="form-select">
        <option value="">All Categories</option>
        <?php foreach($categories as $cat): ?>
          <option value="<?= $cat['ID'] ?>" <?= $category_id==$cat['ID']?'selected':'' ?>>
            <?= htmlspecialchars($cat['name']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-3">
      <button class="btn btn-primary w-100">Search</button>
    </div>
  </form>

  <!-- Book Cards -->
  <div class="row">
    <?php foreach($books as $b): ?>
      <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm">
          <img src="<?= $b['cover_image'] ? 'uploads/'.$b['cover_image'] : 'https://via.placeholder.com/300x400?text=No+Image' ?>" 
               class="card-img-top" alt="Book cover">
          <div class="card-body">
            <h5 class="card-title"><?= htmlspecialchars($b['title']) ?></h5>
            <p class="card-text text-muted">
              <?= htmlspecialchars($b['author']) ?> · <?= htmlspecialchars($b['category']) ?>
            </p>
            <!-- Ratings -->
            <?php if($b['avg_rating']): ?>
              <p>
                ⭐ <?= number_format($b['avg_rating'],1) ?>/5 
                (<?= $b['review_count'] ?> reviews)
              </p>
            <?php else: ?>
              <p class="text-muted">No ratings yet</p>
            <?php endif; ?>
            <p class="text-success fw-bold">KES <?= number_format($b['price'],2) ?></p>
            <a href="product.php?id=<?= $b['ID'] ?>" class="btn btn-primary">View Details</a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
    <?php if(!$books): ?>
      <p>No books found.</p>
    <?php endif; ?>
  </div>
</div>

<?php include 'partials/footer.php'; ?>
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
