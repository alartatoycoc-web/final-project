<!DOCTYPE html>
<html>
<head>
    <title>Kitchen Display</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script>
        function loadOrders(){
            fetch("kitchen_orders.php")
            .then(res => res.text())
            .then(data => document.getElementById("orders").innerHTML = data);
        }
        setInterval(loadOrders, 4000);
        window.onload = loadOrders;
    </script>
</head>
<body class="bg-dark text-white">

<div class="container mt-4">
    <h2 class="text-center mb-3">🍳 Kitchen Display System</h2>
    <div id="orders"></div>
</div>

</body>
</html>
