<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cloud Event Hub 2026</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=DM+Sans:ital,wght@0,300;0,400;0,500;1,300&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<header class="navbar">
    <div class="logo"><i class="ri-cloud-line"></i> EventHub</div>
    <nav>
        <a href="#events">Events</a>
        <a href="#about">About</a>
        <a href="register.php" class="primary-btn">Register &rarr;</a>
    </nav>
</header>

<section class="hero">
    <div class="hero-content">
        <span class="hero-tag">&#9679; New Delhi &nbsp;|&nbsp; March 2026</span>
        <h1>India's Largest <em>Cloud Tech</em> Conference</h1>
        <p>10,000+ Developers. 3 Power-Packed Events.<br>1 Unforgettable Experience.</p>
        <div class="hero-actions">
            <a href="register.php" class="primary-btn large-btn">Secure Your Spot</a>
            <a href="#events" class="ghost-btn"><i class="ri-play-circle-line"></i> Explore Tracks</a>
        </div>
    </div>
</section>

<section class="stats">
    <div class="stat-item">
        <h2>10<span>K+</span></h2>
        <p>Attendees</p>
    </div>
    <div class="stat-item">
        <h2>50<span>+</span></h2>
        <p>Speakers</p>
    </div>
    <div class="stat-item">
        <h2>3</h2>
        <p>Premium Tracks</p>
    </div>
    <!-- <div class="stat-item">
        <h2>1<span>st</span></h2>
        <p>Rank in India</p>
    </div> -->
</section>

<section class="events" id="events">
    <div class="section-header">
        <div>
            <span class="section-label">Tracks</span>
            <h2 class="section-title">Featured Events</h2>
        </div>
        <a href="register.php" class="ghost-btn">View All &rarr;</a>
    </div>

    <div class="event-grid">

        <div class="event-card">
            <img src="images/aws.jpg" alt="AWS Workshop">
            <div class="event-card-body">
                <span class="event-tag"><i class="ri-cloud-line"></i> Cloud</span>
                <h3>AWS Workshop</h3>
                <p>Deep dive into EC2, RDS, Auto Scaling & Load Balancing with hands-on labs.</p>
            </div>
            <div class="event-card-footer">
                <span><i class="ri-time-line"></i> Full Day</span>
                <a href="register.php" class="ghost-btn" style="font-size:12px;">Register &rarr;</a>
            </div>
        </div>

        <div class="event-card">
            <img src="images/devops.jpg" alt="DevOps Bootcamp">
            <div class="event-card-body">
                <span class="event-tag"><i class="ri-git-branch-line"></i> DevOps</span>
                <h3>DevOps Bootcamp</h3>
                <p>Master CI/CD pipelines, Docker, Kubernetes & Infrastructure as Code.</p>
            </div>
            <div class="event-card-footer">
                <span><i class="ri-time-line"></i> 2 Days</span>
                <a href="register.php" class="ghost-btn" style="font-size:12px;">Register &rarr;</a>
            </div>
        </div>

        <div class="event-card">
            <img src="images/ai.jpg" alt="AI Summit">
            <div class="event-card-body">
                <span class="event-tag"><i class="ri-robot-line"></i> AI / ML</span>
                <h3>AI Summit</h3>
                <p>Explore Generative AI & Machine Learning innovations shaping the future.</p>
            </div>
            <div class="event-card-footer">
                <span><i class="ri-time-line"></i> Half Day</span>
                <a href="register.php" class="ghost-btn" style="font-size:12px;">Register &rarr;</a>
            </div>
        </div>

    </div>
</section>

<section class="about" id="about">
    <div class="about-content">
        <span class="section-label">Why Attend</span>
        <h2>Where Innovation<br>Meets Opportunity</h2>
        <p>Connect with industry leaders, gain real-world knowledge, and build powerful cloud-native applications alongside the brightest minds in tech.</p>
        <ul class="about-list">
            <li>World-class speakers & mentors</li>
            <li>Hands-on workshops & labs</li>
            <li>Networking with 10K+ developers</li>
            <li>Exclusive VIP access & swag</li>
        </ul>
        <div style="margin-top:36px;">
            <a href="register.php" class="primary-btn">Get Your Pass &rarr;</a>
        </div>
    </div>
    <div class="about-img">
        <img src="images/crowd.jpg" alt="Conference Crowd">
    </div>
</section>

<section class="cta">
    <span class="cta-label">&#9679; Limited Spots</span>
    <h2>Don't Miss Out</h2>
    <p>Limited VIP Tickets Available — Early Bird Pricing Ends Soon</p>
    <a href="register.php" class="primary-btn large-btn">Register Now &rarr;</a>
</section>

<footer>
    <span class="footer-logo">CloudEventHub</span>
    <p>© 2026 By Vaishnavi Shelke &nbsp;|&nbsp; Built on AWS EC2 + RDS + AutoScaling</p>
</footer>

<?php if (isset($_GET['status']) && $_GET['status'] == 'success'): ?>

<script>
Swal.fire({
    toast: true,
    position: 'top-end',
    icon: 'success',
    title: 'Registration Successful!',
    text: 'Your seat has been reserved.',
    showConfirmButton: false,
    timer: 3000,
    timerProgressBar: true
});
</script>

<?php endif; ?>

</body>
</html>