<?php
// db.php - database connection

$DB_HOST = '127.0.0.1';   // use 127.0.0.1 for reliability
$DB_USER = 'root';        // MySQL default user
$DB_PASS = '';            // no password
$DB_NAME = 'mini_project';
$DB_PORT = 3307;          // your MySQL port

$conn = mysqli_connect($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME, $DB_PORT);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
