<?php
require_once __DIR__ . '/auth.php';
check_auth();
require_once __DIR__ . '/../config/db.php';

$error = '';
$success = '';
$blogId = $_GET['id'] ?? null;

if (!$blogId) {
    header('Location: ' . BASE_URL . 'admin/index.php');
    exit;
}

// Fetch existing blog details
try {
    $stmt = $pdo->prepare("SELECT * FROM blogs WHERE id = ?");
    $stmt->execute([$blogId]);
    $blog = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$blog) {
        header('Location: ' . BASE_URL . 'admin/index.php');
        exit;
    }
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $short_desc = trim($_POST['short_description'] ?? '');
    $content = trim($_POST['content'] ?? '');
    
    $db_image_path = $blog['image_path'];

    if (empty($title) || empty($category) || empty($short_desc) || empty($content)) {
        $error = 'All fields except image are required.';
    } else {
        // Check if new image is uploaded
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $fileTmpPath = $_FILES['image']['tmp_name'];
            $fileName = $_FILES['image']['name'];
            $fileSize = $_FILES['image']['size'];
            $fileType = $_FILES['image']['type'];
            
            $fileNameCmps = explode(".", $fileName);
            $fileExtension = strtolower(end($fileNameCmps));
            
            $allowedfileExtensions = ['jpg', 'gif', 'png', 'jpeg', 'webp'];
            
            if (in_array($fileExtension, $allowedfileExtensions)) {
                $newFileName = time() . '_' . md5(uniqid()) . '.' . $fileExtension;
                $uploadFileDir = UPLOAD_DIR;
                $dest_path = $uploadFileDir . $newFileName;
                
                if (move_uploaded_file($fileTmpPath, $dest_path)) {
                    // Delete old image file if exists
                    if (!empty($blog['image_path'])) {
                        $old_image_file = __DIR__ . '/../' . $blog['image_path'];
                        if (file_exists($old_image_file)) {
                            unlink($old_image_file);
                        }
                    }
                    $db_image_path = 'uploads/' . $newFileName;
                } else {
                    $error = 'Error moving uploaded file. Make sure uploads directory is writable.';
                }
            } else {
                $error = 'Upload failed. Allowed types: ' . implode(',', $allowedfileExtensions);
            }
        }

        if (empty($error)) {
            try {
                $stmt = $pdo->prepare("UPDATE blogs SET title = ?, category = ?, short_description = ?, content = ?, image_path = ? WHERE id = ?");
                $stmt->execute([$title, $category, $short_desc, $content, $db_image_path, $blogId]);
                
                header('Location: ' . BASE_URL . 'admin/index.php');
                exit;
            } catch (PDOException $e) {
                $error = 'Database error: ' . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Blog - Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- CKEditor 5 Classic Build CDN -->
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
    <style>
        .ck-editor__editable_inline {
            min-height: 300px;
            color: #111827 !important;
            background-color: #fff !important;
        }
        .ck.ck-editor__main>.ck-editor__editable {
            background: #fff !important;
            border-radius: 0 0 8px 8px !important;
        }
        .ck.ck-toolbar {
            background: #f3f4f6 !important;
            border-radius: 8px 8px 0 0 !important;
            border-color: var(--border-color) !important;
        }
    </style>
</head>
<body>
    <header class="admin-header">
        <div class="container admin-header-container">
            <a href="../index.php" class="logo">
                <i class="fa-solid fa-graduation-cap"></i> JobYaari <span>Admin</span>
            </a>
            <div class="admin-nav-right">
                <a href="index.php" class="btn btn-secondary" style="padding: 8px 16px;"><i class="fa-solid fa-arrow-left"></i> Dashboard</a>
            </div>
        </div>
    </header>

    <main class="container">
        <div class="form-card admin-card">
            <h2 style="font-size: 24px; margin-bottom: 24px;"><i class="fa-solid fa-edit" style="color: var(--primary);"></i> Edit Blog Post</h2>
            
            <?php if (!empty($error)): ?>
                <div class="error-message" style="margin-bottom: 20px;">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form action="" method="POST" enctype="multipart/form-data" class="form-layout">
                <div class="form-row">
                    <div class="form-group-admin">
                        <label for="title">Blog Title</label>
                        <input type="text" id="title" name="title" class="form-control" placeholder="Enter post title" required value="<?php echo htmlspecialchars($blog['title']); ?>">
                    </div>
                    
                    <div class="form-group-admin">
                        <label for="category">Category</label>
                        <select id="category" name="category" class="form-control" required>
                            <option value="">Select Category</option>
                            <option value="Admit Card" <?php echo ($blog['category'] === 'Admit Card') ? 'selected' : ''; ?>>Admit Card</option>
                            <option value="Latest Jobs" <?php echo ($blog['category'] === 'Latest Jobs') ? 'selected' : ''; ?>>Latest Jobs</option>
                            <option value="Results" <?php echo ($blog['category'] === 'Results') ? 'selected' : ''; ?>>Results</option>
                        </select>
                    </div>
                </div>

                <div class="form-group-admin">
                    <label for="short_description">Short Description</label>
                    <textarea id="short_description" name="short_description" class="form-control" rows="3" placeholder="Brief summary of the blog post..." required><?php echo htmlspecialchars($blog['short_description']); ?></textarea>
                </div>

                <div class="form-group-admin">
                    <label for="editor">Full Blog Content</label>
                    <textarea id="editor" name="content" placeholder="Write the full post here..."><?php echo htmlspecialchars($blog['content']); ?></textarea>
                </div>

                <div class="form-row">
                    <div class="form-group-admin">
                        <label for="image">Replace Cover Image (Optional)</label>
                        <input type="file" id="image" name="image" class="form-control" accept="image/*" onchange="previewImage(event)">
                        <span style="font-size: 12px; color: var(--text-muted); margin-top: 4px;">Leave empty if you don't want to change the cover image.</span>
                    </div>
                    
                    <div class="form-group-admin">
                        <label>Image Preview</label>
                        <div class="image-preview-box" id="preview-box">
                            <img src="<?php echo BASE_URL . $blog['image_path']; ?>" alt="Current Cover Image">
                        </div>
                    </div>
                </div>

                <div style="display: flex; gap: 15px; justify-content: flex-end; margin-top: 20px; border-top: 1px solid rgba(255,255,255,0.05); padding-top: 20px;">
                    <a href="index.php" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-save"></i> Save Changes</button>
                </div>
            </form>
        </div>
    </main>

    <script>
        // Initialize CKEditor 5
        ClassicEditor
            .create(document.querySelector('#editor'), {
                toolbar: [
                    'heading', '|', 
                    'bold', 'italic', 'link', '|', 
                    'bulletedList', 'numberedList', '|', 
                    'insertTable', '|', 
                    'undo', 'redo'
                ]
            })
            .catch(error => {
                console.error(error);
            });

        // Image Preview Handler
        function previewImage(event) {
            const reader = new FileReader();
            reader.onload = function(){
                const previewBox = document.getElementById('preview-box');
                previewBox.innerHTML = `<img src="${reader.result}" alt="Preview">`;
            }
            reader.readAsDataURL(event.target.files[0]);
        }
    </script>
</body>
</html>
