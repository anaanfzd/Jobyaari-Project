<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';

header('Content-Type: application/json');

$category = $_GET['category'] ?? 'all';
$date = $_GET['date'] ?? '';
$search = trim($_GET['search'] ?? '');

try {
    $query = "SELECT * FROM blogs WHERE 1=1";
    $params = [];

    // Filter by Category
    if (!empty($category) && $category !== 'all') {
        $query .= " AND category = ?";
        $params[] = $category;
    }

    // Filter by Date
    if (!empty($date)) {
        if (DB_TYPE === 'sqlite') {
            $query .= " AND strftime('%Y-%m-%d', created_at) = ?";
        } else {
            $query .= " AND DATE(created_at) = ?";
        }
        $params[] = $date;
    }

    // Filter by Search Keyword
    if (!empty($search)) {
        $query .= " AND (title LIKE ? OR short_description LIKE ? OR content LIKE ?)";
        $searchTerm = "%{$search}%";
        $params[] = $searchTerm;
        $params[] = $searchTerm;
        $params[] = $searchTerm;
    }

    $query .= " ORDER BY created_at DESC";

    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $blogs = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Format output
    $formattedBlogs = [];
    foreach ($blogs as $blog) {
        $formattedBlogs[] = [
            'id' => $blog['id'],
            'title' => $blog['title'],
            'category' => $blog['category'],
            'short_description' => $blog['short_description'],
            'image_path' => BASE_URL . $blog['image_path'],
            'created_at' => date('F d, Y', strtotime($blog['created_at'])),
        ];
    }

    echo json_encode([
        'status' => 'success',
        'data' => $formattedBlogs
    ]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => 'Database query failed: ' . $e->getMessage()
    ]);
}
?>
