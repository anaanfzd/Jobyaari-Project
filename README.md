# JobYaari - Blog Management System with AJAX Filtering

A responsive, high-end blog portal designed for managing and displaying educational updates such as **Admit Cards**, **Latest Jobs**, and **Exam Results**. Built using Core PHP, MySQL/SQLite (PDO), jQuery, AJAX, and styled with vanilla CSS.

## 🚀 Live Demo & Repository
- **GitHub Repository**: `[Provide Link]`
- **Live Deployment Link**: `[Provide Link]`
- **Admin Panel URL**: `[Live URL]/admin/login.php`
- **Default Credentials**:
  - **Username**: `admin`
  - **Password**: `admin123`

---

## ✨ Key Features
- **Frontend Blog Listing**:
  - Dynamically fetched posts from the database (MySQL/SQLite).
  - Responsive Grid layout adapting seamlessly from 4K desktops down to mobile screens.
  - Category badges with distinct color indicators (Admit Card = Red, Latest Jobs = Green, Results = Amber).
- **Dynamic AJAX + jQuery Filtering (Mandatory)**:
  - Instant searching by title/description keywords without page reload.
  - Fast category selection filtering (All, Admit Card, Latest Jobs, Results).
  - Filter by specific publication dates using date-picker input.
  - Interactive shimmer loading skeleton effects during AJAX updates.
- **Admin Portal**:
  - Secure PHP session authentication.
  - Dashboard table showcasing all existing blogs with Edit and Delete options.
  - **CKEditor 5** WYSIWYG editor integrating bold text, headings, bullet lists, numeric lists, links, and tables.
  - Secure Cover Image uploader with auto-naming and validation logic.
  - Image preview and old file cleanup (physically deletes replaced/removed files).

---

## 🛠️ Tech Stack
- **Backend**: Core PHP 8.x (using PDO for database abstraction)
- **Database**: SQLite (for local zero-config testing) / MySQL (for production deployment)
- **Frontend**: HTML5, Vanilla CSS3 (custom responsive grid, transitions, animations), jQuery 3.7.0
- **Third-Party Libraries**:
  - [CKEditor 5 Classic](https://ckeditor.com/ckeditor5/) (via CDN)
  - [FontAwesome v6](https://fontawesome.com/) (for modern UI icons)
  - [Google Fonts](https://fonts.google.com/) (Inter & Outfit typography)

---

## 📂 Project Structure
```
├── admin/
│   ├── auth.php         # Protecting dashboard pages
│   ├── login.php        # Admin login page (Glassmorphism layout)
│   ├── logout.php       # Logs out session
│   ├── index.php        # Dashboard listing
│   ├── add.php          # Add new blog post + CKEditor
│   ├── edit.php         # Edit existing post + Image replacement
│   └── delete.php       # Delete post + Disk file cleanup
├── api/
│   └── filter-blogs.php # AJAX endpoint (dynamic PDO generation)
├── assets/
│   ├── css/
│   │   └── style.css    # Premium CSS design stylesheet
│   └── js/
│       └── main.js      # AJAX filter debouncing and DOM rendering
├── config/
│   ├── config.php       # General configs and toggle DB_TYPE
│   ├── db.php           # PDO database connection & Auto-seeder
│   └── seed.php         # Seeding script for mock articles
├── uploads/             # Directory where uploaded cover images are saved
├── blog.php             # Full blog detail reading page
├── index.php            # Frontend listing page
├── schema.sql           # Database schema for MySQL setup
└── README.md            # Setup guide and documentation
```

---

## ⚙️ Local Installation & Setup

Follow these simple steps to run this project on your local machine:

### Method 1: Using built-in SQLite (Zero Config - Recommended)
The project is configured by default to use SQLite, meaning **you do not need a running MySQL server**. The database tables are automatically created and seeded with default data and admin login credentials upon first load!

1. Clone or download this repository into your workspace.
2. Ensure you have **PHP 8.x** installed.
3. Open a terminal inside the project directory.
4. Run the PHP built-in server:
   ```bash
   php -S localhost:8000
   ```
5. Open your browser and navigate to `http://localhost:8000`.
6. To log into the admin portal, go to `http://localhost:8000/admin/login.php` (Use `admin` / `admin123`).

*(Optional)* Run `php config/seed.php` if you want to reset and re-seed the three premium mock posts.

---

### Method 2: Using MySQL (XAMPP / Laragon / Live Host)
If you prefer running MySQL:

1. Open `config/config.php` and update:
   - `define('DB_TYPE', 'mysql');`
   - Update database credentials (`DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`).
2. Log into your phpMyAdmin or MySQL console and create a database (e.g. `blog_db`).
3. Import the `schema.sql` file into the database.
4. If you wish to seed mock posts, run the seeding script via command line:
   ```bash
   php config/seed.php
   ```
5. You can now access the portal via your local Apache vhost or development server!
