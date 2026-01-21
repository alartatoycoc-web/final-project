<?php
include 'db.php';

$msg = "";

if ($_POST) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    // check if email already exists
    $check = $conn->query("SELECT * FROM users WHERE email='$email'");
    if ($check->num_rows > 0) {
        $msg = "Email already exists!";
    } else {
        $conn->query("INSERT INTO users (email, password, role) 
                      VALUES ('$email', '$password', '$role')");
        $msg = "Account created successfully!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Account</title>
    <style>
        body {
            height: 100vh;
            background: linear-gradient(135deg, #4caf50, #2e7d32);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial;
        }
        .box {
            background: #fff;
            padding: 30px;
            width: 350px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0,0,0,.2);
        }
        input, select, button {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
        }
        button {
            background: #2e7d32;
            color: white;
            border: none;
            cursor: pointer;
        }
        .msg {
            text-align: center;
            color: red;
        }
        a {
            text-decoration: none;
            display: block;
            text-align: center;
            margin-top: 10px;
        }
    </style>
</head>
<body>

<div class="box">
    <h2>Create Account</h2>

    <?php if ($msg): ?>
        <p class="msg"><?php echo $msg; ?></p>
    <?php endif; ?>

    <form method="POST">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>

        <select name="role" required>
            <option value="">Select Role</option>
            <option value="customer">Customer</option>
            <option value="kitchen">Kitchen</option>
            <option value="delivery">Delivery</option>
        </select>

        <button type="submit">Create Account</button>
    </form>

    <a href="login.php">Already have an account? Login</a>
</div>

</body>
</html>
