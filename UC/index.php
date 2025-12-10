<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>🌈 Unit Converter</title>
<style>
body {
    background: linear-gradient(135deg, #89f7fe, #66a6ff);
    font-family: 'Poppins', sans-serif;
    text-align: center;
    padding: 40px;
}

.container {
    background: white;
    width: 70%;
    margin: auto;
    padding: 40px;
    border-radius: 20px;
    box-shadow: 0 0 25px rgba(0,0,0,0.2);
}

h1 {
    font-size: 45px;
    color: #333;
    margin-bottom: 30px;
}

button {
    border: none;
    padding: 20px 40px;
    border-radius: 12px;
    margin: 12px;
    font-size: 20px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
    color: white;
    width: 250px;
}

button:hover {
    transform: scale(1.08);
}

.length { background: #f05454; }
.weight { background: #4aa96c; }
.temperature { background: #ffa931; }
.time { background: #5e60ce; }
.volume { background: #00b4d8; }
.area { background: #ff6f91; }
.speed { background: #6a0572; }
.energy { background: #198754; }
.pressure { background: #ff4d6d; }
.data { background: #0077b6; }

.logout {
    margin-top: 40px;
    background: #222;
}
</style>
</head>
<body>
<div class="container">
    <h1>🌈 Unit Converter</h1>

    <form action="unitconverter1.php" method="get">
        <button class="length" name="type" value="length">📏 Length</button>
        <button class="weight" name="type" value="weight">⚖️ Weight</button>
        <button class="temperature" name="type" value="temperature">🌡️ Temperature</button>
        <button class="time" name="type" value="time">⏱️ Time</button>
        <button class="volume" name="type" value="volume">💧 Volume</button>
        <button class="area" name="type" value="area">📐 Area</button>
        <button class="speed" name="type" value="speed">🚗 Speed</button>
        <button class="energy" name="type" value="energy">⚡ Energy</button>
        <button class="pressure" name="type" value="pressure">🧯 Pressure</button>
        <button class="data" name="type" value="data">💾 Data</button>
    </form>

    <a href="custom_unit.php"><button class="energy">➕ Add Custom Unit</button></a>
    <a href="history.php"><button class="pressure">📜 View History</button></a>
    <a href="logout.php"><button class="logout">🚪 Logout</button></a>
</div>
</body>
</html>
