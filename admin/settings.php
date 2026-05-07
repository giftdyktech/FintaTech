<?php
session_start();
require '../db.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}

$adminId = $_SESSION['admin_logged_in'];
$stmt = $conn->prepare("SELECT name, email, profile_image FROM admin_users WHERE id = ?");
$stmt->execute([$adminId]);
$admin = $stmt->fetch();

$adminName = $admin['name'] ?? 'Admin';
$adminEmail = $admin['email'] ?? '';
$adminImage = file_exists($admin['profile_image']) ? $admin['profile_image'] : '../assets/uploads/default.png';
?>

<!DOCTYPE html>
<html>
<head>
  <title>Admin Settings</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="p-4">
  <h2>Profile Settings</h2>
  <form action="update_settings.php" method="POST" enctype="multipart/form-data">
    <div class="mb-3">
      <label>Full Name</label>
      <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($adminName) ?>" required>
    </div>
    <div class="mb-3">
      <label>Change Profile Picture</label><br>
      <img src="<?= $adminImage ?>" width="100" height="100" class="rounded mb-2"><br>
      <input type="file" name="profile">
    </div>
    <div class="mb-3">
      <label>New Password (optional)</label>
      <input type="password" name="password" class="form-control">
    </div>
    <button type="submit" class="btn btn-primary">Update Settings</button>
  </form>
</body>
</html>
