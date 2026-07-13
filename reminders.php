<?php
// reminders.php
include 'includes/config.php';

// Set headers if this is run as a script
header('Content-Type: text/plain');

// Fetch events happening tomorrow
$sql = "SELECT e.*, u.email FROM events e 
        JOIN users u ON e.organizer = u.id 
        WHERE event_date = CURDATE() + INTERVAL 1 DAY";
$result = $conn->query($sql);

while($row = $result->fetch_assoc()){
    $to      = $row['email'];
    $subject = "Reminder: Upcoming Event - " . $row['title'];
    $message = "Dear Organizer,\n\nThis is a reminder for your event scheduled on " . $row['event_date'] . " at " . $row['time'] . ".\n\nDetails:\nLocation: " . $row['location'] . "\nDescription: " . $row['description'] . "\n\nRegards,\nCoffee & Events Team";
    $headers = "From: no-reply@coffeeandevents.com";
    
    // Uncomment the line below in a production environment
    // mail($to, $subject, $message, $headers);
    
    echo "Reminder sent to: " . $to . "\n";
}
?>
