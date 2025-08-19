<?php
require_once "db.php";
if (session_status() === PHP_SESSION_NONE) session_start();

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
  header("Location: index.php"); exit;
}

$errors = [];
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $password = $_POST['password'] ?? '';
  $confirm = $_POST['confirm_password'] ?? '';

  // Basic validations
  if ($name === '' || strlen($name) < 2) $errors[] = "Please enter a valid name.";
  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Please enter a valid email address.";
  if (strlen($password) < 6) $errors[] = "Password must be at least 6 characters.";
  if ($password !== $confirm) $errors[] = "Passwords do not match.";

  // Check duplicate email
  if (!$errors) {
    $stmt = $mysqli->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) $errors[] = "Email is already registered. Try logging in.";
    $stmt->close();
  }

  // Insert user
  if (!$errors) {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $mysqli->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $hash);
    if ($stmt->execute()) {
      $success = "Registration successful! Please login.";
      // Optionally auto-login:
      // $_SESSION['user_id'] = $stmt->insert_id; $_SESSION['user_name'] = $name; header("Location: index.php"); exit;
    } else {
      $errors[] = "Failed to register. Please try again.";
    }
    $stmt->close();
  }
}

include "header.php"; ?>

<div class="auth-center">
  <section class="section auth-card">
    <div class="auth-title-wrap">
      <h2 class="auth-title">Create an Account</h2>
      <p class="auth-sub">Join Brew & Bites for quick checkout and order tracking</p>
    </div>

    <?php if ($errors): ?>
      <div class="alert alert-danger mt-12">
        <strong>We found some issues:</strong>
        <ul style="margin:8px 0 0 18px">
          <?php foreach($errors as $e): ?>
            <li><?php echo htmlspecialchars($e); ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <?php if ($success): ?>
      <div class="alert alert-success mt-12">
        <?php echo htmlspecialchars($success); ?> <a href="login.php" style="margin-left:6px;color:var(--accent);font-weight:700">Login</a>
      </div>
    <?php endif; ?>

    <form class="form" method="post" action="register.php" data-toast="Registered successfully">
      <div class="form-group">
        <label>Full Name</label>
        <input class="input" type="text" name="name" placeholder="e.g., user123" value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" required>
      </div>
      <div class="form-group">
        <label>Email</label>
        <input class="input" type="email" name="email" placeholder="you@example.com" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
      </div>
      <div class="form-group">
        <label>Password</label>
        <input class="input" type="password" name="password" placeholder="Min 6 characters" required>
      </div>
      <div class="form-group">
        <label>Confirm Password</label>
        <input class="input" type="password" name="confirm_password" placeholder="Re-enter password" required>
      </div>

      <div class="auth-actions">
        <button class="btn btn-primary" type="submit">Create Account</button>
        <span class="section-sub">Already have an account? <a href="login.php" style="color:var(--accent);font-weight:700">Login</a></span>
      </div>
    </form>
  </section>
</div>

<?php include "footer.php"; ?>

