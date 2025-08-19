<?php
if (session_status() === PHP_SESSION_NONE) session_start();
include "header.php";

// Prefill if user logged in
$name_prefill = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : '';
$email_prefill = ""; // will be filled if you store user email in session later
?>
<section class="section">
  <div class="section-title">
    <h2>Contact Us</h2>
    
  </div>

  <div class="grid cols-3 mt-16">
    <div class="card" style="grid-column: span 2">
      <div class="card-body">
        <h3 class="card-title">Send a message</h3>
        <form class="form mt-12" method="post" action="contact_submit.php" data-toast="Message sent">
          <div class="form-row">
            <div>
              <label>Full Name</label>
              <input class="input" type="text" name="name" placeholder="e.g., Aisha Khan" required value="<?php echo htmlspecialchars($name_prefill); ?>">
            </div>
            <div>
              <label>Email</label>
              <input class="input" type="email" name="email" placeholder="you@example.com" required value="<?php echo htmlspecialchars($email_prefill); ?>">
            </div>
          </div>
          <div>
            <label>Subject</label>
            <input class="input" type="text" name="subject" placeholder="What is this about?" required>
          </div>
          <div>
            <label>Message</label>
            <textarea class="input" name="message" rows="5" placeholder="Write your message here..." required></textarea>
          </div>
          <div class="flex items-center gap-12 mt-16">
            <button class="btn btn-primary" type="submit">Send Message</button>
            <span class="section-sub">We usually respond within a few hours.</span>
          </div>
        </form>
      </div>
    </div>

    <div class="card">
      <div class="card-body">
        <h3 class="card-title">Cafe Info</h3>
        <div class="mt-12">
          <div class="flex items-center gap-12 mt-8">
            <span class="tag">Email</span>
            <div><a href="mailto:md.mustaqimdhada.0786@gmail.com">md.mustaqimdhada.0786@gmail.com</a></div>
          </div>
          <div class="flex items-center gap-12 mt-8">
            <span class="tag">Phone</span>
            <div>+91-915**-***84</div>
          </div>
          <div class="flex items-center gap-12 mt-8">
            <span class="tag">Hours</span>
            <div>Mon–Sun, 8:00 AM – 10:00 PM</div>
          </div>
          <div class="flex items-center gap-12 mt-8">
            <span class="tag">Location</span>
            <div>ANITS, Visakhapatnam</div>
          </div>
          <div class="flex items-center gap-12 mt-8">
            <span class="tag">Linkedin</span>
            <div><a href="https://www.linkedin.com/in/mustaqimdhada" target="_blank">mustaqimdhada</a></div>
          </div>
          <div class="flex items-center gap-12 mt-8">
            <span class="tag">github</span>
            <div><a href="https://github.com/mustaqimdhada" target="_blank">mustaqimdhada</a></div>
          </div>
          <br><hr>
          <span class="section-sub">Questions, feedback, or special requests? We’re listening.</span>
          <br>
          <span class="section-sub">Feel free to contact us.</span>
    </div>
  </div>
</section>
<?php include "footer.php"; ?>
