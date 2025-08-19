<?php
require_once "../db.php";
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['admin_id'])) {
  header("Location: login.php");
  exit;
}

$valid_categories = ['Coffee','Desserts','Snacks'];
$flash = "";

// Get next smallest available ID
function getNextAvailableProductId($mysqli) {
  $result = $mysqli->query("
      SELECT t1.id + 1 AS next_id
      FROM products t1
      LEFT JOIN products t2 ON t1.id + 1 = t2.id
      WHERE t2.id IS NULL
      ORDER BY t1.id
      LIMIT 1
  ");
  if ($result && $row = $result->fetch_assoc()) {
    return (int)$row['next_id'];
  }
  $result = $mysqli->query("SELECT MAX(id) AS max_id FROM products");
  $row = $result->fetch_assoc();
  return ((int)$row['max_id']) + 1;
}

// Handle add
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add') {
  $name = trim($_POST['name'] ?? '');
  $category = $_POST['category'] ?? '';
  $price = (float)($_POST['price'] ?? 0);
  $image = trim($_POST['image'] ?? '');

  if ($name === '' || !in_array($category, $valid_categories) || $price <= 0) {
    $flash = "Please provide valid product details.";
  } else {
    $new_id = getNextAvailableProductId($mysqli);
    $stmt = $mysqli->prepare("INSERT INTO products (id, name, category, price, image) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issds", $new_id, $name, $category, $price, $image);
    if ($stmt->execute()) {
      $flash = "Product added with ID $new_id.";
    } else {
      $flash = "Could not add product.";
    }
    $stmt->close();
  }
}

// Handle delete
if (($_GET['action'] ?? '') === 'delete') {
  $id = (int)($_GET['id'] ?? 0);
  if ($id > 0) {
    $stmt = $mysqli->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    $flash = "Product deleted.";
  }
}

// Fetch products
$items = [];
$stmt = $mysqli->prepare("SELECT id, name, category, price, image FROM products ORDER BY id DESC");
$stmt->execute();
$res = $stmt->get_result();
while ($row = $res->fetch_assoc()) $items[] = $row;
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Products • Admin</title>
  <link rel="stylesheet" href="../../assets/css/styles.css" />
</head>
<body>
<main class="container">
  <div class="flex justify-between items-center">
    <h1 class="mt-0">Products</h1>
    <div class="flex items-center gap-12">
      <a class="btn" href="dashboard.php" style="background:#fff;border:1px solid var(--latte-300)">Dashboard</a>
      <a class="btn" href="orders.php" style="background:var(--latte-200);border:1px solid var(--latte-300)">Orders</a>
      <a class="btn" href="messages.php" style="background:var(--latte-200);border:1px solid var(--latte-300)">Messages</a>
    </div>
  </div>

  <?php if ($flash): ?>
    <div class="alert alert-success mt-12"><?php echo htmlspecialchars($flash); ?></div>
  <?php endif; ?>

  <section class="section">
    <div class="card">
      <div class="card-body">
        <h3 class="card-title">Add Product</h3>
        <form class="form mt-12" method="post" action="products.php">
          <input type="hidden" name="action" value="add" />
          <div class="form-row">
            <div>
              <label>Name</label>
              <input class="input" type="text" name="name" placeholder="Product name" required />
            </div>
            <div>
              <label>Category</label>
              <select class="input" name="category" required>
                <?php foreach($valid_categories as $c): ?>
                  <option value="<?php echo $c; ?>"><?php echo $c; ?></option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>
          <div class="form-row">
            <div>
              <label>Price (₹)</label>
              <input class="input" type="number" name="price" step="0.01" min="1" required />
            </div>
            <div>
              <label>Image URL/Path</label>
              <input class="input" type="text" name="image" placeholder="../assets/img/coffee.jpg" />
            </div>
          </div>
          <div class="mt-12">
            <button class="btn btn-primary" type="submit">Add Product</button>
          </div>
        </form>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="section-title">
      <h2>All Products</h2>
      <span class="section-sub">Manage your menu items</span>
    </div>
    <table class="table">
      <thead>
        <tr><th>ID</th><th>Image</th><th>Name</th><th>Category</th><th>Price</th><th></th></tr>
      </thead>
      <tbody>
        <?php foreach($items as $p): ?>
          <?php
            $img_path = $p['image'] ?: 'assets/img/coffee.jpg';
            $img_clean = ltrim($img_path, './'); // Remove ../ or ./
            $full_img = '../../' . $img_clean;
          ?>
          <tr>
            <td>#<?php echo (int)$p['id']; ?></td>
            <td>
              <img src="<?php echo htmlspecialchars($full_img); ?>" alt="product image"
                   style="width:48px;height:48px;object-fit:cover;border-radius:8px;border:1px solid var(--latte-300)">
            </td>
            <td><?php echo htmlspecialchars($p['name']); ?></td>
            <td><?php echo htmlspecialchars($p['category']); ?></td>
            <td>₹<?php echo number_format((float)$p['price'], 2); ?></td>
            <td>
              <a class="btn" href="products.php?action=delete&id=<?php echo (int)$p['id']; ?>"
                 style="background:#fff;border:1px solid var(--latte-300);color:var(--danger)">Delete</a>
            </td>
          </tr>
        <?php endforeach; if (empty($items)): ?>
          <tr><td colspan="6">No products yet. Add your first product above.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </section>
</main>
<script src="../../assets/js/app.js"></script>
</body>
</html>
