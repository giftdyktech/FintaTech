<?php
require_once '../includes/db.php';

if (!isset($_GET['id'])) {
    die('Project ID not specified');
}

$projectId = (int)$_GET['id'];

// Get project details
$project = $db->prepare("SELECT p.*, a.username as admin_name 
                         FROM portfolio_projects p
                         LEFT JOIN admin_users a ON p.admin_id = a.id
                         WHERE p.id = ?");
$project->execute([$projectId]);
$project = $project->fetch(PDO::FETCH_ASSOC);

if (!$project) {
    die('Project not found');
}

// Get project images
$images = $db->prepare("SELECT * FROM portfolio_project_images 
                        WHERE project_id = ? 
                        ORDER BY display_order");
$images->execute([$projectId]);
$images = $images->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="modal-header">
    <h2><?= htmlspecialchars($project['title']) ?></h2>
    <p class="project-meta">
        <span class="project-category"><?= htmlspecialchars($project['category']) ?></span>
        <span class="project-date">Added on <?= date('F j, Y', strtotime($project['created_at'])) ?></span>
        <?php if ($project['admin_name']): ?>
            <span class="project-admin">by <?= htmlspecialchars($project['admin_name']) ?></span>
        <?php endif; ?>
    </p>
</div>

<div class="modal-body">
    <?php if (!empty($project['description'])): ?>
        <div class="project-description">
            <?= nl2br(htmlspecialchars($project['description'])) ?>
        </div>
    <?php endif; ?>
    
    <div class="project-gallery">
        <?php foreach ($images as $image): ?>
            <div class="gallery-item">
                <img src="../uploads/portfolio/<?= htmlspecialchars($image['image_path']) ?>" 
                     alt="<?= htmlspecialchars($image['caption'] ?? $project['title']) ?>"
                     loading="lazy">
                <?php if (!empty($image['caption'])): ?>
                    <p class="image-caption"><?= htmlspecialchars($image['caption']) ?></p>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
</div>