<?php
require_once "../db.php";
if (session_status() === PHP_SESSION_NONE) session_start();

// If admin logged in, go to dashboard
if (isset($_SESSION['admin_id'])) { header("Location: dashboard.php"); exit; }

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = trim($_POST['username'] ?? '');
  $password = $_POST['password'] ?? '';

  if ($username === '' || $password === '') {
    $error = "Enter username and password.";
  } else {
    $stmt = $mysqli->prepare("SELECT id, username, password FROM admins WHERE username = ?");
    $stmt->bind_param("s", $username);
    if ($stmt->execute()) {
      $res = $stmt->get_result();
      if ($row = $res->fetch_assoc()) {
        if (password_verify($password, $row['password'])) {
          $_SESSION['admin_id'] = (int)$row['id'];
          $_SESSION['admin_name'] = $row['username'];
          header("Location: dashboard.php"); exit;
        } else $error = "Invalid credentials.";
      } else $error = "Invalid credentials.";
    } else $error = "Login failed. Try again.";
    $stmt->close();
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login • Brew & Bites</title>
  <link rel="stylesheet" href="../../assets/css/styles.css">
</head>
<body>
  <main class="container" style="max-width:520px">
    <section class="section">
      <div class="card">
        <div class="card-body">
          <div class="badge">Admin</div>
          <h2 class="mt-12">Sign in to dashboard</h2>
          <?php if ($error): ?><div class="alert alert-danger mt-12"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
          <form class="form mt-16" method="post" action="login.php">
            <div>
              <label>Username</label>
              <input class="input" type="text" name="username" placeholder="admin" required value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>">
            </div>
            <div>
              <label>Password</label>
              <input class="input" type="password" name="password" placeholder="••••••••" required>
            </div>
            <div class="flex items-center gap-12 mt-16">
              <button class="btn btn-primary" type="submit">Login</button>
              <a class="btn" href="../index.php" style="background:var(--latte-200);border:1px solid var(--latte-300)">Back to site</a>
            </div>
          </form>
        </div>
      </div>
    </section>
  </main>
  <script src="../../assets/js/app.js"></script>
</body>
</html>
