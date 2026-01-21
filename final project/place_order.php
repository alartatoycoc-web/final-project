<?php
include 'db.php';

$name = $_POST['customer_name'];
$foods = $_POST['food'];

$conn->query("INSERT INTO orders (customer_name) VALUES ('$name')");
$order_id = $conn->insert_id;

foreach($foods as $food){
    $conn->query("INSERT INTO order_items (order_id, food_name, quantity)
                  VALUES ($order_id, '$food', 1)");
}

echo "Order placed successfully! <br>";
echo "<a href='track.php?id=$order_id'>Track Order</a>";
?>
