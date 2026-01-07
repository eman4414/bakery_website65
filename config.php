<?php
// Database connection
$conn = mysqli_connect("localhost", "root", "", "bakery_db");

// Check connection
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>