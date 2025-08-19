<?php
require_once "db.php";
if (session_status() === PHP_SESSION_NONE) session_start();
include "header.php";

$valid_categories = ['Coffee','Desserts','Snacks'];
$category = $_GET['category'] ?? '';
$category = in_array($category, $valid_categories) ? $category : '';

$search = trim($_GET['q'] ?? '');
$min = isset($_GET['min']) ? floatval($_GET['min']) : null;
$max = isset($_GET['max']) ? floatval($_GET['max']) : null;

// Build dynamic query with safe bindings
$query = "SELECT id, name, category, price, image FROM products WHERE 1=1";
$params = [];
$types = "";

if ($category) {
  $query .= " AND category = ?";
  $params[] = $category;
  $types .= "s";
}
if ($search !== "") {
  $like = "%".$search."%";
  $query .= " AND (name LIKE ? OR category LIKE ?)";
  $params[] = $like; $types .= "s";
  $params[] = $like; $types .= "s";
}
if ($min !== null) {
  $query .= " AND price >= ?";
  $params[] = $min; $types .= "d";
}
if ($max !== null && $max > 0) {
  $query .= " AND price <= ?";
  $params[] = $max; $types .= "d";
}
$query .= " ORDER BY id DESC";

$stmt = $mysqli->prepare($query);
if ($params) {
  $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$res = $stmt->get_result();
$items = [];
while ($row = $res->fetch_assoc()) $items[] = $row;
$stmt->close();
?>

<section class="section">
  <div class="section-title">
    <h2>Our Menu</h2>
    <span class="section-sub">Fresh brews, sweet treats, and savory bites</span>
  </div>

  <form class="form" method="get" action="menu.php" style="margin-bottom:12px">
    <div class="form-row">
      <div>
        <label>Category</label>
        <select class="input" name="category">
          <option value="">All</option>
          <?php foreach($valid_categories as $c): ?>
            <option value="<?php echo $c; ?>" <?php echo $category===$c?'selected':''; ?>><?php echo $c; ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div>
        <label>Search</label>
        <input class="input" type="text" name="q" placeholder="e.g., Latte, Brownie, Sandwich" value="<?php echo htmlspecialchars($search); ?>">
      </div>
    </div>
    <div class="form-row">
      <div>
        <label>Min Price (₹)</label>
        <input class="input" type="number" name="min" step="0.01" value="<?php echo $min!==null? htmlspecialchars($min):''; ?>">
      </div>
      <div>
        <label>Max Price (₹)</label>
        <input class="input" type="number" name="max" step="0.01" value="<?php echo $max!==null? htmlspecialchars($max):''; ?>">
      </div>
    </div>
    <div class="flex items-center gap-12 mt-12">
      <button class="btn btn-primary" type="submit">Apply Filters</button>
      <a class="btn" href="menu.php" style="background:var(--latte-200);border:1px solid var(--latte-300)">Reset</a>
    </div>
  </form>

  <div class="grid cols-3 mt-16">
    <?php if (empty($items)): ?>
      <div class="alert alert-info">No items found. Try adjusting filters.</div>
    <?php else: ?>
      <?php foreach($items as $p): ?>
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
              <form action="cart.php" method="post" class="flex items-center gap-12">
                <input type="hidden" name="action" value="add">
                <input type="hidden" name="product_id" value="<?php echo (int)$p['id']; ?>">
                <div class="flex items-center gap-8">
                  <button class="btn" type="button" data-qty="#qty-<?php echo (int)$p['id']; ?>" data-step="dec" style="background:var(--latte-200);border:1px solid var(--latte-300)">-</button>
                  <input class="input" id="qty-<?php echo (int)$p['id']; ?>" style="width:80px" type="number" min="1" name="quantity" value="1" required>
                  <button class="btn" type="button" data-qty="#qty-<?php echo (int)$p['id']; ?>" data-step="inc" style="background:var(--latte-200);border:1px solid var(--latte-300)">+</button>
                </div>
                <button class="btn btn-primary" type="submit">Add to Cart</button>
              </form>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</section>

<?php include "footer.php"; ?>
