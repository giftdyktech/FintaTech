  <?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Share Your Experience - Finta Tech</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary: #4361ee;
            --primary-dark: #3a56d4;
            --secondary: #3f37c9;
            --dark: #1f2937;
            --light: #f9fafb;
            --gray: #6b7280;
            --success: #10b981;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f5f7fa;
            color: var(--dark);
            line-height: 1.6;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }
        
        .testimonial-form {
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            padding: 2.5rem;
            max-width: 700px;
            margin: 3rem auto;
        }
        
        .form-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .form-header h1 {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 0.5rem;
        }
        
        .form-header p {
            color: var(--gray);
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: var(--dark);
        }
        
        input, textarea, select {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            font-family: inherit;
            font-size: 1rem;
            transition: all 0.3s;
        }
        
        input:focus, textarea:focus, select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
        }
        
        textarea {
            min-height: 150px;
            resize: vertical;
        }
        
        .rating-container {
            display: flex;
            gap: 0.5rem;
            margin: 1rem 0;
        }
        
        .rating-container input[type="radio"] {
            display: none;
        }
        
        .rating-container label {
            font-size: 2rem;
            color: #e5e7eb;
            cursor: pointer;
            transition: color 0.2s;
        }
        
        .rating-container input[type="radio"]:checked ~ label {
            color: #fbbf24;
        }
        
        .rating-container input[type="radio"]:not(:checked) ~ label:hover,
        .rating-container input[type="radio"]:not(:checked) ~ label:hover ~ label {
            color: #fcd34d;
        }
        
        .submit-btn {
            background: var(--primary);
            color: white;
            border: none;
            padding: 1rem 2rem;
            border-radius: 8px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s;
            width: 100%;
        }
        
        .submit-btn:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
        }
        
        .success-message {
            background: #ecfdf5;
            color: var(--success);
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            text-align: center;
            display: none;
        }
        
        @media (max-width: 768px) {
            .testimonial-form {
                padding: 1.5rem;
            }
            
            .form-header h1 {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="testimonial-form">
            <div class="form-header">
                <h1>Share Your Experience</h1>
                <p>We value your feedback. Tell us about your experience with Finta Tech.</p>
            </div>
            
            <?php
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $name = $_POST['name'];
                $email = $_POST['email'];
                $testimonial = $_POST['testimonial'];
                $rating = $_POST['rating'];
                
                // Handle image upload
                $image = null;
                if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                    $uploadDir = 'uploads/testimonials/';
                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0755, true);
                    }
                    
                    $extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                    $filename = uniqid() . '.' . $extension;
                    $destination = $uploadDir . $filename;
                    
                    if (move_uploaded_file($_FILES['image']['tmp_name'], $destination)) {
                        $image = $destination;
                    }
                }
                
                try {
                    $stmt = $pdo->prepare("INSERT INTO testimonials (name, email, testimonial, rating, image, status) 
                                          VALUES (:name, :email, :testimonial, :rating, :image, 'pending')");
                    $stmt->execute([
                        ':name' => $name,
                        ':email' => $email,
                        ':testimonial' => $testimonial,
                        ':rating' => $rating,
                        ':image' => $image
                    ]);
                    
                    echo '<div class="success-message" id="successMessage">
                            <p>Thank you for sharing your experience! Your testimonial has been submitted for review.</p>
                          </div>
                          <script>
                            document.getElementById("successMessage").style.display = "block";
                            setTimeout(() => {
                                document.getElementById("successMessage").style.display = "none";
                            }, 5000);
                          </script>';
                    
                    // Send thank you email
                    $to = $email;
                    $subject = "Thank You for Your Feedback - Finta Tech";
                    $message = "Dear $name,\n\nThank you for taking the time to share your experience with Finta Tech. We truly appreciate your feedback.\n\nYour testimonial is currently under review and will be published on our website once approved by our team.\n\nBest regards,\nThe Finta Tech Team";
                    $headers = "From: no-reply@fintatech.com";
                    
                    mail($to, $subject, $message, $headers);
                    
                } catch (PDOException $e) {
                    echo '<div class="error-message">
                            <p>There was an error submitting your testimonial. Please try again later.</p>
                          </div>';
                }
            }
            ?>
            
            <form action="submit_testimonial.php" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="name">Your Name</label>
                    <input type="text" id="name" name="name" required>
                </div>
                
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" required>
                </div>
                
                <div class="form-group">
                    <label for="testimonial">Your Testimonial</label>
                    <textarea id="testimonial" name="testimonial" required></textarea>
                </div>
                
                <div class="form-group">
                    <label>Your Rating</label>
                    <div class="rating-container">
                        <input type="radio" id="star5" name="rating" value="5" required>
                        <label for="star5">★</label>
                        
                        <input type="radio" id="star4" name="rating" value="4">
                        <label for="star4">★</label>
                        
                        <input type="radio" id="star3" name="rating" value="3">
                        <label for="star3">★</label>
                        
                        <input type="radio" id="star2" name="rating" value="2">
                        <label for="star2">★</label>
                        
                        <input type="radio" id="star1" name="rating" value="1">
                        <label for="star1">★</label>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="image">Upload Your Photo (Optional)</label>
                    <input type="file" id="image" name="image" accept="image/*">
                </div>
                
                <button type="submit" class="submit-btn">Submit Testimonial</button>
            </form>
        </div>
    </div>
</body>
</html>