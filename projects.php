<?php
// Read data from JSON file
$dataFile = __DIR__ . '/admin/data.json';
$posts = [];

if (file_exists($dataFile)) {
    $json = file_get_contents($dataFile);
    $data = json_decode($json, true);
    if ($data && isset($data['posts'])) {
        // Filter only published Projects posts
        $posts = array_filter($data['posts'], function($post) {
            return $post['status'] === 'published' && $post['category'] === 'Projects';
        });
        usort($posts, fn($a, $b) => strtotime($b['date']) - strtotime($a['date']));
        $posts = array_values($posts);
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="โปรเจกต์ - Open Source และงานพัฒนาต่างๆ">
    <title>โปรเจกต์ | Portfolio</title>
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
                <li><a href="blog.php" class="nav-link">บล็อค</a></li>
                <li><a href="projects.php" class="nav-link active">โปรเจกต์</a></li>
                <li><a href="contact.php" class="nav-link">ติดต่อ</a></li>
            </ul>
            <div class="nav-toggle" id="navToggle"><span></span><span></span><span></span></div>
        </div>
    </nav>

    <section class="page-header">
        <div class="container">
            <p class="page-subtitle">โปรเจกต์</p>
            <h1 class="page-title">Projects</h1>
            <p class="page-description">โปรเจกต์ Open Source และงานพัฒนาต่างๆ</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="cards-grid">
                <?php if (count($posts) > 0): ?>
                    <?php foreach ($posts as $post): ?>
                        <article class="card">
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
                        <i class="fas fa-project-diagram" style="font-size:4rem;color:var(--text-muted);margin-bottom:20px;"></i>
                        <h3 style="color:var(--text-secondary);margin-bottom:10px;">ยังไม่มีโปรเจกต์</h3>
                        <p style="color:var(--text-muted);">กรุณาเพิ่มโปรเจกต์ผ่านหน้า Admin Dashboard</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <footer class="footer">
        <div class="container">
            <div class="footer-bottom">
                <p>&copy; 2026 Portfolio. สงวนลิขสิทธิ์ทุกประการ.</p>
            </div>
        </div>
    </footer>
    <script src="js/main.js"></script>
</body>
</html>
