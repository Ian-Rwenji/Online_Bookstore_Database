<?php
require_once '../functions.php';
if(!is_logged_in() || !current_user()['is_staff']) { die("Access denied"); }

$users = fetch_all("SELECT * FROM user ORDER BY created_at DESC");
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Admin - Users</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
  <h2>👤 Manage Users</h2>
  <table class="table table-bordered table-striped">
    <thead><tr><th>ID</th><th>Username</th><th>Email</th><th>Staff</th><th>Superuser</th><th>Date</th></tr></thead>
    <tbody>
      <?php foreach($users as $u): ?>
        <tr>
          <td><?= $u['ID'] ?></td>
          <td><?= htmlspecialchars($u['username']) ?></td>
          <td><?= htmlspecialchars($u['email']) ?></td>
          <td><?= $u['is_staff'] ? '✅' : '❌' ?></td>
          <td><?= $u['is_superuser'] ? '✅' : '❌' ?></td>
          <td><?= $u['created_at'] ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
</body>
</html>
