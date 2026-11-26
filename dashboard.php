<?php
require_once 'config/db.php';
$pageTitle = "My Dashboard";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("
    SELECT r.*, e.title, e.category, e.event_date, e.event_time, e.venue
    FROM registrations r
    JOIN events e ON r.event_id = e.id
    WHERE r.user_id = ?
    ORDER BY e.event_date ASC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$registrations = $stmt->get_result();

include 'includes/header.php';
?>

<div class="page-header">
  <div class="container">
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?></h2>
    <p>Here are all the events you've registered for</p>
  </div>
</div>

<section class="section">
  <div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h4 class="mb-0">My Registered Events</h4>
      <a href="registration.php" class="btn btn-gold"><i class="fa-solid fa-plus me-1"></i> Register for New Event</a>
    </div>

    <?php if ($registrations->num_rows > 0): ?>
      <div class="table-responsive form-card p-0">
        <table class="table table-hover align-middle mb-0">
          <thead>
            <tr>
              <th>Event</th>
              <th>Category</th>
              <th>Date &amp; Time</th>
              <th>Venue</th>
              <th>Registered On</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($row = $registrations->fetch_assoc()): ?>
              <tr>
                <td class="fw-semibold"><?php echo htmlspecialchars($row['title']); ?></td>
                <td><span class="event-tag mb-0"><?php echo htmlspecialchars($row['category']); ?></span></td>
                <td><?php echo date('d M Y', strtotime($row['event_date'])) . ' &middot; ' . date('h:i A', strtotime($row['event_time'])); ?></td>
                <td><?php echo htmlspecialchars($row['venue']); ?></td>
                <td><?php echo date('d M Y', strtotime($row['registered_at'])); ?></td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <div class="form-card text-center py-5">
        <i class="fa-solid fa-calendar-xmark fa-2x text-muted mb-3"></i>
        <h5>No Registrations Yet</h5>
        <p class="text-muted">You haven't registered for any events. Browse events and register today!</p>
        <a href="events.php" class="btn btn-gold">Browse Events</a>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
