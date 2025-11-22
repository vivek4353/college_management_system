<?php
$page_title = "Home";
include 'config.php';
include 'header.php';
include 'nav.php';
?>

<!-- Hero Section -->
<section id="home" class="hero">
    <div class="container">
        <div class="hero-content">
            <h2>Welcome to Rajshri Shahu Mahavidyalaya</h2>
            <p>Empowering education through excellence. Our comprehensive management system streamlines academic operations and enhances the learning experience.</p>
            <div class="hero-buttons">
                <a href="login.php" class="btn btn-primary">Access Portal</a>
                <a href="#about" class="btn btn-secondary">Learn More</a>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section id="features" class="features">
    <div class="container">
        <h3>Our Management System Features</h3>
        <div class="features-grid">
            <div class="feature-card">
                <i class="fas fa-users"></i>
                <h4>Student Management</h4>
                <p>Comprehensive student records, enrollment, and academic tracking</p>
            </div>
            <div class="feature-card">
                <i class="fas fa-chalkboard-teacher"></i>
                <h4>Faculty Management</h4>
                <p>Faculty profiles, schedules, and performance management</p>
            </div>
            <div class="feature-card">
                <i class="fas fa-award"></i>
                <h4>Academic Excellence</h4>
                <p>Grade management, attendance tracking, and progress reports</p>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section id="about" class="about">
    <div class="container">
        <div class="about-content">
            <div class="about-text">
                <h3>About Our College</h3>
                <p>Rajarshi Shahu Mahavidhyalaya is established in August 2004 by Ahmednagar Jilha Maratha Vidhya Prasarak Samaj, Ahmednagar. The college is permanently non-grant and affiliated to Savitribai Phule Pune University, Pune. The Main aim to establish the college in an area like Deolali Pravara is to provide higher education to the student from rural area. The facility to enroll in faculty like computer science, science, B.C.A and Arts opens the gates of many job opportunities to them. It is noticeable that our college was the first college to provide courses in computer science and B.C.A. in Rahuri tahashil.
                <div class="stats">
                    <div class="stat-item">
                        <i class="fas fa-award"></i>
                        <span>Accredited Institution</span>
                    </div>
                    <div class="stat-item">
                        <i class="fas fa-users"></i>
                        <span>5000+ Students</span>
                    </div>
                    <div class="stat-item">
                        <i class="fas fa-chalkboard-teacher"></i>
                        <span>200+ Faculty Members</span>
                    </div>
                </div>
            </div>
            <div class="contact-info">
                <h4>Contact Information</h4>
                <div class="contact-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <span>Devlali Parvara, Ta: Rahuri, Dist: Ahmednagar, 413716</span>
                </div>
                <div class="contact-item">
                    <i class="fas fa-phone"></i>
                    <span>9970116203, 8380901615, 9579093502</span>
                </div>
                <div class="contact-item">
                    <i class="fas fa-envelope"></i>
                    <span>rsmdp2004@gmail.com</span>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php' ?>