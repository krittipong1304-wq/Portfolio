<?php
require_once 'config.php';

// Set JSON header
header('Content-Type: application/json; charset=utf-8');

// Data file path
define('DATA_FILE', __DIR__ . '/data.json');

// Helper function to read data
function readData() {
    if (!file_exists(DATA_FILE)) {
        return ['posts' => []];
    }
    $json = file_get_contents(DATA_FILE);
    return json_decode($json, true) ?: ['posts' => []];
}

// Helper function to write data
function writeData($data) {
    return file_put_contents(DATA_FILE, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

// Helper function to get next ID
function getNextId($posts) {
    if (empty($posts)) return 1;
    $maxId = max(array_column($posts, 'id'));
    return $maxId + 1;
}

// Get action from request
$action = $_GET['action'] ?? $_POST['action'] ?? '';

// Check login for non-public actions
$publicActions = ['list', 'get'];
if (!in_array($action, $publicActions) && !isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'กรุณาเข้าสู่ระบบ']);
    exit;
}

switch ($action) {
    case 'list':
        // List all posts (can filter by category and status)
        $data = readData();
        $posts = $data['posts'];
        
        // Filter by category
        if (!empty($_GET['category'])) {
            $category = $_GET['category'];
            $posts = array_filter($posts, fn($p) => $p['category'] === $category);
        }
        
        // Filter by status (for public, only show published)
        if (!empty($_GET['status'])) {
            $status = $_GET['status'];
            $posts = array_filter($posts, fn($p) => $p['status'] === $status);
        }
        
        // Sort by date (newest first)
        usort($posts, fn($a, $b) => strtotime($b['date']) - strtotime($a['date']));
        
        // Re-index array
        $posts = array_values($posts);
        
        echo json_encode([
            'success' => true,
            'data' => $posts,
            'total' => count($posts)
        ]);
        break;
        
    case 'get':
        // Get single post by ID
        $id = intval($_GET['id'] ?? 0);
        $data = readData();
        
        $post = null;
        foreach ($data['posts'] as $p) {
            if ($p['id'] === $id) {
                $post = $p;
                break;
            }
        }
        
        if ($post) {
            echo json_encode(['success' => true, 'data' => $post]);
        } else {
            echo json_encode(['success' => false, 'message' => 'ไม่พบข้อมูล']);
        }
        break;
        
    case 'create':
        // Create new post
        $data = readData();
        
        $title = sanitize($_POST['title'] ?? '');
        $category = sanitize($_POST['category'] ?? '');
        $description = sanitize($_POST['description'] ?? '');
        $content = $_POST['content'] ?? '';
        $image = sanitize($_POST['image'] ?? '');
        $link = sanitize($_POST['link'] ?? '');
        $status = sanitize($_POST['status'] ?? 'draft');
        
        if (empty($title) || empty($category)) {
            echo json_encode(['success' => false, 'message' => 'กรุณากรอกข้อมูลให้ครบ']);
            exit;
        }
        
        $newPost = [
            'id' => getNextId($data['posts']),
            'title' => $title,
            'category' => $category,
            'description' => $description,
            'content' => $content,
            'image' => $image ?: 'https://images.unsplash.com/photo-1461749280684-dccba630e2f6?w=400&h=250&fit=crop',
            'link' => $link,
            'status' => $status,
            'date' => date('Y-m-d'),
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        $data['posts'][] = $newPost;
        
        if (writeData($data)) {
            echo json_encode(['success' => true, 'message' => 'เพิ่มข้อมูลสำเร็จ', 'data' => $newPost]);
        } else {
            echo json_encode(['success' => false, 'message' => 'เกิดข้อผิดพลาดในการบันทึก']);
        }
        break;
        
    case 'update':
        // Update existing post
        $id = intval($_POST['id'] ?? 0);
        $data = readData();
        
        $found = false;
        foreach ($data['posts'] as &$post) {
            if ($post['id'] === $id) {
                $post['title'] = sanitize($_POST['title'] ?? $post['title']);
                $post['category'] = sanitize($_POST['category'] ?? $post['category']);
                $post['description'] = sanitize($_POST['description'] ?? $post['description']);
                $post['content'] = $_POST['content'] ?? $post['content'];
                $post['image'] = sanitize($_POST['image'] ?? $post['image']);
                $post['link'] = sanitize($_POST['link'] ?? ($post['link'] ?? ''));
                $post['status'] = sanitize($_POST['status'] ?? $post['status']);
                $found = true;
                break;
            }
        }
        
        if (!$found) {
            echo json_encode(['success' => false, 'message' => 'ไม่พบข้อมูลที่ต้องการแก้ไข']);
            exit;
        }
        
        if (writeData($data)) {
            echo json_encode(['success' => true, 'message' => 'แก้ไขข้อมูลสำเร็จ']);
        } else {
            echo json_encode(['success' => false, 'message' => 'เกิดข้อผิดพลาดในการบันทึก']);
        }
        break;
        
    case 'delete':
        // Delete post
        $id = intval($_POST['id'] ?? $_GET['id'] ?? 0);
        $data = readData();
        
        $originalCount = count($data['posts']);
        $data['posts'] = array_filter($data['posts'], fn($p) => $p['id'] !== $id);
        $data['posts'] = array_values($data['posts']); // Re-index
        
        if (count($data['posts']) === $originalCount) {
            echo json_encode(['success' => false, 'message' => 'ไม่พบข้อมูลที่ต้องการลบ']);
            exit;
        }
        
        if (writeData($data)) {
            echo json_encode(['success' => true, 'message' => 'ลบข้อมูลสำเร็จ']);
        } else {
            echo json_encode(['success' => false, 'message' => 'เกิดข้อผิดพลาดในการลบ']);
        }
        break;
        
    case 'stats':
        // Get dashboard statistics
        $data = readData();
        $posts = $data['posts'];
        
        $totalPosts = count($posts);
        $publishedPosts = count(array_filter($posts, fn($p) => $p['status'] === 'published'));
        $draftPosts = $totalPosts - $publishedPosts;
        
        $categories = [];
        foreach ($posts as $post) {
            $cat = $post['category'];
            if (!isset($categories[$cat])) {
                $categories[$cat] = 0;
            }
            $categories[$cat]++;
        }
        
        echo json_encode([
            'success' => true,
            'data' => [
                'total' => $totalPosts,
                'published' => $publishedPosts,
                'draft' => $draftPosts,
                'categories' => $categories,
                'categoryCount' => count($categories)
            ]
        ]);
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}
?>
