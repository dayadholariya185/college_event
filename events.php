<?php
require_once 'config/db.php';
$pageTitle = "Events";
include 'includes/header.php';

$category = isset($_GET['category']) ? trim($_GET['category']) : '';

if ($category !== '') {
    $stmt = $conn->prepare("SELECT * FROM events WHERE category = ? ORDER BY event_date ASC");
    $stmt->bind_param("s", $category);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query("SELECT * FROM events ORDER BY event_date ASC");
}
?>

<div class="page-header">
  <div class="container d-flex justify-content-between align-items-center flex-wrap gap-3">
    <div>
      <h2>All Events</h2>
      <p>Explore everything happening across campus</p>
    </div>

    <!-- Category filter dropdown -->
    <div class="dropdown">
      <button class="btn btn-outline-gold dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="fa-solid fa-filter me-1"></i>
        <?php echo $category !== '' ? htmlspecialchars($category) : 'Filter by Category'; ?>
      </button>
      <ul class="dropdown-menu dropdown-menu-end">
        <li><a class="dropdown-item" href="events.php">All Events</a></li>
        <li><a class="dropdown-item" href="events.php?category=Technical">Technical</a></li>
        <li><a class="dropdown-item" href="events.php?category=Cultural">Cultural</a></li>
        <li><a class="dropdown-item" href="events.php?category=Sports">Sports</a></li>
        <li><a class="dropdown-item" href="events.php?category=Workshop">Workshop</a></li>
      </ul>
    </div>
  </div>
</div>

<section class="section">
  <div class="container">
    <div class="row g-4">
      <?php if ($result && $result->num_rows > 0): ?>
        <?php while ($event = $result->fetch_assoc()): ?>
          <div class="col-md-4">
            <div class="event-card">
              <div class="event-img d-flex align-items-center justify-content-center text-white">
                <i class="fa-solid fa-champagne-glasses fa-2x"></i>
              </div>
              <div class="event-body">
                <span class="event-tag"><?php echo htmlspecialchars($event['category']); ?></span>
                <h5><?php echo htmlspecialchars($event['title']); ?></h5>
                <p class="text-muted small mb-2"><?php echo htmlspecialchars(substr($event['description'], 0, 80)) . '...'; ?></p>
                <p class="event-meta"><i class="fa-solid fa-calendar-day"></i> <?php echo date('d M Y', strtotime($event['event_date'])); ?> &nbsp; <i class="fa-solid fa-clock"></i> <?php echo date('h:i A', strtotime($event['event_time'])); ?></p>
                <p class="event-meta"><i class="fa-solid fa-location-dot"></i> <?php echo htmlspecialchars($event['venue']); ?></p>
                <a href="event-details.php?id=<?php echo $event['id']; ?>" class="btn btn-gold btn-sm mt-2">View Details</a>
              </div>
            </div>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <p class="text-muted text-center">No events found in this category.</p>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
