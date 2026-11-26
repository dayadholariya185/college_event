<?php
require_once 'config/db.php';
$pageTitle = "Home";
include 'includes/header.php';

// Fetch upcoming events (limit 3) for homepage
$result = $conn->query("SELECT * FROM events WHERE event_date >= CURDATE() ORDER BY event_date ASC LIMIT 50");
?>

<!-- Hero Section -->
<section class="hero">
  <div class="container">
    <span class="hero-badge">College Event Management System</span>
    <h1>Discover, Join &amp; Celebrate Every Campus Event</h1>
    <p>From tech fests to cultural nights, find everything happening at Sunrise College and register in just a few clicks.</p>
    <div class="mt-4">
      <a href="events.php" class="btn btn-gold me-2">Browse Events</a>
      <a href="registration.php" class="btn btn-outline-gold">Register Now</a>
    </div>
  </div>
</section>

<!-- Highlights -->
<section class="section">
  <div class="container">
    <h2 class="section-title text-center">Why Use This Portal</h2>
    <p class="section-sub text-center">Everything a student needs for campus events, in one place</p>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="info-card">
          <div class="icon-box"><i class="fa-solid fa-calendar-check"></i></div>
          <h5>Stay Updated</h5>
          <p class="text-muted mb-0">Browse every upcoming technical, cultural, sports and workshop event on campus.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="info-card">
          <div class="icon-box"><i class="fa-solid fa-pen-to-square"></i></div>
          <h5>Easy Registration</h5>
          <p class="text-muted mb-0">Register for any event online in under a minute — no paper forms needed.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="info-card">
          <div class="icon-box"><i class="fa-solid fa-user-shield"></i></div>
          <h5>Personal Dashboard</h5>
          <p class="text-muted mb-0">Log in to track every event you've registered for, all from your own dashboard.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Upcoming Events -->
<section class="section pt-0">
  <div class="container">
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
      <div>
        <h2 class="section-title mb-1">Upcoming Events</h2>
        <p class="section-sub mb-0">Don't miss what's happening next on campus</p>
      </div>
      <a href="events.php" class="btn btn-outline-gold">View All Events</a>
    </div>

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
                <p class="event-meta"><i class="fa-solid fa-calendar-day"></i> <?php echo date('d M Y', strtotime($event['event_date'])); ?></p>
                <p class="event-meta"><i class="fa-solid fa-location-dot"></i> <?php echo htmlspecialchars($event['venue']); ?></p>
                <a href="event-details.php?id=<?php echo $event['id']; ?>" class="btn btn-gold btn-sm mt-2">View Details</a>
              </div>
            </div>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <p class="text-muted">No upcoming events right now. Please check back soon.</p>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
