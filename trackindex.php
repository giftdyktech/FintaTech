<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Track Our Job | Finta Tech</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap & Google Fonts -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Rubik:wght@400;500;600&display=swap" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(to right, #dbefff, #f4f6f8);
      font-family: 'Rubik', sans-serif;
      min-height: 100vh;
    }

    .hero {
      text-align: center;
      padding: 60px 20px 40px;
    }

    .hero h1 {
      font-weight: 600;
      font-size: 2.5rem;
      color: #007BFF;
    }

    .hero p {
      font-size: 1.1rem;
      color: #555;
    }

    .form-box {
      background-color: #fff;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 0 20px rgba(0, 123, 255, 0.1);
      transition: all 0.3s ease;
    }

    .form-box:hover {
      transform: translateY(-2px);
      box-shadow: 0 0 24px rgba(0, 123, 255, 0.2);
    }

    .btn-primary {
      background-color: #007BFF;
      font-weight: 500;
      border: none;
    }

    .btn-primary:hover {
      background-color: #0056b3;
    }

    .btn-outline-dark {
      font-weight: 500;
      margin-top: 15px;
    }

    @media (max-width: 576px) {
      .hero h1 {
        font-size: 2rem;
      }
      .form-box {
        padding: 20px;
      }
    }
  </style>
</head>
<body>
  <div class="container py-4">
    <div class="hero">
      <h1>Track Your Project</h1>
      <p class="text-muted">Enter your tracking number to see the current status of your job</p>
    </div>

    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="form-box">
          <form action="track.php" method="GET">
            <div class="mb-3">
              <label for="track_id" class="form-label">Tracking Number</label>
              <input type="text" name="track_id" id="track_id" class="form-control" placeholder="e.g. FT-JOB-93281" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">🔎 Check Status</button>
            <a href="#" onclick="history.back();"  class="btn btn-outline-dark w-100">⬅ Back to Home</a>


             
          </form>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
