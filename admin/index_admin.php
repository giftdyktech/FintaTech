<?php
require_once 'includes/config.php';
require_once 'includes/db.php';

// Get all projects
$projects = $db->query("SELECT * FROM projects ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);

// Get unique categories
$categories = $db->query("SELECT DISTINCT category FROM projects")->fetchAll(PDO::FETCH_COLUMN);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <h1 class="gradient-text">Our Portfolio</h1>
        <div class="search-container">
            <input type="text" id="search-input" placeholder="Search projects...">
            <button id="search-btn">Search</button>
        </div>
        <div class="filter-container">
            <button class="filter-btn active" data-filter="all">All</button>
            <?php foreach ($categories as $category): ?>
                <button class="filter-btn" data-filter="<?= htmlspecialchars(strtolower(str_replace(' ', '-', $category))) ?>">
                    <?= htmlspecialchars($category) ?>
                </button>
            <?php endforeach; ?>
        </div>
    </header>

    <main class="portfolio-grid">
        <?php foreach ($projects as $project): ?>
            <div class="portfolio-item" 
                 data-category="<?= htmlspecialchars(strtolower(str_replace(' ', '-', $project['category']))) ?>"
                 data-title="<?= htmlspecialchars(strtolower($project['title'])) ?>">
                <img src="<?= htmlspecialchars($project['thumbnail']) ?>" alt="<?= htmlspecialchars($project['title']) ?>" loading="lazy">
                <div class="overlay">
                    <h3><?= htmlspecialchars($project['title']) ?></h3>
                    <p><?= htmlspecialchars($project['category']) ?></p>
                    <button class="view-btn" data-project-id="<?= $project['id'] ?>">View Project</button>
                </div>
            </div>
        <?php endforeach; ?>
    </main>

    <!-- Project Modal Container -->
    <div id="project-modal" class="modal">
        <!-- Content loaded via AJAX from project-modal.php -->
    </div>

    <script src="assets/js/main.js"></script>
</body>
</html>