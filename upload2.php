
<?php
include './db.php';
// session_start();

// // Redirect if not logged in
// if (!isset($_SESSION['admin_logged_in'])) {
//     header("Location: login.php");
//     exit;
// }

 
// Handle sorting and filtering
$sort = (isset($_GET['sort']) && $_GET['sort'] === 'oldest') ? 'ASC' : 'DESC';
$category = $_GET['category'] ?? '';

$sql = "SELECT * FROM portfolio_projects";
$params = [];
$types = "";

if ($category) {
    $sql .= " WHERE category = ?";
    $params[] = $category;
    $types .= "s";
}

$sql .= " ORDER BY created_at $sort";

$stmt = $conn->prepare($sql);
if ($params) {
    $stmt->bind_param($types, ...$params);
}

if (!$stmt->execute()) {
    die("Query failed: " . $stmt->error);
}

$result = $stmt->get_result();
if (!$result) {
    die("Failed to get result: " . $stmt->error);
}

$projects = $result->fetch_all(MYSQLI_ASSOC);
?>

<!-- HTML Starts Here -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>FintaTech Projects</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="filters">
    <a href="?">All</a>
    <a href="?category=Web">Web</a>
    <a href="?category=Design">Design</a>
    <a href="?category=Branding">Branding</a>
</div>

<div class="sort">
    <a href="?sort=newest">Newest</a> | <a href="?sort=oldest">Oldest</a>
</div>

<div class="grid">
<?php foreach ($projects as $p): ?>
    <div class="card">
        <img src="assets/uploads/<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['title']) ?>" onclick="openModal(<?= $p['id'] ?>)">
        <h3><?= htmlspecialchars($p['title']) ?></h3>
        <p><?= htmlspecialchars(substr($p['description'], 0, 100)) ?>...</p>
        <button onclick="openModal(<?= $p['id'] ?>)">View</button>
    </div>
<?php endforeach; ?>
</div>

<!-- Modal -->
<div class="modal fade" id="projectModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content" id="modalContent">
      <!-- Content will be loaded here dynamically -->
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function openModal(id) {
  fetch('get_project.php?id=' + id)
    .then(res => res.text())
    .then(html => {
      document.getElementById('modalContent').innerHTML = html;
      const modal = new bootstrap.Modal(document.getElementById('projectModal'));
      modal.show();
    });
}
</script>

</body>
</html>
