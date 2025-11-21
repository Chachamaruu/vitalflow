<?php
session_start();
require_once 'db_connect.php';

// Check if worker is logged in
if (!isset($_SESSION['worker_logged_in']) || $_SESSION['worker_logged_in'] !== true) {
    header("Location: worker_login.php");
    exit;
}

// Fetch worker's name
$worker_email = $_SESSION['worker_email'];
$stmt = $conn->prepare("SELECT name FROM workers WHERE email = ?");
$stmt->bind_param("s", $worker_email);
$stmt->execute();
$stmt->bind_result($worker_name);
$stmt->fetch();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Donations - Worker</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
<link rel="stylesheet" href="style.css">
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark bg-danger">
    <div class="container">
      <a class="navbar-brand fw-bold" href="worker_dashboard.php">Blood Donation System</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavWorker" aria-controls="navbarNavWorker" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-end" id="navbarNavWorker">
        <ul class="navbar-nav">
          <li class="nav-item"><a class="nav-link active" href="worker_dashboard.php">Dashboard</a></li>
          <li class="nav-item"><a class="nav-link" href="worker_available_blood.php">Available Blood</a></li>
          <li class="nav-item"><a class="nav-link" href="worker_manage_donors.php">Manage Donors</a></li>
          <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
        </ul>
      </div>
    </div>
  </nav>

<section class="container mt-5">
  <h2 class="text-center mb-4">Donations</h2>
  <div class="d-flex justify-content-end mb-3">
    <a href="download_donations.php" class="btn btn-danger">Download PDF</a>
  </div>
  <div class="table-responsive">
    <table class="table table-striped table-bordered">
      <thead class="table-danger">
        <tr>
          <th>ID</th>
          <th>Donor Name</th>
          <th>Blood Type</th>
          <th>Quantity (ml)</th>
          <th>Donation Date</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $sql = "SELECT d.id, u.fullname, d.blood_type, d.quantity_ml, d.donation_date
                FROM donations d
                JOIN users u ON d.user_id = u.id
                ORDER BY d.donation_date DESC";
        $result = $conn->query($sql);

        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['fullname']}</td>
                        <td>{$row['blood_type']}</td>
                        <td>{$row['quantity_ml']}</td>
                        <td>{$row['donation_date']}</td>
                        <td>
                          <a href='delete_donation.php?id={$row['id']}' class='btn btn-sm btn-danger' onclick=\"return confirm('Are you sure you want to delete this donation?')\">Delete</a>
                        </td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='6' class='text-center'>No donations found</td></tr>";
        }
        ?>
      </tbody>
    </table>
  </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
