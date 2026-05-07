<?php
// include '../db.php'; // This must define $conn as a MySQLi connection
include __DIR__ . '/db.php';

// Validate and sanitize the ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<div class='modal-body'>Invalid project ID.</div>";
    exit;
}

$id = (int) $_GET['id'];

// Prepare and execute the query
$stmt = $conn->prepare("SELECT * FROM portfolio_projects WHERE id = ?");
$stmt->bind_param("i", $id);

if (!$stmt->execute()) {
    echo "<div class='modal-body'>Query failed: " . htmlspecialchars($stmt->error) . "</div>";
    exit;
}

$result = $stmt->get_result();
if ($result->num_rows === 0) {
    echo "<div class='modal-body'>Project not found.</div>";
    exit;
}

$p = $result->fetch_assoc();
?>

<div class="modal-header">
  <h5 class="modal-title"><?= htmlspecialchars($p['title']) ?></h5>
  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
<div class="modal-body">
  <img src="assets/uploads/<?= htmlspecialchars($p['image']) ?>" class="img-fluid mb-3" alt="<?= htmlspecialchars($p['title']) ?>">
  <p><?= nl2br(htmlspecialchars($p['description'])) ?></p>
  <div class="d-flex gap-3">
    <?php if (!empty($p['demo_link'])): ?>
      <a href="<?= htmlspecialchars($p['demo_link']) ?>" target="_blank" class="btn btn-success">Live Demo</a>
    <?php endif; ?>
    <?php if (!empty($p['github_link'])): ?>
      <a href="<?= htmlspecialchars($p['github_link']) ?>" target="_blank" class="btn btn-dark">GitHub</a>
    <?php endif; ?>
  </div>
</div>
