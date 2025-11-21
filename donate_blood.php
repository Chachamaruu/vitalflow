<?php
session_start();
require_once 'db_connect.php';

if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $blood_type = $_POST['blood_type'] ?? '';
    $donation_date = $_POST['donation_date'] ?? '';
    $quantity_ml = $_POST['quantity_ml'] ?? '';

    if ($blood_type && $donation_date && $quantity_ml) {
        $stmt = $conn->prepare("INSERT INTO donations (user_id, blood_type, donation_date, quantity_ml) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("issi", $user_id, $blood_type, $donation_date, $quantity_ml);
        if ($stmt->execute()) {
            $message = "Thank you, your blood donation has been recorded!";
        } else {
            $message = "Error: Could not save your donation.";
        }
        $stmt->close();
    } else {
        $message = "Please fill in all fields.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Donate Blood</title>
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
    <h2 class="mb-4">Hello, <?php echo htmlspecialchars($user_name); ?>! Donate Blood</h2>

    <?php if ($message) : ?>
      <div class="alert alert-info"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="mb-3">
        <label for="blood_type" class="form-label">Blood Type</label>
        <select class="form-select" id="blood_type" name="blood_type" required>
          <option value="">Select Blood Type</option>
          <option value="A+">A+</option>
          <option value="A-">A-</option>
          <option value="B+">B+</option>
          <option value="B-">B-</option>
          <option value="AB+">AB+</option>
          <option value="AB-">AB-</option>
          <option value="O+">O+</option>
          <option value="O-">O-</option>
        </select>
      </div>

      <div class="mb-3">
        <label for="donation_date" class="form-label">Donation Date</label>
        <input type="date" class="form-control" id="donation_date" name="donation_date" required>
      </div>

      <div class="mb-3">
        <label for="quantity_ml" class="form-label">Quantity (ml)</label>
        <input type="number" class="form-control" id="quantity_ml" name="quantity_ml" min="100" max="1000" required>
      </div>

      <button type="submit" class="btn btn-danger">Submit Donation</button>
    </form>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
