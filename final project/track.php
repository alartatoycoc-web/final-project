<?php
include 'db.php';
$id = $_GET['id'];

$order = $conn->query("SELECT * FROM orders WHERE id=$id")->fetch_assoc();
?>

<h2>Order Tracking</h2>
Order #: <?php echo $order['id']; ?><br>
Status: <strong><?php echo $order['status']; ?></strong>
