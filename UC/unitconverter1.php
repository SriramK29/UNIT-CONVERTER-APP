<?php
session_start();
include 'db.php';

// Check login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
$username = $_SESSION['username'];

// ---------- Default units for ALL categories ----------
$default_units = [
    'length' => [
        'Millimeter' => 0.001, 'Centimeter' => 0.01, 'Meter' => 1, 'Kilometer' => 1000,
        'Inch' => 0.0254, 'Foot' => 0.3048, 'Yard' => 0.9144, 'Mile' => 1609.34, 'Nautical Mile' => 1852
    ],
    'weight' => [
        'Milligram' => 0.001, 'Gram' => 1, 'Kilogram' => 1000, 'Pound' => 453.592,
        'Ounce' => 28.3495, 'Stone' => 6350.29, 'Tonne' => 1e6
    ],
    'temperature' => [
        'Celsius' => 1, 'Fahrenheit' => 33.8, 'Kelvin' => 274.15
    ],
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

// ---------- Helper: realtime example text ----------
function getExample($type, $result, $from_unit, $to_unit, $units, $default_units) {
    if (!is_numeric($result)) return "";

    switch ($type) {

        // ---------------- LENGTH ----------------
        case 'length':

            // result in Centimeter
            if ($to_unit == 'Centimeter') {
                $cm = $result;
                if ($cm < 1)   return "📏 Like a grain of sand";
                if ($cm < 10)  return "🔑 Like a key or coin length";
                if ($cm < 30)  return "✏️ Like a pencil length";
                if ($cm < 80)  return "🍼 Like a baby height";
                if ($cm < 140) return "🧒 Like a school child height";
                if ($cm < 160) return "🧑 Like a teenager height";
                if ($cm < 180) return "👩 Like an adult woman height";
                if ($cm < 200) return "👨 Like an adult man height";
                if ($cm < 500) return "🌳 Like a small tree height";
                return "🏢 Very tall structure or building height";
            }

            // result in Kilometer
            if ($to_unit == 'Kilometer') {
                $km = $result;
                if ($km < 0.5)  return "🚶 Short walking distance (same street)";
                if ($km < 2)    return "🚶‍♂️ Walk across a neighbourhood";
                if ($km < 10)   return "🚗 Short city travel distance";
                if ($km < 50)   return "🛣️ Highway distance between towns";
                if ($km < 200)  return "🚌 Long road trip distance";
                return "✈️ Distance between far cities";
            }

            // result in Meter
            if ($to_unit == 'Meter') {
                $m = $result;
                if ($m < 0.3) return "📏 Like a small pen or key length";
                if ($m < 1.0) return "🧸 Like a toddler height";
                if ($m < 1.4) return "🧒 Like a school child height";
                if ($m < 1.6) return "🧑 Like a teenager height";
                if ($m < 1.8) return "👩 Like an adult woman height";
                if ($m < 2.0) return "👨 Like an adult man height";
                if ($m < 5.0) return "🌳 Like a small tree or room height";
                if ($m < 20.0) return "🏢 Like a small building height";
                if ($m < 100.0) return "🏙️ Like a tall building or tower";
                return "🚀 Very large height (taller than most buildings)";
            }

            // other length units → convert to meters and reuse generic
            $factor = $units[$to_unit] ?? 1;        // meters per unit
            $meters = $result * $factor;
            if ($meters < 0.3) return "📏 Like a small pen or key length";
            if ($meters < 1.0) return "🧸 Like a toddler height";
            if ($meters < 1.4) return "🧒 Like a school child height";
            if ($meters < 1.6) return "🧑 Like a teenager height";
            if ($meters < 1.8) return "👩 Like an adult woman height";
            if ($meters < 2.0) return "👨 Like an adult man height";
            if ($meters < 5.0) return "🌳 Like a small tree or room height";
            if ($meters < 20.0) return "🏢 Like a small building height";
            if ($meters < 100.0) return "🏙️ Like a tall building or tower";
            return "🚀 Very large height (taller than most buildings)";

        // ---------------- WEIGHT ----------------
        case 'weight':
            $factor = $units[$to_unit] ?? 1; // grams per unit
            $grams = $result * $factor;
            $kg = $grams / 1000.0;
            if ($kg < 0.1)  return "📱 Like a smartphone weight";
            if ($kg < 1)    return "💻 Like a laptop weight";
            if ($kg < 3)    return "🍼 Like a newborn baby";
            if ($kg < 10)   return "🧒 Like a small child";
            if ($kg < 25)   return "🎒 Like a full school bag";
            if ($kg < 45)   return "👦 Like a teenager weight";
            if ($kg < 65)   return "👩 Like an adult woman weight";
            if ($kg < 100)  return "👨 Like an adult man weight";
            if ($kg < 250)  return "🏍️ Like a motorbike weight";
            if ($kg < 2000) return "🚗 Like a small car weight";
            return "🚚 Like a heavy truck or more";

        // ---------------- TEMPERATURE ----------------
        case 'temperature':
            $c = $result;
            if ($to_unit == 'Fahrenheit') $c = ($result - 32) * 5 / 9;
            elseif ($to_unit == 'Kelvin') $c = $result - 273.15;
            if ($c < 0)    return "❄️ Freezing cold (below ice point)";
            if ($c < 10)   return "🧥 Very cool day";
            if ($c < 20)   return "🌤️ Pleasant cool weather";
            if ($c < 30)   return "😌 Warm day temperature";
            if ($c < 40)   return "🥵 Hot summer day";
            return "🔥 Extremely hot temperature";

        // ---------------- TIME ----------------
        case 'time':
            $factor = $units[$to_unit] ?? 1;
            $sec = $result * $factor;
            if ($sec < 1)       return "⚡ Like a blink of an eye";
            if ($sec < 60)      return "⏱️ Just a few seconds";
            if ($sec < 300)     return "🎵 Like a short song";
            if ($sec < 3600)    return "📺 Like one TV episode";
            if ($sec < 86400)   return "🕒 Part of a day";
            if ($sec < 604800)  return "📅 A few days";
            return "🗓️ Longer than a week";

        // ---------------- VOLUME ----------------
        case 'volume':
            $factor = $units[$to_unit] ?? 1; // liters per unit
            $liters = $result * $factor;
            if ($liters < 0.25) return "🥛 Like a small cup of water";
            if ($liters < 1)    return "🧃 Like a water bottle";
            if ($liters < 10)   return "🪣 Like a bucket of water";
            if ($liters < 100)  return "🚿 Like a small home tank";
            return "🌊 Very large container or tank";

        // ---------------- AREA ----------------
        case 'area':
            $factor = $units[$to_unit] ?? 1; // m² per unit
            $m2 = $result * $factor;
            if ($m2 < 1)      return "📄 Like a sheet of paper";
            if ($m2 < 10)     return "🪑 Like a small room";
            if ($m2 < 100)    return "🏠 Like a house floor";
            if ($m2 < 10000)  return "🏞️ Like a playground or field";
            return "🌍 Huge land area (farm / campus)";

        // ---------------- SPEED ----------------
        case 'speed':
            $factor = $units[$to_unit] ?? 1; // m/s
            $ms = $result * $factor;
            $kmh = $ms * 3.6;
            if ($kmh < 5)    return "🚶 Walking speed";
            if ($kmh < 20)   return "🚴 Cycling speed";
            if ($kmh < 60)   return "🏍️ City traffic speed";
            if ($kmh < 120)  return "🚗 Highway car speed";
            return "✈️ Very fast (like an airplane)";

        // ---------------- ENERGY ----------------
        case 'energy':
            $factor = $units[$to_unit] ?? 1; // joules
            $j = $result * $factor;
            if ($j < 1000)        return "💡 Tiny amount of energy";
            if ($j < 100000)      return "🔋 Like a phone charge";
            if ($j < 3.6e6)       return "🏠 Like an appliance running";
            return "⚡ Big energy (household / industrial)";

        // ---------------- PRESSURE ----------------
        case 'pressure':
            $factor = $units[$to_unit] ?? 1; // pascals
            $pa = $result * $factor;
            if ($pa < 1000)       return "🌬️ Very low pressure";
            if ($pa < 101325)     return "🌤️ Around normal air pressure";
            if ($pa < 3e5)        return "🧯 Like tyre pressure";
            return "⚙️ Very high industrial pressure";

        // ---------------- DATA ----------------
        case 'data':
            $factor = $units[$to_unit] ?? 1; // bytes
            $bytes = $result * $factor;
            if ($bytes < 1024)             return "📄 Like a small text file";
            if ($bytes < 1048576)          return "🖼️ Like a photo";
            if ($bytes < 1073741824)       return "🎵 Like songs / many photos";
            if ($bytes < 1099511627776)    return "🎬 Like a HD movie";
            return "☁️ Very large data (backups / database)";

        default:
            return "";
    }
}

// ---------- Handle type & units ----------
$type = isset($_GET['type']) ? $_GET['type'] : '';
$units = [];
$from_unit = '';
$to_unit = '';

if ($type != '') {
    $stmt = $conn->prepare("SELECT unit_name, conversion_factor FROM custom_units WHERE category = ? AND username = ?");
    $stmt->bind_param("ss", $type, $username);
    $stmt->execute();
    $custom_result = $stmt->get_result();

    if (isset($default_units[$type])) {
        $units = $default_units[$type];
    }
    while ($row = $custom_result->fetch_assoc()) {
        $units[$row['unit_name']] = $row['conversion_factor'];
    }
}

// ---------- Conversion ----------
$result = '';
$example = '';

if (isset($_POST['convert'])) {
    $input_value = floatval($_POST['value']);
    $from_unit = $_POST['from_unit'];
    $to_unit = $_POST['to_unit'];

    if ($type == 'temperature') {
        if ($from_unit == 'Celsius' && $to_unit == 'Fahrenheit') $result = ($input_value * 9 / 5) + 32;
        elseif ($from_unit == 'Fahrenheit' && $to_unit == 'Celsius') $result = ($input_value - 32) * 5 / 9;
        elseif ($from_unit == 'Celsius' && $to_unit == 'Kelvin') $result = $input_value + 273.15;
        elseif ($from_unit == 'Kelvin' && $to_unit == 'Celsius') $result = $input_value - 273.15;
        elseif ($from_unit == 'Fahrenheit' && $to_unit == 'Kelvin') $result = ($input_value - 32) * 5 / 9 + 273.15;
        elseif ($from_unit == 'Kelvin' && $to_unit == 'Fahrenheit') $result = ($input_value - 273.15) * 9 / 5 + 32;
        else $result = $input_value;
    } else {
        if (isset($units[$from_unit]) && isset($units[$to_unit])) {
            $result = $input_value * ($units[$from_unit] / $units[$to_unit]);
        } else {
            $result = "Invalid conversion.";
        }
    }

    if (is_numeric($result)) {
        $example = getExample($type, $result, $from_unit, $to_unit, $units, $default_units);

        $stmt = $conn->prepare(
            "INSERT INTO history (username, type, input_value, from_unit, to_unit, result, example)
             VALUES (?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("ssdssds", $username, $type, $input_value, $from_unit, $to_unit, $result, $example);
        $stmt->execute();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Unit Converter</title>
    <style>
        body {
            background: linear-gradient(135deg, #f9b4ab, #f3c623, #a1de93);
            font-family: 'Poppins', sans-serif;
            text-align: center;
            padding: 30px;
        }
        .container {
            background: white;
            width: 70%;
            margin: auto;
            padding: 40px;
            border-radius: 25px;
            box-shadow: 0 0 25px rgba(0,0,0,0.25);
        }
        h1 {
            color: #333;
            font-size: 40px;
            margin-bottom: 25px;
        }
        select, input {
            padding: 12px;
            font-size: 18px;
            margin: 10px;
            border-radius: 10px;
            border: 2px solid #888;
            width: 240px;
            text-align: center;
        }
        .top-buttons {
            margin-bottom: 25px;
        }
        .top-buttons a {
            text-decoration: none;
        }
        .top-buttons button {
            background: #ff7b54;
            color: white;
            border: none;
            padding: 10px 22px;
            border-radius: 10px;
            font-size: 16px;
            margin: 5px;
            cursor: pointer;
            transition: 0.3s;
        }
        .top-buttons button:hover {
            background: #ff5722;
            transform: scale(1.05);
        }
        .convert-btn {
            background: #0099ff;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 10px;
            font-size: 18px;
            margin-top: 15px;
            cursor: pointer;
            transition: 0.3s;
        }
        .convert-btn:hover {
            background: #007acc;
        }
        .result {
            margin-top: 25px;
            font-size: 24px;
            font-weight: bold;
            background: #f2f2f2;
            padding: 12px 20px;
            border-radius: 10px;
            display: inline-block;
        }
        .example-box {
            margin-top: 15px;
            font-size: 18px;
            background: #fff8c4;
            padding: 10px 18px;
            border-radius: 10px;
            display: inline-block;
        }
    </style>
</head>
<body>
<div class="container">
    <h1>⚙️ Unit Converter — <?php echo ucfirst($type); ?> ⚙️</h1>

    <div class="top-buttons">
        <a href="index.php"><button>🏠 Home</button></a>
        <a href="history.php"><button>📜 View History</button></a>
        <a href="custom_unit.php"><button>🧮 Custom Units</button></a>
        <a href="logout.php"><button>🚪 Logout</button></a>
    </div>

    <?php if ($type != ''): ?>
        <form method="post">
            <input type="number" step="any" name="value" placeholder="Enter value" required><br>

            <select name="from_unit" required>
                <option value="">From Unit</option>
                <?php foreach ($units as $unit => $factor): ?>
                    <option value="<?= $unit; ?>"><?= $unit; ?></option>
                <?php endforeach; ?>
            </select>

            <select name="to_unit" required>
                <option value="">To Unit</option>
                <?php foreach ($units as $unit => $factor): ?>
                    <option value="<?= $unit; ?>"><?= $unit; ?></option>
                <?php endforeach; ?>
            </select><br>

            <button class="convert-btn" type="submit" name="convert">Convert 🔄</button>
        </form>

        <?php if ($result !== ''): ?>
            <div class="result">
                Result: <?= is_numeric($result) ? round($result, 5) . " " . htmlspecialchars($to_unit) : $result; ?>
            </div>
            <?php if ($example != ""): ?>
                <div class="example-box">
                    <?= $example; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>

    <?php else: ?>
        <h2>Please select a category from the Home page.</h2>
    <?php endif; ?>
</div>
</body>
</html>
+