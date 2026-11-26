<?php
require_once 'config/db.php';
$pageTitle = "Event Details";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $conn->prepare("SELECT * FROM events WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$event = $stmt->get_result()->fetch_assoc();

if (!$event) {
    header("Location: events.php");
    exit;
}

include 'includes/header.php';
?>

<div class="page-header">
  <div class="container">
    <h2><?php echo htmlspecialchars($event['title']); ?></h2>
    <p><span class="badge bg-warning text-dark"><?php echo htmlspecialchars($event['category']); ?></span></p>
  </div>
</div>

<section class="section">
  <div class="container">
    <div class="row g-5">
      <div class="col-md-8">
        <div class="event-img rounded mb-4 d-flex align-items-center justify-content-center text-white" style="height:280px;">
          <i class="fa-solid fa-champagne-glasses fa-3x"></i>
        </div>
        <h4>About This Event</h4>
        <p class="text-muted"><?php echo nl2br(htmlspecialchars($event['description'])); ?></p>
      </div>
      <div class="col-md-4">
        <div class="form-card">
          <h5 class="mb-3">Event Info</h5>
          <p class="event-meta"><i class="fa-solid fa-calendar-day"></i> <?php echo date('d M Y', strtotime($event['event_date'])); ?></p>
          <p class="event-meta"><i class="fa-solid fa-clock"></i> <?php echo date('h:i A', strtotime($event['event_time'])); ?></p>
          <p class="event-meta"><i class="fa-solid fa-location-dot"></i> <?php echo htmlspecialchars($event['venue']); ?></p>
          <p class="event-meta"><i class="fa-solid fa-users"></i> <?php echo (int)$event['seats']; ?> seats available</p>
          <a href="registration.php?event_id=<?php echo $event['id']; ?>" class="btn btn-gold w-100 mt-3">Register for This Event</a>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
