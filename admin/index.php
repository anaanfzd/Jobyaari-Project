<?php
require_once __DIR__ . '/auth.php';
check_auth();
require_once __DIR__ . '/../config/db.php';

// Fetch all blogs
try {
    $stmt = $pdo->query("SELECT * FROM blogs ORDER BY created_at DESC");
    $blogs = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error fetching blogs: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Blog Management</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <!-- FontAwesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <header class="admin-header">
        <div class="container admin-header-container">
            <a href="../index.php" class="logo">
                <i class="fa-solid fa-graduation-cap"></i> JobYaari <span>Admin</span>
            </a>
            <div class="admin-nav-right">
                <span style="color: var(--text-muted); font-size: 14px;">Welcome, <strong><?php echo htmlspecialchars($_SESSION['admin_username']); ?></strong></span>
                <a href="logout.php" class="btn btn-secondary" style="padding: 8px 16px;"><i class="fa-solid fa-sign-out"></i> Logout</a>
            </div>
        </div>
    </header>

    <main class="container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
            <div>
                <h1 style="font-size: 28px;">Manage Blogs</h1>
                <p style="color: var(--text-muted); font-size: 14px; margin-top: 4px;">Add, edit, or delete blog articles from JobYaari portal.</p>
            </div>
            <a href="add.php" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add New Blog</a>
        </div>

        <div class="admin-card">
            <?php if (empty($blogs)): ?>
                <div class="empty-state">
                    <i class="fa-regular fa-folder-open" style="font-size: 48px; margin-bottom: 16px; color: var(--text-muted);"></i>
                    <h3>No blogs found</h3>
                    <p style="margin-bottom: 20px;">Get started by writing your first blog post!</p>
                    <a href="add.php" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add Blog</a>
                </div>
            <?php else: ?>
                <div class="table-wrapper">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th style="width: 80px;">ID</th>
                                <th style="width: 120px;">Image</th>
                                <th>Title</th>
                                <th style="width: 150px;">Category</th>
                                <th style="width: 150px;">Date Created</th>
                                <th style="width: 180px; text-align: right;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($blogs as $blog): ?>
                                <tr>
                                    <td>#<?php echo htmlspecialchars($blog['id']); ?></td>
                                    <td>
                                        <img src="<?php echo htmlspecialchars($blog['image_path'] ? BASE_URL . $blog['image_path'] : '../assets/images/default.jpg'); ?>" class="table-img" alt="Blog Image" onerror="this.src='https://placehold.co/600x400/1e293b/a1a1aa?text=Image'">
                                    </td>
                                    <td>
                                        <strong style="color: #fff; display: block; font-size: 15px;"><?php echo htmlspecialchars($blog['title']); ?></strong>
                                        <span style="color: var(--text-muted); font-size: 12px; display: block; max-width: 400px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; margin-top: 4px;">
                                            <?php echo htmlspecialchars($blog['short_description']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php 
                                        $catClass = 'badge-default';
                                        $category = strtolower($blog['category']);
                                        if (strpos($category, 'admit') !== false) {
                                            $catClass = 'badge-admit';
                                        } elseif (strpos($category, 'job') !== false) {
                                            $catClass = 'badge-job';
                                        } elseif (strpos($category, 'result') !== false) {
                                            $catClass = 'badge-result';
                                        }
                                        ?>
                                        <span class="blog-category-badge <?php echo $catClass; ?>" style="position: relative; top: 0; left: 0; display: inline-block;">
                                            <?php echo htmlspecialchars($blog['category']); ?>
                                        </span>
                                    </td>
                                    <td style="color: var(--text-muted); font-size: 13px;">
                                        <?php echo date('M d, Y', strtotime($blog['created_at'])); ?>
                                    </td>
                                    <td>
                                        <div class="actions-cell" style="justify-content: flex-end;">
                                            <a href="edit.php?id=<?php echo $blog['id']; ?>" class="btn btn-secondary action-btn" style="padding: 6px 12px; font-size: 13px;"><i class="fa-solid fa-edit"></i> Edit</a>
                                            <a href="javascript:void(0);" onclick="confirmDelete(<?php echo $blog['id']; ?>, '<?php echo addslashes(htmlspecialchars($blog['title'])); ?>')" class="btn btn-danger action-btn" style="padding: 6px 12px; font-size: 13px;"><i class="fa-solid fa-trash"></i> Delete</a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endkey; ?>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <script>
        function confirmDelete(id, title) {
            if (confirm("Are you sure you want to delete the blog '" + title + "'? This action cannot be undone.")) {
                window.location.href = "delete.php?id=" + id;
            }
        }
    </script>
</body>
</html>
