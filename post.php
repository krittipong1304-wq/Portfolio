<?php
// Read data from JSON file
$dataFile = __DIR__ . '/admin/data.json';
$post = null;
$relatedPosts = [];

$id = intval($_GET['id'] ?? 0);

if ($id > 0 && file_exists($dataFile)) {
    $json = file_get_contents($dataFile);
    $data = json_decode($json, true);
    if ($data && isset($data['posts'])) {
        // Find the post
        foreach ($data['posts'] as $p) {
            if ($p['id'] === $id && $p['status'] === 'published') {
                $post = $p;
                break;
            }
        }
        
        // Get related posts (same category, excluding current)
        if ($post) {
            $relatedPosts = array_filter($data['posts'], function($p) use ($post, $id) {
                return $p['id'] !== $id && $p['category'] === $post['category'] && $p['status'] === 'published';
            });
            $relatedPosts = array_slice(array_values($relatedPosts), 0, 3);
        }
    }
}

if (!$post) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo htmlspecialchars($post['description']); ?>">
    <title><?php echo htmlspecialchars($post['title']); ?> | Portfolio</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .post-hero {
            padding: 120px 0 60px;
            background: var(--bg-darker);
            position: relative;
        }
        .post-hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 30% 30%, rgba(0, 212, 255, 0.1) 0%, transparent 50%);
        }
        .post-hero-content {
            position: relative;
            z-index: 1;
            max-width: 800px;
            margin: 0 auto;
            text-align: center;
        }
        .post-category {
            display: inline-block;
            background: var(--gradient-primary);
            color: var(--bg-dark);
            padding: 8px 20px;
            border-radius: 30px;
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 20px;
        }
        .post-title {
            font-size: clamp(2rem, 5vw, 3rem);
            margin-bottom: 20px;
            line-height: 1.2;
        }
        .post-meta {
            display: flex;
            justify-content: center;
            gap: 30px;
            color: var(--text-secondary);
        }
        .post-meta span {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .post-image {
            max-width: 900px;
            margin: -40px auto 0;
            position: relative;
            z-index: 2;
            padding: 0 20px;
        }
        .post-image img {
            width: 100%;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4);
        }
        .post-content {
            max-width: 800px;
            margin: 60px auto;
            padding: 0 20px;
        }
        .post-content h2 {
            font-size: 1.8rem;
            margin-bottom: 20px;
            color: var(--primary-color);
        }
        .post-content p {
            font-size: 1.1rem;
            line-height: 1.8;
            color: var(--text-secondary);
            margin-bottom: 25px;
        }
        .post-back {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: var(--primary-color);
            font-weight: 500;
            margin-bottom: 20px;
            transition: var(--transition-fast);
        }
        .post-back:hover {
            gap: 15px;
        }
        .related-section {
            background: var(--bg-darker);
            padding: 60px 0;
        }
        .related-title {
            text-align: center;
            font-size: 1.8rem;
            margin-bottom: 40px;
        }
    </style>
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
                <li><a href="projects.php" class="nav-link">โปรเจกต์</a></li>
                <li><a href="contact.php" class="nav-link">ติดต่อ</a></li>
            </ul>
            <div class="nav-toggle" id="navToggle"><span></span><span></span><span></span></div>
        </div>
    </nav>

    <section class="post-hero">
        <div class="container">
            <div class="post-hero-content">
                <a href="javascript:history.back()" class="post-back"><i class="fas fa-arrow-left"></i> กลับ</a>
                <span class="post-category"><?php echo htmlspecialchars($post['category']); ?></span>
                <h1 class="post-title"><?php echo htmlspecialchars($post['title']); ?></h1>
                <div class="post-meta">
                    <span><i class="far fa-calendar"></i> <?php echo date('d M Y', strtotime($post['date'])); ?></span>
                    <span><i class="far fa-folder"></i> <?php echo htmlspecialchars($post['category']); ?></span>
                </div>
            </div>
        </div>
    </section>

    <div class="post-image">
        <img src="<?php echo htmlspecialchars($post['image']); ?>" alt="<?php echo htmlspecialchars($post['title']); ?>">
    </div>

    <article class="post-content">
        <h2>รายละเอียด</h2>
        <p><?php echo nl2br(htmlspecialchars($post['description'])); ?></p>
        
        <?php if (!empty($post['content'])): ?>
            <p><?php echo nl2br(htmlspecialchars($post['content'])); ?></p>
        <?php endif; ?>
    </article>

    <?php if (count($relatedPosts) > 0): ?>
    <section class="related-section">
        <div class="container">
            <h2 class="related-title">เนื้อหาที่เกี่ยวข้อง</h2>
            <div class="cards-grid">
                <?php foreach ($relatedPosts as $related): ?>
                    <article class="card">
                        <div class="card-image">
                            <img src="<?php echo htmlspecialchars($related['image']); ?>" alt="<?php echo htmlspecialchars($related['title']); ?>" loading="lazy">
                            <div class="card-overlay">
                                <a href="post.php?id=<?php echo $related['id']; ?>" class="card-link"><i class="fas fa-eye"></i></a>
                            </div>
                        </div>
                        <div class="card-content">
                            <span class="card-category"><?php echo htmlspecialchars($related['category']); ?></span>
                            <h3 class="card-title"><?php echo htmlspecialchars($related['title']); ?></h3>
                            <p class="card-description"><?php echo htmlspecialchars($related['description']); ?></p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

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
