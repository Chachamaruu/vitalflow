<?php
session_start();
require_once 'db_connect.php';

// Check if worker is logged in
if (!isset($_SESSION['worker_logged_in']) || $_SESSION['worker_logged_in'] !== true) {
    header("Location: worker_login.php");
    exit;
}

// Check if donation ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: worker_manage_donors.php"); // redirect if no ID
    exit;
}

$donation_id = intval($_GET['id']);

// Delete donation
$stmt = $conn->prepare("DELETE FROM donations WHERE id = ?");
$stmt->bind_param("i", $donation_id);

if ($stmt->execute()) {
    $stmt->close();
    header("Location: worker_manage_donors.php?message=Donation deleted successfully");
    exit;
} else {
    $error = $stmt->error;
    $stmt->close();
    die("Failed to delete donation: $error");
}
