<?php
require_once "db.php";
if (session_status() === PHP_SESSION_NONE) session_start();

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $subject = trim($_POST['subject'] ?? '');
  $message = trim($_POST['message'] ?? '');

  if ($name === '' || strlen($name) < 2) $errors[] = "Please enter a valid name.";
  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Please enter a valid email address.";
  if ($subject === '' || strlen($subject) < 3) $errors[] = "Please enter a subject.";
  if ($message === '' || strlen($message) < 5) $errors[] = "Please enter a detailed message.";

  if (!$errors) {
    $stmt = $mysqli->prepare("INSERT INTO messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
    if ($stmt) {
      $stmt->bind_param("ssss", $name, $email, $subject, $message);
      if ($stmt->execute()) {
        $success = true;
      } else {
        $errors[] = "Unable to save your message. Please try again.";
      }
      $stmt->close();
    } else {
      $errors[] = "Unable to process your message. Please try again later.";
    }
  }
} else {
  header("Location: contact.php"); exit;
}

include "header.php";
?>
<section class="section">
  <div class="section-title">
    <h2>Contact Status</h2>
    <span class="section-sub">We value every message</span>
  </div>

  <?php if ($success): ?>
    <div class="alert alert-success mt-16">
      Thank you, <?php echo htmlspecialchars($name); ?>. Your message has been received. We’ll get back to you shortly.
    </div>
    <div class="mt-16">
      <a class="btn btn-primary" href="index.php">Return to Home</a>
      <a class="btn" href="contact.php" style="background:var(--latte-200);border:1px solid var(--latte-300);margin-left:10px">Send Another</a>
    </div>
  <?php else: ?>
    <div class="alert alert-danger mt-16">
      We couldn’t submit your message:
      <ul style="margin:8px 0 0 18px">
        <?php foreach($errors as $e): ?><li><?php echo htmlspecialchars($e); ?></li><?php endforeach; ?>
      </ul>
    </div>
    <div class="mt-16">
      <a class="btn" href="contact.php" style="background:var(--latte-200);border:1px solid var(--latte-300)">Go Back</a>
    </div>
  <?php endif; ?>
</section>
<?php include "footer.php"; ?>
