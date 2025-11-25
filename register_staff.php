<?php
require_once 'functions.php';

// Optional: protect with a secret key
$secret = "danish123";
if (!isset($_GET['key']) || $_GET['key'] !== $secret) {
    die("Access denied");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = esc($_POST['name']);
    $email = esc($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $role = 'staff'; // staff role

    $stmt = $conn->prepare("INSERT INTO user (username,email,password,is_superuser) VALUES (?,?,?,?)");
    $stmt->bind_param('ssss', $name, $email, $password, $role);
    if ($stmt->execute()) {
        echo "<div class='alert alert-success'>Staff account created. <a href='login.php'>Login</a></div>";
    } else {
        echo "<div class='alert alert-danger'>Failed to create staff account.</div>";
    }
}
?>
<!doctype html>
<html>
<head>
  <title>Register Staff</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'partials/header.php'; ?>
<div class="container mt-5">
  <h2>Staff Registration</h2>
  <form method="post">
    <div class="mb-3">
      <label>Name</label>
      <input type="text" name="name" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Email</label>
      <input type="email" name="email" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Password</label>
      <input type="password" name="password" class="form-control" required>
    </div>
    <button class="btn btn-danger">Register Staff</button>
  </form>
</div>
<?php include 'partials/footer.php'; ?>
</body>
</html>
