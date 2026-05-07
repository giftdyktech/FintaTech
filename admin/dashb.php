 <?php 
session_start(); 
if (!isset($_SESSION['admin_logged_in'])) {
  header("Location: login.php");
  exit;
}
include '../db.php';
$jobs = $conn->query("SELECT * FROM jobs ORDER BY id DESC");
?>

<?php if (isset($_GET['deleted']) && $_GET['deleted'] == 1): ?>
  <div class="alert alert-success text-center">✅ Job deleted successfully!</div>
<?php endif; ?>
<?php if (isset($_GET['error']) && $_GET['error'] == 'notfound'): ?>
  <div class="alert alert-danger text-center">⚠️ Job not found.</div>
<?php endif; ?>
<?php if (isset($_GET['error']) && $_GET['error'] == 'invalid'): ?>
  <div class="alert alert-danger text-center">⚠️ Invalid request.</div>
<?php endif; ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard | Finta Tech</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap & Font Awesome -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

  <style>
    body {
      background-color: #f4f6f8;
      font-family: 'Segoe UI', sans-serif;
    }

    h2 {
      color: #007BFF;
      text-align: center;
      margin: 30px 0 20px;
    }

    .button-container {
      text-align: center;
      margin-bottom: 20px;
    }

    .btn-blue {
      background-color: #007BFF;
      color: #fff;
      border: none;
      font-weight: bold;
      padding: 10px 20px;
      border-radius: 6px;
      text-decoration: none;
      margin: 5px;
      display: inline-block;
    }

    .btn-blue:hover {
      background-color: #0056b3;
    }

    .search-bar {
      max-width: 400px;
      margin: 0 auto 20px;
    }

    .table th, .table td {
      vertical-align: middle;
      cursor: pointer;
    }

    a.action-icon {
      margin-right: 10px;
      color: #007BFF;
      text-decoration: none;
      font-size: 18px;
    }

    a.action-icon:hover {
      color: #0056b3;
    }

    @media (max-width: 768px) {
      .table-responsive {
        overflow-x: auto;
      }

      table, thead, tbody, th, td, tr {
        display: block;
      }

      thead {
        display: none;
      }

      tr {
        margin-bottom: 15px;
        background-color: #fff;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 6px;
      }

      td {
        padding: 8px;
        border: none;
      }

      td::before {
        content: attr(data-label);
        font-weight: bold;
        display: block;
        margin-bottom: 5px;
      }
    }
  </style>
</head>
<body>
  <div class="container py-4">
    <div class="button-container">
      <a href="add_job.php" class="btn-blue"><i class="fas fa-plus"></i> Add New Job</a>
      <a href="#" onclick="history.back();" class="btn-blue"><i class="fas fa-arrow-left"></i> Back</a>
    </div>

    <h2>Tracked Jobs</h2>

    <div class="search-bar mb-3 text-center">
      <input type="text" class="form-control" id="searchInput" placeholder="Search jobs...">
    </div>

    <?php if ($jobs->num_rows > 0): ?>
      <div class="table-responsive">
        <table class="table table-bordered table-hover table-striped align-middle" id="jobTable">
          <thead style="background-color:#007BFF;">
            <tr style="color:#000;">
              <th onclick="sortTable(0)">Tracking Number</th>
              <th onclick="sortTable(1)">Client Name</th>
              <th onclick="sortTable(2)">Project Title</th>
              <th onclick="sortTable(3)">Status</th>
              <th onclick="sortTable(4)">Date Received</th>
              <th onclick="sortTable(5)">Date to Deliver</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($row = $jobs->fetch_assoc()): ?>
              <tr>
                <td data-label="Tracking Number"><?= htmlspecialchars($row['tracking_number']) ?></td>
                <td data-label="Client Name"><?= htmlspecialchars($row['client_name']) ?></td>
                <td data-label="Project Title"><?= htmlspecialchars($row['project_title']) ?></td>
                <td data-label="Status">
                                      <?php
                      $status = $row['status'];
                      if ($status === 'Pending') {
                        $badgeClass = 'bg-warning';
                      } elseif ($status === 'Confirmed') {
                        $badgeClass = 'bg-primary';
                      } elseif ($status === 'Finished') {
                        $badgeClass = 'bg-success';
                      } else {
                        $badgeClass = 'bg-secondary';
                      }
                    ?>

                  <span class="badge <?= $badgeClass ?>"><?= htmlspecialchars($status) ?></span>
                </td>
                <td data-label="Date Received"><?= htmlspecialchars($row['date_received']) ?></td>
                <td data-label="Date to Deliver"><?= htmlspecialchars($row['date_to_deliver']) ?></td>
                <td data-label="Actions">
                  <a class="action-icon" href="upload_file.php?id=<?= $row['id'] ?>"><i class="fas fa-upload"></i></a>
                <a class="action-icon" href="edit_job.php?id=<?= $row['id'] ?>"><i class="fas fa-edit"></i></a>
                  
              <a class="action-icon" href="delete_job.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete this job?')"><i class="fas fa-trash-alt"></i></a>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <div class="alert alert-warning text-center">No jobs found.</div>
    <?php endif; ?>
  </div>

  <!-- Scripts -->
  <script>
    document.getElementById("searchInput").addEventListener("keyup", function () {
      var filter = this.value.toLowerCase();
      var rows = document.querySelectorAll("#jobTable tbody tr");
      rows.forEach(function (row) {
        row.style.display = row.innerText.toLowerCase().includes(filter) ? "" : "none";
      });
    });

    function sortTable(colIndex) {
      const table = document.getElementById("jobTable");
      const rows = Array.from(table.tBodies[0].rows);
      rows.sort((a, b) => {
        let valA = a.cells[colIndex].innerText.toLowerCase();
        let valB = b.cells[colIndex].innerText.toLowerCase();
        return valA.localeCompare(valB);
      });
      rows.forEach(row => table.tBodies[0].appendChild(row));
    }
  </script>
</body>
</html>
