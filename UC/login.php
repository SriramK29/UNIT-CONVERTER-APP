<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE name=? AND password=?");
    $stmt->bind_param("ss", $name, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $_SESSION['username'] = $name;
        header("Location: index.php");
        exit();
    } else {
        echo "<script>alert('Invalid username or password');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Login - Unit Converter</title>
<style>
body {
    background: linear-gradient(135deg, #1d2b64, #f8cdda);
    color: white;
    text-align: center;
    font-family: 'Poppins', sans-serif;
}
.container {
    background: rgba(255,255,255,0.15);
    width: 40%;
    margin: 120px auto;
    padding: 40px;
    border-radius: 20px;
    box-shadow: 0 0 20px rgba(0,0,0,0.3);
}
input, button {
    font-size: 20px;
    margin: 10px;
    padding: 10px;
    border: none;
    border-radius: 10px;
    width: 80%;
}
button {
    background-color: #ff9800;
    color: white;
    cursor: pointer;
}
a {
    color: #fff;
    text-decoration: underline;
}
</style>
</head>
<body>
<div class="container">
<h1>🔐 Login</h1>
<form method="POST">
    <input type="text" name="name" placeholder="Enter Username" required><br>
    <input type="password" name="password" placeholder="Enter Password" required><br>
    <button type="submit">Login</button>
</form>
<p>Don’t have an account? <a href="register.php">Register Here</a></p>
</div>
</body>
</html>
