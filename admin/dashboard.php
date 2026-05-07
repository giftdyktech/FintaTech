 <?php
session_start();
require '../db.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}

$adminId = $_SESSION['admin_logged_in'];

$stmt = $conn->prepare("SELECT username, profile_image FROM admin_users WHERE id = ?");
$stmt->bind_param("i", $adminId);
$stmt->execute();
$result = $stmt->get_result();
$admin = $result->fetch_assoc();

$adminName = $admin['username'] ?? 'Admin';
$adminImage = (!empty($admin['profile_image']) && file_exists($admin['profile_image'])) 
              ? $admin['profile_image'] 
              : '../assets/uploads/default.png';
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8">
  <title>Finta Tech Admin Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
 <style>
  :root {
  --blue1: #007cf0;
  --blue2: #00dfd8;
  --light: #ffffff;
  --dark: #1e1e2f;
}

[data-theme="dark"] {
  --light: #1e1e2f;
  --dark: #ffffff;
  background-color: #121212;
  color: var(--dark);
}

body {
  margin: 0;
  padding: 0;
  font-family: 'Segoe UI', sans-serif;
  transition: background 0.3s, color 0.3s;
}

.bg-gradient {
  background: linear-gradient(135deg, var(--blue1), var(--blue2));
}

.sidebar {
  width: 250px;
  min-height: 100vh;
  color: white;
  position: fixed;
  z-index: 1000;
  background-color: blue;
}

.sidebar .nav-link {
  color: white;
  transition: 0.3s;
}
.sidebar .nav-link:hover {
  background-color:  orange;
  border-radius: 6px;
}

.main-content {
  margin-left: 250px;
  transition: margin-left 0.3s ease;
}

.card.dashboard-card {
  padding: 20px;
  text-align: center;
  border: none;
  border-radius: 12px;
  background: white;
  box-shadow: 0 4px 20px rgba(0,0,0,0.1);
  transition: transform 0.3s ease;
}
.card.dashboard-card:hover {
  transform: translateY(-5px);
}

/* Animations */
.animate {
  animation-duration: 0.8s;
}
.fadeInUp {
  animation-name: fadeInUp;
}
@keyframes fadeInUp {
  from {opacity: 0; transform: translateY(20px);}
  to {opacity: 1; transform: translateY(0);}
}

/* Responsive */
@media (max-width: 768px) {
  .main-content {
    margin-left: 0;
  }
  .sidebar {
    display: none;
  }
  .sidebar.active {
    display: block;
    position: absolute;
    top: 0; left: 0;
    height: 100%;
    /* background: linear-gradient(135deg, var(--blue1), var(--blue2)); */
    background: blue;
  }
}

/* @media (max-width: 768px) {
  .sidebar.active {
    height: 100vh; /* FULL screen height */
    /* overflow-y: auto; enable scrolling if content exceeds height */
    /* position: fixed; */
    /* top: 0; */
    /* left: 0; */
    /* z-index: 1000; */
  /* } */
/* } */ 


header.sticky-top {
  z-index: 900;
}

.sidebar.active {
  z-index: 1000;
}
.sidebar.active {
  animation: slideInLeft 0.3s ease forwards;
}

@keyframes slideInLeft {
  from { transform: translateX(-100%); opacity: 0; }
  to { transform: translateX(0); opacity: 1; }
}


/* When sidebar is active, blur & dim the main page */
#mainWrapper.blur-active {
  backdrop-filter: blur(8px);
  -webkit-backdrop-filter: blur(8px);
  background-color: rgba(255, 255, 255, 0.6); /* soft white overlay */
  transition: all 0.3s ease-in-out;
  pointer-events: none; /* disables clicks underneath the blur */
}

</style>
</head>
<body>

<!-- Sidebar -->
<nav id="sidebar" class="sidebar bg-gradient">
  <div class="sidebar-header text-center py-4">
    <img src="<?= $adminImage ?>" class="rounded-circle" width="80" height="80" alt="Admin">
    <h5 class="mt-2"><?= htmlspecialchars($adminName) ?>
  </h5>
  
    <form action="upload_profile.php" method="POST" enctype="multipart/form-data" class="mt-2">
      <input type="file" name="profile" class="form-control form-control-sm">
      <button type="submit" class="btn btn-light btn-sm mt-1">Upload</button>
    </form>
  </div>
  <ul class="nav flex-column p-3">
    <li class="nav-item"><a href="./dashb.php" class="nav-link"><i class="fas fa-briefcase me-2"></i> Manage Jobs</a></li>
    <li class="nav-item"><a href="./portfolio/view_projects.php" class="nav-link"><i class="fas fa-image me-2"></i> Portfolios</a></li>
    <li class="nav-item"><a href="update_login.php" class="nav-link"><i class="fas fa-user-cog me-2"></i> Update Login</a></li>

    <li class="nav-item mt-3"><a href="logout.php" class="btn btn w-100" style="background:orange;"><i class="fas fa-sign-out-alt"></i> Sign Out</a></li>
  </ul>
</nav>

<!-- Main Content -->
<div class="main-content">
  <!-- <br> 
<img src="../assets/img/logo nw.png" alt="fintatech logo" rel="icon"   style="height: 30px; "> -->

  <header class="d-flex justify-content-between align-items-center p-3 bg-white shadow-sm sticky-top">

  
    <h4> <?php
date_default_timezone_set("Africa/Lagos"); // Your timezone

$hour = (int) date('G'); // Get current hour (0–23)

if ($hour >= 5 && $hour < 12) {
    $greeting = "Good morning";
} elseif ($hour >= 12 && $hour < 17) {
    $greeting = "Good afternoon";
} elseif ($hour >= 17 && $hour < 21) {
    $greeting = "Good evening";
} else {
    $greeting = "Hello";
}
?>
<h4 style="
  font-size: 1.1rem;
  font-weight: 600;
  color: #007cf0;
  background: linear-gradient(to right,rgb(19, 19, 228),rgb(246, 148, 11));
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
  animation: fadeGreeting 1s ease-in;
"><?= $greeting ?>, <?= htmlspecialchars($adminName) ?> 👋</h4>
</h4>
    <button class="btn btn-outline-primary d-md-none" id="toggleSidebar"><i class="fas fa-bars"></i></button>
  </header>

  <section class="p-4">
    <div class="row g-4">
      
      <div class="col-md-4">
        <div class="card dashboard-card animate fadeInUp">
          <i class="fas fa-briefcase fa-2x text-primary mb-2"></i>
          <h5>Jobs Posted</h5>
          <p>Manage all job entries</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card dashboard-card animate fadeInUp">
          <i class="fas fa-image fa-2x text-primary mb-2"></i>
          <h5>Portfolios</h5>
          <p>Upload your recent work</p>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card dashboard-card animate fadeInUp">
          <i class="fas fa-user-cog me-2 fa-2x text-primary mb-2"></i>
          <h5>Login Details</h5>
          <p>Update your Login details</p>
        </div>
      </div>

      

    </div>
  </section>
</div>
   
<!-- Scripts -->

 

<script>
  document.getElementById("toggleSidebar").addEventListener("click", () => {
    document.getElementById("sidebar").classList.toggle("active");
  });

  document.getElementById("themeToggle")?.addEventListener("click", () => {
    const currentTheme = document.documentElement.getAttribute("data-theme");
    document.documentElement.setAttribute("data-theme", currentTheme === "dark" ? "light" : "dark");
  });
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
