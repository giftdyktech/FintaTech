<?php
require_once 'includes/config.php';
require_once 'includes/db.php';

if (!isset($_GET['id'])) {
    die('Project ID not specified');
}

$projectId = (int)$_GET['id'];
$project = $db->prepare("SELECT * FROM projects WHERE id = ?");
$project->execute([$projectId]);
$project = $project->fetch(PDO::FETCH_ASSOC);

if (!$project) {
    die('Project not found');
}

$images = $db->prepare("SELECT * FROM project_images WHERE project_id = ? ORDER BY display_order");
$images->execute([$projectId]);
$images = $images->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="modal-content">
    <span class="close-modal">&times;</span>
    <h2><?= htmlspecialchars($project['title']) ?></h2>
    <p class="project-category"><?= htmlspecialchars($project['category']) ?></p>
    <p class="project-description"><?= htmlspecialchars($project['description']) ?></p>
    
    <div class="project-gallery">
        <?php foreach ($images as $image): ?>
            <div class="gallery-item">
                <img src="<?= htmlspecialchars($image['image_path']) ?>" 
                     alt="<?= htmlspecialchars($image['caption'] ?? $project['title']) ?>"
                     loading="lazy">
                <?php if (!empty($image['caption'])): ?>
                    <p class="image-caption"><?= htmlspecialchars($image['caption']) ?></p>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
</div>