<?php
include 'db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("INSERT INTO users (name, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $name, $password);
    if ($stmt->execute()) {
        echo "<script>alert('Registration successful! Please login.'); window.location='login.php';</script>";
    } else {
        echo "<script>alert('Error registering user');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Register - Unit Converter</title>
<style>
body {
    background: linear-gradient(135deg, #f8cdda, #1d2b64);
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
    background-color: #4caf50;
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
<h1>📝 Register</h1>
<form method="POST">
    <input type="text" name="name" placeholder="Enter Username" required><br>
    <input type="password" name="password" placeholder="Enter Password" required><br>
    <button type="submit">Register</button>
</form>
<p>Already have an account? <a href="login.php">Login Here</a></p>
</div>
</body>
</html>
