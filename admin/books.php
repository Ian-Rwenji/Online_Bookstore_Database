<?php
require_once '../functions.php';
if (!is_logged_in() || !current_user()['is_staff']) { die("Access denied"); }

$alerts = []; // collect success/error messages

// Helper: secure upload processing
function process_cover_upload($fieldName = 'cover', $uploadDir = '../uploads/') {
    if (empty($_FILES[$fieldName]['name'])) {
        return [null, null]; // no file uploaded
    }
    $file = $_FILES[$fieldName];

    // Basic errors from PHP
    if (!empty($file['error']) && $file['error'] !== UPLOAD_ERR_OK) {
        return [null, "Upload error code: " . $file['error']];
    }

    // Validate type using finfo for reliability
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime  = $finfo->file($file['tmp_name']) ?: $file['type'];
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif'];
    if (!isset($allowed[$mime])) {
        return [null, "Invalid file type. Only JPG, PNG, or GIF allowed."];
    }

    // Validate size (<= 2MB)
    if ($file['size'] > 2 * 1024 * 1024) {
        return [null, "File too large. Max size is 2MB."];
    }

    // Generate safe filename
    $ext = $allowed[$mime];
    $base = pathinfo($file['name'], PATHINFO_FILENAME);
    $safeBase = preg_replace('/[^A-Za-z0-9_\-]/', '_', $base);
    $filename = time() . '_' . $safeBase . '.' . $ext;

    // Ensure upload dir exists
    if (!is_dir($uploadDir)) {
        @mkdir($uploadDir, 0755, true);
    }

    $target = rtrim($uploadDir, '/') . '/' . $filename;
    if (!move_uploaded_file($file['tmp_name'], $target)) {
        return [null, "Failed to move uploaded file."];
    }

    return [$filename, null];
}

// Add book
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add') {
    // Read and validate required fields
    $title       = !empty($_POST['title']) ? esc($_POST['title']) : null;
    $author      = !empty($_POST['author']) ? esc($_POST['author']) : null;
    $price       = isset($_POST['price']) ? floatval($_POST['price']) : 0;
    $category_id = !empty($_POST['category_id']) ? intval($_POST['category_id']) : null;
    $supplier_id = !empty($_POST['supplier_id']) ? intval($_POST['supplier_id']) : null;

    // Guard against empty required values
    if ($title === null || $author === null || $category_id === null || $supplier_id === null) {
        $alerts[] = ['type' => 'danger', 'text' => 'Title, Author, Category, and Supplier are required.'];
        // Optional debug (remove after fixing):
        // var_dump($_POST);
        return;
    }

    // Handle cover upload (optional)
    // Expect a helper: function process_cover_upload($field, $targetDir): array { return [$filenameOrNull, $errorMessageOrNull]; }
    [$newCover, $uploadErr] = process_cover_upload('cover', __DIR__ . '/../uploads/');

    if ($uploadErr) {
        $alerts[] = ['type' => 'danger', 'text' => $uploadErr];
        return;
    }

    // Insert
    $stmt = $conn->prepare("INSERT INTO book (title, author, price, category_ID, supplier_ID, cover_image) VALUES (?,?,?,?,?,?)");
    $stmt->bind_param('ssdiis', $title, $author, $price, $category_id, $supplier_id, $newCover);

    if ($stmt->execute()) {
        $alerts[] = ['type' => 'success', 'text' => 'Book added successfully.'];
    } else {
        $alerts[] = ['type' => 'danger', 'text' => 'Failed to add book: ' . $conn->error];
    }
}



// Update book
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update') {
    $id          = intval($_POST['id']);
    $title       = !empty($_POST['title']) ? esc($_POST['title']) : null;
    $author      = !empty($_POST['author']) ? esc($_POST['author']) : null;
    $price       = isset($_POST['price']) ? floatval($_POST['price']) : 0;
    $category_id = !empty($_POST['category_id']) ? intval($_POST['category_id']) : null;
    $supplier_id = !empty($_POST['supplier_id']) ? intval($_POST['supplier_id']) : null;
    $existing    = $_POST['existing_cover'] ?? null;

    // Basic required field validation
    if ($title === null || $author === null || $category_id === null || $supplier_id === null) {
        echo "<div class='alert alert-danger'>Title, Author, Category, and Supplier are required.</div>";
        return;
    }

    // Handle cover upload (optional)
    $cover_image = $existing; // default to existing
    if (isset($_FILES['cover']) && $_FILES['cover']['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($_FILES['cover']['error'] === UPLOAD_ERR_OK) {
            $maxSize = 2 * 1024 * 1024; // 2MB
            if ($_FILES['cover']['size'] > $maxSize) {
                echo "<div class='alert alert-danger'>Cover image exceeds 2MB.</div>";
                return;
            }
            $allowed = ['jpg','jpeg','png','gif'];
            $ext = strtolower(pathinfo($_FILES['cover']['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, $allowed)) {
                echo "<div class='alert alert-danger'>Invalid image type. Allowed: JPG, PNG, GIF.</div>";
                return;
            }

            // Build safe filename and move
            $safeName = preg_replace('/[^a-zA-Z0-9_\-\.]/', '_', pathinfo($_FILES['cover']['name'], PATHINFO_FILENAME));
            $newName  = $safeName . '_' . time() . '.' . $ext;
            $targetDir = __DIR__ . '/../uploads/';
            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0755, true);
            }
            if (move_uploaded_file($_FILES['cover']['tmp_name'], $targetDir . $newName)) {
                $cover_image = $newName; // store filename in DB
            } else {
                echo "<div class='alert alert-danger'>Failed to save uploaded image.</div>";
                return;
            }
        } else {
            echo "<div class='alert alert-danger'>Upload error (code {$_FILES['cover']['error']}).</div>";
            return;
        }
    }

    // Update query
    $stmt = $conn->prepare("UPDATE book 
        SET title = ?, author = ?, price = ?, category_ID = ?, supplier_ID = ?, cover_image = ?
        WHERE ID = ?");

    $stmt->bind_param('ssdiisi', $title, $author, $price, $category_id, $supplier_id, $cover_image, $id);

    if ($stmt->execute()) {
        echo "<div class='alert alert-success'>Book updated successfully!</div>";
    } else {
        echo "<div class='alert alert-danger'>Error updating book: " . $conn->error . "</div>";
    }
}

// Delete book
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM book WHERE ID=?");
    $stmt->bind_param('i', $id);
    if ($stmt->execute()) {
        $alerts[] = ['type' => 'success', 'text' => 'Book deleted.'];
    } else {
        $alerts[] = ['type' => 'danger', 'text' => 'Failed to delete book.'];
    }
    // Avoid resubmission issues
    header("Location: books.php"); exit;
}

// Fetch books, categories, suppliers
$books = fetch_all("
    SELECT b.*, c.name AS category, s.name AS supplier
    FROM book b
    LEFT JOIN category c ON b.category_ID=c.ID
    LEFT JOIN supplier s ON b.supplier_ID=s.supplier_ID
    ORDER BY b.ID DESC
");
$categories = fetch_all("SELECT * FROM category ORDER BY name ASC");
$suppliers  = fetch_all("SELECT * FROM supplier ORDER BY name ASC");
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Manage Books</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
  <h1 class="mb-4">📚 Manage Books</h1>

  <?php foreach ($alerts as $a): ?>
    <div class="alert alert-<?= $a['type'] ?>"><?= htmlspecialchars($a['text']) ?></div>
  <?php endforeach; ?>

  <!-- Add Book -->
  <div class="card mb-4">
    <div class="card-header">Add New Book</div>
    <div class="card-body">
      <form method="post" enctype="multipart/form-data">
        <input type="hidden" name="action" value="add">

        <div class="row mb-3">
          <div class="col-md-6">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Author</label>
            <input type="text" name="author" class="form-control" required>
          </div>
        </div>

        <div class="row mb-3">
          <div class="col-md-4">
            <label class="form-label">Price (KES)</label>
            <input type="number" step="0.01" name="price" class="form-control" required>
          </div>

          <div class="col-md-4">
            <label class="form-label">Category</label>
            <!-- NAME FIXED: category_id -->
            <select name="category_id" class="form-select" required>
              <option value="">Select Category</option>
              <?php foreach($categories as $cat): ?>
                <option value="<?= $cat['ID'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="col-md-4">
            <label class="form-label">Supplier</label>
            <!-- NAME FIXED: supplier_id -->
            <select name="supplier_id" class="form-select" required>
              <option value="">Select Supplier</option>
              <?php foreach($suppliers as $sup): ?>
                <option value="<?= $sup['supplier_id'] ?>"><?= htmlspecialchars($sup['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label">Cover Image</label>
          <input type="file" name="cover" class="form-control" accept="image/*">
          <small class="text-muted">JPG/PNG/GIF, max 2MB.</small>
        </div>

        <button class="btn btn-success">Add Book</button>
      </form>
    </div>
  </div>

  <!-- Books table -->
  <h2 class="mb-3">Existing Books</h2>
  <table class="table table-bordered table-striped align-middle">
    <thead>
      <tr>
        <th>ID</th>
        <th>Cover</th>
        <th>Title</th>
        <th>Author</th>
        <th>Category</th>
        <th>Supplier</th>
        <th>Price (KES)</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach($books as $b): ?>
        <tr>
          <td><?= $b['ID'] ?></td>
          <td style="width:80px;">
            <?php if($b['cover_image']): ?>
              <img src="../uploads/<?= htmlspecialchars($b['cover_image']) ?>" width="60" class="rounded">
            <?php else: ?>
              <span class="text-muted">No Image</span>
            <?php endif; ?>
          </td>
          <td><?= htmlspecialchars($b['title']) ?></td>
          <td><?= htmlspecialchars($b['author']) ?></td>
          <td><?= htmlspecialchars($b['category']) ?></td>
          <td><?= htmlspecialchars($b['supplier']) ?></td>
          <td><?= number_format($b['price'],2) ?></td>
          <td>
            <button
              class="btn btn-sm btn-primary"
              data-bs-toggle="modal"
              data-bs-target="#editModal"
              data-id="<?= $b['ID'] ?>"
              data-title="<?= htmlspecialchars($b['title']) ?>"
              data-author="<?= htmlspecialchars($b['author']) ?>"
              data-price="<?= $b['price'] ?>"
              data-category="<?= $b['category_ID'] ?>"
              data-supplier="<?= $b['supplier_ID'] ?>"
              data-cover="<?= htmlspecialchars($b['cover_image']) ?>"
            >Edit</button>
            <a href="books.php?delete=<?= $b['ID'] ?>" class="btn btn-sm btn-danger"
               onclick="return confirm('Delete this book?')">Delete</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <form method="post" enctype="multipart/form-data" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Edit Book</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body">
        <input type="hidden" name="action" value="update">
        <input type="hidden" name="id" id="edit-id">
        <input type="hidden" name="existing_cover" id="edit-existing-cover">

        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">Title</label>
            <input type="text" name="title" id="edit-title" class="form-control" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Author</label>
            <input type="text" name="author" id="edit-author" class="form-control" required>
          </div>

          <div class="col-md-4">
            <label class="form-label">Price (KES)</label>
            <input type="number" step="0.01" name="price" id="edit-price" class="form-control" required>
          </div>

          <div class="col-md-4">
            <label class="form-label">Category</label>
            <!-- NAME FIXED: category_id -->
            <select name="category_id" id="edit-category" class="form-select" required>
              <?php foreach($categories as $cat): ?>
                <option value="<?= $cat['ID'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="col-md-4">
            <label class="form-label">Supplier</label>
            <!-- NAME FIXED: supplier_id -->
            <select name="supplier_id" id="edit-supplier" class="form-select" required>
              <?php foreach($suppliers as $sup): ?>
                <option value="<?= $sup['supplier_id'] ?>"><?= htmlspecialchars($sup['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="col-md-12">
            <label class="form-label">Replace Cover (optional)</label>
            <input type="file" name="cover" class="form-control" accept="image/*">
            <small class="text-muted" id="current-cover-note"></small>
          </div>
        </div>
      </div>

      <div class="modal-footer">
        <button class="btn btn-primary">Save changes</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Populate modal with row data
const editModal = document.getElementById('editModal');
editModal.addEventListener('show.bs.modal', event => {
  const button   = event.relatedTarget;
  const id       = button.getAttribute('data-id');
  const title    = button.getAttribute('data-title');
  const author   = button.getAttribute('data-author');
  const price    = button.getAttribute('data-price');
  const category = button.getAttribute('data-category');   // category_ID from row
  const supplier = button.getAttribute('data-supplier');   // supplier_ID from row
  const cover    = button.getAttribute('data-cover');

  document.getElementById('edit-id').value = id;
  document.getElementById('edit-title').value = title || '';
  document.getElementById('edit-author').value = author || '';
  document.getElementById('edit-price').value = price || '';
  // Match selects to the IDs
  document.getElementById('edit-category').value = category || '';
  document.getElementById('edit-supplier').value = supplier || '';
  document.getElementById('edit-existing-cover').value = cover || '';
  document.getElementById('current-cover-note').innerText =
    cover ? `Current cover: ${cover}` : 'No current cover image';
});
</script>
</body>
</html>