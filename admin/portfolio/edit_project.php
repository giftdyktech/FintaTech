 <?php
include_once '../../db.php';

$msg = "";

// Validate ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid project ID.");
}
$id = (int) $_GET['id'];

// Fetch project
$stmt = $conn->prepare("SELECT * FROM portfolio_projects WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$project = $result->fetch_assoc();

if (!$project) {
    die("Project not found.");
}

$image = $project['image'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $category = $_POST['category'];
    $demo = $_POST['demo_link'];
    $github = $_POST['github_link'];

    if (!empty($_FILES['image']['name'])) {
        $newImage = $_FILES['image']['name'];
        $target = "../../assets/uploads/" . basename($newImage);
        $ext = strtolower(pathinfo($newImage, PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png'];

        if (in_array($ext, $allowed) && $_FILES['image']['size'] <= 2 * 1024 * 1024) {
            move_uploaded_file($_FILES['image']['tmp_name'], $target);
            $image = $newImage;
        } else {
            $msg = "Invalid image. Only JPG/PNG under 2MB.";
        }
    }

    $update = $conn->prepare("UPDATE portfolio_projects SET title=?, description=?, category=?, demo_link=?, github_link=?, image=? WHERE id=?");
    $update->bind_param("ssssssi", $title, $desc, $category, $demo, $github, $image, $id);
    $msg = $update->execute() ? "✅ Project updated successfully!" : "❌ Failed to update project: " . $update->error;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Project</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding: 20px;
            background: #f3f6f9;
        }

        .container {
            max-width: 540px;
            margin: auto;
            background: #fff;
            padding: 24px;
            border-radius: 10px;
            box-shadow: 0 0 8px rgba(0,0,0,0.05);
        }

        h2 {
            text-align: center;
            margin-bottom: 18px;
            font-size: 1.7em;
            color: #333;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        input, textarea {
            font-size: 15px;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
            width: 100%;
        }

        textarea {
            resize: vertical;
            min-height: 80px;
        }

        img {
            max-width: 100px;
            height: auto;
            border-radius: 5px;
            margin-top: 5px;
        }

        .btn-group {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
            margin-top: 12px;
        }

        .btn {
            padding: 10px 16px;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            font-size: 15px;
            cursor: pointer;
            color: #fff;
            text-decoration: none;
        }

        .btn-update {
            background-color: #28a745;
        }

        .btn-back {
            background-color: #007bff;
        }

        .message {
            margin-top: 16px;
            text-align: center;
            font-weight: bold;
            color: #333;
        }

        @media (max-width: 600px) {
            .container {
                padding: 18px;
            }

            .btn-group {
                flex-direction: column;
                align-items: stretch;
            }
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Edit Project</h2>
    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="title" value="<?= htmlspecialchars($project['title']) ?>" placeholder="Project Title" required>
        <textarea name="description" placeholder="Project Description" required><?= htmlspecialchars($project['description']) ?></textarea>
        <input type="text" name="category" value="<?= htmlspecialchars($project['category']) ?>" placeholder="Category" required>
        <input type="url" name="demo_link" value="<?= htmlspecialchars($project['demo_link']) ?>" placeholder="Demo Link">
        <input type="url" name="github_link" value="<?= htmlspecialchars($project['github_link']) ?>" placeholder="GitHub Link">
        <label>Current Image:</label>
        <img src="../../assets/uploads/<?= htmlspecialchars($project['image']) ?>" alt="Current Project Image">
        <input type="file" name="image">

        <div class="btn-group">
            <button type="submit" class="btn btn-update">Update Project</button>
            <a href="#" onclick="history.back();" class="btn btn-back"><i class="fas fa-arrow-left"></i> Cancel</a>
        </div>
    </form>
    <p class="message"><?= $msg ?></p>
</div>
</body>
</html>
