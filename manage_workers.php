<?php
session_start();
require_once 'db_connect.php'; // make sure you have your DB connection

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit;
}

// Handle add worker
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_worker'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if ($name && $email && $password) {
        $stmt = $conn->prepare("INSERT INTO workers (name, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $password);
        $stmt->execute();
        $stmt->close();
        header("Location: manage_workers.php");
        exit;
    }
}

// Handle delete worker
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM workers WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: manage_workers.php");
    exit;
}

// Fetch all workers
$result = $conn->query("SELECT * FROM workers ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Manage Workers - Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="style.css" />
  <style>
    .greeting { text-align: center; margin-top: 30px; font-size: 1.5rem; font-weight: 500; }
    .table-container { margin-top: 30px; }
    .add-worker-form { max-width: 400px; margin: 20px auto; padding: 20px; box-shadow: 0 0 15px rgba(0,0,0,0.1); border-radius: 10px; }
    .table th, .table td { vertical-align: middle; }
  </style>
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark bg-danger">
    <div class="container">
      <a class="navbar-brand fw-bold" href="index.html">Blood Donation System</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAdmin" aria-controls="navbarNavAdmin" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-end" id="navbarNavAdmin">
        <ul class="navbar-nav">
        <li class="nav-item"><a class="nav-link active" href="admin_dashboard.php">Admin</a></li>
        <li class="nav-item"><a class="nav-link" href="manage_workers.php">Manage Workers</a></li>
        <li class="nav-item"><a class="nav-link active" href="manage_users.php">Manage Users</a></li>
        <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
      </ul>
        </ul>
      </div>
    </div>
  </nav>

  <div class="container">
    <div class="greeting">Hello, <?php echo htmlspecialchars($_SESSION['admin_username']); ?>!</div>

    <!-- Add Worker Form -->
    <div class="add-worker-form">
      <h4 class="text-center mb-3">Add New Worker</h4>
      <form method="POST">
        <input type="hidden" name="add_worker" value="1">
        <div class="mb-3">
          <label class="form-label">Name</label>
          <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Password</label>
          <input type="text" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-danger w-100">Add Worker</button>
      </form>
    </div>

    <!-- Workers Table -->
    <div class="table-container">
      <table class="table table-bordered table-striped">
        <thead class="table-danger">
          <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['name']); ?></td>
            <td><?php echo htmlspecialchars($row['email']); ?></td>
            <td>
              <a href="edit_worker.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary">Edit</a>
              <a href="manage_workers.php?delete=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this worker?');">Delete</a>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
