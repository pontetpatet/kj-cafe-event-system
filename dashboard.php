<?php
// dashboard.php
include 'includes/config.php';
if(!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit();
}
include 'includes/header.php';

$is_employee = isset($_SESSION['is_employee']) && $_SESSION['is_employee'] == 1;
?>
<div class="container">
  <div class="content-box wide-box dashboard-box">
    <div class="dashboard-welcome">
      <h2>Welcome back, <?php echo htmlspecialchars($_SESSION['username']); ?>
        <?php if ($is_employee): ?><span class="badge badge-dark">Staff</span><?php endif; ?>
      </h2>
      <p class="text-muted">Here's what you can do from your dashboard today.</p>
    </div>

    <div class="dashboard-grid">
      <a href="events/create.php" class="dash-card">
        <span class="dash-icon">☕</span>
        <h3>Create an Event</h3>
        <p>Set up something new — open mic, tasting, trivia night, and more.</p>
      </a>

      <a href="events/manage.php" class="dash-card">
        <span class="dash-icon">📋</span>
        <h3><?php echo $is_employee ? 'Manage All Events' : 'Manage Your Events'; ?></h3>
        <p><?php echo $is_employee ? 'View and edit every event across the shop.' : 'Edit or remove events you\'ve created.'; ?></p>
      </a>

      <a href="events/rsvp.php" class="dash-card">
        <span class="dash-icon">🎟️</span>
        <h3>Browse &amp; RSVP</h3>
        <p>Find upcoming events and reserve your seat.</p>
      </a>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
