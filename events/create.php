<?php
// /events/create.php
include '../includes/config.php';
if(!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$categories = ['General', 'Open Mic', 'Trivia Night', 'Live Music', 'Coffee Tasting', 'Book Club', 'Workshop', 'Private Booking'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title       = $conn->real_escape_string($_POST['title']);
    $event_date  = $conn->real_escape_string($_POST['event_date']);
    $time        = $conn->real_escape_string($_POST['time']);
    $location    = $conn->real_escape_string($_POST['location']);
    $description = $conn->real_escape_string($_POST['description']);
    $category    = $conn->real_escape_string($_POST['category']);
    $capacity    = ($_POST['capacity'] === '') ? 'NULL' : intval($_POST['capacity']);
    $organizer   = intval($_SESSION['user_id']);

    $sql = "INSERT INTO events (title, event_date, time, location, description, category, capacity, organizer) 
            VALUES ('$title', '$event_date', '$time', '$location', '$description', '$category', $capacity, '$organizer')";
    if ($conn->query($sql) === TRUE) {
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Event "' . $_POST['title'] . '" created successfully!'];
        header("Location: manage.php");
        exit();
    } else {
        $error = "Error: " . $conn->error;
    }
}
include '../includes/header.php';
?>

<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="content-box" style="position: relative; width: 100%; height: 100%;">
    <h2>Create an Event</h2>
    <?php if(isset($error)) { echo "<div class='alert alert-danger'>$error</div>"; } ?>
    <form action="create.php" method="POST">
      <div class="form-group">
        <label for="title">Event Title</label>
        <input type="text" name="title" class="form-control" required>
      </div>
      <div class="form-group">
        <label for="category">Category</label>
        <select name="category" class="form-control" required>
          <?php foreach ($categories as $cat): ?>
            <option value="<?php echo htmlspecialchars($cat); ?>"><?php echo htmlspecialchars($cat); ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label for="event_date">Date</label>
        <input type="date" name="event_date" class="form-control" required>
      </div>
      <div class="form-group">
        <label for="time">Time</label>
        <input type="time" name="time" class="form-control" required>
      </div>
      <div class="form-group">
        <label for="location">Location</label>
        <input type="text" name="location" class="form-control" required>
      </div>
      <div class="form-group">
        <label for="capacity">Seat Capacity <small class="text-muted">(leave blank for unlimited)</small></label>
        <input type="number" name="capacity" min="1" class="form-control" placeholder="e.g. 20">
      </div>
      <div class="form-group">
        <label for="description">Description</label>
        <textarea name="description" class="form-control" rows="4" required></textarea>
      </div>
      <div class="d-flex justify-content-end align-items-center" style="margin-bottom: 10px;">
        <button type="submit" class="btn btn-primary">Create Event</button>
    </div>
    </form>
  </div>
</div>

<?php include '../includes/footer.php'; ?>
