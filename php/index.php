<?php
require_once "db.php";
include "header.php";

// Fetch 6 newest products (optional; page still works if table empty)
$products = [];
$stmt = $mysqli->prepare("SELECT id, name, category, price, image FROM products ORDER BY id DESC LIMIT 6");
if ($stmt && $stmt->execute()) {
    $res = $stmt->get_result();
    while ($row = $res->fetch_assoc()) $products[] = $row;
}
?>
<section class="hero">
  <div class="hero-content">
    <span class="badge">Freshly Brewed • Daily Roasts</span>
    <h1>Wake up your senses with every sip</h1>
    <p>Artisan coffee, decadent desserts, and hearty snacks crafted to delight. Order now and enjoy café vibes at home.</p>
    <div class="cta-row">
      <a class="btn btn-primary" href="menu.php">Explore Menu</a>
      <a class="btn btn-ghost" href="contact.php">Contact Us</a>
    </div>
  </div>
</section>

<section class="section">
  <div class="section-title">
    <h2>Featured Categories</h2>
    <span class="section-sub">Curated picks for every mood</span>
  </div>
  <div class="grid cols-3">
    <a class="card" href="menu.php?category=Coffee" style="text-decoration:none;color:inherit">
      <div class="card-media"><img src="../assets/img/coffee.jpg" alt="Coffee"></div>
      <div class="card-body">
        <h3 class="card-title">Coffee</h3>
        <div class="card-meta"><span>Espresso | Latte | Cappuccino</span><span class="badge-cat">Hot & Iced</span></div>
      </div>
    </a>
    <a class="card" href="menu.php?category=Desserts" style="text-decoration:none;color:inherit">
      <div class="card-media"><img src="../assets/img/desserts.jpg" alt="Desserts"></div>
      <div class="card-body">
        <h3 class="card-title">Desserts</h3>
        <div class="card-meta"><span>Cakes | Brownies | Muffins</span><span class="badge-cat">Sweet Bites</span></div>
      </div>
    </a>
    <a class="card" href="menu.php?category=Snacks" style="text-decoration:none;color:inherit">
      <div class="card-media"><img src="../assets/img/snacks.jpg" alt="Snacks"></div>
      <div class="card-body">
        <h3 class="card-title">Snacks</h3>
        <div class="card-meta"><span>Sandwiches | Wraps | Sides</span><span class="badge-cat">Savory</span></div>
      </div>
    </a>
  </div>
</section>

<section class="section">
  <div class="section-title">
    <h2>New & Popular</h2>
    <span class="section-sub">Hand‑picked just for today</span>
  </div>
  <div class="grid cols-3">
    <?php if (!empty($products)): ?>
      <?php foreach($products as $p): ?>
        <div class="card">
          <div class="card-media">
            <img src="<?php echo htmlspecialchars($p['image'] ?: '../assets/img/coffee.jpg'); ?>" alt="<?php echo htmlspecialchars($p['name']); ?>">
          </div>
          <div class="card-body">
            <h3 class="card-title"><?php echo htmlspecialchars($p['name']); ?></h3>
            <div class="card-meta">
              <span class="badge-cat"><?php echo htmlspecialchars($p['category']); ?></span>
              <span class="price">₹<?php echo number_format((float)$p['price'], 2); ?></span>
            </div>
            <div class="actions">
              <form action="cart.php" method="post" class="flex gap-8" style="align-items:center">
                <input type="hidden" name="action" value="add">
                <input type="hidden" name="product_id" value="<?php echo (int)$p['id']; ?>">
                <button class="btn btn-primary" type="submit">Add to Cart</button>
                <a class="btn" style="background:var(--latte-200);border:1px solid var(--latte-300)" href="menu.php?category=<?php echo urlencode($p['category']); ?>">View Category</a>
              </form>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <!-- Static promos if no products yet -->
      <div class="card">
        <div class="card-media"><img src="../assets/img/coffee.jpg" alt="Signature Latte"></div>
        <div class="card-body">
          <h3 class="card-title">Signature Latte</h3>
          <div class="card-meta"><span class="badge-cat">Coffee</span><span class="price">₹179.00</span></div>
          <div class="actions"><a class="btn btn-primary" href="menu.php?category=Coffee">Order Now</a></div>
        </div>
      </div>
      <div class="card">
        <div class="card-media"><img src="../assets/img/desserts.jpg" alt="Choco Lava Cake"></div>
        <div class="card-body">
          <h3 class="card-title">Choco Lava Cake</h3>
          <div class="card-meta"><span class="badge-cat">Desserts</span><span class="price">₹149.00</span></div>
          <div class="actions"><a class="btn btn-primary" href="menu.php?category=Desserts">Order Now</a></div>
        </div>
      </div>
      <div class="card">
        <div class="card-media"><img src="../assets/img/snacks.jpg" alt="Grilled Paneer Sandwich"></div>
        <div class="card-body">
          <h3 class="card-title">Grilled Paneer Sandwich</h3>
          <div class="card-meta"><span class="badge-cat">Snacks</span><span class="price">₹199.00</span></div>
          <div class="actions"><a class="btn btn-primary" href="menu.php?category=Snacks">Order Now</a></div>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php include "footer.php"; ?>
