<?php
require_once "../db.php";
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['admin_id'])) { header("Location: login.php"); exit; }

$flash = "";

// Update status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update_status') {
  $id = (int)($_POST['order_id'] ?? 0);
  $status = $_POST['status'] ?? 'Pending';
  $valid = ['Pending','Preparing','Delivered','Cancelled'];
  if ($id > 0 && in_array($status, $valid)) {
    $stmt = $mysqli->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $id);
    $stmt->execute();
    $stmt->close();
    $flash = "Order #$id updated to $status.";
  } else {
    $flash = "Invalid status or order id.";
  }
}

// View single order?
$viewId = isset($_GET['view']) ? (int)$_GET['view'] : 0;

if ($viewId) {
  // Fetch order
  $stmt = $mysqli->prepare("SELECT id, user_id, status, subtotal, tax, delivery_fee, total_amount, customer_name, phone, address, pincode, notes, order_date FROM orders WHERE id = ?");
  $stmt->bind_param("i", $viewId);
  $stmt->execute(); $res = $stmt->get_result();
  $order = $res->fetch_assoc();
  $stmt->close();

  // Items
  $items = [];
  if ($order) {
    $stmt = $mysqli->prepare("SELECT oi.product_id, oi.quantity, oi.price, p.name, p.image FROM order_items oi JOIN products p ON p.id = oi.product_id WHERE oi.order_id = ?");
    $stmt->bind_param("i", $viewId);
    $stmt->execute(); $rs = $stmt->get_result();
    while ($r = $rs->fetch_assoc()) $items[] = $r;
    $stmt->close();
  }
} else {
  // Fetch all orders
  $orders = [];
  $stmt = $mysqli->prepare("SELECT id, user_id, status, total_amount, order_date FROM orders ORDER BY id DESC");
  $stmt->execute();
  $rs = $stmt->get_result();
  while ($row = $rs->fetch_assoc()) $orders[] = $row;
  $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Orders • Admin</title>
  <link rel="stylesheet" href="../../assets/css/styles.css">
</head>
<body>
  <main class="container">
    <div class="flex justify-between items-center">
      <h1 class="mt-0">Orders</h1>
      <div class="flex items-center gap-12">
        <a class="btn" href="dashboard.php" style="background:#fff;border:1px solid var(--latte-300)">Dashboard</a>
        <a class="btn" href="products.php" style="background:var(--latte-200);border:1px solid var(--latte-300)">Products</a>
        <a class="btn" href="messages.php" style="background:var(--latte-200);border:1px solid var(--latte-300)">Messages</a>
      </div>
    </div>

    <?php if ($flash): ?><div class="alert alert-success mt-12"><?php echo htmlspecialchars($flash); ?></div><?php endif; ?>

    <?php if ($viewId && !empty($order)): ?>
      <section class="section">
        <div class="card">
          <div class="card-body">
            <div class="flex justify-between items-center">
              <div class="tag">Order #<?php echo (int)$order['id']; ?></div>
              <div class="section-sub"><?php echo htmlspecialchars(date("d M Y, h:i A", strtotime($order['order_date']))); ?></div>
            </div>
            <div class="mt-12">
              <div class="grid cols-3">
                <div class="card"><div class="card-body"><div class="tag">Customer</div><div class="mt-8"><?php echo htmlspecialchars($order['customer_name']); ?><br><?php echo htmlspecialchars($order['phone']); ?></div></div></div>
                <div class="card"><div class="card-body"><div class="tag">Address</div><div class="mt-8"><?php echo nl2br(htmlspecialchars($order['address'])); ?><br>Pincode: <?php echo htmlspecialchars($order['pincode']); ?></div></div></div>
                <div class="card"><div class="card-body"><div class="tag">Totals</div><div class="mt-8">Subtotal: ₹<?php echo number_format($order['subtotal'],2); ?><br>Tax: ₹<?php echo number_format($order['tax'],2); ?><br>Delivery: <?php echo $order['delivery_fee']? "₹".number_format($order['delivery_fee'],2):"Free"; ?><br><strong>Total: ₹<?php echo number_format($order['total_amount'],2); ?></strong></div></div></div>
              </div>
              <?php if ($order['notes']): ?><div class="mt-12"><span class="tag">Notes</span> <span class="section-sub"><?php echo htmlspecialchars($order['notes']); ?></span></div><?php endif; ?>
              <h3 class="mt-16">Items</h3>
              <table class="table mt-8">
                <thead><tr><th>Product</th><th>Qty</th><th>Price</th><th>Line Total</th></tr></thead>
                <tbody>
                  <?php foreach($items as $it): ?>
                    <?php
                      // Fix image path similarly: remove ../ or ./ and prefix ../../
                      $img_path = $it['image'] ?: 'assets/img/coffee.jpg';
                      $img_clean = ltrim($img_path, './');
                      $full_img = '../../' . $img_clean;
                    ?>
                    <tr>
                      <td class="flex items-center gap-12">
                        <img src="<?php echo htmlspecialchars($full_img); ?>" style="width:40px;height:40px;object-fit:cover;border-radius:8px;border:1px solid var(--latte-300)" alt="Product Image">
                        <?php echo htmlspecialchars($it['name']); ?>
                      </td>
                      <td><?php echo (int)$it['quantity']; ?></td>
                      <td>₹<?php echo number_format($it['price'],2); ?></td>
                      <td>₹<?php echo number_format($it['price'] * $it['quantity'],2); ?></td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>

              <form class="form mt-16" method="post" action="orders.php?view=<?php echo (int)$order['id']; ?>">
                <input type="hidden" name="action" value="update_status">
                <input type="hidden" name="order_id" value="<?php echo (int)$order['id']; ?>">
                <div class="form-row">
                  <div>
                    <label>Update Status</label>
                    <select class="input" name="status">
                      <?php foreach(['Pending','Preparing','Delivered','Cancelled'] as $st): ?>
                        <option value="<?php echo $st; ?>" <?php echo $st===$order['status']?'selected':''; ?>><?php echo $st; ?></option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                  <div style="align-self:end">
                    <button class="btn btn-primary" type="submit">Save</button>
                    <a class="btn" href="orders.php" style="background:var(--latte-200);border:1px solid var(--latte-300);margin-left:8px">Back</a>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </section>
    <?php else: ?>
      <section class="section">
        <table class="table">
          <thead><tr><th>ID</th><th>User ID</th><th>Status</th><th>Total</th><th>Date</th><th></th></tr></thead>
          <tbody>
            <?php foreach(($orders ?? []) as $o): ?>
              <tr>
                <td>#<?php echo (int)$o['id']; ?></td>
                <td><?php echo (int)$o['user_id']; ?></td>
                <td><?php echo htmlspecialchars($o['status']); ?></td>
                <td>₹<?php echo number_format($o['total_amount'],2); ?></td>
                <td><?php echo htmlspecialchars(date("d M Y, h:i A", strtotime($o['order_date']))); ?></td>
                <td><a class="btn" href="orders.php?view=<?php echo (int)$o['id']; ?>" style="background:var(--latte-200);border:1px solid var(--latte-300)">Manage</a></td>
              </tr>
            <?php endforeach; if (empty($orders)): ?>
              <tr><td colspan="6">No orders yet.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </section>
    <?php endif; ?>
  </main>
  <script src="../../assets/js/app.js"></script>
</body>
</html>
