 <?php
include 'db.php';

if (!isset($_GET['track_id']) || empty($_GET['track_id'])) {
  die("Invalid tracking number.");
}

$track_id = $conn->real_escape_string($_GET['track_id']);
$query = "SELECT * FROM jobs WHERE tracking_number = '$track_id'";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Track Job | Finta Tech</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(135deg, #007cf0, #f6940b);
      color: #1e1e2f;
      min-height: 100vh;
    }
    .track-box {
      max-width: 600px;
      margin: auto;
      background: white;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    }
    h2 {
      text-align: center;
      color: #007cf0;
      margin-bottom: 20px;
    }
    .list-group-item {
      border: none;
      border-bottom: 1px solid #eee;
      font-size: 1rem;
    }
    .badge {
      font-size: 0.85rem;
      padding: 0.4em 0.7em;
      border-radius: 6px;
    }
    .btn-track {
      background-color: #007cf0;
      color: #fff;
      border-radius: 6px;
      font-weight: bold;
      border: none;
      padding: 10px;
      width: 100%;
    }
    .btn-track:hover {
      background-color: #f6940b;
      color: #000;
    }
  </style>
</head>
<body>
  <div class="container py-5">
    <div class="track-box">
      <h2>📦 Job Status</h2>

      <?php if ($result->num_rows > 0): 
        $row = $result->fetch_assoc(); ?>

        <ul class="list-group mb-4">
          <li class="list-group-item"><strong>Tracking ID:</strong> <?= htmlspecialchars($track_id) ?></li>
          <li class="list-group-item"><strong>Client Name:</strong> <?= htmlspecialchars($row['client_name']) ?></li>
          <li class="list-group-item"><strong>Project Title:</strong> <?= htmlspecialchars($row['project_title']) ?></li>
          <li class="list-group-item"><strong>Date Received:</strong> <?= htmlspecialchars($row['date_received']) ?></li>
          <li class="list-group-item"><strong>Date to Deliver:</strong> <?= htmlspecialchars($row['date_to_deliver']) ?></li>
          <li class="list-group-item"><strong>Status:</strong> <span class="badge bg-warning"><?= htmlspecialchars($row['status']) ?></span></li>
          <li class="list-group-item"><strong>Admin Notes:</strong> <?= nl2br(htmlspecialchars($row['notes'])) ?></li>
        </ul>

        <h5 class="mb-2">📁 Uploaded Files</h5>
        <ul class="list-group mb-4">
          <?php
          $job_id = $row['id'];
          $files = $conn->query("SELECT * FROM uploads WHERE job_id = $job_id");

          if ($files->num_rows > 0) {
            while ($file = $files->fetch_assoc()) {
              echo "<li class='list-group-item d-flex justify-content-between align-items-center'>
                      <span>{$file['file_name']}</span>
                      <a href='uploads/{$file['file_path']}' download class='btn btn-sm btn-outline-primary'>Download</a>
                    </li>";
            }
          } else {
            echo "<li class='list-group-item text-muted'>No files uploaded yet.</li>";
          }
          ?>
        </ul>

      <?php else: ?>
        <div class="alert alert-danger text-center">🚫 No project found for <strong><?= htmlspecialchars($track_id) ?></strong></div>
      <?php endif; ?>

     
      <a href="#" onclick="history.back();"  class="btn btn-track mt-3"><i class="fas fa-search"></i> Track Another Job</a>
      <a href="#" onclick="history.back();"  class="btn btn-track mt-3"><i class="fas fa-arrow-left"></i> Back</a>

    </div>
  </div>
</body>
</html>
