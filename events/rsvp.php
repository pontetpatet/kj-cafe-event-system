<?php
session_start();
include '../includes/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = intval($_SESSION['user_id']);
$categories = ['General', 'Open Mic', 'Trivia Night', 'Live Music', 'Coffee Tasting', 'Book Club', 'Workshop', 'Private Booking'];

if (isset($_GET['action'])) {
    if ($_GET['action'] === 'join' && isset($_GET['event_id'])) {
        $event_id = intval($_GET['event_id']);

        $event_check = $conn->query("SELECT capacity, title, (SELECT COUNT(*) FROM rsvps WHERE event_id = $event_id) AS taken FROM events WHERE id = $event_id");
        $event_row = $event_check ? $event_check->fetch_assoc() : null;

        $check_query = "SELECT * FROM rsvps WHERE event_id = $event_id AND user_id = $user_id";
        $check_result = $conn->query($check_query);

        if (!$event_row) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Event not found.'];
        } elseif ($check_result->num_rows > 0) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'You already RSVPed for this event.'];
        } elseif ($event_row['capacity'] !== null && $event_row['taken'] >= $event_row['capacity']) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Sorry, "' . $event_row['title'] . '" is fully booked.'];
        } else {
            $conn->query("INSERT INTO rsvps (event_id, user_id, created_at) VALUES ($event_id, $user_id, NOW())");
            $_SESSION['flash'] = ['type' => 'success', 'message' => 'You\'re on the list for "' . $event_row['title'] . '"!'];
        }
    } elseif ($_GET['action'] === 'leave' && isset($_GET['rsvp_id'])) {
        $rsvp_id = intval($_GET['rsvp_id']);
        $conn->query("DELETE FROM rsvps WHERE id = $rsvp_id AND user_id = $user_id");
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'RSVP cancelled.'];
    }
    header("Location: rsvp.php");
    exit();
}

$search   = isset($_GET['q']) ? $conn->real_escape_string(trim($_GET['q'])) : '';
$catFilter = isset($_GET['category']) ? $conn->real_escape_string($_GET['category']) : '';

$where = [];
if ($search !== '') { $where[] = "(title LIKE '%$search%' OR location LIKE '%$search%')"; }
if ($catFilter !== '') { $where[] = "category = '$catFilter'"; }
$whereClause = count($where) ? "WHERE " . implode(" AND ", $where) : "";

$events_query = "SELECT e.*, (SELECT COUNT(*) FROM rsvps r WHERE r.event_id = e.id) AS attendee_count
                  FROM events e $whereClause ORDER BY e.event_date ASC";
$events_result = $conn->query($events_query);

$rsvp_query = "
    SELECT r.id AS rsvp_id, e.id AS event_id, e.title, e.event_date, e.time, e.location, e.description, e.category
    FROM rsvps r
    JOIN events e ON r.event_id = e.id
    WHERE r.user_id = $user_id
";
$rsvp_result = $conn->query($rsvp_query);

include '../includes/header.php';
?>

<div class="container">
  <div class="content-box wide-box">
    <div class="page-heading"><h2>Available Events</h2></div>

    <form method="GET" action="rsvp.php" class="filter-bar">
      <input type="text" name="q" class="form-control" placeholder="Search by title or location" value="<?php echo htmlspecialchars($search); ?>">
      <select name="category" class="form-control">
        <option value="">All categories</option>
        <?php foreach ($categories as $cat): ?>
          <option value="<?php echo htmlspecialchars($cat); ?>" <?php echo ($catFilter === $cat) ? 'selected' : ''; ?>><?php echo htmlspecialchars($cat); ?></option>
        <?php endforeach; ?>
      </select>
      <button type="submit" class="btn btn-dark">Filter</button>
      <?php if ($search !== '' || $catFilter !== ''): ?>
        <a href="rsvp.php" class="btn btn-outline-secondary">Clear</a>
      <?php endif; ?>
    </form>

    <?php if ($events_result && $events_result->num_rows > 0): ?>
      <div class="table-wrap">
        <table class="table table-striped kj-table">
          <thead>
            <tr>
              <th>Title</th><th>Category</th><th>Date</th><th>Time</th><th>Location</th><th>Seats</th><th class="text-right">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($event = $events_result->fetch_assoc()):
              $full = $event['capacity'] !== null && $event['attendee_count'] >= $event['capacity'];
            ?>
              <tr>
                <td class="fw-600"><?php echo htmlspecialchars($event['title']); ?></td>
                <td><span class="badge badge-info"><?php echo htmlspecialchars($event['category'] ?? 'General'); ?></span></td>
                <td><?php echo htmlspecialchars($event['event_date']); ?></td>
                <td><?php echo htmlspecialchars($event['time']); ?></td>
                <td><?php echo htmlspecialchars($event['location']); ?></td>
                <td>
                  <?php if ($event['capacity']): ?>
                    <?php echo intval($event['attendee_count']); ?> / <?php echo intval($event['capacity']); ?>
                  <?php else: ?>
                    <?php echo intval($event['attendee_count']); ?> <span class="text-muted">(unlimited)</span>
                  <?php endif; ?>
                </td>
                <td class="text-right">
                  <?php if ($full): ?>
                    <span class="badge badge-danger">Full</span>
                  <?php else: ?>
                    <a href="rsvp.php?action=join&event_id=<?php echo $event['id']; ?>" class="btn btn-sm btn-success">Join</a>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <div class="empty-state"><p>No events match your search.</p></div>
    <?php endif; ?>

    <div class="page-heading section-gap"><h2>Your RSVPs</h2></div>
    <?php if ($rsvp_result && $rsvp_result->num_rows > 0): ?>
      <div class="table-wrap">
        <table class="table table-striped kj-table">
          <thead>
            <tr><th>Title</th><th>Category</th><th>Date</th><th>Time</th><th>Location</th><th class="text-right">Actions</th></tr>
          </thead>
          <tbody>
            <?php while ($rsvp = $rsvp_result->fetch_assoc()): ?>
              <tr>
                <td class="fw-600"><?php echo htmlspecialchars($rsvp['title']); ?></td>
                <td><span class="badge badge-info"><?php echo htmlspecialchars($rsvp['category'] ?? 'General'); ?></span></td>
                <td><?php echo htmlspecialchars($rsvp['event_date']); ?></td>
                <td><?php echo htmlspecialchars($rsvp['time']); ?></td>
                <td><?php echo htmlspecialchars($rsvp['location']); ?></td>
                <td class="text-right">
                  <a href="rsvp.php?action=leave&rsvp_id=<?php echo $rsvp['rsvp_id']; ?>" class="btn btn-sm btn-danger">Leave</a>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <div class="empty-state"><p>You have not RSVPed for any events.</p></div>
    <?php endif; ?>
  </div>
</div>

<?php include '../includes/footer.php'; ?>
