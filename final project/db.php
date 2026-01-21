<?php
$conn = new mysqli("localhost", "root", "", "food_ordering_system");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
 