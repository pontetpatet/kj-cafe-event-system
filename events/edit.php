<?php
// /events/edit.php
include '../includes/config.php';
if(!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$categories = ['General', 'Open Mic', 'Trivia Night', 'Live Music', 'Coffee Tasting', 'Book Club', 'Workshop', 'Private Booking'];

if(isset($_POST['update']))
{
    $id          = intval($_POST['id']);
    $title       = $conn->real_escape_string($_POST['title']);
    $event_date  = $conn->real_escape_string($_POST['event_date']);
    $time        = $conn->real_escape_string($_POST['time']);
    $location    = $conn->real_escape_string($_POST['location']);
    $description = $conn->real_escape_string($_POST['description']);
    $category    = $conn->real_escape_string($_POST['category']);
    $capacity    = ($_POST['capacity'] === '') ? 'NULL' : intval($_POST['capacity']);

    // Only the organizer or an employee can edit
    $owner_check = $conn->query("SELECT organizer FROM events WHERE id=$id");
    $owner_row = $owner_check ? $owner_check->fetch_assoc() : null;
    $is_employee = isset($_SESSION['is_employee']) && $_SESSION['is_employee'] == 1;

    if ($owner_row && ($owner_row['organizer'] == $_SESSION['user_id'] || $is_employee)) {
        $conn->query("UPDATE events SET title='$title', event_date='$event_date', time='$time', location='$location', description='$description', category='$category', capacity=$capacity WHERE id=$id");
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Event updated successfully!'];
    } else {
        $_SESSION['flash'] = ['type' => 'danger', 'message' => 'You do not have permission to edit this event.'];
    }
    header("Location: manage.php");
    exit();
}

// Fetch event data based on id
$id = intval($_GET['id']);
$result = $conn->query("SELECT * FROM events WHERE id=$id");
$event_data = $result ? $result->fetch_assoc() : null;

if (!$event_data) {
    $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Event not found.'];
    header("Location: manage.php");
    exit();
}

$title       = $event_data['title'];
$event_date  = $event_data['event_date'];
$time        = $event_data['time'];
$location    = $event_data['location'];
$description = $event_data['description'];
$category    = $event_data['category'];
$capacity    = $event_data['capacity'];

include '../includes/header.php';
?>

<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="content-box" style="position: relative; width: 100%; height: 100%;">
    <h2>Edit event "<?php echo htmlspecialchars($title); ?>"</h2>
    <form method="post" action="edit.php">
      <div class="form-group">
        <label for="title">Event Title</label>
        <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($title); ?>" required>
      </div>
      <div class="form-group">
        <label for="category">Category</label>
        <select name="category" class="form-control" required>
          <?php foreach ($categories as $cat): ?>
            <option value="<?php echo htmlspecialchars($cat); ?>" <?php echo ($category === $cat) ? 'selected' : ''; ?>><?php echo htmlspecialchars($cat); ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label for="event_date">Date</label>
        <input type="date" name="event_date" class="form-control" value="<?php echo htmlspecialchars($event_date); ?>" required>
      </div>
      <div class="form-group">
        <label for="time">Time</label>
        <input type="time" name="time" class="form-control" value="<?php echo htmlspecialchars($time); ?>" required>
      </div>
      <div class="form-group">
        <label for="location">Location</label>
        <input type="text" name="location" class="form-control" value="<?php echo htmlspecialchars($location); ?>" required>
      </div>
      <div class="form-group">
        <label for="capacity">Seat Capacity <small class="text-muted">(leave blank for unlimited)</small></label>
        <input type="number" name="capacity" min="1" class="form-control" value="<?php echo htmlspecialchars($capacity ?? ''); ?>" placeholder="e.g. 20">
      </div>
      <div class="form-group">
        <label for="description">Description</label>
        <textarea name="description" class="form-control" rows="4" required><?php echo htmlspecialchars($description); ?></textarea>
      </div>
      <div class="d-flex justify-content-end align-items-center" style="margin-bottom: 10px;">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($_GET['id']); ?>">
        <input type="submit" name="update" class="btn btn-primary" value="Update Event Details">
    </div>
    </form>
  </div>
</div>

<?php include '../includes/footer.php'; ?>
