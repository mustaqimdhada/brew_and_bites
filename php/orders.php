<?php
require_once "db.php";
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

include "header.php";

$uid = (int)$_SESSION['user_id'];
// Fetch user orders
$orders = [];
$stmt = $mysqli->prepare("SELECT id, status, subtotal, tax, delivery_fee, total_amount, order_date FROM orders WHERE user_id = ? ORDER BY id DESC");
$stmt->bind_param("i", $uid);
$stmt->execute();
$res = $stmt->get_result();
while ($row = $res->fetch_assoc()) $orders[] = $row;
$stmt->close();

// Preload items by order in one query
$itemMap = []; // order_id => [items...]
if ($orders) {
  $ids = array_column($orders, 'id');
  $in = implode(',', array_fill(0, count($ids), '?'));
  $types = str_repeat('i', count($ids));
  $sql = "SELECT oi.order_id, oi.product_id, oi.quantity, oi.price, p.name, p.image FROM order_items oi JOIN products p ON p.id = oi.product_id WHERE oi.order_id IN ($in)";
  $stmt = $mysqli->prepare($sql);
  $stmt->bind_param($types, ...$ids);
  $stmt->execute();
  $res = $stmt->get_result();
  while ($r = $res->fetch_assoc()) {
    $oid = (int)$r['order_id'];
    if (!isset($itemMap[$oid])) $itemMap[$oid] = [];
    $itemMap[$oid][] = $r;
  }
  $stmt->close();
}

function status_badge($status){
  $colors = [
    'Pending' => 'var(--warning)',
    'Preparing' => 'var(--gold-500)',
    'Delivered' => 'var(--success)',
    'Cancelled' => 'var(--danger)'
  ];
  $color = $colors[$status] ?? 'var(--muted)';
  return '<span class="tag" style="border-color:'.$color.';color:'.$color.'">'.$status.'</span>';
}
?>

<section class="section">
  <div class="section-title">
    <h2>My Orders</h2>
    <span class="section-sub">Track status and review previous orders</span>
  </div>

  <?php if (empty($orders)): ?>
    <div class="alert alert-info mt-16">No orders yet. Explore our <a href="menu.php" style="color:var(--accent);font-weight:700">menu</a>.</div>
  <?php else: ?>
    <div class="grid cols-3">
      <?php foreach($orders as $o): ?>
        <div class="card">
          <div class="card-body">
            <div class="flex justify-between items-center">
              <div class="tag">Order #<?php echo (int)$o['id']; ?></div>
              <div><?php echo status_badge($o['status']); ?></div>
            </div>
            <div class="section-sub mt-8"><?php echo htmlspecialchars(date("d M Y, h:i A", strtotime($o['order_date']))); ?></div>

            <div class="mt-12">
              <?php foreach(($itemMap[$o['id']] ?? []) as $it): ?>
                <div class="flex justify-between mt-8">
                  <div class="flex items-center gap-12">
                    <img src="<?php echo htmlspecialchars($it['image'] ?: '../assets/img/coffee.jpg'); ?>" style="width:40px;height:40px;object-fit:cover;border-radius:8px;border:1px solid var(--latte-300)">
                    <div><?php echo htmlspecialchars($it['name']); ?> × <?php echo (int)$it['quantity']; ?></div>
                  </div>
                  <div>₹<?php echo number_format($it['price'] * $it['quantity'], 2); ?></div>
                </div>
              <?php endforeach; ?>
            </div>

            <hr class="mt-12" style="border:none;border-top:1px solid var(--latte-300)">
            <div class="flex justify-between mt-8"><span>Subtotal</span><strong>₹<?php echo number_format($o['subtotal'], 2); ?></strong></div>
            <div class="flex justify-between mt-8"><span>Tax</span><strong>₹<?php echo number_format($o['tax'], 2); ?></strong></div>
            <div class="flex justify-between mt-8"><span>Delivery</span><strong><?php echo $o['delivery_fee']? "₹".number_format($o['delivery_fee'],2):"Free"; ?></strong></div>
            <div class="flex justify-between mt-12" style="font-size:18px"><span>Total</span><strong>₹<?php echo number_format($o['total_amount'], 2); ?></strong></div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>

<?php include "footer.php"; ?>
