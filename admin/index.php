<?php
require_once '../functions.php';
if(!is_logged_in() || !current_user()['is_staff']) { die("Access denied"); }
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
  <h1 class="mb-4">⚙️ Admin Dashboard</h1>
  <div class="list-group">
    <a href="books.php" class="list-group-item list-group-item-action">📚 Manage Books</a>
    <a href="orders.php" class="list-group-item list-group-item-action">🛒 Manage Orders</a>
    <a href="users.php" class="list-group-item list-group-item-action">👤 Manage Users</a>
  </div>
</div>
</body>
</html>
