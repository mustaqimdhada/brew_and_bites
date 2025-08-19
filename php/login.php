<?php
require_once "db.php";
if (session_status() === PHP_SESSION_NONE) session_start();

if (isset($_SESSION['user_id'])) {
  header("Location: index.php"); exit;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = trim($_POST['email'] ?? '');
  $password = $_POST['password'] ?? '';

  if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
    $error = "Invalid credentials.";
  } else {
    $stmt = $mysqli->prepare("SELECT id, name, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    if ($stmt->execute()) {
      $res = $stmt->get_result();
      if ($row = $res->fetch_assoc()) {
        if (password_verify($password, $row['password'])) {
          $_SESSION['user_id'] = (int)$row['id'];
          $_SESSION['user_name'] = $row['name'];
          header("Location: index.php"); exit;
        } else {
          $error = "Incorrect email or password.";
        }
      } else {
        $error = "Incorrect email or password.";
      }
    } else {
      $error = "Login failed. Try again.";
    }
    $stmt->close();
  }
}

include "header.php";
?>
<div class="auth-center">
  <section class="section auth-card">
    <div class="auth-title-wrap">
      <h2 class="auth-title">Welcome back</h2>
      <p class="auth-sub">Login to continue your order</p>
    </div>

    <?php if ($error): ?>
      <div class="alert alert-danger mt-12"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form class="form" method="post" action="login.php" data-toast="Logged in">
      <div class="form-group">
        <label>Email</label>
        <input class="input" type="email" name="email" placeholder="you@example.com" required
               value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
      </div>

      <div class="form-group">
        <label>Password</label>
        <input class="input" type="password" name="password" placeholder="Your password" required>
      </div>

      <div class="auth-actions">
        <button class="btn btn-primary" type="submit">Login</button>
        <span class="section-sub">New here? <a href="register.php" style="color:var(--accent);font-weight:700">Create account</a></span>
      </div>
    </form>
  </section>
</div>

<?php include "footer.php"; ?>
