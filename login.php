<?php
require_once 'functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = esc($_POST['email']);
    $password = $_POST['password'];

    // Fetch user by email
    $user = fetch_one("SELECT * FROM user WHERE email='$email'");

    if ($user && password_verify($password, $user['password'])) {
        // Store session basics
        $_SESSION['user_id'] = $user['ID'];

        // Handle both schema styles:
        // Case 1: ENUM 'role' column
        if (isset($user['role'])) {
            $_SESSION['role'] = $user['role']; // 'user' or 'staff'
        }
        // Case 2: tinyint is_staff column
        elseif (isset($user['is_staff'])) {
            $_SESSION['role'] = $user['is_staff'] == 1 ? 'staff' : 'user';
        } else {
            $_SESSION['role'] = 'user'; // fallback
        }

        // Redirect based on role
        if ($_SESSION['role'] === 'staff') {
            header("Location: admin/books.php");
        } else {
            header("Location: index.php");
        }
        exit;
    } else {
        echo "<div class='alert alert-danger'>Invalid credentials.</div>";
    }
}
?>
<!doctype html>
<html>
<head>
  <title>Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'partials/header.php'; ?>
<div class="container mt-5">
  <h2>Login</h2>
  <form method="post">
    <div class="mb-3">
      <label>Email</label>
      <input type="email" name="email" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Password</label>
      <input type="password" name="password" class="form-control" required>
    </div>
    <button class="btn btn-primary">Login</button>
  </form>
</div>
<?php include 'partials/footer.php'; ?>
</body>
</html>
