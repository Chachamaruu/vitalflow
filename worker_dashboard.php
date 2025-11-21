<?php
session_start();
require_once 'db_connect.php';

// Check if worker is logged in
if (!isset($_SESSION['worker_logged_in']) || $_SESSION['worker_logged_in'] !== true) {
    header("Location: worker_login.php");
    exit;
}

$worker_email = $_SESSION['worker_email'];

// Fetch worker's name to greet them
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
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Worker Dashboard - Blood Donation System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="style.css" />
  <style>
    .dashboard-option {
      cursor: pointer;
      transition: transform 0.2s;
      text-align: center;
      padding: 30px 20px;
      border-radius: 10px;
      box-shadow: 0 0 15px rgba(0,0,0,0.1);
    }
    .dashboard-option:hover {
      transform: scale(1.05);
      background-color: #f8d7da;
    }
    .greeting {
      text-align: center;
      margin-top: 30px;
      font-size: 1.5rem;
      font-weight: 500;
    }
  </style>
</head>
<body>
  <!-- Navbar -->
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

  <!-- Greeting -->
  <section class="container text-center mt-5">
    <h2>Welcome, <?php echo htmlspecialchars($worker_name); ?>!</h2>
    <p class="mb-4">Choose an option below:</p>

    <!-- Dashboard Options -->
    <div class="row justify-content-center">
      <div class="col-md-4 mb-3">
        <a href="worker_available_blood.php" class="text-decoration-none">
          <div class="dashboard-option shadow-lg">
            <h4 class="text-danger">Available Blood</h4>
            <p>View all available blood types for donation.</p>
          </div>
        </a>
      </div>

      <div class="col-md-4 mb-3">
        <a href="worker_manage_donors.php" class="text-decoration-none">
          <div class="dashboard-option shadow-lg">
            <h4 class="text-danger">Manage Donors</h4>
            <p>Update and track donor information.</p>
          </div>
        </a>
      </div>
    </div>
  </section>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
