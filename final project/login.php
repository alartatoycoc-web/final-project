<?php
session_start();
include 'db.php';

$error = "";

if ($_POST) {
    $email = $_POST['email'];
    $pass  = $_POST['password'];

    $user = $conn->query("SELECT * FROM users WHERE email='$email'")->fetch_assoc();

    if ($user && $pass === $user['password']) {
        $_SESSION['role'] = $user['role'];

        if ($user['role'] == 'kitchen') header("Location: kitchen.php");
        if ($user['role'] == 'delivery') header("Location: delivery.php");
        if ($user['role'] == 'customer') header("Location: index.php");
        exit;
    } else {
        $error = "Invalid email or password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>

<style>
    * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    height: 100vh;
    background: linear-gradient(135deg, #ff9800, #ff5722);
    display: flex;
    align-items: center;
    justify-content: center;
}

.login-container {
    background: white;
    width: 350px;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    text-align: center;
}

.login-container h2 {
    margin-bottom: 20px;
    color: #333;
}

.login-container input {
    width: 100%;
    padding: 12px;
    margin: 10px 0;
    border-radius: 5px;
    border: 1px solid #ccc;
}

.login-container button {
    width: 100%;
    padding: 12px;
    background: #ff5722;
    border: none;
    color: white;
    font-size: 16px;
    border-radius: 5px;
    cursor: pointer;
}

.login-container button:hover {
    background: #e64a19;
}

.error {
    color: red;
    margin-bottom: 10px;
}

</style>
<body>

<div class="login-container">
    <h2>Login</h2>

    <?php if ($error): ?>
        <p class="error"><?php echo $error; ?></p>
    <?php endif; ?>

    <form method="POST">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>
</div>

</body>
</html>
