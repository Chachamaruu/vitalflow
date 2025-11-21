<?php
session_start();
require_once 'db_connect.php';

if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

// Fetch total quantity of blood per type
$sql = "SELECT blood_type, SUM(quantity_ml) AS total_quantity
        FROM donations
        GROUP BY blood_type";
$result = $conn->query($sql);

$blood_inventory = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $blood_inventory[$row['blood_type']] = $row['total_quantity'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Available Blood</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark bg-danger">
    <div class="container">
      <a class="navbar-brand" href="user_dashboard.php">Blood Donation System</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
          aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav">
          <li class="nav-item"><a class="nav-link active" href="user_dashboard.php">Dashboard</a></li>
          <li class="nav-item"><a class="nav-link" href="available_blood.php">Available Blood</a></li>
          <li class="nav-item"><a class="nav-link" href="donate_blood.php">Donate Blood</a></li>
          <li class="nav-item"><a class="nav-link" href="update_user_info.php">Update Information</a></li>
          <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
        </ul>
      </div>
    </div>
  </nav>


<div class="container mt-5">
    <h2 class="mb-4">Available Blood Inventory</h2>
    <table class="table table-bordered">
        <thead class="table-danger">
            <tr>
                <th>Blood Type</th>
                <th>Total Quantity (ml)</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $types = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
            foreach ($types as $type) {
                $quantity = $blood_inventory[$type] ?? 0;
                echo "<tr><td>{$type}</td><td>{$quantity}</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
