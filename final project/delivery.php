<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Delivery</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2 class="text-center">🚚 Delivery Dashboard</h2>

    <?php
    $orders = $conn->query("SELECT * FROM orders WHERE status IN ('Ready','Out for Delivery')");
    while($row = $orders->fetch_assoc()){
        echo "
        <div class='card p-3 my-2 shadow'>
            <strong>Order #{$row['id']}</strong><br>
            Status: {$row['status']}<br>
            <a class='btn btn-warning btn-sm mt-2' href='update_status.php?id={$row['id']}&status=Out for Delivery'>Deliver</a>
            <a class='btn btn-success btn-sm mt-2' href='update_status.php?id={$row['id']}&status=Delivered'>Delivered</a>
        </div>";
    }
    ?>
</div>

</body>
</html>
