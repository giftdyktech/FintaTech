 <?php
// session_start();
// if (!isset($_SESSION['admin_logged_in'])) {
//     header("Location: login.php");
//     exit;
// }
include '../db.php';

$jobs = $conn->query("SELECT * FROM jobs ORDER BY id DESC");
?>


<?php
 
$adminName = $_SESSION['admin_name'];
$adminProfile = $_SESSION['admin_profile'] ?? '../assets/img/mypicture.jpg';
?>
<!DOCTYPE html>
<html lang="en">
<head>
   
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="d-flex">
  <!-- Sidebar -->
  <div id="sidebar" class="bg-dark text-white p-3 vh-100">
    <div class="text-center mb-4">
      <img src="<?= $adminProfile ?>" alt="Profile" class="rounded-circle" width="80" height="80">
      <h5 class="mt-2"><?= htmlspecialchars($adminName) ?></h5>
    </div>
    <ul class="nav flex-column">
      <li class="nav-item mb-2">
        <a href="manage_jobs.php" class="nav-link text-white">📁 Manage Jobs</a>
      </li>
      <li class="nav-item mb-2">
        <a href="manage_testimonials.php" class="nav-link text-white">💬 Manage Testimonials</a>
      </li>
      <li class="nav-item mb-2">
        <a href="manage_portfolios.php" class="nav-link text-white">🖼️ Manage Portfolios</a>
      </li>
      <li class="nav-item mb-2">
        <a href="messages.php" class="nav-link text-white">📨 Messages</a>
      </li>
      <li class="nav-item mt-4">
        <a href="logout.php" class="btn btn-danger w-100">Sign Out</a>
      </li>
    </ul>
  </div>

  <!-- Main Content -->
  <div class="flex-grow-1 p-4">
    <h2>Welcome, <?= htmlspecialchars($adminName) ?> 👋</h2>
    <p>Use the side menu to manage content.</p>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

