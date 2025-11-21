<?php
session_start();
require_once 'db_connect.php';

// Check if worker is logged in
if (!isset($_SESSION['worker_logged_in']) || $_SESSION['worker_logged_in'] !== true) {
    header("Location: worker_login.php");
    exit;
}

// Fetch worker's name for greeting
$worker_email = $_SESSION['worker_email'];
$stmt = $conn->prepare("SELECT name FROM workers WHERE email = ?");
$stmt->bind_param("s", $worker_email);
$stmt->execute();
$stmt->bind_result($worker_name);
$stmt->fetch();
$stmt->close();

// Handle delete donor action
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();
    $stmt->close();
    header("Location: manage_donors.php");
    exit;
}

// Fetch all donors
$donors = $conn->query("SELECT * FROM users ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Manage Donors - Worker Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">
<style>
.table-container {
    margin-top: 40px;
}
.table th, .table td {
    vertical-align: middle;
}
.action-btns a {
    margin-right: 5px;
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
