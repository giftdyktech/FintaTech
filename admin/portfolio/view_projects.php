 <?php
include_once '../../db.php';

$limit = 100; // Display all for client-side filtering
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int) $_GET['page'] : 1;
$start = ($page - 1) * $limit;

$stmt = $conn->prepare("SELECT * FROM portfolio_projects ORDER BY created_at DESC LIMIT ?, ?");
$stmt->bind_param("ii", $start, $limit);
$stmt->execute();
$result = $stmt->get_result();
$projects = $result->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>View Projects</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      padding: 20px;
      background: #f2f4f7;
      color: #333;
    }

    h2 {
      text-align: center;
      margin-bottom: 20px;
    }

    .top-actions {
      display: flex;
      justify-content: space-between;
      flex-wrap: wrap;
      margin-bottom: 20px;
      gap: 10px;
    }

    .btn {
      padding: 10px 18px;
      background-color: #007bff;
      color: #fff;
      border-radius: 6px;
      text-decoration: none;
      font-weight: bold;
      border: none;
      cursor: pointer;
    }

    .btn:hover {
      background-color: #0056b3;
    }

    .search-sort {
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
    }

    input[type="search"], select {
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 14px;
      width: 180px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      background: #fff;
      box-shadow: 0 0 5px rgba(0,0,0,0.05);
    }

    th, td {
      padding: 12px;
      text-align: left;
      border-bottom: 1px solid #eee;
    }

    th {
      background-color: #f8f9fa;
    }

    img {
      max-width: 80px;
      border-radius: 5px;
    }

    .actions a {
      margin-right: 10px;
      color: #007bff;
      font-size: 18px;
      text-decoration: none;
    }

    .actions a:hover {
      color: #0056b3;
    }

     #searchInput {
      max-width: 400px;
      margin: 0 auto 20px;
    }
    @media (max-width: 768px) {
      table, thead, tbody, th, td, tr {
        display: block;
        width: 100%;
      }

      tr {
        margin-bottom: 15px;
        border: 1px solid #ccc;
        padding: 10px;
      }

      td::before {
        content: attr(data-label);
        font-weight: bold;
        display: block;
        margin-bottom: 5px;
      }

      th {
        display: none;
      }
    }
  </style>

  <script>
    function filterProjects() {
      const keyword = document.getElementById("searchInput").value.toLowerCase();
      const rows = document.querySelectorAll("tbody tr");
      rows.forEach(row => {
        const title = row.querySelector("td[data-label='Title']").textContent.toLowerCase();
        row.style.display = title.includes(keyword) ? "" : "none";
      });
    }

    function sortProjects() {
      const option = document.getElementById("sortSelect").value;
      const tbody = document.querySelector("tbody");
      const rows = Array.from(tbody.querySelectorAll("tr"));

      rows.sort((a, b) => {
        const titleA = a.querySelector("td[data-label='Title']").textContent.trim().toLowerCase();
        const titleB = b.querySelector("td[data-label='Title']").textContent.trim().toLowerCase();
        return option === "asc" ? titleA.localeCompare(titleB) : titleB.localeCompare(titleA);
      });

      rows.forEach(row => tbody.appendChild(row));
    }
  </script>
</head>
<body>
 

  <div class="top-actions">
    
    <div>
      <a class="btn" href="../portfolio/add_project.php" style="margin-right:35px; margin-left:20px"> <i class="fas fa-plus"></i> Add Project</a>
      <a class="btn" href="../dashboard.php"><i class="fas fa-arrow-left"></i> Back</a>
       
    </div>
    <div class="search-sort">
      <br>
      <input type="search" id="searchInput"       onkeyup="filterProjects()" placeholder="Search by title...">
      <!-- <select id="sortSelect" onchange="sortProjects()">
        <option value="">Sort By</option>
        <option value="asc">Title (A-Z)</option>
        <option value="desc">Title (Z-A)</option>
      </select> -->
    </div>
  </div>

  <h2>Projects</h2>

  <table>
    <thead>
      <tr>
        <th>Image</th>
        <th>Title</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($projects as $p): ?>
      <tr>
        <td data-label="Image"><img src="../../assets/uploads/<?= htmlspecialchars($p['image']) ?>"></td>
        <td data-label="Title"><?= htmlspecialchars($p['title']) ?></td>
        <td data-label="Actions" class="actions">
          <a href="edit_project.php?id=<?= $p['id'] ?>"><i class="fas fa-edit"></i></a>
          <a href="delete_project.php?id=<?= $p['id'] ?>&status=deleted" onclick="return confirm('Delete this project?')"><i class="fas fa-trash-alt"></i></a>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

</body>
</html>
