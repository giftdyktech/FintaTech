 <?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
  header("Location: login.php");
  exit;
}
include '../db.php';

// 🌐 Get Job ID and validate
$job_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($job_id <= 0) {
  die("<div class='alert alert-danger text-center py-5'>❌ Invalid Job ID.</div>");
}

// 🧾 Get Job Info including tracking number
$jobQuery = $conn->prepare("SELECT tracking_number FROM jobs WHERE id = ?");
$jobQuery->bind_param("i", $job_id);
$jobQuery->execute();
$jobResult = $jobQuery->get_result()->fetch_assoc();
$tracking_number = $jobResult['tracking_number'] ?? "Unknown";

// 📤 Handle File Upload
$msg = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])) {
  $filename = basename($_FILES['file']['name']);
  $tmpname = $_FILES['file']['tmp_name'];
  $target_path = "../uploads/" . $filename;

  if (move_uploaded_file($tmpname, $target_path)) {
    $stmt = $conn->prepare("INSERT INTO uploads (job_id, file_name, file_path) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $job_id, $filename, $filename);
    $stmt->execute();
    $msg = "✅ File uploaded successfully.";
  } else {
    $msg = "❌ Failed to upload file.";
  }
}

// 📂 Fetch Uploaded Files
$files_result = $conn->query("SELECT * FROM uploads WHERE job_id = $job_id");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Upload Files | Finta Tech</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #007cf0, #f6940b);
      font-family: 'Segoe UI', sans-serif;
      color: #1e1e2f;
      min-height: 100vh;
    }
    .upload-box {
      max-width: 600px;
      margin: auto;
      background: white;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
      margin-top: 50px;
    }
    .btn-upload {
      background-color: #007cf0;
      color: white;
      font-weight: bold;
      border: none;
      border-radius: 6px;
      padding: 10px;
      width: 100%;
    }
    .btn-upload:hover {
      background-color: #f6940b;
      color: black;
    }
    .list-group-item {
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    @media (max-width: 768px) {
      .upload-box {
        padding: 20px;
        margin-top: 20px;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="upload-box">
      <h2 class="text-center mb-4">📁 Upload Files for <?= htmlspecialchars($tracking_number) ?></h2>

      <?php if (!empty($msg)): ?>
        <div class="alert alert-info text-center"><?= $msg ?></div>
      <?php endif; ?>

      <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
          <label class="form-label">Select File</label>
          <input type="file" name="file" class="form-control" required>
        </div>
        <button class="btn btn-upload mb-2" type="submit"><i class="fas fa-upload"></i> Upload</button>
        <a href="#" onclick="history.back();"  class="btn btn-outline-dark w-100"><i class="fas fa-arrow-left"></i> Back</a>
      </form>

      <h5 class="mt-4">Uploaded Files</h5>
      <ul class="list-group mt-2 mb-3">
        <?php if ($files_result && $files_result->num_rows > 0): ?>
          <?php while ($file = $files_result->fetch_assoc()): ?>
            <li class="list-group-item">
              <?= htmlspecialchars($file['file_name']) ?>
              <div>
                <a href="../uploads/<?= htmlspecialchars($file['file_path']) ?>" target="_blank" class="btn btn-sm btn-outline-primary me-2"><i class="fas fa-eye"></i> Preview</a>
                <a href="delete_file.php?id=<?= $file['id'] ?>&job=<?= $job_id ?>" onclick="return confirm('Delete this file?')" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash-alt"></i> Delete</a>
              </div>
            </li>
          <?php endwhile; ?>
        <?php else: ?>
          <li class="list-group-item text-muted">No files uploaded yet.</li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</body>
</html>
