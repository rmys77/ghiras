<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Ghiras Academy</title>
    <link rel="stylesheet" href="Style/CSS/navbar.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(to bottom, #f5f0e8, #e8dcc8);
            min-height: 100vh;
            padding-top: 150px;
        }

        .navbar {
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Hero Section */
        .about-hero {
            background: linear-gradient(135deg, rgba(212, 165, 116, 0.1), rgba(139, 115, 85, 0.1));
            padding: 80px 20px;
            text-align: center;
            border-radius: 20px;
            margin-bottom: 60px;
        }

        .about-hero h1 {
            font-size: 3.5em;
            color: #8b7355;
            margin-bottom: 20px;
            font-weight: 300;
        }

        .about-hero p {
            font-size: 1.3em;
            color: #a08968;
            max-width: 800px;
            margin: 0 auto;
            line-height: 1.8;
        }

        /* Section Headers */
        .section-header {
            text-align: center;
            margin-bottom: 50px;
        }

        .section-header h2 {
            color: #8b7355;
            font-size: 2.5em;
            margin-bottom: 15px;
            font-weight: 300;
        }

        .section-header p {
            color: #a08968;
            font-size: 1.1em;
        }

        /* Mission Vision Cards */
        .mission-vision {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 80px;
        }

        .mission-card, .vision-card {
            background: white;
            border-radius: 20px;
            padding: 50px 40px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
            transition: transform 0.4s ease, box-shadow 0.4s ease;
            position: relative;
            overflow: hidden;
        }

        .mission-card:hover, .vision-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 50px rgba(139, 115, 85, 0.2);
        }

        .mission-card:before, .vision-card:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, #d4a574, #8b7355);
        }

        .mission-card h3, .vision-card h3 {
            color: #8b7355;
            font-size: 2em;
            margin-bottom: 20px;
            font-weight: 300;
        }

        .mission-card p, .vision-card p {
            color: #6b6b6b;
            font-size: 1.2em;
            line-height: 1.8;
        }

        /* Why Us Section */
        .why-us {
            background: white;
            border-radius: 20px;
            padding: 60px 40px;
            margin-bottom: 80px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
        }

        .why-us-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }

        .why-us-item {
            text-align: center;
            padding: 20px;
        }

        .why-us-number {
            color: #d4a574;
            font-size: 2.5em;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .why-us-item h4 {
            color: #8b7355;
            font-size: 1.3em;
            margin-bottom: 10px;
            font-weight: 500;
        }

        .why-us-item p {
            color: #6b6b6b;
            font-size: 0.95em;
            line-height: 1.6;
        }

        /* CTA Section */
        .cta-section {
            background: linear-gradient(135deg, #8b7355, #a08968);
            border-radius: 20px;
            padding: 60px 40px;
            text-align: center;
            color: white;
            margin-bottom: 60px;
        }

        .cta-section h2 {
            font-size: 2.5em;
            margin-bottom: 20px;
            font-weight: 300;
        }

        .cta-section p {
            font-size: 1.2em;
            margin-bottom: 30px;
            opacity: 0.9;
        }

        .cta-button {
            background: white;
            color: #8b7355;
            padding: 18px 50px;
            border: none;
            border-radius: 50px;
            font-size: 1.2em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .cta-button:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            background: #f5f0e8;
        }

        /* Footer */
        .footer {
            background: rgba(139, 115, 85, 0.05);
            padding: 40px 20px;
            text-align: center;
            margin-top: 80px;
        }

        .footer p {
            color: #8b7355;
            font-size: 1em;
        }

        /* Responsive */
        @media (max-width: 768px) {
            body {
                padding-top: 120px;
            }

            .about-hero h1 {
                font-size: 2.5em;
            }

            .about-hero p {
                font-size: 1.1em;
            }

            .mission-vision {
                grid-template-columns: 1fr;
            }

            .section-header h2 {
                font-size: 2em;
            }

            .cta-section h2 {
                font-size: 1.8em;
            }
        }
    </style>
</head>

<body>
    <!-- ===== NAVBAR ===== -->
    <nav class="navbar">
        <div class="logo">
            <img src="Style/IMG/logo.png" class="logo-img" alt="Logo">
            Ghiras Academy
        </div>

        <div class="hamburger">
            <span></span>
            <span></span>
            <span></span>
        </div>

        <ul class="nav-menu">
           <ul class="nav-menu">
            <li><a href="all.php">Home</a></li>
           <li><a href="aboutus.php">About Us</a></li>
            <li><a href="revertclass.php">Revert Classes</a></li>
            <li><a href="strenght.php">beginners classes</a></li>
            <li><a href="private.php">Private classes</a></li>
            <li><a href="Registration.php">E-Book</a></li>
            <li><a href="contact.php" class="login-btn">Contact us</a></li>
        </ul>
        </ul>
    </nav>

    <!-- ===== ABOUT HERO ===== -->
    <div class="container">
        <div class="about-hero">
            <h1>About Ghiras Academy</h1>
            <p>Empowering Muslims through authentic Islamic education, rooted in the Quran and Sunnah, 
               delivered with compassion and excellence.</p>
        </div>

        <!-- ===== MISSION & VISION ===== -->
        <div class="mission-vision">
            <div class="mission-card">
                <h3>Our Mission</h3>
                <p>To provide accessible, authentic, and structured Islamic education that empowers Muslims 
                   to understand and practice their faith with confidence. We strive to create a supportive 
                   learning environment where students can grow spiritually and intellectually.</p>
            </div>
            <div class="vision-card">
                <h3>Our Vision</h3>
                <p>To be a leading platform for Islamic learning, recognized for our commitment to authenticity, 
                   quality teaching, and student success. We envision a global community of confident, 
                   knowledgeable Muslims practicing Islam with understanding and peace.</p>
            </div>
        </div>

        <!-- ===== WHY CHOOSE US ===== -->
        <div class="why-us">
            <div class="section-header">
                <h2>Why Choose Ghiras Academy?</h2>
                <p>What makes our learning experience unique</p>
            </div>
            <div class="why-us-grid">
                <div class="why-us-item">
                    <div class="why-us-number">01</div>
                    <h4>Authentic Curriculum</h4>
                    <p>Our curriculum is developed by qualified scholars and reviewed regularly to ensure authenticity and relevance.</p>
                </div>
                <div class="why-us-item">
                    <div class="why-us-number">02</div>
                    <h4>Qualified Teachers</h4>
                    <p>All our teachers have formal Islamic education, ijazat, and experience teaching diverse students.</p>
                </div>
                <div class="why-us-item">
                    <div class="why-us-number">03</div>
                    <h4>Flexible Learning</h4>
                    <p>Choose from once-weekly or twice-weekly schedules. Learn at your own pace with recorded sessions.</p>
                </div>
                <div class="why-us-item">
                    <div class="why-us-number">04</div>
                    <h4>Supportive Community</h4>
                    <p>Join WhatsApp study groups, interact with teachers, and learn alongside fellow students.</p>
                </div>
                <div class="why-us-item">
                    <div class="why-us-number">05</div>
                    <h4>Affordable Education</h4>
                    <p>Quality Islamic education at accessible prices with monthly subscription options.</p>
                </div>
                <div class="why-us-item">
                    <div class="why-us-number">06</div>
                    <h4>Continuous Improvement</h4>
                    <p>We constantly update our programs based on student feedback and educational best practices.</p>
                </div>
            </div>
        </div>

        <!-- ===== CTA SECTION ===== -->
        <div class="cta-section">
            <h2>Ready to Begin Your Journey?</h2>
            <p>Join hundreds of students around the world learning with Ghiras Academy</p>
            <a href="revertclass.html" class="cta-button">Explore Our Programs</a>
        </div>
    </div>

    <!-- ===== FOOTER ===== -->
    <footer class="footer">
        <p>© 2024 Ghiras Academy. All rights reserved.</p>
        <p style="margin-top: 10px;">Empowering Muslims through authentic Islamic education</p>
    </footer>

    <script>
        // Navbar scroll effect
        const navbar = document.querySelector(".navbar");

        window.addEventListener("scroll", () => {
            if (window.scrollY > 50) {
                navbar.classList.add("scrolled");
            } else {
                navbar.classList.remove("scrolled");
            }
        });

        // Mobile menu toggle
        const hamburger = document.querySelector(".hamburger");
        const navMenu = document.querySelector(".nav-menu");

        hamburger.addEventListener("click", () => {
            hamburger.classList.toggle("active");
            navMenu.classList.toggle("active");
        });
    </script>
</body>

</html>