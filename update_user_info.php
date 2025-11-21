<?php
session_start();
require_once 'db_connect.php';

if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id']; // make sure you set this at login
$message = '';

// Check if user_information exists
$sql = "SELECT * FROM user_information WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    // Insert a blank row if not exists
    $insert = $conn->prepare("INSERT INTO user_information (user_id) VALUES (?)");
    $insert->bind_param("i", $user_id);
    $insert->execute();
    $insert->close();

    // Fetch again
    $stmt->execute();
    $result = $stmt->get_result();
}

$user_info = $result->fetch_assoc();
$stmt->close();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $age = $_POST['age'] ?? null;
    $birthday = $_POST['birthday'] ?? null;
    $address = $_POST['address'] ?? '';
    $city = $_POST['city'] ?? '';
    $province = $_POST['province'] ?? '';
    $nationality = $_POST['nationality'] ?? '';
    $religion = $_POST['religion'] ?? '';
    $blood_type = $_POST['blood_type'] ?? '';

    $update = $conn->prepare("
        UPDATE user_information 
        SET name=?, age=?, birthday=?, address=?, city=?, province=?, nationality=?, religion=?, blood_type=?
        WHERE user_id=?
    ");
    $update->bind_param(
        "sisssssssi",
        $name, $age, $birthday, $address, $city, $province, $nationality, $religion, $blood_type, $user_id
    );
    if ($update->execute()) {
        $message = "Information updated successfully!";
    } else {
        $message = "Failed to update: " . $conn->error;
    }
    $update->close();

    // Refresh the info
    $stmt = $conn->prepare("SELECT * FROM user_information WHERE user_id=?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $user_info = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Update Information - Blood Donation System</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
<link rel="stylesheet" href="style.css" />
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
    <h2 class="mb-4 text-center">Update Your Information</h2>

    <?php if ($message): ?>
        <div class="alert alert-success"><?php echo $message; ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($user_info['name'] ?? ''); ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Age</label>
            <input type="number" name="age" class="form-control" value="<?php echo htmlspecialchars($user_info['age'] ?? ''); ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Birthday</label>
            <input type="date" name="birthday" class="form-control" value="<?php echo htmlspecialchars($user_info['birthday'] ?? ''); ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Address</label>
            <input type="text" name="address" class="form-control" value="<?php echo htmlspecialchars($user_info['address'] ?? ''); ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">City</label>
            <input type="text" name="city" class="form-control" value="<?php echo htmlspecialchars($user_info['city'] ?? ''); ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Province</label>
            <input type="text" name="province" class="form-control" value="<?php echo htmlspecialchars($user_info['province'] ?? ''); ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Nationality</label>
            <input type="text" name="nationality" class="form-control" value="<?php echo htmlspecialchars($user_info['nationality'] ?? ''); ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Religion</label>
            <input type="text" name="religion" class="form-control" value="<?php echo htmlspecialchars($user_info['religion'] ?? ''); ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Blood Type</label>
            <input type="text" name="blood_type" class="form-control" value="<?php echo htmlspecialchars($user_info['blood_type'] ?? ''); ?>">
        </div>

        <button type="submit" class="btn btn-danger w-100">Update Information</button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
