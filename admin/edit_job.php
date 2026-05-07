 <?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
  header("Location: login.php");
  exit;
}
include '../db.php';

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM jobs WHERE id = $id");
$job = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $tracking_number = $_POST['tracking_number'];
  $client_name = $_POST['client_name'];
  $project_title = $_POST['project_title'];
  $status = $_POST['status'];
  $date_received = $_POST['date_received'];
  $date_to_deliver = $_POST['date_to_deliver'];
  $notes = $_POST['notes'];

  $stmt = $conn->prepare("UPDATE jobs SET tracking_number=?, client_name=?, project_title=?, status=?, date_received=?, date_to_deliver=?, notes=? WHERE id=?");
  $stmt->bind_param("sssssssi", $tracking_number, $client_name, $project_title, $status, $date_received, $date_to_deliver, $notes, $id);
  $stmt->execute();

  header("Location: dashb.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Job | Finta Tech</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap & Font Awesome -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

  <style>
    body {
      background-color: #f4f6f8;
      font-family: 'Segoe UI', sans-serif;
    }

    .form-box {
      max-width: 600px;
      margin: auto;
      background-color: #fff;
      padding: 30px;
      border-radius: 8px;
      box-shadow: 0 0 15px rgba(0,0,0,0.1);
    }

    h2 {
      color: #007BFF;
      text-align: center;
      margin-bottom: 30px;
    }

    .btn-blue {
      background-color: #007BFF;
      color: #fff;
      border: none;
      font-weight: bold;
      padding: 10px 20px;
      border-radius: 6px;
      text-decoration: none;
    }

    .btn-blue:hover {
      background-color: #0056b3;
    }

    .action-buttons {
      display: flex;
      justify-content: space-between;
      margin-top: 20px;
    }

    @media (max-width: 576px) {
      .action-buttons {
        flex-direction: column;
        gap: 10px;
      }
    }
  </style>
</head>
<body>
  <div class="container py-5">
    <div class="form-box">
      <h2>Edit Job</h2>
      <form method="POST">
        <div class="mb-3">
          <label class="form-label">Tracking Number</label>
          <input type="text" name="tracking_number" class="form-control" value="<?= htmlspecialchars($job['tracking_number']) ?>" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Client Name</label>
          <input type="text" name="client_name" class="form-control" value="<?= htmlspecialchars($job['client_name']) ?>" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Project Title</label>
          <input type="text" name="project_title" class="form-control" value="<?= htmlspecialchars($job['project_title']) ?>" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Status</label>
          <select name="status" class="form-control" required>
            <option value="Pending" <?= $job['status'] === 'Pending' ? 'selected' : '' ?>>Pending</option>
            <option value="Confirmed" <?= $job['status'] === 'Confirmed' ? 'selected' : '' ?>>Confirmed</option>
            <option value="Finished" <?= $job['status'] === 'Finished' ? 'selected' : '' ?>>Finished</option>
          </select>
        </div>

        <div class="mb-3">
          <label class="form-label">Date Received</label>
          <input type="date" name="date_received" class="form-control" value="<?= $job['date_received'] ?>" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Date to Deliver</label>
          <input type="date" name="date_to_deliver" class="form-control" value="<?= $job['date_to_deliver'] ?>" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Admin Notes</label>
          <textarea name="notes" class="form-control" rows="4"><?= htmlspecialchars($job['notes']) ?></textarea>
        </div>

        <div class="action-buttons">
          <button type="submit" class="btn-blue w-100"><i class="fas fa-save"></i> Update Job</button>
          <a href="#" onclick="history.back();"  class="btn btn-outline-secondary w-100"><i class="fas fa-arrow-left"></i> Cancel</a>
        </div>
      </form>
    </div>
  </div>
</body>
</html>
