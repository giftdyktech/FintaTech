 <?php
session_start();
require '../db.php';

if (!isset($_SESSION['admin_logged_in'])) {
  header("Location: login.php");
  exit;
}

// 🔧 Function to generate unique tracking number
function generateTrackingNumber($conn) {
  do {
    $random = mt_rand(10000, 99999);
    $tracking_number = "FT-JOB-" . $random;

    $check = $conn->prepare("SELECT id FROM jobs WHERE tracking_number = ?");
    $check->bind_param("s", $tracking_number);
    $check->execute();
    $result = $check->get_result();
  } while ($result->num_rows > 0);

  return $tracking_number;
}

// 🎯 If Generate button clicked separately
if (isset($_GET['generate'])) {
  $generatedTracking = generateTrackingNumber($conn);
} else {
  $generatedTracking = "";
}

$success = false;
$tracking_number = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $tracking_number = $_POST['tracking_number'];  // Use generated value
  $client_name = $_POST['client_name'];
  $project_title = $_POST['project_title'];
  $date_received = $_POST['date_received'];
  $date_to_deliver = $_POST['date_to_deliver'];
  $status = $_POST['status'];
  $notes = $_POST['notes'];

  $stmt = $conn->prepare("INSERT INTO jobs (tracking_number, client_name, project_title, date_received, date_to_deliver, status, notes)
                          VALUES (?, ?, ?, ?, ?, ?, ?)");
  $stmt->bind_param("sssssss", $tracking_number, $client_name, $project_title, $date_received, $date_to_deliver, $status, $notes);
  $stmt->execute();
  $success = true;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Job | Finta Tech</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap & Font Awesome -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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
      border-radius: 10px;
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
      font-weight: bold;
      border: none;
      padding: 10px;
      border-radius: 6px;
    }
    .btn-blue:hover {
      background-color: #0056b3;
    }
    .readonly-field {
      background-color: #e9ecef;
    }
  </style>
</head>
<body>
  <div class="container py-5">
    <?php if ($success): ?>
      <div class="alert alert-success text-center">
        ✅ Job added successfully! Tracking ID: <strong><?= $tracking_number ?></strong>
      </div>
    <?php endif; ?>

    <div class="form-box">
      <h2>Add New Job</h2>
      <form method="POST">
        <div class="mb-3 d-flex justify-content-between align-items-center">
          <div style="width: 75%;">
            <label class="form-label">Tracking Number</label>
            <input type="text" name="tracking_number" class="form-control readonly-field" readonly value="<?= htmlspecialchars($generatedTracking) ?>" required>
          </div>
          <div style="width: 23%;">
            <a href="?generate=1" class="btn btn-blue mt-4">🔄 Generate</a>
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label">Client Name</label>
          <input type="text" name="client_name" class="form-control" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Project Title</label>
          <input type="text" name="project_title" class="form-control" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Date Received</label>
          <input type="date" name="date_received" class="form-control" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Date to Deliver</label>
          <input type="date" name="date_to_deliver" class="form-control" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Status</label>
          <select name="status" class="form-control" required>
            <option value="Pending">Pending</option>
            <option value="Confirmed">Confirmed</option>
            <option value="Finished">Finished</option>
          </select>
        </div>

        <div class="mb-3">
          <label class="form-label">Admin Notes</label>
          <textarea name="notes" class="form-control" rows="3"></textarea>
        </div>

        <button type="submit" class="btn-blue w-100"><i class="fas fa-save"></i> Save Job</button>
        <a href="#" onclick="history.back();" class="btn btn-outline-dark w-100 mt-2"><i class="fas fa-arrow-left"></i> Back</a>
      </form>
    </div>
  </div>
</body>
</html>
