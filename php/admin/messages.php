<?php
require_once "../db.php";
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['admin_id'])) { header("Location: login.php"); exit; }

$messages = [];
$stmt = $mysqli->prepare("SELECT id, name, email, subject, message, created_at FROM messages ORDER BY id DESC");
$stmt->execute();
$res = $stmt->get_result();
while ($row = $res->fetch_assoc()) $messages[] = $row;
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Messages • Admin</title>
  <link rel="stylesheet" href="../../assets/css/styles.css">
</head>
<body>
  <main class="container">
    <div class="flex justify-between items-center">
      <h1 class="mt-0">Messages</h1>
      <div class="flex items-center gap-12">
        <a class="btn" href="dashboard.php" style="background:#fff;border:1px solid var(--latte-300)">Dashboard</a>
        <a class="btn" href="products.php" style="background:var(--latte-200);border:1px solid var(--latte-300)">Products</a>
        <a class="btn" href="orders.php" style="background:var(--latte-200);border:1px solid var(--latte-300)">Orders</a>
      </div>
    </div>

    <section class="section">
      <table class="table">
        <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Subject</th><th>Message</th><th>Date</th></tr></thead>
        <tbody>
          <?php foreach($messages as $m): ?>
            <tr>
              <td>#<?php echo (int)$m['id']; ?></td>
              <td><?php echo htmlspecialchars($m['name']); ?></td>
              <td><?php echo htmlspecialchars($m['email']); ?></td>
              <td><?php echo htmlspecialchars($m['subject']); ?></td>
              <td><?php echo nl2br(htmlspecialchars($m['message'])); ?></td>
              <td><?php echo htmlspecialchars(date("d M Y, h:i A", strtotime($m['created_at']))); ?></td>
            </tr>
          <?php endforeach; if (empty($messages)): ?>
            <tr><td colspan="6">No messages yet.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </section>
  </main>
  <script src="../../assets/js/app.js"></script>
</body>
</html>
