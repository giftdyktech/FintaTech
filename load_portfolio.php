<?php
include './db.php';

$category = $_GET['category'] ?? '';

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
$stmt->execute();
$result = $stmt->get_result();
$projects = $result->fetch_all(MYSQLI_ASSOC);

foreach ($projects as $p): ?>
  <div class="col-md-4">
    <div class="card project-card h-100">
      <img src="assets/uploads/<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['title']) ?>">
      <div class="card-body">
        <h3><?= htmlspecialchars($p['title']) ?></h3>
        <p><?= htmlspecialchars(substr($p['description'], 0, 100)) ?>...</p>
        <button class="btn btn-view mt-2" onclick="openModal(<?= $p['id'] ?>)">View</button>
      </div>
    </div>
  </div>
<?php endforeach; ?>
