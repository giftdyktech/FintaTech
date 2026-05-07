
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <!-- Add to your  client -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</head>
<body>
    
    <section class="py-5" style="background-color: #f0f8ff;">
        <div class="container text-center">
          <h2 class="mb-4 text-primary fw-bold">What Our Clients Say</h2>
      
          <div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                <?php include 'load_testimonials.php'; ?>
              </div>
              
            <!-- Controls -->
            <button class="carousel-control-prev" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="prev">
              <span class="carousel-control-prev-icon  btn btn-primary"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="next">
              <span class="carousel-control-next-icon  btn btn-primary"></span>
            </button>
          </div>
        </div>
      </section>

      <section class="py-5 bg-white">
        <div class="container">
          <h3 class="text-center text-primary fw-bold mb-4">Share Your Experience</h3>
          <form id="testimonialForm" class="mx-auto" action="submit_testimonial.php" method="POST" enctype="multipart/form-data" style="max-width: 600px;">
            <input type="text" name="name" class="form-control mb-3" placeholder="Your Name" required>
            <textarea name="message" class="form-control mb-3" rows="4" placeholder="Your Testimonial" required></textarea>
            <select name="rating" class="form-select mb-3" required>
              <option value="">Select Rating</option>
              <option value="5">⭐⭐⭐⭐⭐</option>
              <option value="4">⭐⭐⭐⭐</option>
              <option value="3">⭐⭐⭐</option>
              <option value="2">⭐⭐</option>
              <option value="1">⭐</option>
            </select>
            <input type="file" name="photo" class="form-control mb-3" accept="image/*" >
            <button type="submit" class="btn btn-primary w-100">Submit Testimonial</button>
          </form>
          
        </div>
      </section>
      
  
      
</body>
</html>