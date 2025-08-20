


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | TechVision</title>
    <!-- <link rel="stylesheet" href="style.css">
        <link rel="stylesheet" href="aboutstyle.css"> -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Montserrat:wght@700;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --secondary: #8b5cf6;
            --dark: #1e293b;
            --light: #f8fafc;
            --gray: #64748b;
            --light-gray: #e2e8f0;
            --accent: #0ea5e9;
            --success: #10b981;
            --transition: all 0.3s ease;
            --shadow-sm: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-md: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            --shadow-lg: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            --border-radius: 12px;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f1f5f9;
            color: var(--dark);
            line-height: 1.6;
        }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Header Styles */
        header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 15px 0;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: var(--shadow-md);
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            display: flex;
            align-items: center;
            font-size: 24px;
            font-weight: 700;
            font-family: 'Montserrat', sans-serif;
        }

        .logo i {
            margin-right: 10px;
            font-size: 28px;
        }

        .nav-links {
            display: flex;
            list-style: none;
        }

        .nav-links li {
            margin-left: 30px;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            position: relative;
            padding: 5px 0;
            transition: var(--transition);
        }

        .nav-links a:hover {
            color: rgba(255, 255, 255, 0.8);
        }

        .nav-links a.active:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: white;
            border-radius: 3px;
        }

        /* Hero Section */
        .hero {
            padding: 100px 0 60px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            position: relative;
            overflow: hidden;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 700px;
        }

        .hero h1 {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 20px;
            line-height: 1.2;
            font-family: 'Montserrat', sans-serif;
        }

        .hero p {
            font-size: 1.2rem;
            margin-bottom: 30px;
            opacity: 0.9;
            max-width: 600px;
        }

        .stats {
            display: flex;
            gap: 30px;
            margin-top: 40px;
        }

        .stat-item {
            text-align: center;
        }

        .stat-item .number {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 5px;
            font-family: 'Montserrat', sans-serif;
        }

        .stat-item .label {
            font-size: 1rem;
            opacity: 0.9;
        }

        /* Sections */
        section {
            padding: 80px 0;
        }

        .section-header {
            text-align: center;
            margin-bottom: 60px;
        }

        .section-header h2 {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 15px;
            font-family: 'Montserrat', sans-serif;
            color: var(--dark);
            position: relative;
            display: inline-block;
        }

        .section-header h2:after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: var(--primary);
            border-radius: 2px;
        }

        .section-header p {
            max-width: 700px;
            margin: 20px auto 0;
            color: var(--gray);
            font-size: 1.1rem;
        }

        /* Story Section */
        .timeline {
            position: relative;
            max-width: 900px;
            margin: 0 auto;
        }

        .timeline:before {
            content: '';
            position: absolute;
            top: 0;
            bottom: 0;
            width: 4px;
            background: var(--light-gray);
            left: 50%;
            transform: translateX(-50%);
        }

        .milestone {
            display: flex;
            margin-bottom: 60px;
            position: relative;
        }

        .milestone:nth-child(even) {
            flex-direction: row-reverse;
        }

        .milestone-content {
            width: calc(50% - 40px);
            padding: 25px;
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
        }

        .milestone-content:hover {
            box-shadow: var(--shadow-md);
            transform: translateY(-5px);
        }

        .milestone h3 {
            font-size: 1.8rem;
            color: var(--primary);
            margin-bottom: 10px;
        }

        .milestone-year {
            position: absolute;
            top: 20px;
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: var(--primary);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: 700;
            box-shadow: var(--shadow-sm);
            z-index: 2;
        }

        .milestone:nth-child(odd) .milestone-year {
            right: -40px;
        }

        .milestone:nth-child(even) .milestone-year {
            left: -40px;
        }

        /* Team Section */
        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }

        .team-member {
            background: white;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
        }

        .team-member:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-md);
        }

        .member-image {
            height: 280px;
            overflow: hidden;
            position: relative;
        }

        .member-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: var(--transition);
        }

        .team-member:hover .member-image img {
            transform: scale(1.05);
        }

        .member-info {
            padding: 25px;
            text-align: center;
        }

        .member-info h3 {
            font-size: 1.4rem;
            margin-bottom: 5px;
        }

        .member-info .position {
            color: var(--primary);
            font-weight: 600;
            margin-bottom: 10px;
            display: block;
        }

        .social-links {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 15px;
        }

        .social-links a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: var(--light-gray);
            color: var(--dark);
            transition: var(--transition);
        }

        .social-links a:hover {
            background: var(--primary);
            color: white;
        }

        /* Values Section */
        .values-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 30px;
        }

        .value-card {
            background: white;
            border-radius: var(--border-radius);
            padding: 35px 30px;
            text-align: center;
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
            border-top: 4px solid var(--primary);
        }

        .value-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-md);
        }

        .value-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            color: white;
            font-size: 30px;
        }

        .value-card h3 {
            font-size: 1.5rem;
            margin-bottom: 15px;
            color: var(--dark);
        }

        /* CTA Section */
        .cta {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            text-align: center;
            padding: 80px 0;
            border-radius: var(--border-radius);
            margin: 40px 0;
        }

        .cta h2 {
            font-size: 2.5rem;
            margin-bottom: 20px;
            font-family: 'Montserrat', sans-serif;
        }

        .cta p {
            max-width: 600px;
            margin: 0 auto 30px;
            font-size: 1.1rem;
            opacity: 0.9;
        }

        .btn {
            display: inline-block;
            padding: 14px 32px;
            background: white;
            color: var(--primary);
            border-radius: 50px;
            font-weight: 600;
            text-decoration: none;
            transition: var(--transition);
            border: none;
            cursor: pointer;
            font-size: 1rem;
            box-shadow: var(--shadow-sm);
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-md);
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-outline {
            background: transparent;
            border: 2px solid white;
            color: white;
            margin-left: 15px;
        }

        .btn-outline:hover {
            background: white;
            color: var(--primary);
        }

        /* Footer */
        footer {
            background: var(--dark);
            color: white;
            padding: 70px 0 30px;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-bottom: 50px;
        }

        .footer-column h3 {
            font-size: 1.3rem;
            margin-bottom: 25px;
            position: relative;
            padding-bottom: 10px;
        }

        .footer-column h3:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 3px;
            background: var(--primary);
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 12px;
        }

        .footer-links a {
            color: #cbd5e1;
            text-decoration: none;
            transition: var(--transition);
        }

        .footer-links a:hover {
            color: white;
            padding-left: 5px;
        }

        .copyright {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid #334155;
            color: #94a3b8;
            font-size: 0.9rem;
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .hero h1 {
                font-size: 3rem;
            }
            
            .timeline:before {
                left: 30px;
            }
            
            .milestone, .milestone:nth-child(even) {
                flex-direction: row;
                padding-left: 80px;
            }
            
            .milestone-content {
                width: 100%;
            }
            
            .milestone-year {
                left: 0 !important;
                right: auto !important;
            }
        }

        @media (max-width: 768px) {
            .nav-links {
                display: none;
            }
            
            .hero h1 {
                font-size: 2.5rem;
            }
            
            .stats {
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .section-header h2 {
                font-size: 2rem;
            }
            
            .btn {
                display: block;
                width: 100%;
                margin-bottom: 15px;
            }
            
            .btn-outline {
                margin-left: 0;
            }
        }

        @media (max-width: 576px) {
            .hero {
                padding: 80px 0 40px;
            }
            
            .hero h1 {
                font-size: 2rem;
            }
            
            section {
                padding: 60px 0;
            }
            
            .milestone, .milestone:nth-child(even) {
                padding-left: 60px;
            }
            
            .milestone-year {
                width: 60px;
                height: 60px;
                font-size: 1.2rem;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
     <header>
        <div class="container">
            <nav class="navbar">
                 <div class="logo">
                <i class="fas fa-shopping-bag"></i>
                <span>Easy<span class="highlight">Buy</span></span>
            </div>
                <ul class="nav-links">
                    <li><a href="../index.php">Home</a></li>
                    <li><a href="../pages/about.php" >About</a></li>
                   
                    <li><a href="../pages/contact.php">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header> 
 

   
    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <h1>We Transform Ideas Into Digital Reality</h1>
                <p>At TechVision, we blend creativity with technology to build innovative solutions that drive business growth and exceed expectations.</p>
                <a href="#" class="btn btn-primary">Our Services</a>
            </div>
            <div class="stats">
                <div class="stat-item">
                    <div class="number">12+</div>
                    <div class="label">Years Experience</div>
                </div>
                <div class="stat-item">
                    <div class="number">850+</div>
                    <div class="label">Projects Completed</div>
                </div>
                <div class="stat-item">
                    <div class="number">98%</div>
                    <div class="label">Client Satisfaction</div>
                </div>
                <div class="stat-item">
                    <div class="number">150+</div>
                    <div class="label">Team Members</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Story Section -->
    <section>
        <div class="container">
            <div class="section-header">
                <h2>Our Journey</h2>
                <p>From a small startup to an industry leader, our journey has been fueled by passion, innovation, and a commitment to excellence.</p>
            </div>
            <div class="timeline">
                <div class="milestone">
                    <div class="milestone-content">
                        <h3>Humble Beginnings</h3>
                        <p>Founded in a small garage with just three developers passionate about solving real-world problems through technology. Our first project was a local business management app.</p>
                    </div>
                    <div class="milestone-year">2012</div>
                </div>
                <div class="milestone">
                    <div class="milestone-content">
                        <h3>First Major Success</h3>
                        <p>Launched our flagship SaaS product that revolutionized how small businesses manage their operations. Reached 10,000 active users within the first year.</p>
                    </div>
                    <div class="milestone-year">2015</div>
                </div>
                <div class="milestone">
                    <div class="milestone-content">
                        <h3>Global Expansion</h3>
                        <p>Opened offices in three countries and expanded our team to 50 professionals. Partnered with major tech companies to deliver enterprise solutions.</p>
                    </div>
                    <div class="milestone-year">2018</div>
                </div>
                <div class="milestone">
                    <div class="milestone-content">
                        <h3>Industry Recognition</h3>
                        <p>Awarded "Innovation Leader" by Tech Magazine for our AI-driven analytics platform. Surpassed 500 successful projects delivered to clients worldwide.</p>
                    </div>
                    <div class="milestone-year">2021</div>
                </div>
                <div class="milestone">
                    <div class="milestone-content">
                        <h3>Present Day</h3>
                        <p>Pioneering quantum computing applications for business solutions. Continuously pushing boundaries to create technology that makes a difference.</p>
                    </div>
                    <div class="milestone-year">2023</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section style="background-color: #f8fafc;">
        <div class="container">
            <div class="section-header">
                <h2>Leadership Team</h2>
                <p>Meet the visionaries driving our company forward with expertise and innovation.</p>
            </div>
            <div class="team-grid">
                <div class="team-member">
                    <div class="member-image">
                        <img src="../image/pawan4.jpg" alt="Alex Morgan">
                    </div>
                    <div class="member-info">
                        <h3>pawan sharma</h3>
                        <span class="position">CEO & Founder</span>
                        <p>Former MIT AI Research Director with 15+ years in tech innovation.</p>
                        <div class="social-links">
                            <a href="#"><i class="fab fa-linkedin-in"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-github"></i></a>
                        </div>
                    </div>
                </div>
                <div class="team-member">
                    <div class="member-image">
                        <img src="../image/up.jpg" alt="Jamal Chen">
                    </div>
                    <div class="member-info">
                        <h3>upendra </h3>
                        <span class="position">Chief Technology Officer</span>
                        <p>Open source pioneer and cloud infrastructure expert.</p>
                        <div class="social-links">
                            <a href="#"><i class="fab fa-linkedin-in"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-github"></i></a>
                        </div>
                    </div>
                </div>
                <div class="team-member">
                    <div class="member-image">
                        <img src="../image/shiva.jpg" alt="Sarah Johnson">
                    </div>
                    <div class="member-info">
                        <h3> Shivanshu soni</h3>
                        <span class="position">Chief Creative Officer</span>
                        <p>Design visionary with multiple international awards.</p>
                        <div class="social-links">
                            <a href="#"><i class="fab fa-linkedin-in"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-dribbble"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Values Section -->
    <section>
        <div class="container">
            <div class="section-header">
                <h2>Our Core Values</h2>
                <p>The principles that guide our work and define our company culture.</p>
            </div>
            <div class="values-container">
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-lightbulb"></i>
                    </div>
                    <h3>Innovation</h3>
                    <p>We constantly push boundaries through continuous R&D and creative thinking. Embracing change is at the heart of our approach.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <h3>Integrity</h3>
                    <p>Ethical conduct in all business relationships. We believe in transparency and doing what's right, even when no one is watching.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3>Collaboration</h3>
                    <p>Great things happen when we work together. We foster an environment where diverse perspectives lead to breakthrough solutions.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-rocket"></i>
                    </div>
                    <h3>Excellence</h3>
                    <p>We're committed to delivering exceptional quality in everything we do. Good enough is never good enough for our team.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h3>Passion</h3>
                    <p>Our team genuinely cares about the work we do and the impact it has. Passion fuels our drive to create meaningful solutions.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-globe"></i>
                    </div>
                    <h3>Sustainability</h3>
                    <p>Building technology that serves both people and planet. We prioritize environmentally responsible practices in all operations.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <div class="container">
        <div class="cta">
            <h2>Ready to Transform Your Business?</h2>
            <p>Let's discuss how our innovative solutions can help you achieve your goals and stay ahead of the competition.</p>
            <a href="#" class="btn btn-primary">Get Started</a>
            <a href="#" class="btn btn-outline">Contact Us</a>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h3>TechVision</h3>
                    <p>Transforming businesses through innovative technology solutions since 2012.</p>
                    <div class="social-links" style="justify-content: flex-start; margin-top: 20px;">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <div class="footer-column">
                    <h3>Quick Links</h3>
                    <ul class="footer-links">
                        <li><a href="#">Home</a></li>
                        <li><a href="#">About Us</a></li>
                        <li><a href="#">Services</a></li>
                        <li><a href="#">Portfolio</a></li>
                        <li><a href="#">Blog</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Services</h3>
                    <ul class="footer-links">
                        <li><a href="#">Web Development</a></li>
                        <li><a href="#">Mobile Apps</a></li>
                        <li><a href="#">UI/UX Design</a></li>
                        <li><a href="#">Cloud Solutions</a></li>
                        <li><a href="#">AI & Machine Learning</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Contact Us</h3>
                    <ul class="footer-links">
                        <li><i class="fas fa-map-marker-alt"></i> 123 Innovation Drive, San Francisco</li>
                        <li><i class="fas fa-phone"></i> +1 (555) 123-4567</li>
                        <li><i class="fas fa-envelope"></i> info@techvision.com</li>
                        <li><i class="fas fa-clock"></i> Mon-Fri: 9AM - 6PM</li>
                    </ul>
                </div>
            </div>
            <div class="copyright">
                <p>&copy; 2023 TechVision. All rights reserved. | Designed with <i class="fas fa-heart" style="color: #ef4444;"></i> in San Francisco</p>
            </div>
        </div>
    </footer>
</body>
</html>