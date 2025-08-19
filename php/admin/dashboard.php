<?php
require_once "../db.php";
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['admin_id'])) { header("Location: login.php"); exit; }

// Stats queries
$totals = [
  'products' => 0, 'orders' => 0, 'revenue' => 0.0, 'users' => 0
];

$res = $mysqli->query("SELECT COUNT(*) c FROM products"); if ($res) { $totals['products'] = (int)$res->fetch_assoc()['c']; }
$res = $mysqli->query("SELECT COUNT(*) c, COALESCE(SUM(total_amount),0) s FROM orders"); if ($res) { $r=$res->fetch_assoc(); $totals['orders']=(int)$r['c']; $totals['revenue']=(float)$r['s']; }
$res = $mysqli->query("SELECT COUNT(*) c FROM users"); if ($res) { $totals['users'] = (int)$res->fetch_assoc()['c']; }

// Recent orders
$recent = [];
$stmt = $mysqli->prepare("SELECT id, user_id, status, total_amount, order_date FROM orders ORDER BY id DESC LIMIT 8");
$stmt->execute();
$rs = $stmt->get_result();
while ($row = $rs->fetch_assoc()) $recent[] = $row;
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard • Brew & Bites</title>
  <link rel="stylesheet" href="../../assets/css/styles.css">
  <div class="admin-topbar">
  <a class="btn-logout" href="logout.php">Logout</a>
</div>

</head>
<body>
  <main class="container">
    <div class="flex justify-between items-center">
      <h1 class="mt-0">Dashboard</h1>
      <div class="flex items-center gap-12">
        <span class="tag">Hello, <?php echo htmlspecialchars($_SESSION['admin_name'] ?? 'Admin'); ?></span>
        <a class="btn" href="products.php" style="background:var(--latte-200);border:1px solid var(--latte-300)">Manage Products</a>
        <a class="btn" href="orders.php" style="background:var(--latte-200);border:1px solid var(--latte-300)">Manage Orders</a>
        <a class="btn" href="messages.php" style="background:var(--latte-200);border:1px solid var(--latte-300)">Messages</a>
        <a class="btn" href="../index.php" style="background:#fff;border:1px solid var(--latte-300)">Visit Site</a>
      </div>
    </div>

    <section class="section">
      <div class="grid cols-4">
        <div class="card"><div class="card-body"><div class="tag">Products</div><h2 class="mt-8"><?php echo $totals['products']; ?></h2></div></div>
        <div class="card"><div class="card-body"><div class="tag">Orders</div><h2 class="mt-8"><?php echo $totals['orders']; ?></h2></div></div>
        <div class="card"><div class="card-body"><div class="tag">Revenue</div><h2 class="mt-8">₹<?php echo number_format($totals['revenue'],2); ?></h2></div></div>
        <div class="card"><div class="card-body"><div class="tag">Users</div><h2 class="mt-8"><?php echo $totals['users']; ?></h2></div></div>
      </div>
    </section>

    <section class="section">
      <div class="section-title">
        <h2>Recent Orders</h2>
        <span class="section-sub">Latest 8 orders by customers</span>
      </div>
      <table class="table">
        <thead>
          <tr><th>ID</th><th>User ID</th><th>Status</th><th>Total</th><th>Date</th><th></th></tr>
        </thead>
        <tbody>
          <?php foreach($recent as $o): ?>
            <tr>
              <td>#<?php echo (int)$o['id']; ?></td>
              <td><?php echo (int)$o['user_id']; ?></td>
              <td><?php echo htmlspecialchars($o['status']); ?></td>
              <td>₹<?php echo number_format($o['total_amount'],2); ?></td>
              <td><?php echo htmlspecialchars(date("d M Y, h:i A", strtotime($o['order_date']))); ?></td>
              <td><a class="btn" href="orders.php?view=<?php echo (int)$o['id']; ?>" style="background:var(--latte-200);border:1px solid var(--latte-300)">View</a></td>
            </tr>
          <?php endforeach; if(empty($recent)): ?>
            <tr><td colspan="6">No orders yet.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </section>
  </main>
  <script src="../../assets/js/app.js"></script>
</body>
</html>
