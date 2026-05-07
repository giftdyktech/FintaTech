 <?php
session_start();
require '../db.php';

if (!isset($_SESSION['admin_logged_in'])) {
  header("Location: login.php");
  exit;
}

$adminId = $_SESSION['admin_logged_in'];
$success = false;
$error = "";

// Fetch current username
$stmt = $conn->prepare("SELECT username FROM admin_users WHERE id = ?");
$stmt->bind_param("i", $adminId);
$stmt->execute();
$result = $stmt->get_result();
$admin = $result->fetch_assoc();
$currentUsername = $admin['username'] ?? '';

// Handle update
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $newUsername = trim($_POST['username']);
  $newPassword = password_hash(trim($_POST['password']), PASSWORD_DEFAULT);

  $stmt = $conn->prepare("UPDATE admin_users SET username = ?, password = ? WHERE id = ?");
  if ($stmt) {
    $stmt->bind_param("ssi", $newUsername, $newPassword, $adminId);
    $stmt->execute();
    $success = true;
    $currentUsername = $newUsername; // Reflect updated username
  } else {
    $error = "Database error: " . $conn->error;
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Update Login Info</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap & Font Awesome -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f4f6f8;
      font-family: 'Segoe UI', sans-serif;
    }
    .form-box {
      max-width: 500px;
      margin: auto;
      margin-top: 50px;
      background-color: #fff;
      padding: 30px;
      border-radius: 8px;
      box-shadow: 0 0 15px rgba(0,0,0,0.1);
    }
    h2 {
      color: #007BFF;
      text-align: center;
      margin-bottom: 25px;
    }
    .btn-blue {
      background-color: #007BFF;
      color: #fff;
      border: none;
      font-weight: bold;
      padding: 10px;
      border-radius: 6px;
      text-decoration: none;
    }
    .btn-blue:hover {
      background-color: #0056b3;
    }
    @media (max-width: 576px) {
      .form-box {
        padding: 20px;
        margin-top: 30px;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <?php if ($success): ?>
      <div class="alert alert-success text-center mt-4">✅ Login credentials updated successfully!</div>
    <?php elseif (!empty($error)): ?>
      <div class="alert alert-danger text-center mt-4"><?= $error ?></div>
    <?php endif; ?>

    <div class="form-box">
      <h2>Update Login Credentials</h2>
      <form method="POST">
        <div class="mb-3">
          <label class="form-label">New Username</label>
          <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($currentUsername) ?>" required>
        </div>
        <div class="mb-3">
          <label class="form-label">New Password</label>
          <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn-blue w-100"><i class="fas fa-save"></i> Update Info</button>
        <a href="dashboard.php" class="btn btn-outline-secondary w-100 mt-2"><i class="fas fa-arrow-left"></i> Back</a>
      </form>
    </div>
  </div>
</body>
</html>
