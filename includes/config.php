<?php
// /includes/config.php
$servername = "localhost";
$username   = "root";        // change as needed
$password   = "";            // change as needed
$dbname     = "event_db";    //

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();  // start session on every page, but only once
}
?>
