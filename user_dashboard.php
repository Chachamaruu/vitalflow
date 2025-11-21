<?php
session_start();
require_once 'db_connect.php';

if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch latest user information
$stmt = $conn->prepare("SELECT name FROM user_information WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user_info = $result->fetch_assoc();
$stmt->close();

// If the user has no info yet, fall back to their fullname in users table
if (!$user_info || empty($user_info['name'])) {
    $stmt2 = $conn->prepare("SELECT fullname FROM users WHERE id = ?");
    $stmt2->bind_param("i", $user_id);
    $stmt2->execute();
    $user_info2 = $stmt2->get_result()->fetch_assoc();
    $user_name = $user_info2['fullname'] ?? "User";
    $stmt2->close();
} else {
    $user_name = $user_info['name'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>User Dashboard - Blood Donation System</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
<link rel="stylesheet" href="style.css" />
<style>
.dashboard-option { transition: transform 0.2s; cursor: pointer; }
.dashboard-option:hover { transform: scale(1.05); }
</style>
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

<section class="container text-center mt-5">
    <h2>Welcome, <?php echo htmlspecialchars($user_name); ?>!</h2>
    <p class="mb-4">Choose an option below:</p>

    <div class="row justify-content-center">
        <div class="col-md-4 mb-3">
            <a href="available_blood.php" class="text-decoration-none">
                <div class="card dashboard-option shadow-lg p-4">
                    <h4 class="text-danger">Available Blood</h4>
                    <p>View all available blood types for donation.</p>
                </div>
            </a>
        </div>

        <div class="col-md-4 mb-3">
            <a href="donate_blood.php" class="text-decoration-none">
                <div class="card dashboard-option shadow-lg p-4">
                    <h4 class="text-danger">Donate Blood</h4>
                    <p>Register to donate blood and save lives.</p>
                </div>
            </a>
        </div>

        <div class="col-md-4 mb-3">
            <a href="update_user_info.php" class="text-decoration-none">
                <div class="card dashboard-option shadow-lg p-4">
                    <h4 class="text-danger">Update Information</h4>
                    <p>Update your personal information.</p>
                </div>
            </a>
        </div>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
