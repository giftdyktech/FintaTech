 <?php
include_once '../../db.php';

$msg = "";
$showMessage = false;



if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $showMessage = true;
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $category = $_POST['category'];
    $demo = $_POST['demo_link'];
    $github = $_POST['github_link'];

    $image = $_FILES['image']['name'];
    $target = "../../assets/uploads/" . basename($image);
    $allowed = ['jpg', 'jpeg', 'png'];
    $ext = strtolower(pathinfo($image, PATHINFO_EXTENSION));

    if (in_array($ext, $allowed) && $_FILES['image']['size'] <= 2 * 1024 * 1024) {
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
            $stmt = $conn->prepare("INSERT INTO portfolio_projects (title, description, category, demo_link, github_link, image) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssss", $title, $desc, $category, $demo, $github, $image);
            if ($stmt->execute()) {
                $msg = "✅ Project uploaded successfully!";
            } else {
                $msg = "❌ Database error: " . $stmt->error;
            }
        } else {
            $msg = "❌ Image upload failed!";
        }
    } else {
        $msg = "⚠️ Invalid file! Only JPG/PNG under 2MB allowed.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add New Project</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #f4f6f8;
      margin: 0;
      padding: 20px;
    }

    .container {
      max-width: 520px;
      margin: auto;
      background: #fff;
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.05);
    }

    h2 {
      text-align: center;
      margin-bottom: 20px;
      font-size: 1.6em;
      color: #333;
    }

    label {
      display: block;
      margin-top: 12px;
      font-weight: 500;
      font-size: 14px;
      color: #555;
    }

    input, textarea {
      width: 100%;
      padding: 10px;
      margin-top: 6px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 15px;
      box-sizing: border-box;
    }

    textarea {
      resize: vertical;
      min-height: 80px;
    }

    input[type="file"] {
      padding: 6px;
    }

    .btn-group {
      display: flex;
      justify-content: flex-end;
      gap: 10px;
      margin-top: 20px;
      flex-wrap: wrap;
    }

    .btn {
      padding: 10px 16px;
      font-size: 15px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-weight: bold;
      color: #fff;
      text-decoration: none;
      text-align:center;
    }

    .btn-submit {
     background-color: #007bff;
      
    }

    .btn-back {
      background-color: #007bff;
    }

    .message {
      text-align: center;
      margin-top: 15px;
      font-weight: bold;
      color: #444;
    }
    
    @media (max-width: 600px) {
      .btn-group {
        flex-direction: column;
        align-items: stretch;
      }
    }
  </style>
</head>
<body>

<?php if ($showMessage): ?>
    <p class="message"><?= $msg ?></p>
  <?php endif; ?>
<div class="container">
  <h2>Add New Project</h2>

  <form method="POST" enctype="multipart/form-data">
    <label>Project Title</label>
    <input name="title" required placeholder="Enter project title">

    <label>Description</label>
    <textarea name="description" required placeholder="Describe your project"></textarea>

    <label>Category</label>
    <input name="category" required placeholder="Design, Development, Branding, etc">

    <label>Live Demo URL</label>
    <input name="demo_link" type="url" placeholder="https://your-demo.com">

    <label>GitHub URL</label>
    <input name="github_link" type="url" placeholder="https://github.com/example">

    <label>Project Image</label>
    <input type="file" name="image" required>

    <div class="btn-group">
      <a href="#" onclick="history.back();" class="btn btn-back">⬅ Back</a>
      <button type="submit" class="btn btn-submit">Add Project</button>
    </div>
  </form>
       

  
</div>

</body>
</html>
