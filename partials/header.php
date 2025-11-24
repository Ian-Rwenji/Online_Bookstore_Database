<?php
require_once 'functions.php';
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">📚 Bookstore</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
            data-bs-target="#navbarNav" aria-controls="navbarNav" 
            aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="catalog.php">Catalog</a></li>
        <li class="nav-item"><a class="nav-link" href="cart.php">Cart</a></li>

        <?php if (is_logged_in()): ?>
          <!-- Show Admin link only for staff -->
          <?php if (is_staff()): ?>
            <li class="nav-item"><a class="nav-link" href="admin/books.php">Admin</a></li>
          <?php endif; ?>

          <li class="nav-item"><a class="nav-link" href="orders.php">My Orders</a></li>
          <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
          <li class="nav-item"><a class="nav-link" href="register.php">Register</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
