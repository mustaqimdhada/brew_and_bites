<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Brew & Bites Coffee</title>
  <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body>

<header>
  <nav class="navbar">
    <div class="logo">
      <a href="index.php">☕ Brew & Bites</a>
    </div>
    <ul class="nav-links">
      <li><a href="index.php">Home</a></li>
      <li><a href="menu.php">Menu</a></li>
      <li><a href="cart.php">Cart 🛒 
        <?php if (!empty($_SESSION['cart'])) { 
          echo "(".array_sum(array_column($_SESSION['cart'],'quantity')).")"; 
        } ?>
      </a></li>
      <li><a href="contact.php">Contact</a></li>
      <?php if(isset($_SESSION['user_id'])): ?>
          <li><a href="orders.php">My Orders</a></li>
          <li><a href="logout.php">Logout</a></li>
      <?php else: ?>
          <li><a href="login.php">Login</a></li>
          <li><a href="register.php">Register</a></li>
      <?php endif; ?>
    </ul>
  </nav>
</header>

<main class="container">
