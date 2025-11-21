<?php
session_start();
require_once 'db_connect.php';

// Check admin login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit;
}

$admin_username = $_SESSION['admin_username'] ?? 'Admin';

// Get user_id from URL
$user_id = $_GET['user_id'] ?? null;
if (!$user_id) {
    die("User ID is required.");
}

// Fetch existing information
$stmt = $conn->prepare("SELECT * FROM user_information WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user_info = $result->fetch_assoc();
$stmt->close();

// If no user information exists, create a blank row
if (!$user_info) {
    $stmt = $conn->prepare("INSERT INTO user_information (user_id) VALUES (?)");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->close();

    $stmt = $conn->prepare("SELECT * FROM user_information WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $user_info = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

// Handle form submission
$message = '';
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
        $message = "User information updated successfully!";
        // Refresh info
        $stmt = $conn->prepare("SELECT * FROM user_information WHERE user_id=?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $user_info = $stmt->get_result()->fetch_assoc();
        $stmt->close();
    } else {
        $message = "Failed to update: " . $conn->error;
    }
    $update->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Edit User - Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
<link rel="stylesheet" href="style.css" />
</head>
<body>
<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-danger">
  <div class="container">
    <a class="navbar-brand" href="admin_dashboard.php">Blood Donation System</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAdmin"
        aria-controls="navbarNavAdmin" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="navbarNavAdmin">
      <ul class="navbar-nav">
        <li class="nav-item"><a class="nav-link" href="admin_dashboard.php">Admin Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="manage_workers.php">Manage Workers</a></li>
        <li class="nav-item"><a class="nav-link active" href="manage_users.php">Manage Users</a></li>
        <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-5">
    <h2 class="text-center mb-4">Edit User Information</h2>

    <?php if ($message): ?>
        <div class="alert alert-success text-center"><?php echo $message; ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($user_info['name']); ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Age</label>
            <input type="number" name="age" class="form-control" value="<?php echo htmlspecialchars($user_info['age']); ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Birthday</label>
            <input type="date" name="birthday" class="form-control" value="<?php echo htmlspecialchars($user_info['birthday']); ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Address</label>
            <input type="text" name="address" class="form-control" value="<?php echo htmlspecialchars($user_info['address']); ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">City</label>
            <input type="text" name="city" class="form-control" value="<?php echo htmlspecialchars($user_info['city']); ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Province</label>
            <input type="text" name="province" class="form-control" value="<?php echo htmlspecialchars($user_info['province']); ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Nationality</label>
            <input type="text" name="nationality" class="form-control" value="<?php echo htmlspecialchars($user_info['nationality']); ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Religion</label>
            <input type="text" name="religion" class="form-control" value="<?php echo htmlspecialchars($user_info['religion']); ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Blood Type</label>
            <input type="text" name="blood_type" class="form-control" value="<?php echo htmlspecialchars($user_info['blood_type']); ?>">
        </div>

        <button type="submit" class="btn btn-danger w-100">Update User Info</button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
