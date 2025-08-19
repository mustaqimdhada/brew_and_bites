<?php
if (session_status() === PHP_SESSION_NONE) session_start();
include "header.php";

$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
?>
<section class="section">
  <div class="card">
    <div class="card-body">
      <div class="badge">Order Confirmed</div>
      <h2 class="mt-12">Thank you for your order!</h2>
      <p class="mt-8">Your order has been placed successfully. We’ll start preparing it right away.</p>
      <?php if ($order_id): ?>
        <p class="mt-8">Your Order ID: <strong>#<?php echo $order_id; ?></strong></p>
      <?php endif; ?>
      <div class="flex items-center gap-12 mt-16">
        <a class="btn btn-primary" href="orders.php">View My Orders</a>
        <a class="btn" href="menu.php" style="background:var(--latte-200);border:1px solid var(--latte-300)">Continue Shopping</a>
      </div>
    </div>
  </div>
</section>
<?php include "footer.php"; ?>
