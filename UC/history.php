<?php
session_start();
include 'db.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$username = $_SESSION['username'];
$sql = "SELECT * FROM history WHERE username=? ORDER BY id DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
  <title>Conversion History</title>
  <style>
    body {
      background: linear-gradient(135deg, #ffecd2, #fcb69f);
      font-family: 'Poppins', sans-serif;
      text-align: center;
      padding: 40px;
    }
    h1 {
      color: #333;
      font-size: 40px;
      margin-bottom: 20px;
    }
    table {
      margin: 0 auto;
      border-collapse: collapse;
      width: 90%;
      background: white;
      box-shadow: 0 0 20px rgba(0,0,0,0.3);
      font-size: 20px;
    }
    th, td {
      padding: 15px;
      border: 2px solid #555;
    }
    th {
      background-color: #ff9a9e;
      color: white;
    }
    tr:nth-child(even) {
      background-color: #fcefee;
    }
    .btn {
      background-color: #ff758c;
      color: white;
      padding: 12px 20px;
      border-radius: 8px;
      border: none;
      margin: 15px;
      cursor: pointer;
      font-size: 20px;
    }
    .btn:hover {
      background-color: #ff5177;
    }
  </style>
</head>
<body>
  <h1>Conversion History</h1>
  <table>
    <tr>
      <th>ID</th>
      <th>Type</th>
      <th>Input</th>
      <th>From</th>
      <th>To</th>
      <th>Result</th>
      <th>Example</th>
    </tr>
    <?php
    if ($result->num_rows > 0) {
      while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['type']}</td>
                <td>{$row['input_value']}</td>
                <td>{$row['from_unit']}</td>
                <td>{$row['to_unit']}</td>
                <td>{$row['result']}</td>
                <td>{$row['example']}</td>
              </tr>";
      }
    } else {
      echo "<tr><td colspan='7'>No history found.</td></tr>";
    }
    ?>
  </table>
  <br>
  <a href="unitconverter1.php" class="btn">⬅️ Back to Converter</a>
  <a href="logout.php" class="btn">🚪 Logout</a>
</body>
</html>
