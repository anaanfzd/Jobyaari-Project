$(document).ready(function () {
    let activeCategory = 'all';
    let activeDate = '';
    let activeSearch = '';
    let searchTimeout = null;

    // Category Pill Click
    $('#category-pills').on('click', '.pill', function () {
        $('.pill').removeClass('active');
        $(this).addClass('active');
        
        activeCategory = $(this).attr('data-category');
        fetchBlogs();
    });

    // Date Input Change
    $('#date-filter').on('change', function () {
        activeDate = $(this).val();
        fetchBlogs();
    });

    // Search Input with Debounce (300ms)
    $('#search').on('input', function () {
        clearTimeout(searchTimeout);
        activeSearch = $(this).val();
        
        searchTimeout = setTimeout(function () {
            fetchBlogs();
        }, 300);
    });

    // Function to render skeleton loaders
    function showSkeletons() {
        let skeletonsHtml = '';
        for (let i = 0; i < 3; i++) {
            skeletonsHtml += `
                <div class="skeleton-card">
                    <div class="skeleton-image"></div>
                    <div class="skeleton-info">
                        <div class="skeleton-line title"></div>
                        <div class="skeleton-line desc"></div>
                        <div class="skeleton-line desc"></div>
                        <div class="skeleton-line desc-short" style="margin-top: auto;"></div>
                    </div>
                </div>
            `;
        }
        $('#blog-grid').html(skeletonsHtml);
    }

    // Function to fetch blogs via AJAX
    function fetchBlogs() {
        showSkeletons();

        $.ajax({
            url: 'api/filter-blogs.php',
            type: 'GET',
            data: {
                category: activeCategory,
                date: activeDate,
                search: activeSearch
            },
            dataType: 'json',
            success: function (response) {
                if (response.status === 'success') {
                    renderBlogs(response.data);
                } else {
                    showError(response.message);
                }
            },
            error: function (xhr, status, error) {
                showError('Failed to retrieve blogs. Please try again.');
                console.error('AJAX Error:', error);
            }
        });
    }

    // Function to render blog list
    function renderBlogs(blogs) {
        if (blogs.length === 0) {
            $('#blog-grid').html(`
                <div class="empty-state" style="grid-column: 1 / -1; width: 100%;">
                    <i class="fa-regular fa-folder-open" style="font-size: 54px; color: var(--text-muted); margin-bottom: 20px;"></i>
                    <h3>No articles match your search</h3>
                    <p>Try clearing your filters or typing different keywords.</p>
                </div>
            `);
            return;
        }

        let blogsHtml = '';
        blogs.forEach(function (blog) {
            // Determine category badge class
            let catClass = 'badge-default';
            let category = blog.category.toLowerCase();
            if (category.includes('admit')) {
                catClass = 'badge-admit';
            } else if (category.includes('job')) {
                catClass = 'badge-job';
            } else if (category.includes('result')) {
                catClass = 'badge-result';
            }

            blogsHtml += `
                <article class="blog-card" data-category="${blog.category}">
                    <div class="blog-image-wrapper">
                        <span class="blog-category-badge ${catClass}">${blog.category}</span>
                        <img src="${blog.image_path}" alt="${blog.title}" onerror="this.src='https://placehold.co/600x400/1e293b/a1a1aa?text=Cover+Image'">
                    </div>
                    <div class="blog-info">
                        <span class="blog-date"><i class="fa-regular fa-calendar"></i> ${blog.created_at}</span>
                        <h2 class="blog-title">${escapeHtml(blog.title)}</h2>
                        <p class="blog-desc">${escapeHtml(blog.short_description)}</p>
                        <div class="blog-footer">
                            <a href="blog.php?id=${blog.id}" class="btn-read-more">Read More <i class="fa-solid fa-arrow-right"></i></a>
                        </div>
                    </div>
                </article>
            `;
        });

        $('#blog-grid').html(blogsHtml);
    }

    // Show error message
    function showError(message) {
        $('#blog-grid').html(`
            <div class="empty-state" style="grid-column: 1 / -1; width: 100%;">
                <i class="fa-solid fa-triangle-exclamation" style="font-size: 54px; color: #ef4444; margin-bottom: 20px;"></i>
                <h3 style="color: #ef4444;">An error occurred</h3>
                <p>${escapeHtml(message)}</p>
            </div>
        `);
    }

    // Helper to escape HTML tags to prevent XSS
    function escapeHtml(text) {
        if (!text) return '';
        const map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return text.replace(/[&<>"']/g, function(m) { return map[m]; });
    }
});
