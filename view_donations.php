<?php
session_start();
require_once 'db_connect.php';

// Require worker login
if (!isset($_SESSION['worker_logged_in']) || $_SESSION['worker_logged_in'] !== true) {
    header("Location: worker_login.php");
    exit;
}

if (!isset($_GET['user_id'])) {
    echo "Invalid request.";
    exit;
}

$user_id = intval($_GET['user_id']);

// Fetch donor basic information
$stmt = $conn->prepare("SELECT fullname, email FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->store_result();
$stmt->bind_result($fullname, $email);
$stmt->fetch();
$stmt->close();

if (empty($fullname)) {
    echo "User not found.";
    exit;
}

// Fetch donation history
$donations = $conn->prepare("
    SELECT id, blood_type, quantity, donation_date 
    FROM donations 
    WHERE user_id = ?
    ORDER BY donation_date DESC
");
$donations->bind_param("i", $user_id);
$donations->execute();
$donation_result = $donations->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Donation History - Worker</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-danger">
  <div class="container">
    <a class="navbar-brand" href="worker_dashboard.php">Blood Donation System</a>
  </div>
</nav>

<div class="container mt-5">
    <h2 class="text-center mb-4">Donation History</h2>

    <div class="card p-4 shadow-sm mb-4">
        <h4>Donor Information</h4>
        <p><strong>Name:</strong> <?php echo htmlspecialchars($fullname); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-danger">
                <tr>
                    <th>ID</th>
                    <th>Blood Type</th>
                    <th>Quantity (Units)</th>
                    <th>Donation Date</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($donation_result->num_rows > 0): ?>
                    <?php while ($row = $donation_result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo htmlspecialchars($row['blood_type']); ?></td>
                        <td><?php echo htmlspecialchars($row['quantity']); ?></td>
                        <td><?php echo htmlspecialchars($row['donation_date']); ?></td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="text-center">No donations found</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <a href="worker_manage_donors.php" class="btn btn-secondary mt-3">Back</a>
</div>

</body>
</html>
