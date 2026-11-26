<?php
require_once 'config/db.php';
$pageTitle = "Registration";

// Must be logged in to register
if (!isset($_SESSION['user_id'])) {
    $_SESSION['redirect_after_login'] = 'registration.php';
    header("Location: login.php");
    exit;
}

$message = "";
$messageType = "";

// Handle form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $event_id = (int)$_POST['event_id'];
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $user_id = $_SESSION['user_id'];

    if ($event_id && $full_name && $email && $phone) {
        // prevent duplicate registration for same event
        $check = $conn->prepare("SELECT id FROM registrations WHERE user_id = ? AND event_id = ?");
        $check->bind_param("ii", $user_id, $event_id);
        $check->execute();
        $exists = $check->get_result()->num_rows > 0;

        if ($exists) {
            $message = "You are already registered for this event.";
            $messageType = "danger";
        } else {
            $stmt = $conn->prepare("INSERT INTO registrations (user_id, event_id, full_name, email, phone) VALUES (?,?,?,?,?)");
            $stmt->bind_param("iisss", $user_id, $event_id, $full_name, $email, $phone);
            if ($stmt->execute()) {
                $message = "You have successfully registered for the event!";
                $messageType = "success";
            } else {
                $message = "Something went wrong. Please try again.";
                $messageType = "danger";
            }
        }
    } else {
        $message = "Please fill in all fields.";
        $messageType = "danger";
    }
}

$events = $conn->query("SELECT * FROM events WHERE event_date >= CURDATE() ORDER BY event_date ASC");
$preselect = isset($_GET['event_id']) ? (int)$_GET['event_id'] : 0;

include 'includes/header.php';
?>

<div class="page-header">
  <div class="container">
    <h2>Event Registration</h2>
    <p>Select an event from the dropdown and fill in your details</p>
  </div>
</div>

<section class="section">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-7">

        <?php if ($message): ?>
          <div class="alert-college-<?php echo $messageType; ?> mb-4 auto-dismiss">
            <?php echo htmlspecialchars($message); ?>
          </div>
        <?php endif; ?>

        <div class="form-card">
          <form method="POST" class="needs-validation" novalidate>

            <div class="mb-3">
              <label class="form-label">Select Event <span class="text-danger">*</span></label>
              <select name="event_id" id="event_id" class="form-select" required>
                <option value="" selected disabled>-- Choose an event --</option>
                <?php while ($ev = $events->fetch_assoc()): ?>
                  <option value="<?php echo $ev['id']; ?>"
                    data-date="<?php echo date('d M Y', strtotime($ev['event_date'])); ?>"
                    data-venue="<?php echo htmlspecialchars($ev['venue']); ?>"
                    data-seats="<?php echo $ev['seats']; ?>"
                    <?php echo ($preselect == $ev['id']) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($ev['title']) . ' — ' . htmlspecialchars($ev['category']); ?>
                  </option>
                <?php endwhile; ?>
              </select>
              <div class="invalid-feedback">Please select an event.</div>
            </div>

            <div id="eventInfoBox" class="alert-college-success mb-3 <?php echo $preselect ? '' : 'd-none'; ?>">
              <div><i class="fa-solid fa-calendar-day me-1"></i> <span id="infoDate"></span></div>
              <div><i class="fa-solid fa-location-dot me-1"></i> <span id="infoVenue"></span></div>
              <div><i class="fa-solid fa-users me-1"></i> <span id="infoSeats"></span> seats available</div>
            </div>

            <div class="mb-3">
              <label class="form-label">Full Name <span class="text-danger">*</span></label>
              <input type="text" name="full_name" class="form-control" required
                value="<?php echo htmlspecialchars($_SESSION['user_name']); ?>">
              <div class="invalid-feedback">Please enter your full name.</div>
            </div>

            <div class="mb-3">
              <label class="form-label">Email <span class="text-danger">*</span></label>
              <input type="email" name="email" class="form-control" required
                value="<?php echo htmlspecialchars($_SESSION['user_email']); ?>">
              <div class="invalid-feedback">Please enter a valid email.</div>
            </div>

            <div class="mb-4">
              <label class="form-label">Phone Number <span class="text-danger">*</span></label>
              <input type="tel" name="phone" class="form-control" pattern="[0-9]{10}" placeholder="10 digit mobile number" required>
              <div class="invalid-feedback">Please enter a valid 10-digit phone number.</div>
            </div>

            <button type="submit" class="btn btn-gold w-100">Confirm Registration</button>
          </form>
        </div>

      </div>
    </div>
  </div>
</section>

<?php if ($preselect): ?>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    document.getElementById('event_id').dispatchEvent(new Event('change'));
  });
</script>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
