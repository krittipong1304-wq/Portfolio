<?php
require_once 'config.php';

// Check if logged in
if (!isLoggedIn()) {
    redirect('login.php');
}

// Read messages
// Read messages from CSV (acting as Excel database)
$csvFile = __DIR__ . '/messages.csv';
$messages = [];

if (file_exists($csvFile)) {
    if (($handle = fopen($csvFile, "r")) !== FALSE) {
        // Skip the first line (header)
        fgetcsv($handle);
        
        while (($data = fgetcsv($handle)) !== FALSE) {
            // CSV Structure: [0]Date, [1]Name, [2]Email, [3]Subject, [4]Message
            // We prepend to array to show newest first (conceptually, though CSV append is oldest first)
            // Actually let's just read all and then reverse or sort if needed.
            // But usually CSV append means oldest at top.
            // Let's store them and then we can reverse them for display (Newest top).
            if (count($data) >= 5) {
                $messages[] = [
                    'date' => $data[0],
                    'name' => $data[1],
                    'email' => $data[2],
                    'subject' => $data[3],
                    'message' => $data[4]
                ];
            }
        }
        fclose($handle);
        
        // Reverse array to show newest first
        $messages = array_reverse($messages);
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ข้อความติดต่อ | Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>
    <div class="admin-wrapper">
        <!-- Sidebar -->
        <aside class="admin-sidebar">
            <div class="sidebar-header">
                <a href="../index.php" class="logo">Port<span>folio</span></a>
            </div>
            <nav class="sidebar-menu">
                <p class="menu-category">เมนูหลัก</p>
                <div class="menu-item"><a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a></div>
                <p class="menu-category">จัดการเนื้อหา</p>
                <div class="menu-item"><a href="dashboard.php"><i class="fas fa-briefcase"></i> ผลงาน</a></div>
                <div class="menu-item"><a href="dashboard.php"><i class="fas fa-blog"></i> บล็อค</a></div>
                <div class="menu-item"><a href="dashboard.php"><i class="fas fa-project-diagram"></i> โปรเจกต์</a></div>
                <div class="menu-item"><a href="dashboard.php"><i class="fas fa-list"></i> ทั้งหมด</a></div>
                <div class="menu-item"><a href="messages.php" class="active"><i class="fas fa-envelope"></i> ข้อความติดต่อ</a></div>
                <p class="menu-category">ตั้งค่า</p>
                <div class="menu-item"><a href="logout.php"><i class="fas fa-sign-out-alt"></i> ออกจากระบบ</a></div>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="admin-content">
            <header class="admin-header">
                <h1>ข้อความติดต่อ</h1>
                <div class="admin-user">
                    <div class="admin-avatar">A</div>
                    <div><div class="admin-name"><?php echo $_SESSION['admin_username']; ?></div><div class="admin-role">Administrator</div></div>
                </div>
            </header>

            <div class="admin-main">
                <!-- Data Table -->
                <div class="data-table-wrapper">
                    <div class="table-header">
                        <h3>ข้อความทั้งหมด (<?php echo count($messages); ?>)</h3>
                        <div class="table-actions">
                            <a href="messages.csv" download="contact_messages.csv" class="btn btn-primary" style="background:#2ecc71;border:none;">
                                <i class="fas fa-file-excel"></i> ดาวน์โหลด Excel
                            </a>
                        </div>
                    </div>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>วันที่</th>
                                <th>ชื่อผู้ส่ง</th>
                                <th>อีเมล</th>
                                <th>หัวข้อ</th>
                                <th>ข้อความ</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($messages) > 0): ?>
                                <?php foreach ($messages as $msg): ?>
                                    <tr>
                                        <td><?php echo date('d/m/Y H:i', strtotime($msg['date'])); ?></td>
                                        <td><?php echo htmlspecialchars($msg['name']); ?></td>
                                        <td><?php echo htmlspecialchars($msg['email']); ?></td>
                                        <td><?php echo htmlspecialchars($msg['subject']); ?></td>
                                        <td><?php echo nl2br(htmlspecialchars($msg['message'])); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" style="text-align:center;padding:40px;color:var(--text-muted);">ไม่พบข้อความติดต่อ</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
