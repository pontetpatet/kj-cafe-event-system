<?php
// /events/delete.php
include '../includes/config.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$id = intval($_GET['id']);
$is_employee = isset($_SESSION['is_employee']) && $_SESSION['is_employee'] == 1;

$owner_check = $conn->query("SELECT organizer, title FROM events WHERE id=$id");
$owner_row = $owner_check ? $owner_check->fetch_assoc() : null;

if ($owner_row && ($owner_row['organizer'] == $_SESSION['user_id'] || $is_employee)) {
    $conn->query("DELETE FROM rsvps WHERE event_id=$id");
    $conn->query("DELETE FROM events WHERE id=$id");
    $_SESSION['flash'] = ['type' => 'success', 'message' => 'Event "' . $owner_row['title'] . '" deleted.'];
} else {
    $_SESSION['flash'] = ['type' => 'danger', 'message' => 'You do not have permission to delete this event.'];
}

header("Location: manage.php");
exit();
?>
