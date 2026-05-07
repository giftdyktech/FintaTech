

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>finta Tech</title>
          <!-- Favicons -->
       <link href="assets/img/fintaLogo.png" rel="icon">
        <meta name="description" content="Finta Tech website">
        <!-- <meta name="" content="HTML,CSS,SASS,BOOTSTRAP,JavaScript, PHP, APACHE, MYSQL"> -->
        <meta name="author" content="DIKEOCHA ONYINYECHI GIFT">
        <link rel="stylesheet" type="text/css" href="dist/css/bootstrap.min.css">
        <link rel="stylesheet" type="text/css" href="font-awesome/css/all.min.css">
        <link rel="stylesheet" type="text/css" href="./css/fintaTech.css">

         <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">  
<!-- wow animate -->
 <link rel="stylesheet" type="text/css" href="../lib/animate/animate.min.css">
 


<style>
 
 :root {
    --primary:rgb(11, 51, 232);
    --primary-light: #4895ef;
    --secondary: #3f37c9;
    --dark: #1e1e24;
    --light: #f8f9fa;
    --glass: rgba(255, 255, 255, 0.15);
    --glass-border: rgba(255, 255, 255, 0.2);
    --glass-shadow: 0 8px 32px rgba(31, 38, 135, 0.15);

/* testimonials */

     --gray: #6b7280;
            --success: #10b981;
            --card-bg: #ffffff;
            --shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
            /* end */
}  
   
           
body {
    font-family: 'Poppins', sans-serif;
    background-color: #f8f9fa;
    color: #333;
    overflow-x: hidden;
    padding-top: 80px;
}

 
/* scroll to top */
.scroll-to-top {
  position: fixed;
  bottom: 30px;
  right: 30px;
  width: 50px;
  height: 50px;
  border-radius: 50%;
  background: var(--primary); /* Uses your color variable */
  color: white;
  border: none;
  cursor: pointer;
  opacity: 0;
  visibility: hidden;
  transform: translateY(20px);
  transition: all 0.3s ease;
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
  z-index: 1000;
}

.scroll-to-top.visible {
  opacity: 1;
  visibility: visible;
  transform: translateY(0);
}

.scroll-to-top:hover {
  background: var(--primary-light); /* Uses your light primary color */
  transform: translateY(-3px);
}

.scroll-to-top svg {
  width: 20px;
  height: 20px;
}

/* WhatsApp Button */
.whatsapp-float {
  position: fixed;
  bottom: 30px;
  right: 30px;
  width: 50px;
  height: 50px;
  border-radius: 50%;
    
  color: white;
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
  z-index: 1000;
  opacity: 0;
  visibility: hidden;
  transform: translateY(20px);
  transition: all 0.3s ease;
}

.whatsapp-float.visible {
  opacity: 1;
  visibility: visible;
  transform: translateY(0);
}

.whatsapp-float:hover {
  background: #128C7E;
  transform: translateY(-3px);
}

.whatsapp-float svg {
  width: 28px;
  height: 28px;
}

/* Adjust scroll-to-top position when both buttons are visible */
.scroll-to-top {
  bottom: 90px !important; /* Creates vertical spacing */
}


/* Preloader */
.preloader {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: white;
    z-index: 9999;
    display: flex;
    justify-content: center;
    align-items: center;
    transition: opacity 0.5s ease;
}

.loader {
    border: 5px solid #f3f3f3;
    border-top: 5px solid var(--primary);
    border-radius: 50%;
    width: 50px;
    height: 50px;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}
/* Glass Navbar */
.glass-nav {
    background: var(--glass);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    border-bottom: 1px solid var(--glass-border);
    box-shadow: var(--glass-shadow);
    transition: all 0.3s ease;
    padding: 15px 0;
}

.glass-nav.scrolled {
    background: rgba(255, 255, 255, 0.9);
    box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
    padding: 10px 0;
}

.navbar-brand {
    font-weight: 700;
    font-size: 1.8rem;
}

.logo-text {
    color: var(--dark);
}

.logo-highlight {
    color: var(--primary);
}

.nav-link {
    font-weight: 500;
    color: var(--dark) !important;
    margin: 0 10px;
    position: relative;
    padding: 8px 0 !important;
}

.nav-link::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 0;
    height: 2px;
    background: var(--primary);
    transition: width 0.3s ease;
}

.nav-link:hover::after,
.nav-link.active::after {
    width: 100%;
}

/* Glass Dropdown */
.glass-dropdown {
    background: var(--glass);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    border: 1px solid var(--glass-border);
    box-shadow: var(--glass-shadow);
}

.dropdown-item {
    padding: 8px 15px;
    transition: all 0.3s ease;
}

.dropdown-item:hover {
    background: rgba(255, 255, 255, 0.2);
    padding-left: 20px;
}

/* Glass Sidebar */
.glass-sidebar {
    background: var(--glass);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    border-left: 1px solid var(--glass-border);
    color: white;
}

.glass-sidebar .nav-link {
    color: white !important;
    padding: 10px 0 !important;
}

.glass-sidebar .dropdown-menu {
    background: rgba(0, 0, 0, 0.2);
}

/* Buttons */
.btn-primary {
    background: var(--primary);
    border: none;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn-outline-light {
    border: 2px solid white;
    color: white;
    transition: all 0.3s ease;
}

.btn-glow {
    box-shadow: 0 4px 15px rgba(67, 97, 238, 0.3);
}

.btn-glow:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(67, 97, 238, 0.4);
}

/* Hero Section */
.hero {
    position: relative;
    padding: 100px 0;
    color: white;
    overflow: hidden;
}

.hero-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
      
  background: linear-gradient(135deg, #0d1b2a, #1b263b);
  color: white;
 

    z-index: -2;
}




.hero-title {
    font-size: 3.5rem;
    font-weight: 700;
    margin-bottom: 1.5rem;
    line-height: 1.2;
}

.text-gradient {
    background: linear-gradient(90deg, #fff0ff,rgb(216, 146, 146));
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
}

.hero-subtitle {
    font-size: 1.25rem;
    margin-bottom: 2rem;
    opacity: 0.9;
}
/* .hero-image { */
    position: relative;
    /* z-index: 1; */
    /* border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
} */

#mainhero img {
     transition: transform 0.5s ease;
}
#mainhero:hover img{
    transform: scale(1.03);
}
 
/* Responsive Adjustments */
@media (max-width: 991.98px) {
    .hero-title {
        font-size: 2.8rem;
    }
    
    .hero {
        padding: 80px 0;
    }
}

@media (max-width: 767.98px) {
    body {
        padding-top: 70px;
    }
    
    .hero {
        text-align: center;
        padding: 60px 0;
    }
    
    .hero-title {
        font-size: 2.2rem;
    }
    
    .hero-subtitle {
        font-size: 1.1rem;
    }
    
    .hero-buttons {
        display: flex;
        flex-direction: column;
    }
    
    .hero-buttons .btn {
        margin: 10px 0;
        width: 100%;
        max-width: 250px;
        margin-left: auto;
        margin-right: auto;
    }
    
    .hero-image {
        margin-top: 30px;
    }
}

.about-stats {
    display: flex;
    margin: 30px 0;
}

.stat-item {
    text-align: center;
    padding: 0 20px;
    position: relative;
}

.stat-item:not(:last-child)::after {
    content: '';
    position: absolute;
    right: 0;
    top: 50%;
    transform: translateY(-50%);
    width: 1px;
    height: 30px;
    background: #eee;
}

.stat-item h3 {
    font-size: 2rem;
    color: var(--primary);
    margin-bottom: 5px;
     
     border-radius:5px;
}

.stat-item h3:hover{border: 2px solid orange;}

.stat-item p {
    color: #666;
    font-size: 0.9rem;
    margin-bottom: 0;
}
</style>


<style>
    /* Background Blobs */
.bg-blobs {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: -1;
    overflow: hidden;
}

.bg-blobs div {
    position: absolute;
    border-radius: 50%;
    filter: blur(60px);
    opacity: 0.2;
}

.blob-1 {
    width: 600px;
    height: 600px;
    background: var(--primary);
    top: -300px;
    right: -300px;
    animation: float 15s infinite ease-in-out;
}

.blob-2 {
    width: 400px;
    height: 400px;
    background: var(--secondary);
    bottom: -200px;
    left: -200px;
    animation: float 12s infinite ease-in-out reverse;
    animation-delay: 2s;
}

.blob-3 {
    width: 300px;
    height: 300px;
    background: var(--primary-light);
    top: 50%;
    left: 30%;
    animation: float 10s infinite ease-in-out;
    animation-delay: 4s;
}

@keyframes float {
    0%, 100% {
        transform: translate(0, 0);
    }
    50% {
        transform: translate(50px, 50px);
    }
}

/* Enhanced About Section */
.about-section {
    position: relative;
    padding: 60px 0;
    overflow: hidden;
}

/* Floating Tech Icons */
.floating-elements {
    position: absolute;
    width: 100%;
    height: 100%;
    top: 0;
    left: 0;
    pointer-events: none;
}

.floating-icon {
    position: absolute;
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    z-index: 2;
    animation: float-icon 8s infinite ease-in-out;
}

.floating-icon.html {
    top: 20%;
    left: -5px;
    background: #e34f26;
    color: white;
    animation-delay: 0s;
}

.floating-icon.css {
    top: 70%;
    right: -20px;
    background: #2965f1;
    color: white;
    animation-delay: 1s;
}

.floating-icon.js {
    bottom: 10%;
    left: 30%;
    background: #f7df1e;
    color: #323330;
    animation-delay: 2s;
}

.floating-icon.design {
    top: 10%;
    right: 20%;
    background: #ff6b6b;
    color: white;
    animation-delay: 3s;
}

@keyframes float-icon {
    0%, 100% {
        transform: translate(0, 0) rotate(0deg);
    }
    25% {
        transform: translate(10px, 10px) rotate(5deg);
    }
    50% {
        transform: translate(-10px, 5px) rotate(-5deg);
    }
    75% {
        transform: translate(5px, -5px) rotate(3deg);
    }
}

/* Enhanced Experience Badge */
.experience-badge {
    position: absolute;
    bottom: -20px;
    right: -20px;
    z-index: 4;
}

.badge-inner {
    background: white;
    padding: 20px 25px;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    text-align: center;
    position: relative;
    z-index: 2;
}

.badge-aura {
    position: absolute;
    width: 100%;
    height: 100%;
    background: var(--primary);
    border-radius: 15px;
    top: 0;
    left: 0;
    z-index: 1;
    opacity: 0.3;
    animation: pulse 2s infinite ease-in-out;
}

@keyframes pulse {
    0%, 100% {
        transform: scale(1);
        opacity: 0.3;
    }
    50% {
        transform: scale(1.1);
        opacity: 0.2;
    }
}

.experience-badge span {
    font-size: 2.5rem;
    font-weight: 700;
    color: var(--primary);
    display: inline-block;
    line-height: 1;
}

.experience-badge p {
    margin: 5px 0 0;
    font-size: 0.9rem;
    color: var(--dark);
    font-weight: 500;
}

/* Typing Animation */
.typing-text {
    border-right: 3px solid var(--primary);
    white-space: nowrap;
    overflow: hidden;
    display: inline-block;
    vertical-align: bottom;
    animation: typing 3s steps(30, end), blink-caret 0.75s step-end infinite;
}

@keyframes typing {
    from { width: 0 }
    to { width: 100% }
}

@keyframes blink-caret {
    from, to { border-color: transparent }
    50% { border-color: var(--primary) }
}

/* Title Underline */
.title-underline {
    position: relative;
    display: inline-block;
}

.title-underline::after {
    content: '';
    position: absolute;
    bottom: -5px;
    left: 0;
    width: 100%;
    height: 3px;
    background: var(--primary);
    transform: scaleX(0);
    transform-origin: left;
    animation: underline 1s forwards 1.5s;
}

@keyframes underline {
    to {
        transform: scaleX(1);
    }
}

/* Highlight Words */
.highlight-word {
    position: relative;
    z-index: 1;
}

.highlight-word::before {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    height: 30%;
    background: rgba(67, 97, 238, 0.2);
    z-index: -1;
    transform: scaleX(0);
    transform-origin: left;
    transition: transform 0.3s ease;
}

.highlight-word:hover::before {
    transform: scaleX(1);
}

/* Enhanced Feature Boxes */
.feature-box {
    position: relative;
    overflow: hidden;
    border-radius: 15px;
    transition: all 0.3s ease;
}

.feature-box::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, rgba(67, 97, 238, 0.05), rgba(63, 55, 201, 0.05));
    z-index: -1;
}

.feature-icon.pulse {
    animation: pulse 2s infinite;
}

.feature-title {
    position: relative;
    display: inline-block;
}

.feature-title::after {
    content: '';
    position: absolute;
    bottom: -2px;
    left: 0;
    width: 100%;
    height: 2px;
    background: var(--primary);
    transform: scaleX(0);
    transform-origin: left;
    transition: transform 0.3s ease;
}

.feature-box:hover .feature-title::after {
    transform: scaleX(1);
}

.feature-progress {
    height: 4px;
    background: rgba(0, 0, 0, 0.05);
    border-radius: 2px;
    margin-top: 10px;
    overflow: hidden;
}

.progress-bar {
    height: 100%;
    background: var(--primary);
    border-radius: 2px;
    position: relative;
}

.progress-bar::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: white;
    animation: progress-shine 2s infinite;
}

@keyframes progress-shine {
    0% {
        transform: translateX(-100%);
        opacity: 0.5;
    }
    100% {
        transform: translateX(100%);
        opacity: 0;
    }
}

/* Circular Stats */
.stat-circle {
    position: relative;
    width: 100px;
    height: 100px;
    margin: 0 auto 15px;
}

.stat-progress {
    width: 100%;
    height: 100%;
    transform: rotate(-90deg);
}

.stat-bg {
    fill: none;
    stroke: #eee;
    stroke-width: 8;
}

.stat-fill {
    fill: none;
    stroke: var(--primary);
    stroke-width: 8;
    stroke-linecap: round;
    stroke-dasharray: 283;
    transition: stroke-dashoffset 1.5s ease-out;
}

.stat-number {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--dark);
}

/* 3D Button Effect */
.hover-3d {
    position: relative;
    transform-style: preserve-3d;
    transition: all 0.3s ease;
    transform: perspective(500px) rotateY(0deg) rotateX(0deg);
}

.hover-3d:hover {
    transform: perspective(500px) rotateY(5deg) rotateX(5deg);
}

.hover-3d i {
    margin-left: 8px;
    transition: all 0.3s ease;
}

.hover-3d:hover i {
    transform: translateX(5px);
}
 
@keyframes scroll {
    0% {
        transform: translateX(0);
    }
    100% {
        transform: translateX(calc(-100px * 8));
    }
}

/* AOS Animation Delays */
[data-aos-delay="100"] {
    transition-delay: 100ms;
}

[data-aos-delay="200"] {
    transition-delay: 200ms;
}
</style>

<!-- contact us section -->

  <style>
    .contact-section {
      padding: 80px 20px;
      background-color: #f9fafb;
      text-align: center;
    }
  
    .contact-section .container {
      max-width: 1200px;
      margin: 0 auto;
    }
  
    .contact-section h2 {
      font-size: 2.5rem;
      margin-bottom: 10px;
      font-weight: 700;
    }
  
    .contact-section p {
      font-size: 1.1rem;
      margin-bottom: 50px;
      color: #666;
    }
  
    .contact-wrapper {
      display: flex;
      flex-wrap: wrap;
      gap: 40px;
      justify-content: center;
      align-items: flex-start;
    }
  
    .contact-info, .contact-form {
      flex: 1 1 400px;
      background: #ffffff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.05);
      text-align: left;
    }
  
    .contact-info h3 {
      font-size: 1.8rem;
      margin-bottom: 20px;
    }
  
    .contact-info p {
      margin-bottom: 15px;
      color: #444;
    }
  
    .map-container {
      margin-top: 20px;
      overflow: hidden;
      border-radius: 10px;
    }
  
    .contact-form form {
      display: flex;
      flex-direction: column;
      gap: 15px;
    }
  
    .contact-form input, 
    .contact-form textarea {
      width: 100%;
      padding: 15px;
      border: 1px solid #ddd;
      border-radius: 8px;
      font-size: 1rem;
    }
  
    .contact-form textarea {
      resize: vertical;
    }
    .contact-form button  {
       
      color: white;
      padding: 15px;
      font-size: 1rem;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      transition: background-color 0.3s;
    }
  
    .contact-form button:hover {
      background-color: #1f2937;
    }


/* 
map fade in */

    .map-container iframe, .contact-form {
    opacity: 0;
    transform: translateY(20px);
    animation: fadeInUp 1s forwards;
    animation-delay: 0.3s;
  }

  @keyframes fadeInUp {
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }


  .wave {
      position: relative;
      width: 100%;
      height: auto;
    }
</style>

<!-- services section -->


<style>

.services-section {
  position: relative;
  padding: 100px 20px;
  background: linear-gradient(to bottom right, #280ce0, #1153d7);
  overflow: hidden;
  z-index: 1;
}

.section-title {
  font-size: 1.8rem;
  color: #00d4ff;
  text-align: center;
  margin-bottom: 30px;
  font-weight: 700;
  letter-spacing: 1px;
}

.services-grid {
  display: flex;
  flex-direction: column;
  gap: 30px;
  max-width: 1100px;
  margin: 0 auto;
}

.service-item {
  
   border-left: 4px solid #00d4ff;
  position: relative;
  display: flex;
  align-items: flex-start;
  gap: 20px;
  /* background: rgba(255, 255, 255, 0.03); */
  padding: 30px;
  border-radius: 20px;
  overflow: hidden;
  backdrop-filter: blur(10px);
  box-shadow: 0 0 20px rgba(0,0,0,0.2);
  transition: transform 0.3s ease;
}
.service-item:hover {
  transform: translateX(10px);
}

/* .service-item:hover {
  transform: scale(1.02);
} */

.icon {
  font-size: 2.5rem;
  flex-shrink: 0;
  
}

.neon {
  color: #00d4ff;
  text-shadow: 0 0 10px #00d4ff, 0 0 20px #00d4ff, 0 0 30px #00bfff;
}

.glow-line {
  content: '';
  position: absolute;
  bottom: 0;
  left: 10%;
  height: 3px;
  width: 80%;
  background: linear-gradient(to right, transparent, #ff8000, transparent);
  animation: pulse 2s infinite ease-in-out;
}

@keyframes pulse {
  0%, 100% { opacity: 0.2; transform: scaleX(0.5); }
  50% { opacity: 1; transform: scaleX(1); }
}

/* Responsive staggering */
.left {
  flex-direction: row;
}
 

@media (max-width: 768px) {
  .service-item {
    flex-direction: column;
    text-align: center;
  }
}
.blob-container {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  overflow: hidden;
  z-index: 0;
}

.blob {
  position: absolute;
  width: 300px;
  height: 300px;
  background: #00d4ff;
  opacity: 0.1;
  border-radius: 50%;
  animation: floatBlob 12s ease-in-out infinite alternate;
  filter: blur(80px);
  mix-blend-mode: screen;
}

.blob1 { top: 10%; left: 20%; animation-delay: 0s; }
.blob2 { bottom: 15%; right: 25%; animation-delay: 4s; }
.blob3 { top: 50%; left: 60%; animation-delay: 2s; }

@keyframes floatBlob {
  0% { transform: translateY(0) scale(1); }
  100% { transform: translateY(-30px) scale(1.2); }
}
  @keyframes infiniteBounce {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-20px); }
  }
.mainhero{
  box-shadow: 
    0 5px 10px rgba(0, 0, 0, 0.1),
    0 15px 40px rgba(0, 0, 0, 0.15);
}
</style>
<!-- testimonial section -->

<style>

    .testimonial-section {
  /* background: linear-gradient(135deg, #001f3f, #00102a); */
    /* background: linear-gradient(to  right,rgb(248, 248, 250),rgb(26, 7, 228)); */
  color: white;
  padding: 100px 20px;
  text-align: center;
  position: relative;
  overflow: hidden;
}

.section-title {
  font-size: 2.5rem;
  color: #00d4ff;
  margin-bottom: 60px;
}
.carousel-container {
  overflow-x: auto;
  scroll-snap-type: x mandatory;
  display: flex;
  gap: 30px;
  padding: 10px 20px;
}

.carousel {
  display: flex;
  flex-wrap: nowrap;
  gap: 30px;
}

.testimonial {
  background:  linear-gradient(to bottom right,rgb(13, 13, 243),rgba(55, 48, 243, 1));
  padding: 30px;
  min-width: 300px;
  border-radius: 20px;
  scroll-snap-align: center;
  flex-shrink: 0;
  box-shadow: 0 0 20px rgba(49, 137, 220, 0.2);
  backdrop-filter: blur(5px);
  transition: transform 0.3s ease;
}

.testimonial:hover {
  transform: scale(1.05);
}

.testimonial img {
  width: 80px;
  height: 80px;
  border-radius: 50%;
  object-fit: cover;
  margin-bottom: 15px;
  border: 2px solid #00d4ff;
}

.testimonial p {
  font-size: 1rem;
  color: #dcdcdc;
  line-height: 1.5;
}

.testimonial h4 {
  margin-top: 15px;
  color: #00d4ff;
}

</style>

<!-- ....................................portfolio section ...................................-->

<style>

  #portfolio-grid {
  scroll-snap-type: x mandatory;
  -webkit-overflow-scrolling: touch;
}

.project-card {
  scroll-snap-align: start;
  min-width: 80%;
  max-width: 80%;
  flex: 0 0 auto;
  border: none;
  border-radius: 12px;
  overflow: hidden;
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.project-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 15px 30px rgba(14, 24, 216, 0.12);
}
.project-card img {
  height: 200px;
  object-fit: cover;
  width: 100%;
}

.project-card h3 {
  font-size: 1.25rem;
  font-weight: 600;
  margin-top: 0.75rem;
}

.project-card p {
  font-size: 0.95rem;
  color: #555;
}

.project-card .btn-view {
  background: linear-gradient(135deg,rgb(16, 48, 230),rgb(16, 48, 230));
  color: #fff;
  border: none;
  transition: background 0.3s ease;
}

.project-card .btn-view:hover {
  background: linear-gradient(135deg, #6610f2, #007bff);
}

@media (min-width: 768px) {
  .project-card {
    min-width: auto;
    max-width: 100%;
    flex: 1 1 0%;
  }
}

.filter-link.active,
.sort-link.active {
  background-color: #000;
  color: #fff !important;
}
.filter-link:hover{
background-color:rgb(16, 48, 230);
}




.scroll-arrow {
  background: none;
    width: 40px;
  height: 40px;
  font-size: 1.5rem;
  opacity: 0.7;
  outline: none;
    border-radius: 50%;
  transition: all 0.3s ease;
  animation: pulse 2s infinite;
  color: #007bff;}

.scroll-arrow:hover {
  opacity: 1;
  background-color:#fff ;
  transform: scale(1.1);
  /* box-shadow: 0 0 8px #007bff; */
}

@keyframes pulse {
  0% { transform: scale(1); }
  50% { transform: scale(1.05); }
  100% { transform: scale(1); }
}


</style>
</head>
<body>
   <!-- Preloader   -->
  <div class="preloader"> 
  <div class="loader"></div>
    </div>    

    <!-- Glass Morphism Navbar   -->
    <nav class="navbar navbar-expand-lg fixed-top glass-nav">
        <div class="container">
            <a class="navbar-brand" href="fintaTech.php"> 
                 
<img src="assets/img/logo nw.png" alt="fintatech logo" rel="icon"   style="height: 30px; ">
              <!-- <span class="logo-text">Finta</span><span class="logo-highlight">Tech</span> -->
            </a>
       
            <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="#home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">About</a> 
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#services" id="servicesDropdown" role="button" data-bs-toggle="dropdown">
                            Services
                        </a>
                        <ul class="dropdown-menu glass-dropdown">
                            <li><a class="dropdown-item" href="#"><i class="fas fa-code me-2"></i>Web Development</a></li>
                            <li><a class="dropdown-item" href="#"><i class="fas fa-paint-brush me-2"></i>Graphic Design</a></li>
                            <li><a class="dropdown-item" href="#"><i class="fas fa-trademark me-2"></i>Branding</a></li>
                            <li><a class="dropdown-item" href="#"><i class="fas fa-print me-2"></i>Printing</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#portfolio">Portfolio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Contact</a>
                    </li>
                </ul>
                <div class="ms-3">
                    <a href="./trackindex.php" class="btn btn-primary btn-glow">Track My Job</a>
                </div>
                 <!-- <div class="ms-3">
                    <a href="./admin/login.php" class="btn btn-primary btn-glow">Admin Login</a>
                </div> -->
            </div>
        </div>
    </nav>

    <!-- Mobile Sidebar Menu -->
    <div class="offcanvas offcanvas-end glass-sidebar" tabindex="-1" id="mobileMenu">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title">
                <!-- <span class="logo-text">Finta</span><span class="logo-highlight">Tech</span> -->
                 <img src="assets/img/logo nw.png" alt="fintatech logo" rel="icon"   style="height: 30px; ">
            </h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link active" href="#home">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#about">About</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#services" id="mobileServicesDropdown" role="button" data-bs-toggle="dropdown">
                        Services
                    </a>
                    <ul class="dropdown-menu glass-dropdown">
                        <li><a class="dropdown-item" href="#"><i class="fas fa-code me-2"></i>Web Development</a></li>
                        <li><a class="dropdown-item" href="#"><i class="fas fa-paint-brush me-2"></i>Graphic Design</a></li>
                        <li><a class="dropdown-item" href="#"><i class="fas fa-trademark me-2"></i>Branding</a></li>
                        <li><a class="dropdown-item" href="#"><i class="fas fa-print me-2"></i>Printing</a></li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#portfolio">Portfolio</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#contact">Contact</a>
                </li>
            </ul>
            <div class="mt-4">
                <a href="./trackindex.php" class="btn btn-primary btn-glow w-100">Track My Job</a>
            </div>
             <div class="mt-4">
                <a href="./admin/login.php" class="btn btn-primary btn-glow w-100">Admin Login</a>
            </div>
        </div>
    </div>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="hero-overlay"></div>
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="hero-title"> From Concept To  <span class="text-gradient">Creation</span></h1>
                    <p class="hero-subtitle"> Turn Your Ideas to Bold Reality 
                      
                    </p>
                    <div class="hero-buttons">
                     
                        <a href="#contact" class="btn btn-outline-light">Let's handle your projects</a>
                    </div>
                </div>
                <div class="col-lg-6">
                     <div class="hero-image">
                        <!-- <img src="./assets/img/hero-img.png" alt="">
                        <img src="./assets/img/mainhero.png" alt="Digital Solutions" > -->
                         
                        <!-- <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80" alt="Digital Solutions" class="img-fluid rounded-4"> -->
                    <!--     -->

                  <img src="./assets/img/mainhero.png" alt="Digital Solutions" id="mainhero"  style="animation: infiniteBounce 2s infinite ease-in-out;
              
   "> 

   </div>
     <!-- box-shadow: 0 1px 1px 1 rgba(0.1, 0, 0, 0.1); -->
<!-- box-shadow: 0 3px 3px rgba(0, 0, 0, 0.1); -->
                </div>
            </div>
        </div>
    </section>
 

    <!--....................................... about finta tech section .................................-->
<!-- About Us Section -->
 
<section class="about-section" id="about">
<div class="container">
        <div class="row align-items-center">

 <div class="col-lg-6" id="about">
                <div class="about-content" >
                    <span class="section-subtitle">
                        <span class="subtitle-icon"> </span>
               <!-- <center>   <h4 style="font-family:; font-weight:bold;"  >  <i class="fas fa-star" style="color:blue;"></i> About<img src="assets/img/logo nw.png" alt="fintatech logo" rel="icon"   style="height: 30px; ">  </h4>
                    </center>  -->
              </span>
              <br>
                    <h2 class="section-title">
                        <span class="title-underline"  style="color: #090a0aff;">Innovative Solutions</span> 
                        <span class=" text-gradient  typing-text"></span>
                    </h2>
                     
                    <p class="about-text">
                        Finta Tech is a full-service digital agency specializing in cutting-edge 
                        <span class="highlight-word">web development</span>, stunning 
                        <span class="highlight-word">Product design</span>, powerful 
                        <span class="highlight-word">branding</span>, and  Proffesional 
                        <span class="highlight-word">printing</span> services.
                    </p>
                    
                    <!-- Animated Feature Boxes -->
                    <div class="about-features">
                        <div class="feature-box wow slideInLeft"  data-wow-duration="1s" data-wow-delay="" >
                            <div class="feature-icon pulse">
                                <i class="fas fa-lightbulb"></i>
                            </div>
                            <div class="feature-content "  >
                                <h4 class="feature-title">Creative Approach</h4>
                                <p>Unique designs tailored to your brand identity and business goals.</p>
                                <div class="feature-progress">
                                    <div class="progress-bar" style="width: 95%"></div>
                                </div>
                            </div>
                        </div>
                        <br>
                      

                        <div class="feature-box wow slideInRight"   data-wow-duration="1s" data-wow-delay="">
                            <div class="feature-icon pulse">
                                <i class="fas fa-cog"></i>
                            </div>
                            <div class="feature-content " >
                                <h4 class="feature-title">Technical Excellence</h4>
                                <p>Cutting-edge technologies  and machines implemented by certified professionals.</p>
                                <div class="feature-progress">
                                    <div class="progress-bar" style="width: 98%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
<br> 
 
     <div class="about-stats">
                        <div class="stat-item">
                            <h3>950+</h3>
                            <p>Projects Completed</p>
                        </div>
                        <div class="stat-item">
                            <h3>100%</h3>
                            <p>Client Satisfaction</p>
                        </div>
                        <div class="stat-item">
                            <h3>100+</h3>
                            <p>Global Clients</p>
                        </div>
                    </div>


                </div>
            </div>

            
            <div class="col-lg-6">
                <div class="about-image">
                    <div class="image-wrapper">
                        <!-- Main Image with Floating Elements -->
                        <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?ixlib=rb-4.0.3&auto=format&fit=crop&w=1470&q=80" 
                             alt="Finta Tech Team" 
                             class="img-fluid rounded-4 main-img">
                        
                        <!-- Floating Tech Icons -->
                        <div class="floating-elements">
                            <div class="floating-icon html">
                                <i class="fab ">🌐</i>
                            </div>
                            <div class="floating-icon css">
                                <!-- <i class="fab fa-css3-alt"></i> -->
                            </div>
                            <div class="floating-icon js">
                                <i class="fa fa-print"></i>
                            </div>
                            <div class="floating-icon design">
                                <i class="fas fa-paint-brush"></i>
                            </div>
                        </div>
                        
                        <!-- Animated Shapes -->
                        <div class="shape shape-1"></div>
                        <div class="shape shape-2"></div>
                        
                        <!-- Experience Badge with Animation -->
                        <div class="experience-badge">
                            <div class="badge-inner">
                             
                                <span class="counter" data-count="3">3</span>
                                <span>+</span>
                                 <p> Trusted Years</p>
                            </div>
                            <div class="badge-aura"></div>
                        </div>
                    </div>
                </div>
            </div>
           
        </div>
    </div>
</section>

<!-- service section -->

<audio id="hoverSound" src="https://assets.mixkit.co/sfx/preview/mixkit-select-click-1109.mp3"></audio>

<section id="services" class="services-section">
    <div class="container">
 <span class="section-subtitle">
                        <!-- <span class="subtitle-icon"><i class="fas fa-star" style="color:blue;"></i></span>
                          Finta Tech service
                    </span> -->

      <h2 class="section-title">We Power Digital Services</h2>
      <div class="services-grid " >
        <div class="service-item left  wow slideInLeft" data-wow-duration="2s" data-wow-delay="" >
          <span class="icon neon">🌐</span>
          
          <div >
            <h3 style="color:white;">Website Development</h3>
            <p style="color:white;" >Custom,Pixel-perfect websites that are fast, scalable, and beautifully designed for your brand.</p>
          </div>
          <div class="glow-line"></div>
        </div>

        <div class="service-item right  wow slideInLeft" data-wow-duration="2s" data-wow-delay="" >
          <span class="icon neon"><i class="fas fa-paint-brush"></i></span>
          <div>
            <h3 style="color:white;">Product Design</h3>
            <p style="color:white;">Creative, modern, and strategic visuals that define your brand.</p>
          </div>
          <div class="glow-line"></div>
        </div>
  
        <div class="service-item left wow slideInLeft" data-wow-duration="2s" data-wow-delay="" >
          <span class="icon neon  "><i class="fa fa-print" aria-hidden="true"></i></span>
          <div>
            <h3 style="color:white;">Professional Printing Services</h3>
            <p style="color:white;">Professional print output — from flyers to large-format banners.</p>
          </div>
          <div class="glow-line"></div>
        </div>
  
        <div class="service-item right wow slideInLeft" data-wow-duration="2s" data-wow-delay="" >
          <span class="icon neon"><i class="fa fa-bullhorn"></i></span>
          <div>
            <h3 style="color:white;"> Professional Branding</h3>
            <p style="color:white;"> We design unique brand identities that reflect your values and stand out in a crowded digital space.</p>
          </div>
          <div class="glow-line"></div>
        </div>
      </div>
    </div>
  </section>


<br>

<br> <br> <br><br><br>
<!-- .........................................portfolio section ..................................-->
 <section id="portfolio" class="container py-5">
  <center>
<span class="subtitle-icon">
       <span  >
        <h4 style="font-family:; font-weight:bold; margin-top:-110px;" > <i class="fas fa-star" style="color:blue;"></i>  Portfolio <img src="assets/img/logo nw.png" alt="fintatech logo" rel="icon"   style="height: 30px; "> </h4>          
       </span>
                  
    </span>
    </center>
    <br>
<div class="d-flex flex-wrap justify-content-center gap-2 mb-4">
  <a href="#" class="btn  btn-outline-dark filter-link " data-category=""     >All</a>
  <a href="#" class="btn btn-outline-dark filter-link" data-category="Web">Web</a>
  <a href="#" class="btn btn-outline-dark filter-link" data-category="Design">Design</a>
  <a href="#" class="btn btn-outline-dark filter-link" data-category="Printing">Printing</a>
  <a href="#" class="btn btn-outline-dark filter-link" data-category="Branding">Branding</a>
</div>
  <div class="d-flex flex-wrap justify-content-center gap-2 mb-4">
    <a href="#" class="btn btn-sm btn-primary sort-link" data-sort="newest">Newest</a>
    <a href="#" class="btn btn-sm btn-primary sort-link" data-sort="oldest">Oldest</a>
  </div>


<!-- 
  <div id="portfolio-grid" class="row g-4 flex-nowrap flex-md-wrap overflow-auto"> -->
    <!-- AJAX-loaded cards will appear here -->
  <!-- </div>
</div> -->

<div class="position-relative">
  <button id="scrollLeft" class="scroll-arrow btn  position-absolute top-50 start-0 translate-middle-y z-3 d-md-none">
    ‹
  </button>
  <button id="scrollRight" class="scroll-arrow btn  position-absolute top-50 end-0 translate-middle-y z-3 d-md-none">
    ›
  </button>

  <div id="portfolio-grid" class="row g-4 flex-nowrap flex-md-wrap overflow-auto">
    <!-- Portfolio cards go here -->
  </div>
</div>


  <div id="portfolio-grid" class="row g-4 flex-nowrap flex-md-wrap overflow-auto">
    <!-- AJAX-loaded cards will appear here -->
  </div>
</section>

<!-- Modal -->
<div class="modal fade" id="projectModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content" id="modalContent">
      <!-- Content will be loaded here dynamically -->
    </div>
  </div>
</div>




<br>
<!-- testimonial sections -->
<section class="testimonial-section">
           <span class="subtitle-icon"> </span>
               <center>   <h4 style="font-family:; font-weight:bold; color:black; margin-top:-50px; margin-bottom: 30px;"  >  <i class="fas fa-star" style="color:blue;"></i> What <img src="assets/img/logo nw.png" alt="fintatech logo" rel="icon"   style="height: 30px; "> clients say </h4>
                    </center> 
              </span>
              <br>
  <div class="carousel-container">
    <div class="carousel" id="testimonial-carousel">
      <!-- Testimonial 1 -->
      <div class="testimonial">
        <!-- <img src="https://i.pravatar.cc/100?img=1" alt="Client"> -->
        <p>"Finta Tech  turned our ideas into <br> stunning visuals - 
          creative, clean, and <br> exactly what we needed. <br> Highly professional!"</p>
        <h4>- Adaeze JOY </h4>
      </div>
      <!-- Testimonial 2 -->
      <div class="testimonial">
        <!-- <img src="https://i.pravatar.cc/100?img=2" alt="Client"> -->
        <p>" The print quality was execeptional - <br> sharp, vibrant, and delivered on time."</p>
        <h4>- Gift Anabel</h4>
      </div>
      <!-- Testimonial 3 -->
      <div class="testimonial">
        <!-- <img src="https://i.pravatar.cc/100?img=3" alt="Client"> -->
        <p>"Quick delivery, modern design, <br> and excellent communication."</p>
        <h4>- Kindness Faith</h4>
      </div>
      <!-- Testimonial 4 -->
      <div class="testimonial">
        <!-- <img src="https://i.pravatar.cc/100?img=3" alt="Client"> -->
        <p>" Our new website is fast, modern,  <br> and user-friendly. Finta Tech <br> nailed it from start fo finish."</p>
        <h4>- Emmanuel Henry</h4>
      </div>
       <!-- Testimonial 4 -->
      <div class="testimonial">
        <!-- <img src="https://i.pravatar.cc/100?img=3" alt="Client"> -->
        <p>"  Working with Finta Tech was a <br>  game-changer.  Our brand now <br> stands out with purpose <br> and personality."</p>
        <h4>- Prosper  Okafor</h4>
      </div>
    </div>
  </div>
</section>













<section style="padding: 60px 20px; background-color: #f7f9fc; color: #333; ">
      <div style="max-width: 1000px; margin: auto;">
        
        <!-- FAQ Top Icon -->
        <div style="text-align: center; margin-bottom: 20px;">
          <!-- <img src="https://cdn-icons-png.flaticon.com/512/1250/1250678.png" alt="FAQ Icon" width="" style="opacity: 0.8; width: 80px; align-items: inherit;"> -->
        </div>
        
    <span class="subtitle-icon">
       <span  > 
        <center>
        <h4 style="font-family:; font-weight:bold; margin-top:-95px;"  >  <i class="fas fa-star" style="color:blue; "></i>FAQ  <img src="assets/img/logo nw.png" alt="fintatech logo" rel="icon"   style="height: 30px; ">  </h4>          
      </center>
    </span>
          
      
    </span>
        <!-- <h2 style="text-align: center; font-size: 36px; margin-top:-80px; font-weight: bold;">Frequently Asked Questions</h2> -->
        <p style="text-align: center; margin-bottom: 40px; font-size: 18px; color: #555;">Got questions? We’ve got answers!</p>
    
        <div class="faq-container">
  
          <!-- FAQ Item -->
          <div class="faq-item" style="border-bottom: 1px solid #ddd; padding: 15px 0; cursor: pointer;">
            <div class="faq-question" style="display: flex; justify-content: space-between; align-items: center;">
              <div style="display: flex; align-items: center;">
                <img src="https://cdn-icons-png.flaticon.com/512/992/992700.png" width="" style="margin-right: 10px; width: 24px;" alt="Question Icon  " >
                <h3 style="font-size: 20px; color: #0370dd;">What services does Finta Tech offer?</h3>
              </div>
              <span class="faq-toggle-icon" style="font-size: 28px; color: #0370dd;">+</span>
            </div>
            <div class="faq-answer" style="display: none; overflow: hidden; padding-left: 35px; font-size: 16px;">
              We offer professional printing services like flyers, posters, calendars, banners, customized caps, bags, t-shirts, invitation cards, picture framing, business logos, complimentary cards, book covers, and website development.
            </div>
          </div>
    
          <!-- FAQ Item -->
          <div class="faq-item" style="border-bottom: 1px solid #ddd; padding: 15px 0; cursor: pointer;">
            <div class="faq-question" style="display: flex; justify-content: space-between; align-items: center;">
              <div style="display: flex; align-items: center;">
                <img src="https://cdn-icons-png.flaticon.com/512/992/992700.png" width="" style="margin-right: 10px;width: 24px;" alt="Question Icon">
                <h3 style="font-size: 20px; color: #0370dd;">How fast can you deliver my prints?</h3>
              </div>
              <span class="faq-toggle-icon" style="font-size: 28px; color: #0370dd;">+</span>
            </div>
            <div class="faq-answer" style="display: none; overflow: hidden; padding-left: 35px; font-size: 16px;">
              Most projects are completed within 3–7 business days, depending on the size and complexity. We also offer express service options!
            </div>
          </div>
    

          <!-- FAQ Item -->
          <div class="faq-item" style="border-bottom: 1px solid #ddd; padding: 15px 0; cursor: pointer;">
            <div class="faq-question" style="display: flex; justify-content: space-between; align-items: center;">
              <div style="display: flex; align-items: center;">
                <img src="https://cdn-icons-png.flaticon.com/512/992/992700.png" width="" style="margin-right: 10px; width: 24px;" alt="Question Icon">
                <h3 style="font-size: 20px; color: #0370dd;">Can Finta Tech design a custom logo or website?</h3>
              </div>
              <span class="faq-toggle-icon" style="font-size: 28px; color: #0370dd;">+</span>
            </div>
            <div class="faq-answer" style="display: none; overflow: hidden; padding-left: 35px; font-size: 16px;">
              Absolutely! We specialize in brand identity, offering logo designs and website development tailored for your business needs.
            </div>
          </div>
    
          <!-- FAQ Item -->
          <div class="faq-item" style="border-bottom: 1px solid #ddd; padding: 15px 0; cursor: pointer;">
            <div class="faq-question" style="display: flex; justify-content: space-between; align-items: center;">
              <div style="display: flex; align-items: center;">
                <img src="https://cdn-icons-png.flaticon.com/512/992/992700.png" width="" style="margin-right: 10px; width: 24px;" alt="Question Icon">

                <h3 style="font-size: 20px; color: #0370dd;">Where is Finta Tech located?</h3>
              </div>
              <span class="faq-toggle-icon" style="font-size: 28px; color: #0370dd;">+</span>
            </div>
            <div class="faq-answer" style="display: none; overflow: hidden; padding-left: 35px; font-size: 16px;">
              We are located at 54 Christ Church Rd, Owerri 460281, Imo State, Nigeria — inside the Owerri Fire Service premises.
            </div>
          </div>
    
        </div>
      </div>
    </section>




<br> <br>
<!-- ............................contact out section ................................-->

  <span class="section-subtitle">
                    
<section class="contact-section" id="contact">
     
    <div class="container">
     
    
    <span class="subtitle-icon">
       <span  >
        <h4 style="font-family:; font-weight:bold; margin-top:-110px;" >  <i class="fas fa-star" style="color:blue;"></i> Contact <img src="assets/img/logo nw.png" alt="fintatech logo" rel="icon"   style="height: 30px; ">  </h4>          
       </span>
                  
    </span>
     <br>
      <div class="contact-wrapper"  >
        <div class="contact-info"     >
          <h3>Our Offices</h3>
          <p><strong> HeadOffice:</strong> Owerri, Imo State, Nigeria</p>
          <p><strong>Branch:</strong> IMCOHAMS Amaigbo, Imo State, Nigeria</p>
          <p><strong>Phone:</strong> +234 9015975449 </p>
          <p><strong>Email:</strong> info.fintatech@gmail.com</p>
  
          <div class="map-container">
            <iframe  
      src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3971.1893344342766!2d7.0349723746937325!3d5.492190534809009!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x1042c75202d93ad5%3A0x8dba2c4a6d33cdcb!2s54%20Christ%20Church%20Rd%2C%20Owerri%20460281%2C%20Imo!5e0!3m2!1sen!2sng!4v1712865808659!5m2!1sen!2sng" 

              width="100%" 
              height="250" 
              style="border:0;" 
              allowfullscreen="" 
              loading="lazy"
              referrerpolicy="no-referrer-when-downgrade">
            </iframe>

            <div class="directions-button">
                <a href="https://www.google.com/maps/dir/?api=1&destination=54+Christ+Church+Rd,+Owerri+460281,+Imo" target="_blank" class="btn-directions">
                     <br>
          <center>  <button class="btn btn-primary "> Click To Get Directions now!</button> </center>    
                </a>
              </div>
          </div>
        </div>
  
        <div class="contact-form">
          <form action="https://formspree.io/f/meoklojz" method="POST">
            <input type="text" name="name" placeholder="Your Name" required>
            <input type="email" name="email" placeholder="Your Email" required>
            <input type="text" name="phone" placeholder="Your WhatsApp Number" required>
            <input type="text" name="location" placeholder="Your Location" required>
             
            <textarea name="message" rows="5" placeholder="Your Message" required></textarea>
            <button type="submit" class="btn btn-primary">Send Message</button>

<!-- thank you message  -->

            <!-- <div id="formMessage" style="display:none; margin-top:20px; color:rgb(13, 47, 184); font-weight:bold;">
                ✅ Thank you for contacting Finta Tech. We'll get back to you soon!
              </div> -->
          </form>

        </div>
      </div>
    </div>
  </section>
  


  <!--............................ footer section ............................-->
  <footer style="position: relative; background-color: rgb(11, 51, 232); color: white; padding-top: 120px; text-align: center; overflow: hidden;">
 <!-- WhatsApp Chat Button -->
<a href="https://wa.me/2349015975449?text=Hello%20Finta%20Tech,%20I%20am" id="whatsappBtn" class="whatsapp-float" target="_blank" rel="noopener" aria-label="Chat on WhatsApp">
  <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="#25D366">
    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884"/>
  </svg>
</a>
 
 <!-- <a href="https://wa.me/message/LZ5H3AG2XAL6N1" class="linkedin"><i class="bx bxl-whatsapp"></i></a> -->

  <!-- scroll to the top -->
  
  <button id="scrollToTopBtn" class="scroll-to-top" aria-label="Scroll to top">
  <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
    <path d="M18 15l-6-6-6 6"/>
  </svg>
</button>

    <!-- SVG Waves -->
    <div style="position: absolute; top: 0; left: 0; width: 100%; overflow: hidden; line-height: 0;">
      <svg viewBox="0 0 500 150" preserveAspectRatio="none" style="height: 100px; width: 100%;">
        <path d="M-1.41,56.18 C150.00,150.00 349.17,-49.99 502.54,98.69 L500.00,0.00 L0.00,0.00 Z" style="stroke: none; fill:rgb(212, 129, 12);"></path>
      </svg>
    </div>
    <!-- Footer Content -->
    <div style="position: relative; z-index: 2; margin-top: 30px;">
      <!-- <h2 style="margin-bottom: 10px; font-weight: bold;">Finta Tech</h2> -->
<!-- margin-bottom: 10px;  -->
<!-- <img src="assets/img/logo nw.png" alt="fintatech logo" rel="icon"   style="height: 50px;  margin-bottom: 10px;  "> -->
      <img src="assets/img/logo nw.png" alt="fintatech logo" style="
  height: 50px;
  margin-bottom: 10px;
  filter: drop-shadow(0 0 8px #00bfff);
">

      <p style="margin-bottom: 30px;">  Web, Design, Printing  & Branding Solutions </p>
  
      <div style="margin-bottom: 20px;">
        <!-- Social Links -->
        <a href="https://web.facebook.com/profile.php?id=61574036758269" target="_blank" style="margin: 0 10px; color: white; font-size: 24px;">
          <i class="fab fa-facebook-f"></i>
        </a>
        <a href="https://wa.me/message/LZ5H3AG2XAL6N1" target="_blank" style="margin: 0 10px; color: white; font-size: 24px;">
          <i class="fab fa-whatsapp"></i>
        </a>
        <a href="#" target="_blank" style="margin: 0 10px; color: white; font-size: 24px;">
          <i class="fab fa-instagram"></i>
        </a>
        <a href="" target="_blank" style="margin: 0 10px; color: white; font-size: 24px;">
          <i class="fab fa-linkedin-in"></i>
        </a>
      </div>
  
      <div style="font-size: 14px;">
        © 2025 Finta Tech. All Rights Reserved.
      </div>
    </div>
  </footer>



     <!-- CTA Buttons with Animation -->
                    <!-- <div class="about-buttons">
                        <a href="#" class="btn btn-primary btn-glow me-3 hover-3d">
                            <span>Our Services</span>
                            <i class="fas fa-arrow-right"></i>
                        </a>
                        <a href="#" class="btn btn-outline-primary hover-3d">
                            <span>Meet The Team</span>
                            <i class="fas fa-users"></i>
                        </a>
                    </div> -->


    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
  <script src="./js/mainjs.js"></script>


 <script>
  document.getElementById('scrollLeft').addEventListener('click', () => {
  document.getElementById('portfolio-grid').scrollBy({ left: -300, behavior: 'smooth' });
});
document.getElementById('scrollRight').addEventListener('click', () => {
  document.getElementById('portfolio-grid').scrollBy({ left: 300, behavior: 'smooth' });
});

 </script>

 <script>
// Portfolio loading and filtering
 
let currentCategory = '';
let currentSort = 'newest';

function loadPortfolio(shouldScroll = false) {
  const url = `load_portfolio.php?category=${encodeURIComponent(currentCategory)}&sort=${currentSort}`;
  fetch(url)
    .then(res => res.text())
    .then(html => {
      const grid = document.getElementById('portfolio-grid');
      grid.innerHTML = html;

      if (shouldScroll) {
        grid.scrollIntoView({ behavior: 'smooth' });
      }
      document.querySelectorAll('.project-card').forEach((card, i) => {
        card.style.opacity = 0;
        card.style.transform = 'translateY(20px)';
        setTimeout(() => {
          card.style.transition = 'all 0.5s ease';
          card.style.opacity = 1;
          card.style.transform = 'translateY(0)';
        }, i * 100);
      });
    });
}

// Filter buttons
document.querySelectorAll('.filter-link').forEach(link => {
  link.addEventListener('click', e => {
    e.preventDefault();
    currentCategory = link.dataset.category;
    document.querySelectorAll('.filter-link').forEach(l => l.classList.remove('active'));
    link.classList.add('active');
    loadPortfolio(true);
  });
});

// Sort buttons
document.querySelectorAll('.sort-link').forEach(link => {
  link.addEventListener('click', e => {
    e.preventDefault();
    currentSort = link.dataset.sort;
    document.querySelectorAll('.sort-link').forEach(l => l.classList.remove('active'));
    link.classList.add('active');
    loadPortfolio(true);
  });
});

// Initial load (no scroll jump!)
loadPortfolio(false);

// Modal opener
function openModal(id) {
  fetch('get_project.php?id=' + id)
    .then(res => res.text())
    .then(html => {
      document.getElementById('modalContent').innerHTML = html;
      const modal = new bootstrap.Modal(document.getElementById('projectModal'));
      modal.show();
    });
}

// // Auto-scroll on mobile
// const portfolioGrid = document.getElementById('portfolio-grid');
// let autoScrollInterval;
// let isUserInteracting = false;

// function startAutoScroll() {
//   if (window.innerWidth < 768) {
//     autoScrollInterval = setInterval(() => {
//       if (!isUserInteracting) {
//         portfolioGrid.scrollBy({ left: 1, behavior: 'smooth' });
//       }
//     }, 20);
//   }
// }

// function stopAutoScroll() {
//   clearInterval(autoScrollInterval);
// }

// ['touchstart', 'mousedown', 'wheel'].forEach(event => {
//   portfolioGrid.addEventListener(event, () => {
//     isUserInteracting = true;
//     stopAutoScroll();
//     setTimeout(() => {
//       isUserInteracting = false;
//       startAutoScroll();
//     }, 3000);
//   });
// });

// startAutoScroll();

// Manual scroll buttons
document.getElementById('scrollLeft')?.addEventListener('click', () => {
  portfolioGrid.scrollBy({ left: -300, behavior: 'smooth' });
});

document.getElementById('scrollRight')?.addEventListener('click', () => {
  portfolioGrid.scrollBy({ left: 300, behavior: 'smooth' });
});
</script>

 </script>

 <!-- FAQ Toggle Script -->
<script>
  const faqItems = document.querySelectorAll('.faq-item');

  faqItems.forEach(item => {
    const question = item.querySelector('.faq-question');
    const answer = item.querySelector('.faq-answer');
    const icon = item.querySelector('.faq-toggle-icon');

    question.addEventListener('click', () => {
      const isOpen = answer.style.display === 'block';

      faqItems.forEach(el => {
        el.querySelector('.faq-answer').style.display = 'none';
        el.querySelector('.faq-toggle-icon').textContent = '+';
      });

      if (!isOpen) {
        answer.style.display = 'block';
        icon.textContent = '-';
      } else {
        answer.style.display = 'none';
        icon.textContent = '+';
      }
    });
  });
 </script> 
<script>     
document.addEventListener('DOMContentLoaded', function() {
    // Preloader
    window.addEventListener('load', function() {
        const preloader = document.querySelector('.preloader');
        preloader.style.opacity = '0';
        setTimeout(() => {
            preloader.style.display = 'none';
        }, 500);
    });

    // Navbar scroll effect
    const navbar = document.querySelector('.glass-nav');
    window.addEventListener('scroll', function() {
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });

    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                window.scrollTo({
                    top: target.offsetTop - 80,
                    behavior: 'smooth'
                });
                
                // Close mobile menu if open
                const mobileMenu = bootstrap.Offcanvas.getInstance(document.getElementById('mobileMenu'));
                if (mobileMenu) {
                    mobileMenu.hide();
                }
            }
        });
    });

    // Add animation to navbar items
    const navItems = document.querySelectorAll('.nav-link');
    navItems.forEach(item => {
        item.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-2px)';
        });
        item.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });

    // Initialize Bootstrap tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
</script>
 
  <script>
    // Typing Animation
const typingText = document.querySelector('.typing-text');
const phrases = ["Since 2022", "For Startups", "For Businesses", "For Everyone"];
let phraseIndex = 0;
let charIndex = 0;
let isDeleting = false;
let isEnd = false;

function type() {
    const currentPhrase = phrases[phraseIndex];
    
    if (isDeleting) {
        typingText.textContent = currentPhrase.substring(0, charIndex - 1);
        charIndex--;
    } else {
        typingText.textContent = currentPhrase.substring(0, charIndex + 1);
        charIndex++;
    }
    
    if (!isDeleting && charIndex === currentPhrase.length) {
        isEnd = true;
        isDeleting = true;
        setTimeout(type, 1500);
    } else if (isDeleting && charIndex === 0) {
        isDeleting = false;
        phraseIndex = (phraseIndex + 1) % phrases.length;
        setTimeout(type, 500);
    } else {
        const speed = isDeleting ? 100 : 150;
        setTimeout(type, speed);
    }
}
// Start typing animation
if (typingText) {
    setTimeout(type, 2000);
}

// Counter Animation
function animateCounters() {
    const counters = document.querySelectorAll('.counter');
    const speed = 200;
    
    counters.forEach(counter => {
        const target = +counter.getAttribute('data-count');
        const count = +counter.innerText;
        const increment = target / speed;
        if (count < target) {
            counter.innerText = Math.ceil(count + increment);
            setTimeout(animateCounters, 1);
        } else {
            counter.innerText = target;
        }
    });
}c
// Initialize animations when section is in view
const aboutObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            // Start counter animation
            animateCounters();
            
            // Initialize AOS animations
            document.querySelectorAll('[data-aos]').forEach(el => {
                el.classList.add('aos-animate');
            });
            aboutObserver.unobserve(entry.target);
        }
    });
}, { threshold: 0.3 });

if (aboutSection) {
    aboutObserver.observe(aboutSection);
}
 
</script>
<script>

    // Animate stats counter
function animateStats() {
    const statItems = document.querySelectorAll('.stat-item h3');
    const durations = [2000, 2500, 3000];
    
    statItems.forEach((item, index) => {
        const target = parseInt(item.textContent);
        const suffix = item.textContent.includes('%') ? '%' : '+';
        const duration = durations[index] || 2000;
        let start = 0;
        const increment = target / (duration / 16);
        
        const timer = setInterval(() => {
            start += increment;
            if (start >= target) {
                item.textContent = target + suffix;
                clearInterval(timer);
            } else {
                item.textContent = Math.floor(start) + suffix;
            }
        }, 16);
    });
}

// Initialize stats animation when section is in view
const aboutSection = document.querySelector('.about-section');
const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            animateStats();
            observer.unobserve(entry.target);
        }
    });
}, { threshold: 0.3 });

if (aboutSection) {
    observer.observe(aboutSection);
}

</script>

<!-- contact us section -->
   <script>
  const form = document.getElementById('contactForm');
  const formMessage = document.getElementById('formMessage');

  form.addEventListener('submit', function(e) {
    e.preventDefault();
    form.style.display = 'none';
    formMessage.style.display = 'block';
  });
</script>

<!-- whatsapp chat icon -->
<script>

    // Show/hide both buttons on scroll
window.addEventListener('scroll', () => {
  const shouldBeVisible = window.pageYOffset > 300;
  
  scrollToTopBtn.classList.toggle('visible', shouldBeVisible);
  whatsappBtn.classList.toggle('visible', shouldBeVisible);
});

const whatsappBtn = document.getElementById('whatsappBtn');
whatsappBtn.href = `https://wa.me/message/LZ5H3AG2XAL6N1`;  
</script>
<!-- // scroll to top   -->
<script>

const scrollToTopBtn = document.getElementById('scrollToTopBtn');

// Show button when user scrolls down 300px
window.addEventListener('scroll', () => {
  if (window.pageYOffset > 300) {
    scrollToTopBtn.classList.add('visible');
  } else {
    scrollToTopBtn.classList.remove('visible');
  }
});

// Smooth scroll to top
scrollToTopBtn.addEventListener('click', () => {
  window.scrollTo({
    top: 0,
    behavior: 'smooth'
  });
});

</script>
<!-- // services section -->
 <script>
    const hoverSound = document.getElementById("hoverSound");
    document.querySelectorAll(".service-item").forEach(item => {
      item.addEventListener("mouseenter", () => {
        hoverSound.currentTime = 0;
        hoverSound.play();
      });
    });
  </script>
 <link rel="stylesheet" type="text/css" href="./lib/animate/animate.min.css">
<script src="./lib/wow/wow.min.js"></script>
<script>new WOW().init();</script>


<script>
    const carousel = document.getElementById("testimonial-carousel");

let scrollAmount = 0;
const scrollStep = 1;
const scrollDelay = 20;

function autoScroll() {
  scrollAmount += scrollStep;
  if (scrollAmount >= carousel.scrollWidth - carousel.clientWidth) {
    scrollAmount = 0;
  }
  carousel.scrollTo({
    left: scrollAmount,
    behavior: "smooth"
  });
}

let autoScrollInterval = setInterval(autoScroll, scrollDelay);

</script>
  
<!-- ...................................portfolio section ..................................-->


</body>
</html>