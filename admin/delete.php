<?php
require_once __DIR__ . '/auth.php';
check_auth();
require_once __DIR__ . '/../config/db.php';

$blogId = $_GET['id'] ?? null;

if ($blogId) {
    try {
        // Fetch image path to delete it from disk
        $stmt = $pdo->prepare("SELECT image_path FROM blogs WHERE id = ?");
        $stmt->execute([$blogId]);
        $blog = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($blog) {
            // Delete physical file
            if (!empty($blog['image_path'])) {
                $image_file = __DIR__ . '/../' . $blog['image_path'];
                if (file_exists($image_file)) {
                    unlink($image_file);
                }
            }

            // Delete database record
            $deleteStmt = $pdo->prepare("DELETE FROM blogs WHERE id = ?");
            $deleteStmt->execute([$blogId]);
        }
    } catch (PDOException $e) {
        die("Error deleting blog: " . $e->getMessage());
    }
}

// Redirect back to dashboard
header('Location: ' . BASE_URL . 'admin/index.php');
exit;
?>
