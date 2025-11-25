<?php
require_once 'functions.php'; // ensure $conn and esc() are available

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Read and validate inputs
    $username = !empty($_POST['name']) ? esc($_POST['name']) : null; // form field can be "name"
    $email    = !empty($_POST['email']) ? esc($_POST['email']) : null;
    $pass     = !empty($_POST['password']) ? $_POST['password'] : null;

    if (!$username || !$email || !$pass) {
        echo "<div class='alert alert-danger'>Username, email and password are required.</div>";
        return;
    }

    // Basic email format check
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<div class='alert alert-danger'>Invalid email address.</div>";
        return;
    }

    // Check for existing username or email
    $check = $conn->prepare("SELECT ID FROM `user` WHERE username = ? OR email = ? LIMIT 1");
    $check->bind_param('ss', $username, $email);
    $check->execute();
    $check->store_result();
    if ($check->num_rows > 0) {
        echo "<div class='alert alert-danger'>Username or email already in use.</div>";
        $check->close();
        return;
    }
    $check->close();

    // Hash password
    $password_hash = password_hash($pass, PASSWORD_DEFAULT);

    // Default flags for normal user
    $is_staff     = 0;
    $is_superuser = 0;

    // Insert into correct columns: username, email, password, is_staff, is_superuser
    $stmt = $conn->prepare(
        "INSERT INTO `user` (username, email, password, is_staff, is_superuser) VALUES (?,?,?,?,?)"
    );
    if (!$stmt) {
        echo "<div class='alert alert-danger'>DB prepare failed: " . htmlspecialchars($conn->error) . "</div>";
        return;
    }

    $stmt->bind_param('sssii', $username, $email, $password_hash, $is_staff, $is_superuser);

    if ($stmt->execute()) {
        echo "<div class='alert alert-success'>Registration successful. <a href='login.php'>Login</a></div>";
    } else {
        echo "<div class='alert alert-danger'>Registration failed: " . htmlspecialchars($stmt->error) . "</div>";
    }

    $stmt->close();
}
?>
<!doctype html>
<html>
<head>
  <title>Register</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'partials/header.php'; ?>
<div class="container mt-5">
  <h2>User Registration</h2>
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
    <button class="btn btn-primary">Register</button>
  </form>
</div>
<?php include 'partials/footer.php'; ?>
</body>
</html>
