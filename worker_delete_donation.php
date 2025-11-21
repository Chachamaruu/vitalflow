<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['worker_id'])) {
    header("Location: worker_login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: worker_donations.php");
    exit();
}

$donation_id = intval($_GET['id']);

// Delete the donation only
$stmt = $conn->prepare("DELETE FROM donations WHERE id = ?");
$stmt->bind_param("i", $donation_id);

if ($stmt->execute()) {
    $_SESSION['message'] = "Donation deleted successfully!";
} else {
    $_SESSION['error'] = "Error deleting donation.";
}

$stmt->close();
$conn->close();

// CORRECT REDIRECT FOR WORKERS
header("Location: worker_donations.php");
exit();
?>
