<?php
// /events/manage.php
include '../includes/config.php';
if(!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$is_employee = isset($_SESSION['is_employee']) && $_SESSION['is_employee'] == 1;

if ($is_employee) {
    $sql = "SELECT e.*, u.username AS organizer_name,
                   (SELECT COUNT(*) FROM rsvps r WHERE r.event_id = e.id) AS attendee_count
            FROM events e
            LEFT JOIN users u ON e.organizer = u.id
            ORDER BY e.event_date ASC";
} else {
    $user_id = intval($_SESSION['user_id']);
    $sql = "SELECT e.*,
                   (SELECT COUNT(*) FROM rsvps r WHERE r.event_id = e.id) AS attendee_count
            FROM events e
            WHERE e.organizer = $user_id
            ORDER BY e.event_date ASC";
}
$result = $conn->query($sql);
include '../includes/header.php';
?>

<div class="container">
  <div class="content-box wide-box">
    <div class="page-heading">
      <h2><?php echo $is_employee ? 'Manage All Events' : 'Manage Your Events'; ?></h2>
      <?php if ($is_employee): ?><span class="badge badge-dark">Staff View</span><?php endif; ?>
    </div>

    <?php if ($result->num_rows > 0): ?>
      <div class="table-wrap">
        <table class="table table-striped kj-table">
          <thead>
            <tr>
              <th>Title</th>
              <th>Category</th>
              <?php if ($is_employee): ?><th>Organizer</th><?php endif; ?>
              <th>Date</th>
              <th>Time</th>
              <th>Location</th>
              <th>Seats</th>
              <th class="text-right">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
              <tr>
                <td class="fw-600"><?php echo htmlspecialchars($row['title']); ?></td>
                <td><span class="badge badge-info"><?php echo htmlspecialchars($row['category'] ?? 'General'); ?></span></td>
                <?php if ($is_employee): ?><td><?php echo htmlspecialchars($row['organizer_name'] ?? 'Unknown'); ?></td><?php endif; ?>
                <td><?php echo htmlspecialchars($row['event_date']); ?></td>
                <td><?php echo htmlspecialchars($row['time']); ?></td>
                <td><?php echo htmlspecialchars($row['location']); ?></td>
                <td>
                  <?php if ($row['capacity']): ?>
                    <?php echo intval($row['attendee_count']); ?> / <?php echo intval($row['capacity']); ?>
                    <?php if ($row['attendee_count'] >= $row['capacity']): ?>
                      <span class="badge badge-danger">Full</span>
                    <?php endif; ?>
                  <?php else: ?>
                    <?php echo intval($row['attendee_count']); ?> <span class="text-muted">(unlimited)</span>
                  <?php endif; ?>
                </td>
                <td class="text-right">
                  <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                  <button type="button" class="btn btn-sm btn-danger"
                          onclick="confirmDelete(<?php echo (int)$row['id']; ?>, '<?php echo htmlspecialchars(addslashes($row['title'])); ?>')">
                    Delete
                  </button>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <div class="empty-state">
        <p>No events found yet.</p>
        <a href="create.php" class="btn btn-primary">Create your first event</a>
      </div>
    <?php endif; ?>
  </div>
</div>

<!-- Delete confirmation modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content kj-modal">
      <div class="modal-header">
        <h5 class="modal-title">Confirm Deletion</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      </div>
      <div class="modal-body">
        <p>Are you sure you really want to delete the selected event?</p>
        <p class="modal-event-title" id="deleteEventTitle"></p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Cancel</button>
        <a href="#" id="confirmDeleteLink" class="btn btn-danger">Yes, Delete Event</a>
      </div>
    </div>
  </div>
</div>

<script>
function confirmDelete(id, title) {
  document.getElementById('deleteEventTitle').textContent = title;
  document.getElementById('confirmDeleteLink').setAttribute('href', 'delete.php?id=' + id);
  $('#deleteModal').modal('show');
}
</script>

<?php include '../includes/footer.php'; ?>
