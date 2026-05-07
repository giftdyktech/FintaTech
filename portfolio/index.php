 <?php
require_once '../includes/db.php';
 
// Get all projects with their first image as thumbnail
$query = "SELECT p.*, 
          (SELECT COUNT(*) FROM portfolio_project_images WHERE project_id = p.id) as image_count
          FROM portfolio_projects p
          ORDER BY p.created_at DESC";
$projects = $db->query($query)->fetchAll(PDO::FETCH_ASSOC);

// Get unique categories for filters
$categories = $db->query("SELECT DISTINCT category FROM portfolio_projects")->fetchAll(PDO::FETCH_COLUMN);
?>

<!DOCTYPE html>
<html lang="en">
<head>
     
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Portfolio | Finta Tech</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="portfolio-container">
        <header class="portfolio-header">
            <h1 class="gradient-heading">Our Creative Portfolio</h1>
            
            <div class="portfolio-controls">
                <div class="search-box">
                    <input type="text" id="portfolio-search" placeholder="Search projects...">
                    <button id="search-btn"><i class="fas fa-search"></i></button>
                </div>
                
                <div class="filter-scroll">
                    <div class="filter-buttons">
                        <button class="filter-btn active" data-filter="all">All Projects</button>
                        <?php foreach ($categories as $category): ?>
                            <button class="filter-btn" data-filter="<?= htmlspecialchars(strtolower(str_replace(' ', '-', $category))) ?>">
                                <?= htmlspecialchars($category) ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </header>

        <main class="portfolio-grid">
            <?php foreach ($projects as $project): ?>
                <div class="portfolio-card" 
                     data-category="<?= htmlspecialchars(strtolower(str_replace(' ', '-', $project['category']))) ?>"
                     data-title="<?= htmlspecialchars(strtolower($project['title'])) ?>">
                    
                    <div class="card-image">
                        <img src="../uploads/portfolio/<?= htmlspecialchars($project['thumbnail']) ?>" 
                             alt="<?= htmlspecialchars($project['title']) ?>" 
                             loading="lazy">
                        <div class="image-overlay"></div>
                    </div>
                    
                    <div class="card-content">
                        <h3><?= htmlspecialchars($project['title']) ?></h3>
                        <span class="category-badge"><?= htmlspecialchars($project['category']) ?></span>
                        <div class="card-actions">
                            <button class="view-btn" data-project-id="<?= $project['id'] ?>">
                                <i class="fas fa-eye"></i> View Project
                            </button>
                            <span class="image-count">
                                <i class="fas fa-images"></i> <?= $project['image_count'] ?>
                            </span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </main>
    </div>

    <!-- Project Modal -->
    <div id="portfolio-modal" class="modal">
        <div class="modal-overlay"></div>
        <div class="modal-container">
            <button class="modal-close"><i class="fas fa-times"></i></button>
            <div class="modal-content">
                <!-- Content loaded via AJAX -->
            </div>
        </div>
    </div>

     
    <script src="assets/js/main.js"></script>
</body>
</html>