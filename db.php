<?php
// db.php
$host = 'localhost';
$db   = 'event_booking';
$user = 'root';
$pass = '';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die('Database connection failed: ' . $conn->connect_error);
}
// set charset
$conn->set_charset('utf8mb4');
?>