<?php
require_once "db.php";
if (session_status() === PHP_SESSION_NONE) session_start();

// Require login
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

// Ensure cart not empty
$cart = $_SESSION['cart'] ?? [];
if (empty($cart)) { header("Location: cart.php"); exit; }

// Totals
$subtotal = 0.0;
foreach ($cart as $it) $subtotal += $it['price'] * $it['quantity'];
$tax_rate = 0.05;
$tax = $subtotal * $tax_rate;
$delivery = $subtotal > 499 ? 0 : 39;
$total = $subtotal + $tax + $delivery;

$errors = [];
$order_id = null;

// Handle place order (Cash on Delivery demo)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name'] ?? '');
  $phone = trim($_POST['phone'] ?? '');
  $address = trim($_POST['address'] ?? '');
  $pincode = trim($_POST['pincode'] ?? '');
  $notes = trim($_POST['notes'] ?? '');
  $payment_method = "COD";

  if ($name === '' || strlen($name) < 2) $errors[] = "Enter a valid full name.";
  if (!preg_match('/^[0-9]{10}$/', $phone)) $errors[] = "Enter a valid 10-digit phone number.";
  if ($address === '' || strlen($address) < 6) $errors[] = "Enter a complete address.";
  if (!preg_match('/^[0-9]{5,6}$/', $pincode)) $errors[] = "Enter a valid pincode.";

  if (!$errors) {
    // Transaction: insert into orders then order_items
    $mysqli->begin_transaction();
    try {
      // orders: user_id, status, total_amount, tax, delivery, address fields, payment_method
      $stmt = $mysqli->prepare("INSERT INTO orders (user_id, status, subtotal, tax, delivery_fee, total_amount, customer_name, phone, address, pincode, notes, payment_method) VALUES (?, 'Pending', ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
      $uid = (int)$_SESSION['user_id'];
      $stmt->bind_param("iddddssssss", $uid, $subtotal, $tax, $delivery, $total, $name, $phone, $address, $pincode, $notes, $payment_method);
      if (!$stmt->execute()) throw new Exception("Order insert failed");
      $order_id = $stmt->insert_id;
      $stmt->close();

      // order_items
      $stmt = $mysqli->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
      foreach ($cart as $it) {
        $pid = (int)$it['id'];
        $qty = (int)$it['quantity'];
        $price = (float)$it['price'];
        $stmt->bind_param("iiid", $order_id, $pid, $qty, $price);
        if (!$stmt->execute()) throw new Exception("Order item insert failed");
      }
      $stmt->close();

      $mysqli->commit();
      // Clear cart and redirect
      $_SESSION['cart'] = [];
      header("Location: order_success.php?id=".(int)$order_id);
      exit;

    } catch (Exception $e) {
      $mysqli->rollback();
      $errors[] = "Could not place order. Please try again.";
    }
  }
}

include "header.php";
?>
<section class="section">
  <div class="section-title">
    <h2>Checkout</h2>
    <span class="section-sub">Almost there — confirm details and place order</span>
  </div>

  <?php if ($errors): ?>
    <div class="alert alert-danger mt-12">
      <strong>There were some issues:</strong>
      <ul style="margin:8px 0 0 18px">
        <?php foreach($errors as $e): ?><li><?php echo htmlspecialchars($e); ?></li><?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <div class="grid cols-3 mt-16">
    <div class="card" style="grid-column: span 2">
      <div class="card-body">
        <h3 class="card-title">Delivery Information</h3>
        <form class="form mt-12" method="post" action="checkout.php" data-toast="Order placed">
          <div class="form-row">
            <div>
              <label>Full Name</label>
              <input class="input" type="text" name="name" placeholder="e.g., Rahul Verma" required value="<?php echo htmlspecialchars($_POST['name'] ?? ($_SESSION['user_name'] ?? '')); ?>">
            </div>
            <div>
              <label>Phone</label>
              <input class="input" type="tel" name="phone" placeholder="10-digit number" required value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
            </div>
          </div>
          <div>
            <label>Address</label>
            <textarea class="input" name="address" rows="3" placeholder="House/Flat, Street, Area, City" required><?php echo htmlspecialchars($_POST['address'] ?? ''); ?></textarea>
          </div>
          <div class="form-row">
            <div>
              <label>Pincode</label>
              <input class="input" type="text" name="pincode" placeholder="e.g., 560001" required value="<?php echo htmlspecialchars($_POST['pincode'] ?? ''); ?>">
            </div>
            <div>
              <label>Payment Method</label>
              <input class="input" type="text" value="Cash on Delivery" disabled>
            </div>
          </div>
          <div>
            <label>Order Notes (optional)</label>
            <input class="input" type="text" name="notes" placeholder="Any special instructions?" value="<?php echo htmlspecialchars($_POST['notes'] ?? ''); ?>">
          </div>
          <div class="flex items-center gap-12 mt-16">
            <a class="btn" href="cart.php" style="background:var(--latte-200);border:1px solid var(--latte-300)">Back to Cart</a>
            <button class="btn btn-primary" type="submit">Place Order</button>
          </div>
        </form>
      </div>
    </div>

    <div class="card">
      <div class="card-body">
        <h3 class="card-title">Order Summary</h3>
        <div class="mt-12">
          <?php foreach($cart as $it): ?>
            <div class="flex justify-between mt-8">
              <div class="flex items-center gap-12">
                <img src="<?php echo htmlspecialchars($it['image'] ?: '../assets/img/coffee.jpg'); ?>" style="width:48px;height:48px;object-fit:cover;border-radius:8px;border:1px solid var(--latte-300)">
                <div><?php echo htmlspecialchars($it['name']); ?> × <?php echo (int)$it['quantity']; ?></div>
              </div>
              <div>₹<?php echo number_format($it['price'] * $it['quantity'], 2); ?></div>
            </div>
          <?php endforeach; ?>
        </div>
        <hr class="mt-12" style="border:none;border-top:1px solid var(--latte-300)">
        <div class="flex justify-between mt-8"><span>Subtotal</span><strong>₹<?php echo number_format($subtotal, 2); ?></strong></div>
        <div class="flex justify-between mt-8"><span>Tax (5%)</span><strong>₹<?php echo number_format($tax, 2); ?></strong></div>
        <div class="flex justify-between mt-8"><span>Delivery</span><strong><?php echo $delivery? "₹".number_format($delivery,2) : "Free"; ?></strong></div>
        <div class="flex justify-between mt-12" style="font-size:18px"><span>Total</span><strong>₹<?php echo number_format($total, 2); ?></strong></div>
        <div class="section-sub mt-8">COD available. Free delivery above ₹499.</div>
      </div>
    </div>
  </div>
</section>

<?php include "footer.php"; ?>
