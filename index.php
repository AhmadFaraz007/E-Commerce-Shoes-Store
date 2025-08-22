<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Major Shoes House</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
<link rel="stylesheet" href="style2.css">
</head>
<body>
    <!-- Header -->
    <header>
        <div class="header-container">
            <div class="logo">Major <span>Shoes</span> House</div>
            <nav>
                <ul>
                    <li><a href="#home">Home</a></li>
                    <li><a href="#about">About Us</a></li>
                    <li><a href="#gallery">Gallery</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
            </nav>
            <div class="auth-buttons">
                <a href="user/login.php" class="login-btn">Login</a>
                <a href="user/register.php" class="signup-btn">Sign Up</a>
            </div>
        </div>
    </header>

    <!-- Hero Section with Auto-scrolling Videos -->
    <section class="hero" id="home">
        <!-- Video Scroller -->
        <div class="video-scroller">
            <video class="video-slide" autoplay muted loop>
                <source src="videos/4.mp4" type="video/mp4">
            </video>

        </div>
        
        <div class="hero-content">
            <h1>Step Into Style</h1>
            <p>Discover the perfect pair of shoes that combines comfort, quality, and fashion at Major Shoes House.</p>
            <a href="#gallery" class="cta-btn">Explore Collection</a>
        </div>
    </section>

    <!-- About Section -->
    <section class="about" id="about">
        <div class="about-container">
            <div class="about-img">
                <img src="assets/images/4.jpeg" alt="Our Store">
                <img src="assets/images/2.jpeg" alt="Our Store">
            </div>
            <div class="about-content">
                <h2>About Major Shoes House</h2>
                <p>Founded in 2010, Major Shoes House has been providing high-quality footwear to fashion-conscious customers for over a decade. Our mission is to combine comfort, style, and durability in every pair we sell.</p>
                <p>We source our materials from the finest suppliers worldwide and work with expert craftsmen to create shoes that not only look great but stand the test of time.</p>
                <p>Our team of footwear specialists is always available to help you find the perfect fit and style for any occasion, whether it's for sports, formal events, or everyday wear.</p>
            </div>
        </div>
    </section>

    <!-- Gallery Section -->
    <section class="gallery" id="gallery">
        <h2 class="section-title">Our Collection</h2>
        <div class="gallery-container">
            <div class="gallery-item">
                <img src="assets/images/5.jpeg" alt="Shoes Gallery 1">
            </div>
            <div class="gallery-item">
                <img src="assets/images/6.jpeg" alt="Shoes Gallery 2">
            </div>
            <div class="gallery-item">
                <img src="assets/images/7.jpeg" alt="Shoes Gallery 3">
            </div>
            <div class="gallery-item">
                <img src="assets/images/8.jpeg" alt="Shoes Gallery 4">
            </div>
            <div class="gallery-item">
                <img src="assets/images/9.jpeg" alt="Shoes Gallery 5">
            </div>
            <div class="gallery-item">
                <img src="assets/images/10.jpeg" alt="Shoes Gallery 6">
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer id="contact">
    <div class="social-links">
        <a href="https://www.facebook.com/share/19CEKYYhcE/" target="_blank" class="social-icon facebook">
            <i class="fab fa-facebook-f"></i>
            <span class="tooltip">Facebook</span>
        </a>
        <a href="https://www.instagram.com/abdullah_aftab61?igsh=MWt5bXFuY3F4OTRndQ==" target="_blank" class="social-icon instagram">
            <i class="fab fa-instagram"></i>
            <span class="tooltip">Instagram</span>
        </a>
        <a href="https://wa.me/923075100191?text=Salam%21%20Mujhe%20shoes%20ke%20baare%20mein%20maloomat%20chahiye." target="_blank" class="social-icon whatsapp">
            <i class="fab fa-whatsapp"></i>
            <span class="tooltip">WhatsApp</span>
        </a>
    </div>



            <div class="footer-col">
                <h3>Quick Links</h3>
                <a href="#home">Home</a>
                <a href="#about">About Us</a>
                <a href="#gallery">Gallery</a>
                <a href="#contact">Contact</a>
            </div>
            <div class="footer-col">
                <h3>Contact Us</h3>
                <p><i class="fas fa-map-marker-alt"></i> main Bazar kamati market shope number 1 Gaggoo mandi Tehsil burewala</p>
                <p><i class="fas fa-phone"></i> 0319-7784575</p>
                <p><i class="fas fa-envelope"></i> abdullahaftab861@gmail.com</p>
                <p><i class="fas fa-clock"></i> full week open 7:00 am to 7:pm friday half day till 3:00 pm</p>
            </div>
        </div>
        <div class="copyright">
            <p>&copy; 2023 Major Shoes House. All Rights Reserved.</p>
        </div>
    </footer>

    <script>
        // Auto-scrolling videos
        const videoScroller = document.querySelector('.video-scroller');
        const videos = document.querySelectorAll('.video-slide');
        let currentVideo = 0;
        
        function scrollVideos() {
            currentVideo = (currentVideo + 1) % videos.length;
            videoScroller.style.transform = `translateX(-${currentVideo * 100}%)`;
        }
        
        // Change video every 5 seconds
        setInterval(scrollVideos, 5000);
    </script>
</body>
</html>