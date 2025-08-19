<?php
require_once "db.php";
if (session_status() === PHP_SESSION_NONE) session_start();

// Initialize cart
if (!isset($_SESSION['cart'])) $_SESSION['cart'] = []; // cart[product_id] = ['id'=>...,'name'=>...,'price'=>...,'image'=>...,'quantity'=>...]

function find_product($mysqli, $product_id){
  $stmt = $mysqli->prepare("SELECT id, name, price, image FROM products WHERE id = ?");
  $stmt->bind_param("i", $product_id);
  $stmt->execute();
  $res = $stmt->get_result();
  $row = $res->fetch_assoc();
  $stmt->close();
  return $row ?: null;
}

// Handle actions
$action = $_POST['action'] ?? $_GET['action'] ?? '';
if ($action === 'add' && $_SERVER['REQUEST_METHOD']==='POST') {
  $pid = (int)($_POST['product_id'] ?? 0);
  $qty = max(1, (int)($_POST['quantity'] ?? 1));
  if ($pid > 0) {
    $p = find_product($mysqli, $pid);
    if ($p) {
      if (isset($_SESSION['cart'][$pid])) {
        $_SESSION['cart'][$pid]['quantity'] += $qty;
      } else {
        $_SESSION['cart'][$pid] = [
          'id' => (int)$p['id'],
          'name' => $p['name'],
          'price' => (float)$p['price'],
          'image' => $p['image'],
          'quantity' => $qty
        ];
      }
      $_SESSION['flash'] = "Added to cart: ".$p['name'];
    } else {
      $_SESSION['flash'] = "Product not found.";
    }
  }
  header("Location: cart.php"); exit;
}
if ($action === 'update' && $_SERVER['REQUEST_METHOD']==='POST') {
  foreach (($_POST['qty'] ?? []) as $pid => $qty) {
    $pid = (int)$pid; $qty = max(1, (int)$qty);
    if (isset($_SESSION['cart'][$pid])) {
      $_SESSION['cart'][$pid]['quantity'] = $qty;
    }
  }
  $_SESSION['flash'] = "Cart updated.";
  header("Location: cart.php"); exit;
}
if ($action === 'remove') {
  $pid = (int)($_GET['id'] ?? 0);
  if ($pid && isset($_SESSION['cart'][$pid])) {
    unset($_SESSION['cart'][$pid]);
    $_SESSION['flash'] = "Item removed.";
  }
  header("Location: cart.php"); exit;
}
if ($action === 'clear') {
  $_SESSION['cart'] = [];
  $_SESSION['flash'] = "Cart cleared.";
  header("Location: cart.php"); exit;
}

// Calculate totals
$cart = $_SESSION['cart'];
$subtotal = 0.0;
foreach ($cart as $item) $subtotal += $item['price'] * $item['quantity'];
$tax_rate = 0.05; // 5% GST example
$tax = $subtotal * $tax_rate;
$delivery = $subtotal > 499 ? 0 : 39;
$total = $subtotal + $tax + $delivery;

include "header.php";
?>
<section class="section">
  <div class="section-title">
    <h2>Your Cart</h2>
    <span class="section-sub">Review items before checkout</span>
  </div>

  <?php if (!empty($_SESSION['flash'])): ?>
    <div class="alert alert-success mt-12"><?php echo htmlspecialchars($_SESSION['flash']); unset($_SESSION['flash']); ?></div>
    <script> if (window.showToast) showToast('Cart updated'); </script>
  <?php endif; ?>

  <?php if (empty($cart)): ?>
    <div class="alert alert-info mt-16">Your cart is empty. Explore our <a href="menu.php" style="color:var(--accent);font-weight:700">menu</a>.</div>
  <?php else: ?>
    <form method="post" action="cart.php" class="mt-16">
      <input type="hidden" name="action" value="update">
      <table class="table">
        <thead>
          <tr>
            <th style="width:60px">#</th>
            <th>Item</th>
            <th style="width:120px">Price</th>
            <th style="width:160px">Qty</th>
            <th style="width:140px">Subtotal</th>
            <th style="width:80px"></th>
          </tr>
        </thead>
        <tbody>
          <?php $i=1; foreach ($cart as $pid => $it): ?>
            <tr>
              <td><?php echo $i++; ?></td>
              <td>
                <div class="flex items-center gap-12">
                  <img src="<?php echo htmlspecialchars($it['image'] ?: '../assets/img/coffee.jpg'); ?>" alt="" style="width:64px;height:64px;object-fit:cover;border-radius:8px;border:1px solid var(--latte-300)">
                  <div>
                    <div style="font-weight:800;color:var(--coffee-800)"><?php echo htmlspecialchars($it['name']); ?></div>
                    <div class="section-sub">ID: <?php echo (int)$it['id']; ?></div>
                  </div>
                </div>
              </td>
              <td>₹<?php echo number_format($it['price'], 2); ?></td>
              <td>
                <div class="flex items-center gap-8">
                  <button class="btn" type="button" data-qty="#q-<?php echo (int)$pid; ?>" data-step="dec" style="background:var(--latte-200);border:1px solid var(--latte-300)">-</button>
                  <input class="input" id="q-<?php echo (int)$pid; ?>" name="qty[<?php echo (int)$pid; ?>]" type="number" min="1" value="<?php echo (int)$it['quantity']; ?>" style="width:90px">
                  <button class="btn" type="button" data-qty="#q-<?php echo (int)$pid; ?>" data-step="inc" style="background:var(--latte-200);border:1px solid var(--latte-300)">+</button>
                </div>
              </td>
              <td>₹<?php echo number_format($it['price'] * $it['quantity'], 2); ?></td>
              <td><a class="btn" href="cart.php?action=remove&id=<?php echo (int)$pid; ?>" style="background:#fff;border:1px solid var(--latte-300);color:var(--danger)">Remove</a></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>

      <div class="flex justify-between mt-16">
        <div class="flex items-center gap-12">
          <a class="btn" href="menu.php" style="background:var(--latte-200);border:1px solid var(--latte-300)">Continue Shopping</a>
          <a class="btn" href="cart.php?action=clear" style="background:#fff;border:1px solid var(--latte-300);color:var(--danger)">Clear Cart</a>
        </div>
        <div style="min-width:320px">
          <div class="card">
            <div class="card-body">
              <div class="flex justify-between"><span>Subtotal</span><strong>₹<?php echo number_format($subtotal, 2); ?></strong></div>
              <div class="flex justify-between mt-8"><span>Tax (5%)</span><strong>₹<?php echo number_format($tax, 2); ?></strong></div>
              <div class="flex justify-between mt-8"><span>Delivery</span><strong><?php echo $delivery? "₹".number_format($delivery,2) : "Free"; ?></strong></div>
              <hr class="mt-12" style="border:none;border-top:1px solid var(--latte-300)">
              <div class="flex justify-between mt-12" style="font-size:18px"><span>Total</span><strong>₹<?php echo number_format($total, 2); ?></strong></div>
              <div class="flex items-center gap-12 mt-16">
                <button class="btn" type="submit" style="background:var(--latte-200);border:1px solid var(--latte-300)">Update Cart</button>
                <a class="btn btn-primary" href="checkout.php">Proceed to Checkout</a>
              </div>
              <div class="section-sub mt-8">Free delivery on orders above ₹499.</div>
            </div>
          </div>
        </div>
      </div>
    </form>
  <?php endif; ?>
</section>

<?php include "footer.php"; ?>
