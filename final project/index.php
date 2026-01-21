<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Food Ordering</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body class="bg-light">

<div class="container mt-5">
    <h2 class="text-center mb-4">🍔 Food Ordering System</h2>

    <div class="card p-4 shadow">
        <form method="POST" action="place_order.php">
            <label class="form-label">Customer Name</label>
            <input type="text" name="customer_name" class="form-control mb-3" required>

            <h5>Menu</h5>
            <?php
            $menu = $conn->query("SELECT * FROM menu");
            while($row = $menu->fetch_assoc()){
                echo "
                <div class='form-check'>
                    <input class='form-check-input' type='checkbox' name='food[]' value='{$row['name']}'>
                    <label class='form-check-label'>
                        {$row['name']} - ₱{$row['price']}
                    </label>
                </div>";
            }
            ?>
            <button class="btn btn-primary mt-3 w-100">Place Order</button>
        </form>
    </div>
</div>

</body>
</html>
