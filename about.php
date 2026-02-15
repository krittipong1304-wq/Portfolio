<?php
// About page
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="เกี่ยวกับฉัน - Portfolio Website">
    <title>Portfolio | เกี่ยวกับฉัน</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <nav class="navbar" id="navbar">
        <div class="nav-container">
            <a href="index.php" class="logo">Port<span>folio</span></a>
            <ul class="nav-menu" id="navMenu">
                <li><a href="index.php" class="nav-link">หน้าแรก</a></li>
                <li><a href="about.php" class="nav-link active">เกี่ยวกับฉัน</a></li>
                <li><a href="portfolio.php" class="nav-link">ผลงาน</a></li>
                <!-- <li><a href="blog.php" class="nav-link">บล็อค</a></li> -->
                <!-- <li><a href="projects.php" class="nav-link">โปรเจกต์</a></li> -->
                <li><a href="contact.php" class="nav-link">ติดต่อ</a></li>
            </ul>
            <div class="nav-toggle" id="navToggle"><span></span><span></span><span></span></div>
        </div>
    </nav>

    <section class="page-header">
        <div class="container">
            <p class="page-subtitle">เกี่ยวกับฉัน</p>
            <h1 class="page-title">ABOUT ME</h1>
            
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="about-content">
                <div class="about-image">
                    <img src="image/kk.jpg" alt="Profile">
                </div>
                <div class="about-text">
                    <h3>ABOUT ME</h3>
My name is Krittipong Mankaew. I am currently a third-year student. I am interested in Frontend and Backend development
as well as Database Management.  
I am eager to learn real-world working systems and able to quickly learn new programming languages and software.</p>
                    <div class="skills">
                        <h3>Languages</h3>
                        <h3></h3>
                        <span class="skill-tag">HTML</span>
                        <span class="skill-tag">CSS</span>
                        <span class="skill-tag">JavaScript</span>
                        <span class="skill-tag">PHP</span>
                        <h3></h3>
                        <h3>Database</h3>
                        <h3></h3>
                        <span class="skill-tag">MySQL</span>
                        <span class="skill-tag">SQL</span>
                        <span class="skill-tag">Firebase</span>
                        <h3></h3>
                        <h3>Tools</h3>
                        <h3></h3>
                        <span class="skill-tag">Github</span>
                        <span class="skill-tag">Visual Studio Code</span>
                        <span class="skill-tag">XAMPP</span>
                        <span class="skill-tag">phpMyAdmin</span>
                        <h3></h3>
                    </div>
                    <a href="contact.php" class="btn btn-primary"><i class="fas fa-envelope"></i> ติดต่อฉัน</a>
                </div>
            </div>
        </div>
    </section>

    <footer class="footer">
        <div class="container">
            <div class="footer-bottom">
                <!-- <p>&copy; 2026 Portfolio. สงวนลิขสิทธิ์ทุกประการ.</p> -->
            </div>
        </div>
    </footer>
    <script src="js/main.js"></script>
</body>

</html>
