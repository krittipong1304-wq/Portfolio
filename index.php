<?php
// Read data from JSON file
$dataFile = __DIR__ . '/admin/data.json';
$posts = [];

if (file_exists($dataFile)) {
    $json = file_get_contents($dataFile);
    $data = json_decode($json, true);
    if ($data && isset($data['posts'])) {
        // Filter only published posts
        $posts = array_filter($data['posts'], function($post) {
            return $post['status'] === 'published';
        });
        // Sort by date (newest first)
        usort($posts, function($a, $b) {
            return strtotime($b['date']) - strtotime($a['date']);
        });
        // Get only first 6 posts for featured section
        $featuredPosts = array_slice($posts, 0, 6);
    }
}

// Get post counts by category
$portfolioCount = count(array_filter($posts, fn($p) => $p['category'] === 'Portfolio'));
$blogCount = count(array_filter($posts, fn($p) => $p['category'] === 'Blog'));
$projectsCount = count(array_filter($posts, fn($p) => $p['category'] === 'Projects'));
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Portfolio Website - แสดงผลงานและประสบการณ์">
    <title>Portfolio | หน้าแรก</title>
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
                <li><a href="index.php" class="nav-link active">หน้าแรก</a></li>
                <li><a href="about.php" class="nav-link">เกี่ยวกับฉัน</a></li>
                <li><a href="portfolio.php" class="nav-link">ผลงาน</a></li>
                <!-- <li><a href="blog.php" class="nav-link">บล็อค</a></li> -->
                <!-- <li><a href="projects.php" class="nav-link">โปรเจกต์</a></li> -->
                <li><a href="contact.php" class="nav-link">ติดต่อ</a></li>
                <!-- <li><a href="admin/login.php" class="nav-link">admin</a></li> -->
            </ul>
            <div class="nav-toggle" id="navToggle"><span></span><span></span><span></span></div>
        </div>
    </nav>

    <section class="hero" id="hero">
        <div class="hero-content">
            <p class="hero-subtitle">ยินดีต้อนรับสู่ Portfolio ของ KRITTIPONG</p>
            <!-- <h1 class="hero-title">สวัสดี ฉันคือ <span class="highlight">Creative Developer</span></h1> -->
            <!-- <p class="hero-description">ฉันคือนักพัฒนาเว็บไซต์ที่หลงใหลในการสร้างประสบการณ์ดิจิทัลที่สวยงาม</p> -->
            <div class="hero-buttons">
                <a href="portfolio.php" class="btn btn-primary"><i class="fas fa-folder-open"></i> ดูผลงาน</a>
                <a href="contact.php" class="btn btn-secondary"><i class="fas fa-envelope"></i> ติดต่อฉัน</a>
            </div>
        </div>
    </section>

    <section class="section" id="featuredWorks">
        <div class="container">
            <div class="section-header">
                <p class="section-subtitle">ผลงานเด่น</p>
                <h2 class="section-title">ผลงานล่าสุดของฉัน</h2>
            </div>
            <div class="cards-grid" id="postsGrid">
                <?php if (isset($featuredPosts) && count($featuredPosts) > 0): ?>
                    <?php foreach ($featuredPosts as $post): ?>
                        <article class="card" data-category="<?php echo htmlspecialchars($post['category']); ?>">
                            <div class="card-image">
                                <img src="<?php echo htmlspecialchars($post['image']); ?>" alt="<?php echo htmlspecialchars($post['title']); ?>" loading="lazy">
                                <div class="card-overlay">
                                    <a href="post.php?id=<?php echo $post['id']; ?>" class="card-link"><i class="fas fa-eye"></i></a>
                                </div>
                            </div>
                            <div class="card-content">
                                <span class="card-category"><?php echo htmlspecialchars($post['category']); ?></span>
                                <h3 class="card-title"><?php echo htmlspecialchars($post['title']); ?></h3>
                                <p class="card-description"><?php echo htmlspecialchars($post['description']); ?></p>
                                <div class="card-meta">
                                    <span class="card-date"><i class="far fa-calendar"></i> <?php echo date('d M Y', strtotime($post['date'])); ?></span>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="no-posts" style="grid-column: 1/-1; text-align:center; padding:60px 20px;">
                        <i class="fas fa-folder-open" style="font-size:4rem;color:var(--text-muted);margin-bottom:20px;"></i>
                        <h3 style="color:var(--text-secondary);margin-bottom:10px;">ยังไม่มีผลงาน</h3>
                        <p style="color:var(--text-muted);">กรุณาเพิ่มผลงานผ่านหน้า Admin Dashboard</p>
                    </div>
                <?php endif; ?>
            </div>
            <?php if (isset($featuredPosts) && count($posts) > 6): ?>
                <div class="view-all-wrapper" style="text-align:center;margin-top:40px;">
                    <a href="portfolio.php" class="btn btn-secondary"><i class="fas fa-arrow-right"></i> ดูทั้งหมด</a>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Stats Section -->
    <!-- <section class="section stats-section" style="background:var(--bg-darker);">
        <div class="container">
            <div class="stats-container">
                <div class="stat-item">
                    <div class="stat-number"><?php echo count($posts); ?></div>
                    <div class="stat-label">ผลงานทั้งหมด</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number"><?php echo $portfolioCount; ?></div>
                    <div class="stat-label">Portfolio</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number"><?php echo $blogCount; ?></div>
                    <div class="stat-label">บทความ</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number"><?php echo $projectsCount; ?></div>
                    <div class="stat-label">โปรเจกต์</div>
                </div>
            </div>
        </div>
    </section> -->

    <footer class="footer">
        <div class="container">
            <div class="footer-bottom">
                <p><a href="admin/login.php" style="color:var(--primary-color)">Admin Login</a></p>
            </div>
        </div>
    </footer>
    <script src="js/main.js"></script>
</body>
</html>
