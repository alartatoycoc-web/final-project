<?php
include 'db.php';

$result = $conn->query("SELECT * FROM orders WHERE status IN ('Pending','Cooking')");
while($row = $result->fetch_assoc()){
    echo "<div>
        <strong>Order #{$row['id']}</strong><br>
        Customer: {$row['customer_name']}<br>
        Status: {$row['status']}<br>
        <a href='update_status.php?id={$row['id']}&status=Cooking'>Cooking</a> |
        <a href='update_status.php?id={$row['id']}&status=Ready'>Ready</a>
    </div><hr>";
}
?>
