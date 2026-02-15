<?php
// Contact page
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="ติดต่อเรา - Portfolio Website">
    <title>Portfolio | ติดต่อ</title>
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
                <li><a href="about.php" class="nav-link">เกี่ยวกับฉัน</a></li>
                <li><a href="portfolio.php" class="nav-link">ผลงาน</a></li>
                <!-- <li><a href="blog.php" class="nav-link">บล็อค</a></li> -->
                <!-- <li><a href="projects.php" class="nav-link">โปรเจกต์</a></li> -->
                <li><a href="contact.php" class="nav-link active">ติดต่อ</a></li>
            </ul>
            <div class="nav-toggle" id="navToggle"><span></span><span></span><span></span></div>
        </div>
    </nav>

    <section class="page-header">
        <div class="container">
            <p class="page-subtitle">ติดต่อ</p>
            <h1 class="page-title">Contact Me</h1>
            <!-- <p class="page-description">หากมีคำถามหรือต้องการร่วมงาน สามารถติดต่อได้ที่นี่</p> -->
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="contact-grid">
                <div class="contact-info">
                    <div class="contact-item">
                        <div class="contact-icon"><i class="fas fa-envelope"></i></div>
                        <div class="contact-details">
                            <h4>Email</h4>
                            <p>krittipong1304@gmail.com</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon"><i class="fas fa-phone"></i></div>
                        <div class="contact-details">
                            <h4>โทรศัพท์</h4>
                            <p>064-6715146</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <!-- <div class="contact-icon"><i class="fas fa-map-marker-alt"></i></div>
                        <div class="contact-details">
                            <h4>ที่อยู่</h4>
                            <p>กรุงเทพมหานคร, ประเทศไทย</p>
                        </div> -->
                    </div>
                </div>
                <div class="contact-form">
                    <form id="contactForm">
                        <div class="form-group">
                            <label for="name">ชื่อ</label>
                            <input type="text" id="name" name="name" placeholder="กรอกชื่อของคุณ" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" placeholder="กรอกอีเมลของคุณ" required>
                        </div>
                        <div class="form-group">
                            <label for="subject">หัวข้อ</label>
                            <input type="text" id="subject" name="subject" placeholder="หัวข้อเรื่อง" required>
                        </div>
                        <div class="form-group">
                            <label for="message">ข้อความ</label>
                            <textarea id="message" name="message" placeholder="เขียนข้อความของคุณ..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary" style="width: 100%;">
                            <i class="fas fa-paper-plane"></i> ส่งข้อความ
                        </button>
                    </form>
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
    <script src="js/main.js?v=<?php echo time(); ?>"></script>
</body>

</html>
