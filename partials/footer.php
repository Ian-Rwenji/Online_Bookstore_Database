<?php
require_once 'functions.php';
?>
<footer class="bg-dark text-light mt-5 py-3">
  <div class="container text-center">
    <p>&copy; <?= date('Y') ?> Bookstore. All rights reserved.</p>

    <?php if (is_logged_in()): ?>
      <?php if (is_staff()): ?>
        <p><a href="admin/books.php" class="text-warning">⚙️ Admin Dashboard</a></p>
      <?php else: ?>
        <p><a href="orders.php" class="text-info">📦 My Orders</a></p>
      <?php endif; ?>
    <?php else: ?>
      <p><a href="login.php" class="text-info">Login</a> | <a href="register.php" class="text-info">Register</a></p>
    <?php endif; ?>
  </div>
</footer>
