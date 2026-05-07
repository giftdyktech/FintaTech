 <?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Login | Finta Tech</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(to right, #eef2f3, #cfd9df);
      font-family: 'Segoe UI', sans-serif;
    }
    .login-box {
      background-color: #fff;
      border-radius: 8px;
      box-shadow: 0 0 20px rgba(0,0,0,0.1);
      padding: 30px;
      max-width: 400px;
      margin: auto;
    }
    .login-title {
      font-size: 24px;
      font-weight: bold;
      margin-bottom: 20px;
      text-align: center;
    }
    .btn-primary {
      background-color: #007BFF;
      border: none;
    }
    .btn-primary:hover {
      background-color: #0056b3;
    }
    @media (max-width: 576px) {
      .login-box {
        padding: 20px;
      }
    }
  </style>
</head>
<body>

  <div class="container py-5">
    <div class="login-box">
      <div class="login-title">Admin Login - <a href="../fintaTech.php"> <img src="./../assets/img/logo nw.png" alt="fintatech logo" rel="icon"   style="height: 30px; "></a></div>

      <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger text-center"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
      <?php endif; ?>

      <form method="POST" action="admin_auth.php">
        <div class="mb-3">
          <label class="form-label">Username</label>
          <input type="text" name="username" class="form-control" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control" required>
        </div>

        <button class="btn btn-primary w-100">Login</button>
      </form>
    </div>
  </div>
<div class="text-center mb-4">
  <a href="../fintaTech.php" class="btn btn-outline-primary">
    <i class="fas fa-arrow-left"></i> Home
  </a>
</div>

</body>
</html>
