<?php
session_start();
require_once 'db_connect.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit;
}

$admin_username = $_SESSION['admin_username'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Admin Dashboard - Blood Donation System</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
<link rel="stylesheet" href="style.css" />
<style>
.dashboard-option {
    transition: transform 0.2s;
    cursor: pointer;
}
.dashboard-option:hover {
    transform: scale(1.05);
}
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-danger">
  <div class="container">
    <a class="navbar-brand" href="admin_dashboard.php">Blood Donation System</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAdmin"
        aria-controls="navbarNavAdmin" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="navbarNavAdmin">
      <ul class="navbar-nav">
        <li class="nav-item"><a class="nav-link active" href="admin_dashboard.php">Admin</a></li>
        <li class="nav-item"><a class="nav-link" href="manage_workers.php">Manage Workers</a></li>
        <li class="nav-item"><a class="nav-link active" href="manage_users.php">Manage Users</a></li>
        <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<section class="container text-center mt-5">
    <h2>Welcome, <?php echo htmlspecialchars($admin_username); ?>!</h2>
    <p class="mb-4">Choose an option below:</p>

    <div class="row justify-content-center">

        <!-- Manage Workers -->
        <div class="col-md-4 mb-3">
            <a href="manage_workers.php" class="text-decoration-none">
                <div class="card dashboard-option shadow-lg p-4">
                    <h4 class="text-danger">Manage Employees</h4>
                    <p>Create, edit, or delete worker accounts.</p>
                </div>
            </a>
        </div>

        <!-- Manage Users -->
        <div class="col-md-4 mb-3">
            <a href="manage_users.php" class="text-decoration-none">
                <div class="card dashboard-option shadow-lg p-4">
                    <h4 class="text-danger">Manage Users</h4>
                    <p>Edit or update users' information.</p>
                </div>
            </a>
        </div>

    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
