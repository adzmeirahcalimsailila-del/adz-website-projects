<?php
require_once 'includes/config.php';
$page_title = 'Home';
?>
<?php require_once 'includes/header.php'; ?>

<style>
    /* Ito yung maglalagay ng background mo */
    body {
        background-image: linear-gradient(rgba(10, 25, 47, 0.75), rgba(10, 25, 47, 0.85)), url('images/bg.jpg');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        background-repeat: no-repeat;
        min-height: 100vh;
    }

    /* Puting cards para hindi magulo at lumutang sa background */
    .hero-section, .stat-card, .subjects-container {
        background: #ffffff !important;
        color: #0a192f !important;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3) !important;
        border: none !important;
        backdrop-filter: none !important;
    }
    
    /* Itim/Navy blue text sa loob ng white cards */
    .hero-info h1 { color: #0a192f !important; }
    .hero-info .subtitle { color: #007bff !important; }
    .badge { background: #f0f4f8 !important; color: #0a192f !important; border: 1px solid #dbe6f2 !important; }
    .badge strong { color: #0a192f !important; }
    .stat-card h3 { color: #0a192f !important; text-shadow: none !important; }
    .stat-card p { color: #666 !important; }
    .stat-card::before { display: none; } /* tanggalin cyan line sa taas */
    .subjects-container h3 { color: #0a192f !important; border-bottom: 2px solid #eee !important; }
    .subject-item { background: #f4f8fc !important; color: #0a192f !important; border-left: 4px solid #007bff !important; }
</style>


<!-- HERO SECTION -->
<div class="hero-section">
    <div class="hero-content">
        <?php if (file_exists('images/profile.jpg')): ?>
            <img src="images/profile.jpg" alt="Profile" class="profile-pic">
        <?php else: ?>
            <div class="profile-pic-placeholder">👤</div>
        <?php endif; ?>

        <div class="hero-info">
            <h1>Adzmeirah Calim Sailila</h1>
            <p class="subtitle">BS-Information Technology</p>
            
            <div class="info-badges">
                <span class="badge"><strong>Student ID:</strong> 2350355</span>
                <span class="badge"><strong>Birthday:</strong> June 30, 2005</span>
                <span class="badge"><strong>University:</strong> Cotabato State University</span>
            </div>
        </div>
    </div>
</div>

<!-- STATS -->
<div class="stats-grid">
    <div class="stat-card">
        <h3>18</h3>
        <p>Weeks Completed</p>
    </div>
    <div class="stat-card">
        <h3>2</h3>
        <p>Subjects Enrolled</p>
    </div>
    <div class="stat-card">
        <h3>2</h3>
        <p>Weeks Pending</p>
    </div>
    <div class="stat-card">
        <h3>100%</h3>
        <p>Motivation</p>
    </div>
</div>

<!-- SUBJECTS -->
<div class="subjects-container">
    <h3>Current Subjects</h3>
    <div class="subject-item">Web System and Technologies</div>
    <div class="subject-item">Advanced Database System</div>
</div>

</div>
</body>
</html>