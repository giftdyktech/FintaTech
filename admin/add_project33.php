 <?php
require '../db.php';

$msg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $category = $_POST['category'];
    $demo = $_POST['demo_link'];
    $github = $_POST['github_link'];

    $image = $_FILES['image']['name'];
    $target = "../assets/uploads/" . basename($image);
    $ext = strtolower(pathinfo($image, PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png'];

    if (in_array($ext, $allowed) && $_FILES['image']['size'] <= 2 * 1024 * 1024) {
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
            $stmt = $conn->prepare("INSERT INTO portfolio_projects (title, description, category, demo_link, github_link, image) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssss", $title, $desc, $category, $demo, $github, $image);
            if ($stmt->execute()) {
                $msg = "<div class='alert alert-success text-center'>✅ Project uploaded successfully!</div>";
            } else {
                $msg = "<div class='alert alert-danger text-center'>❌ Database error: " . htmlspecialchars($stmt->error) . "</div>";
            }
        } else {
            $msg = "<div class='alert alert-warning text-center'>❌ Image upload failed!</div>";
        }
    } else {
        $msg = "<div class='alert alert-warning text-center'>⚠️ Invalid file! Only JPG/PNG under 2MB allowed.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Project</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap 5 CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <div class="container mt-5 mb-5">
    <h2 class="mb-4 text-center">Add New Project</h2>
    <?= $msg ?>
    <form method="POST" enctype="multipart/form-data" class="row g-3">
      <div class="col-md-6">
        <label class="form-label">Project Title</label>
        <input name="title" class="form-control" required>
      </div>
      <div class="col-md-6">
        <label class="form-label">Category</label>
        <input name="category" class="form-control" required>
      </div>
      <div class="col-12">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" rows="4" required></textarea>
      </div>
      <div class="col-md-6">
        <label class="form-label">Live Demo URL</label>
        <input name="demo_link" type="url" class="form-control">
      </div>
      <div class="col-md-6">
        <label class="form-label">GitHub URL</label>
        <input name="github_link" type="url" class="form-control">
      </div>
      <div class="col-12">
        <label class="form-label">Project Image</label>
        <input type="file" name="image" class="form-control" required>
      </div>
      <div class="col-12 d-flex justify-content-end gap-2">
        <a href="../dashboard.php" class="btn btn-secondary">⬅ Back</a>
        <button type="submit" class="btn btn-primary">Add Project</button>
      </div>
    </form>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
