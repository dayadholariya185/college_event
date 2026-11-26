<?php
require_once 'config/db.php';
$pageTitle = "Contact Us";

$message = "";
$messageType = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $msg = trim($_POST['message']);

    if ($name && $email && $subject && $msg) {
        $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, subject, message) VALUES (?,?,?,?)");
        $stmt->bind_param("ssss", $name, $email, $subject, $msg);
        if ($stmt->execute()) {
            $message = "Thank you! Your message has been sent successfully.";
            $messageType = "success";
        } else {
            $message = "Something went wrong. Please try again.";
            $messageType = "danger";
        }
    } else {
        $message = "Please fill in all fields.";
        $messageType = "danger";
    }
}

include 'includes/header.php';
?>
<div class="page-header">
  <div class="container">
    <h2>Contact Us</h2>
    <p>Have a question about an event? Send us a message.</p>
  </div>
</div>

<!--<section class="section">
  <div class="container">
    <div class="row g-5">
      <div class="col-md-5">
        <h4>Get In Touch</h4>
        <p class="text-muted">Reach out to the Student Events Cell for any queries about registration, schedules or venues.</p>
        <div class="info-card mb-3">
          <div class="icon-box"><i class="fa-solid fa-location-dot"></i></div>
          <h6>Address</h6> <p class="text-muted mb-0">Sunrise College Campus, College Road, Ahmedabad, Gujarat - 380001</p>
        </div>
        <div class="info-card mb-3"><div class="icon-box"><i class="fa-solid fa-phone"></i></div>
          <h6>Phone</h6>
          <p class="text-muted mb-0">+91 98765 43210</p>
        </div>
        <div class="info-card">
          <div class="icon-box"><i class="fa-solid fa-envelope"></i></div>
          <h6>Email</h6>
          <p class="text-muted mb-0">events@sunrisecollege.edu</p>
        </div>
      </div>-->
      <center>
      <div class="col-md-7">
        <?php if ($message): ?>
          <div class="alert-college-<?php echo $messageType; ?> mb-4 auto-dismiss"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>
        <div class="form-card">
          <form method="POST" class="needs-validation" novalidate>
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Your Name <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control" required>
                <div class="invalid-feedback">Please enter your name.</div>
              </div>
              <div class="col-md-6">
                <label class="form-label">Email <span class="text-danger">*</span></label>
                <input type="email" name="email" class="form-control" required>
                <div class="invalid-feedback">Please enter a valid email.</div>
              </div>
              <div class="col-12">
                <label class="form-label">Subject <span class="text-danger">*</span></label>
                <input type="text" name="subject" class="form-control" required>
                <div class="invalid-feedback">Please enter a subject.</div>
              </div>
              <div class="col-12">
                <label class="form-label">Message <span class="text-danger">*</span></label>
                <textarea name="message" rows="5" class="form-control" required></textarea>
                <div class="invalid-feedback">Please enter your message.</div>
              </div>
              <div class="col-12">
                <button type="submit" class="btn btn-gold w-100">Send Message</button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
        </center>
</section>
<?php include 'includes/footer.php'; ?>
