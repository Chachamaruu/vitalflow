<?php
session_start();
require 'db_connect.php';

// Redirect if admin not logged in
if (empty($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit;
}

// Handle delete record
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM blood_inventory WHERE id=$id");
    header('location: blood_inventory.php');
    exit;
}

// Fetch inventory
$result = mysqli_query($conn, "SELECT id, blood_type, quantity FROM blood_inventory ORDER BY blood_type ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Blood Inventory Management | Blood Donation System</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-danger">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.html">Blood Donation System</a>
        <div class="collapse navbar-collapse justify-content-end">
            <ul class="navbar-nav">
                <li class="nav-item"><a class="nav-link" href="admin_dashboard.php">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link active" href="blood_inventory.php">Blood Inventory</a></li>
                <li class="nav-item"><a class="nav-link" href="?logout=true">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container py-5">
    <div class="card shadow p-4">
        <h3 class="mb-4 text-center text-danger">🩸 Blood Inventory</h3>
        <table class="table table-bordered table-striped text-center">
            <thead class="table-danger">
                <tr>
                    <th>ID</th>
                    <th>Blood Type</th>
                    <th>Quantity</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['blood_type']) ?></td>
                    <td><?= $row['quantity'] ?></td>
                    <td>
                        <a href="?delete=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this record?')">Delete</a>
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
