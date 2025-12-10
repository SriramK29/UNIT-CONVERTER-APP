<?php
session_start();
include 'db.php';

// Check login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];

// Define all units for every category
$default_units = [
    'length' => [
        'Millimeter' => 0.001, 'Centimeter' => 0.01, 'Meter' => 1, 'Kilometer' => 1000,
        'Inch' => 0.0254, 'Foot' => 0.3048, 'Yard' => 0.9144, 'Mile' => 1609.34, 'Nautical Mile' => 1852
    ],
    'weight' => [
        'Milligram' => 0.001, 'Gram' => 1, 'Kilogram' => 1000, 'Pound' => 453.592,
        'Ounce' => 28.3495, 'Stone' => 6350.29, 'Tonne' => 1e6
    ],
    'temperature' => ['Celsius' => 1, 'Fahrenheit' => 33.8, 'Kelvin' => 274.15],
    'time' => [
        'Millisecond' => 0.001, 'Second' => 1, 'Minute' => 60, 'Hour' => 3600,
        'Day' => 86400, 'Week' => 604800
    ],
    'volume' => [
        'Milliliter' => 0.001, 'Liter' => 1, 'Cubic Meter' => 1000, 'Cup' => 0.236588,
        'Pint' => 0.473176, 'Quart' => 0.946353, 'Gallon' => 3.78541
    ],
    'area' => [
        'Square Millimeter' => 1e-6, 'Square Centimeter' => 1e-4, 'Square Meter' => 1,
        'Square Kilometer' => 1e6, 'Acre' => 4046.86, 'Hectare' => 1e4
    ],
    'speed' => [
        'Meter per Second' => 1, 'Kilometer per Hour' => 0.277778,
        'Mile per Hour' => 0.44704, 'Knot' => 0.514444
    ],
    'energy' => [
        'Joule' => 1, 'Kilojoule' => 1000, 'Calorie' => 4.184,
        'Kilocalorie' => 4184, 'Watt Hour' => 3600, 'Kilowatt Hour' => 3.6e6
    ],
    'pressure' => [
        'Pascal' => 1, 'Kilopascal' => 1000, 'Bar' => 1e5,
        'PSI' => 6894.76, 'Atmosphere' => 101325, 'Torr' => 133.322
    ],
    'data' => [
        'Bit' => 0.125, 'Byte' => 1, 'Kilobyte' => 1024, 'Megabyte' => 1048576,
        'Gigabyte' => 1073741824, 'Terabyte' => 1099511627776
    ]
];

// Handle delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM custom_units WHERE id = ? AND username = ?");
    $stmt->bind_param("is", $id, $username);
    $stmt->execute();
    header("Location: custom_unit.php");
    exit();
}

// Handle new custom unit addition
if (isset($_POST['add_unit'])) {
    $category = $_POST['category'];
    $unit_name = trim($_POST['unit_name']);
    $base_unit = $_POST['base_unit'];
    $value = floatval($_POST['value']);

    if (isset($default_units[$category][$base_unit]) && $value > 0) {
        $base_factor = $default_units[$category][$base_unit];
        $conversion_factor = $value * $base_factor;
        $stmt = $conn->prepare("INSERT INTO custom_units (username, category, unit_name, base_unit, conversion_factor) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssd", $username, $category, $unit_name, $base_unit, $conversion_factor);
        $stmt->execute();
    }
}

// Fetch user's custom units
$stmt = $conn->prepare("SELECT * FROM custom_units WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$custom_units = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>⚙️ Manage Custom Units</title>
<style>
body {
    background: linear-gradient(135deg, #FFDEE9, #B5FFFC);
    font-family: 'Poppins', sans-serif;
    text-align: center;
    padding: 40px;
}
.container {
    background: #fff;
    border-radius: 20px;
    padding: 40px;
    width: 80%;
    margin: auto;
    box-shadow: 0 0 25px rgba(0,0,0,0.2);
}
h1 {
    font-size: 40px;
    color: #333;
    margin-bottom: 25px;
}
select, input {
    padding: 10px;
    font-size: 17px;
    border-radius: 8px;
    border: 2px solid #888;
    margin: 5px;
}
button {
    background: #007bff;
    color: white;
    border: none;
    padding: 10px 22px;
    border-radius: 10px;
    font-size: 18px;
    margin-top: 10px;
    cursor: pointer;
    transition: 0.3s;
}
button:hover { background: #0056b3; }
table {
    width: 95%;
    margin: 40px auto;
    border-collapse: collapse;
    box-shadow: 0 0 20px rgba(0,0,0,0.1);
}
th, td {
    padding: 14px;
    font-size: 18px;
    text-align: center;
    border-bottom: 2px solid #eee;
}
th { background: #ffb347; color: white; }
tr:nth-child(even) { background: #f9f9f9; }
.delete-btn {
    background: #ff4d4d;
    color: white;
    padding: 8px 15px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-size: 16px;
}
.delete-btn:hover { background: #d93636; }
</style>
<script>
const unitMap = {
    length: ["Millimeter","Centimeter","Meter","Kilometer","Inch","Foot","Yard","Mile","Nautical Mile"],
    weight: ["Milligram","Gram","Kilogram","Pound","Ounce","Stone","Tonne"],
    temperature: ["Celsius","Fahrenheit","Kelvin"],
    time: ["Millisecond","Second","Minute","Hour","Day","Week"],
    volume: ["Milliliter","Liter","Cubic Meter","Cup","Pint","Quart","Gallon"],
    area: ["Square Millimeter","Square Centimeter","Square Meter","Square Kilometer","Acre","Hectare"],
    speed: ["Meter per Second","Kilometer per Hour","Mile per Hour","Knot"],
    energy: ["Joule","Kilojoule","Calorie","Kilocalorie","Watt Hour","Kilowatt Hour"],
    pressure: ["Pascal","Kilopascal","Bar","PSI","Atmosphere","Torr"],
    data: ["Bit","Byte","Kilobyte","Megabyte","Gigabyte","Terabyte"]
};
function updateBaseUnits() {
    const category = document.getElementById("category").value;
    const baseUnitSelect = document.getElementById("base_unit");
    baseUnitSelect.innerHTML = "<option value=''>Select Base Unit</option>";
    if (unitMap[category]) {
        unitMap[category].forEach(unit => {
            const opt = document.createElement("option");
            opt.value = unit;
            opt.textContent = unit;
            baseUnitSelect.appendChild(opt);
        });
    }
}
</script>
</head>
<body>
<div class="container">
    <h1>⚙️ Manage Custom Units</h1>
    <div class="top-buttons">
        <a href="index.php"><button>🏠 Home</button></a>
        <a href="unitconverter1.php"><button>🔁 Converter</button></a>
        <a href="logout.php"><button>🚪 Logout</button></a>
    </div>

    <form method="post">
        <select id="category" name="category" required onchange="updateBaseUnits()">
            <option value="">Select Type</option>
            <option value="length">Length</option>
            <option value="weight">Weight</option>
            <option value="temperature">Temperature</option>
            <option value="time">Time</option>
            <option value="volume">Volume</option>
            <option value="area">Area</option>
            <option value="speed">Speed</option>
            <option value="energy">Energy</option>
            <option value="pressure">Pressure</option>
            <option value="data">Data</option>
        </select>

        <input type="text" name="unit_name" placeholder="Custom Unit Name (e.g. Handspan)" required>
        <input type="number" step="any" name="value" placeholder="Value (e.g. 22)" required>
        <select id="base_unit" name="base_unit" required>
            <option value="">Select Base Unit</option>
        </select>
        <button type="submit" name="add_unit">➕ Add Custom Unit</button>
    </form>

    <h2 style="margin-top:40px;">📜 Your Custom Units</h2>
    <table>
        <tr><th>Category</th><th>Unit Name</th><th>Definition</th><th>Action</th></tr>
        <?php while ($row = $custom_units->fetch_assoc()): ?>
            <?php
                $cat = $row['category'];
                $base = $row['base_unit'];
                $factor = $default_units[$cat][$base] ?? 1;
                $display_value = number_format($row['conversion_factor'] / $factor, 5);
            ?>
            <tr>
                <td><?= ucfirst($cat); ?></td>
                <td><?= htmlspecialchars($row['unit_name']); ?></td>
                <td>1 <?= htmlspecialchars($row['unit_name']); ?> = <?= $display_value; ?> <?= htmlspecialchars($base); ?></td>
                <td><a href="?delete=<?= $row['id']; ?>"><button class="delete-btn">🗑 Delete</button></a></td>
            </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>
