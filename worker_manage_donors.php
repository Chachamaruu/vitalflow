<?php
session_start();
require_once 'db_connect.php';

// Check if worker is logged in
if (!isset($_SESSION['worker_logged_in']) || $_SESSION['worker_logged_in'] !== true) {
    header("Location: worker_login.php");
    exit;
}

$worker_email = $_SESSION['worker_email'];

// Fetch worker's name
$stmt = $conn->prepare("SELECT name FROM workers WHERE email=?");
$stmt->bind_param("s", $worker_email);
$stmt->execute();
$stmt->bind_result($worker_name);
$stmt->fetch();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Manage Donors - Worker</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-danger">
  <div class="container">
    <a class="navbar-brand" href="worker_dashboard.php">Blood Donation System</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
      data-bs-target="#navbarNavWorker">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-end" id="navbarNavWorker">
      <ul class="navbar-nav">
        <li class="nav-item"><a class="nav-link active" href="worker_dashboard.php">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="worker_available_blood.php">Available Blood</a></li>
        <li class="nav-item"><a class="nav-link" href="worker_manage_donors.php">Manage Donors</a></li>
        <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<section class="container mt-5">
    <h2 class="text-center mb-4">Manage Donors</h2>

    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-danger">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Donation History</th>
                    <th>PDF</th>
                </tr>
            </thead>
            <tbody>
            <?php
            // FIX: KEEP DONOR EVEN IF ALL DONATIONS ARE DELETED
            $donors_result = $conn->query("
                SELECT 
                    u.id, 
                    u.fullname, 
                    u.email,
                    COUNT(d.id) AS total_donations
                FROM users u
                LEFT JOIN donations d ON u.id = d.user_id
                GROUP BY u.id
                HAVING COUNT(d.id) >= 0
                ORDER BY u.fullname ASC
            ");

            if ($donors_result->num_rows > 0) {
                while ($donor = $donors_result->fetch_assoc()) {
                    echo "
                    <tr>
                        <td>{$donor['id']}</td>
                        <td>{$donor['fullname']}</td>
                        <td>{$donor['email']}</td>
                        <td>
                            <a href='view_donations.php?user_id={$donor['id']}' 
                               class='btn btn-sm btn-info'>
                               View Donations ({$donor['total_donations']})
                            </a>
                        </td>
                        <td>
                            <a href='download_user_donations.php?user_id={$donor['id']}'
                               class='btn btn-sm btn-success'>
                               Download PDF
                            </a>
                        </td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='5' class='text-center'>No donors found</td></tr>";
            }
            ?>
            </tbody>
        </table>
    </div>

</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
