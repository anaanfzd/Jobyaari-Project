<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/db.php';

// Fetch all categories for reference
$categories = ['Admit Card', 'Latest Jobs', 'Results'];

// Fetch initial blogs (all blogs ordered by date)
try {
    $stmt = $pdo->query("SELECT * FROM blogs ORDER BY created_at DESC");
    $blogs = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $blogs = [];
    $error = "Error loading blogs: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JobYaari Blog - Latest Jobs, Results & Admit Cards</title>
    <meta name="description" content="Get instant updates on Government Jobs, Results, Admit Cards, and other academic updates from JobYaari.">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- FontAwesome icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar">
        <div class="container nav-container">
            <a href="index.php" class="logo">
                <i class="fa-solid fa-graduation-cap"></i> JobYaari <span>Blog</span>
            </a>
            <ul class="nav-links">
                <li><a href="index.php" class="active">Home</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="admin/index.php" class="btn-nav-admin"><i class="fa-solid fa-user-shield"></i> Admin Panel</a></li>
            </ul>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="hero">
        <div class="container">
            <h1>Stay Updated with JobYaari</h1>
            <p>Your one-stop destination for Latest Government Jobs, Exam Results, and Admit Cards updates.</p>
        </div>
    </header>

    <!-- Filter & Search Section -->
    <section class="container">
        <div class="filter-section">
            <div class="filter-grid">
                <!-- Search -->
                <div class="filter-group">
                    <label for="search"><i class="fa-solid fa-magnifying-glass"></i> Search Articles</label>
                    <div class="search-input-wrapper">
                        <input type="text" id="search" class="input-field" placeholder="Type title or keywords...">
                    </div>
                </div>

                <!-- Category Filters -->
                <div class="filter-group">
                    <label><i class="fa-solid fa-tags"></i> Categories</label>
                    <div class="category-pills" id="category-pills">
                        <span class="pill active" data-category="all">All</span>
                        <?php foreach ($categories as $cat): ?>
                            <span class="pill" data-category="<?php echo htmlspecialchars($cat); ?>">
                                <?php echo htmlspecialchars($cat); ?>
                            </span>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Date Filter -->
                <div class="filter-group">
                    <label for="date-filter"><i class="fa-solid fa-calendar-days"></i> Filter by Date</label>
                    <input type="date" id="date-filter" class="input-field">
                </div>
            </div>
        </div>
    </section>

    <!-- Blog Grid -->
    <main class="container">
        <div class="blog-grid" id="blog-grid">
            <?php if (empty($blogs)): ?>
                <div class="empty-state" style="grid-column: 1 / -1;">
                    <i class="fa-regular fa-newspaper" style="font-size: 54px; color: var(--text-muted); margin-bottom: 20px;"></i>
                    <h3>No Blogs Available</h3>
                    <p>There are no blog posts published yet. Please log in to the Admin Panel to create some!</p>
                </div>
            <?php else: ?>
                <?php foreach ($blogs as $blog): ?>
                    <article class="blog-card" data-category="<?php echo htmlspecialchars($blog['category']); ?>">
                        <div class="blog-image-wrapper">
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
                            <span class="blog-category-badge <?php echo $catClass; ?>">
                                <?php echo htmlspecialchars($blog['category']); ?>
                            </span>
                            <img src="<?php echo htmlspecialchars($blog['image_path'] ? BASE_URL . $blog['image_path'] : 'assets/images/default.jpg'); ?>" alt="<?php echo htmlspecialchars($blog['title']); ?>" onerror="this.src='https://placehold.co/600x400/1e293b/a1a1aa?text=Cover+Image'">
                        </div>
                        <div class="blog-info">
                            <span class="blog-date"><i class="fa-regular fa-calendar"></i> <?php echo date('F d, Y', strtotime($blog['created_at'])); ?></span>
                            <h2 class="blog-title"><?php echo htmlspecialchars($blog['title']); ?></h2>
                            <p class="blog-desc"><?php echo htmlspecialchars($blog['short_description']); ?></p>
                            <div class="blog-footer">
                                <a href="blog.php?id=<?php echo $blog['id']; ?>" class="btn-read-more">Read More <i class="fa-solid fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </main>

    <!-- Footer -->
    <footer style="border-top: 1px solid var(--border-color); padding: 40px 0; margin-top: 80px; background: rgba(11,17,32,0.9); text-align: center; font-size: 14px; color: var(--text-muted);">
        <div class="container" id="about">
            <h3 style="color: #fff; margin-bottom: 8px;">JobYaari Blog</h3>
            <p style="max-width: 600px; margin: 0 auto 20px auto;">JobYaari is an educational resource helper assisting candidates in acquiring authentic updates regarding Recruitment, Results, and Examination Admit Cards.</p>
            <p>&copy; <?php echo date('Y'); ?> JobYaari. All rights reserved.</p>
        </div>
    </footer>

    <!-- jQuery CDN -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <!-- Custom Main JS -->
    <script src="assets/js/main.js"></script>
</body>
</html>
