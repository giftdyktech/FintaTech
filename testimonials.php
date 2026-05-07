<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Testimonials - Finta Tech</title>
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
            --card-bg: #ffffff;
            --shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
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
            overflow-x: hidden;
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 4rem 2rem;
        }
        
        .section-header {
            text-align: center;
            margin-bottom: 4rem;
        }
        
        .section-header h2 {
            font-size: 2.75rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 1rem;
            line-height: 1.2;
        }
        
        .section-header p {
            color: var(--gray);
            max-width: 600px;
            margin: 0 auto;
            font-size: 1.1rem;
        }
        
        .testimonials-container {
            position: relative;
            padding: 2rem 0;
        }
        
        .testimonials-track {
            display: flex;
            gap: 2rem;
            padding: 1rem;
            overflow-x: auto;
            scroll-snap-type: x mandatory;
            scrollbar-width: none; /* Firefox */
            -ms-overflow-style: none; /* IE/Edge */
        }
        
        .testimonials-track::-webkit-scrollbar {
            display: none; /* Chrome/Safari */
        }
        
        .testimonial-card {
            flex: 0 0 400px;
            scroll-snap-align: start;
            background: var(--card-bg);
            border-radius: 16px;
            box-shadow: var(--shadow);
            padding: 2.5rem;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(0, 0, 0, 0.03);
        }
        
        .testimonial-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.12);
        }
        
        .testimonial-card::before {
            content: '"';
            position: absolute;
            top: 1.5rem;
            right: 2rem;
            font-size: 6rem;
            color: rgba(67, 97, 238, 0.05);
            font-family: serif;
            line-height: 1;
            z-index: 0;
        }
        
        .testimonial-header {
            display: flex;
            align-items: center;
            margin-bottom: 1.5rem;
            position: relative;
            z-index: 1;
        }
        
        .testimonial-image {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 1.5rem;
            border: 3px solid var(--primary);
            box-shadow: 0 5px 15px rgba(67, 97, 238, 0.2);
        }
        
        .testimonial-author {
            flex: 1;
        }
        
        .testimonial-author h4 {
            font-weight: 600;
            margin-bottom: 0.25rem;
            font-size: 1.25rem;
        }
        
        .testimonial-author p {
            color: var(--gray);
            font-size: 0.95rem;
        }
        
        .testimonial-rating {
            color: #fbbf24;
            margin-bottom: 1.5rem;
            font-size: 1.25rem;
            position: relative;
            z-index: 1;
        }
        
        .testimonial-content {
            color: var(--dark);
            margin-bottom: 2rem;
            font-size: 1.05rem;
            line-height: 1.8;
            position: relative;
            z-index: 1;
        }
        
        .testimonial-date {
            color: var(--gray);
            font-size: 0.9rem;
            text-align: right;
            position: relative;
            z-index: 1;
        }
        
        .navigation-buttons {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-top: 3rem;
        }
        
        .nav-button {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: white;
            border: none;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
        }
        
        .nav-button:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-3px);
        }
        
        .cta-section {
            text-align: center;
            margin-top: 5rem;
            position: relative;
        }
        
        .cta-section::before {
            content: '';
            position: absolute;
            top: -50px;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(0, 0, 0, 0.1), transparent);
        }
        
        .cta-button {
            display: inline-flex;
            align-items: center;
            background: var(--primary);
            color: white;
            padding: 1.25rem 2.5rem;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            box-shadow: 0 10px 30px rgba(67, 97, 238, 0.3);
            font-size: 1.1rem;
        }
        
        .cta-button:hover {
            background: var(--primary-dark);
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(67, 97, 238, 0.4);
        }
        
        .cta-button i {
            margin-left: 0.5rem;
            transition: transform 0.3s;
        }
        
        .cta-button:hover i {
            transform: translateX(5px);
        }
        
        .watermark {
            position: absolute;
            bottom: -30px;
            right: 0;
            font-size: 10rem;
            font-weight: 900;
            color: rgba(67, 97, 238, 0.03);
            z-index: 0;
            user-select: none;
            pointer-events: none;
        }
        
        @media (max-width: 1024px) {
            .testimonial-card {
                flex: 0 0 350px;
            }
            
            .container {
                padding: 3rem 1.5rem;
            }
        }
        
        @media (max-width: 768px) {
            .section-header h2 {
                font-size: 2rem;
            }
            
            .testimonial-card {
                flex: 0 0 300px;
                padding: 2rem;
            }
            
            .testimonial-image {
                width: 60px;
                height: 60px;
            }
        }
        
        @media (max-width: 480px) {
            .container {
                padding: 2rem 1rem;
            }
            
            .section-header {
                margin-bottom: 2rem;
            }
            
            .testimonial-card {
                flex: 0 0 280px;
                padding: 1.5rem;
            }
            
            .testimonial-header {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .testimonial-image {
                margin-right: 0;
                margin-bottom: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="section-header">
            <h2>Trusted by Industry Leaders</h2>
            <p>Don't just take our word for it. Here's what our clients have to say about their experience with Finta Tech.</p>
        </div>
        
        <div class="testimonials-container">
            <div class="testimonials-track" id="testimonialsTrack">
                <?php
                try {
                    // $stmt = $pdo->query("SELECT * FROM testimonials WHERE status = 'approved' ORDER BY created_at DESC");
                    // $testimonials = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    
                    if (empty($testimonials)) {
                        echo '<div style="flex: 1; text-align: center; padding: 2rem;">
                                <p>No testimonials yet. Be the first to share your experience!</p>
                              </div>';
                    } else {
                        foreach ($testimonials as $testimonial) {
                            $stars = str_repeat('★', $testimonial['rating']);
                            $date = date('F j, Y', strtotime($testimonial['created_at']));
                            $image = $testimonial['image'] ? $testimonial['image'] : 'https://ui-avatars.com/api/?name=' . urlencode($testimonial['name']) . '&background=4361ee&color=fff';
                            
                            echo '<div class="testimonial-card">
                                    <div class="testimonial-header">
                                        <img src="' . $image . '" alt="' . htmlspecialchars($testimonial['name']) . '" class="testimonial-image">
                                        <div class="testimonial-author">
                                            <h4>' . htmlspecialchars($testimonial['name']) . '</h4>
                                            <p>Verified Client</p>
                                        </div>
                                    </div>
                                    
                                    <div class="testimonial-rating">
                                        ' . $stars . '
                                    </div>
                                    
                                    <div class="testimonial-content">
                                        ' . nl2br(htmlspecialchars($testimonial['testimonial'])) . '
                                    </div>
                                    
                                    <div class="testimonial-date">
                                        ' . $date . '
                                    </div>
                                    
                                    <div class="watermark">Finta</div>
                                  </div>';
                        }
                    }
                } catch (PDOException $e) {
                    echo '<div style="flex: 1; text-align: center; padding: 2rem;">
                            <p>Unable to load testimonials at this time.</p>
                          </div>';
                }
                ?>
            </div>
            
            <div class="navigation-buttons">
                <button class="nav-button" id="prevButton">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button class="nav-button" id="nextButton">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
        </div>
        
        <div class="cta-section">
            <a href="submit_testimonial.php" class="cta-button">
                Share Your Experience <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const track = document.getElementById('testimonialsTrack');
            const prevButton = document.getElementById('prevButton');
            const nextButton = document.getElementById('nextButton');
            const cards = document.querySelectorAll('.testimonial-card');
            
            if (cards.length > 0) {
                const cardWidth = cards[0].offsetWidth + 32; // card width + gap
                
                nextButton.addEventListener('click', function() {
                    track.scrollBy({
                        left: cardWidth,
                        behavior: 'smooth'
                    });
                });
                
                prevButton.addEventListener('click', function() {
                    track.scrollBy({
                        left: -cardWidth,
                        behavior: 'smooth'
                    });
                });
            } else {
                prevButton.style.display = 'none';
                nextButton.style.display = 'none';
            }
            
            // Auto-scroll every 5 seconds (optional)
            let autoScroll = setInterval(() => {
                if (track.scrollLeft + track.offsetWidth >= track.scrollWidth) {
                    track.scrollTo({
                        left: 0,
                        behavior: 'smooth'
                    });
                } else {
                    track.scrollBy({
                        left: cardWidth,
                        behavior: 'smooth'
                    });
                }
            }, 5000);
            
            // Pause auto-scroll on hover
            track.addEventListener('mouseenter', () => {
                clearInterval(autoScroll);
            });
            
            track.addEventListener('mouseleave', () => {
                autoScroll = setInterval(() => {
                    if (track.scrollLeft + track.offsetWidth >= track.scrollWidth) {
                        track.scrollTo({
                            left: 0,
                            behavior: 'smooth'
                        });
                    } else {
                        track.scrollBy({
                            left: cardWidth,
                            behavior: 'smooth'
                        });
                    }
                }, 5000);
            });
        });
    </script>
</body>
</html>