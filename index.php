<?php 
include 'includes/db.php'; 
include 'includes/functions.php'; 
include 'includes/auth.php'; 

$cart_count = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;

// Fetch categories from DB
$categories = [];
$result = $conn->query("SELECT id, name FROM shop_categories ORDER BY name ASC");
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $categories[] = $row;
    }
}

$selectedCategory = isset($_GET['categories']) ? $_GET['categories'] : '';
$searchTerm = isset($_GET['search']) ? $_GET['search'] : '';

// Pagination setup
$itemsPerPage = 12;
$currentPage = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($currentPage - 1) * $itemsPerPage;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShopHub - Your Ultimate Shopping Destination</title>
    <meta name="description" content="Discover amazing products with great deals and fast shipping">
    <link rel="stylesheet" href="styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Pagination Styles */
        .pagination-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-top: 2rem;
            gap: 1rem;
        }
        .pagination-list {
            display: flex;
            list-style: none;
            gap: 0.5rem;
            padding: 0;
            margin: 0;
        }
        .pagination-item {
            margin: 0;
        }
        .pagination-link {
            display: inline-block;
            padding: 0.5rem 1rem;
            border: 1px solid #ddd;
            border-radius: 4px;
            text-decoration: none;
            color: #333;
            transition: all 0.3s ease;
        }
        .pagination-link:hover {
            background-color: #f5f5f5;
        }
        .pagination-item.active .pagination-link {
            background-color: #007bff;
            color: white;
            border-color: #007bff;
        }
        .pagination-info {
            color: #666;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header" id="header">
        <div class="container">
            <div class="header-content">
                <!-- Logo -->
                <div class="logo">
                    <a href="#" aria-label="ShopHub Home">
                        <i class="fas fa-shopping-bag"></i>
                        <span>ShopHub</span>
                    </a>
                </div>

                <!-- Search Bar -->
                <div class="search-container">
                    <form method="GET" action="" class="search-bar" role="search" aria-label="Product search form">
                        <select name="categories" id="category" class="category-dropdown" aria-label="Select category">
                            <option value="">All Categories</option>
                            <?php foreach ($categories as $cat): 
                                $value = htmlspecialchars(strtolower($cat['name']));
                                $label = htmlspecialchars($cat['name']);
                                $selected = ($selectedCategory === $value) ? 'selected' : '';
                            ?>
                                <option value="<?= $value ?>" <?= $selected ?>><?= $label ?></option>
                            <?php endforeach; ?>
                        </select>

                        <input
                            type="search"
                            name="search"
                            placeholder="Search for products..."
                            aria-label="Search products"
                            class="search-input"
                            id="searchInput"
                            value="<?= htmlspecialchars($searchTerm) ?>"
                        >
                        <button type="submit" id="searchButton" class="search-btn" aria-label="Search">
                            <i class="fas fa-search"></i>
                        </button>
                    </form>
                    <div class="search-suggestions" id="searchSuggestions" role="listbox" aria-label="Search suggestions"></div>
                </div>

                <!-- Navigation Icons -->
                <div class="nav-icons">
                    <button class="nav-icon" aria-label="User account">
                        <i class="fas fa-user"></i>
                        <span>Account</span>
                    </button>
                    <button class="nav-icon" aria-label="Wishlist">
                        <i class="fas fa-heart"></i>
                        <span>Wishlist</span>
                    </button>
                    <a href="cart.php" class="nav-icon cart-icon" aria-label="Shopping cart">
                        <i class="fas fa-shopping-cart"></i>
                        <span>Cart</span>
                        <span class="cart-badge" id="cart-count"><?= $cart_count ?></span>
                    </a>
                </div>

                <!-- Mobile Menu Toggle -->
                <button class="mobile-menu-toggle" id="mobileMenuToggle" aria-label="Toggle mobile menu">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
        </div>
    </header>

    <!-- Mobile Menu -->
    <nav class="mobile-menu" id="mobileMenu" role="navigation">
        <div class="mobile-menu-content">
            <div class="mobile-search">
                <input type="search" placeholder="Search products..." class="mobile-search-input">
                <button class="mobile-search-btn">
                    <i class="fas fa-search"></i>
                </button>
            </div>
            <ul class="mobile-nav-links">
                <?php foreach ($categories as $cat):
                    $name = htmlspecialchars($cat['name']);
                    $slug = urlencode(strtolower($name));
                ?>
                <li><a href="?categories=<?= $slug ?>" class="mobile-nav-link"><?= $name ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Hero Carousel -->
        <section class="hero-carousel" aria-label="Featured promotions">
            <div class="carousel-container">
                <div class="carousel-slides" id="carouselSlides">
                    <div class="carousel-slide active">
                        <div class="slide-content">
                            <div class="slide-text">
                                <h2>Summer Sale</h2>
                                <p>Up to 70% off on selected items</p>
                                <button class="cta-button">Shop Now</button>
                            </div>
                            <div class="slide-image">
                                <div class="placeholder-image" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                    <i class="fas fa-tag"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-slide">
                        <div class="slide-content">
                            <div class="slide-text">
                                <h2>New Arrivals</h2>
                                <p>Discover the latest trending products</p>
                                <button class="cta-button">Explore</button>
                            </div>
                            <div class="slide-image">
                                <div class="placeholder-image" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                                    <i class="fas fa-star"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-slide">
                        <div class="slide-content">
                            <div class="slide-text">
                                <h2>Free Shipping</h2>
                                <p>On orders over Ksh 1000</p>
                                <button class="cta-button">Learn More</button>
                            </div>
                            <div class="slide-image">
                                <div class="placeholder-image" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                                    <i class="fas fa-shipping-fast"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <button class="carousel-btn prev-btn" id="prevBtn" aria-label="Previous slide">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button class="carousel-btn next-btn" id="nextBtn" aria-label="Next slide">
                    <i class="fas fa-chevron-right"></i>
                </button>
                <div class="carousel-indicators" id="carouselIndicators">
                    <button class="indicator active" data-slide="0" aria-label="Go to slide 1"></button>
                    <button class="indicator" data-slide="1" aria-label="Go to slide 2"></button>
                    <button class="indicator" data-slide="2" aria-label="Go to slide 3"></button>
                </div>
            </div>
        </section>

        <!-- Products Section -->
        <section class="products-section">
            <div class="container">
                <div class="content-wrapper">
                    <!-- Sidebar Filters -->
                    <aside class="filters-sidebar" id="filtersSidebar">
                        <div class="filters-header">
                            <h3>Filters</h3>
                            <button class="close-filters" id="closeFilters" aria-label="Close filters">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                        
                        <div class="filter-group">
                            <h4>Category</h4>
                            <div class="filter-options">
                                <?php
                                $result = $conn->query("SELECT id, name FROM shop_categories ORDER BY name ASC");
                                if ($result && $result->num_rows > 0) {
                                    echo '<div class="filter-options">';
                                    while ($category = $result->fetch_assoc()) {
                                        $value = urlencode(strtolower($category['id']));
                                        $label = htmlspecialchars($category['name']);
                                        echo <<<HTML
                                        <a href="?categories={$value}" class="category-filter-link">{$label}</a>
                                        HTML;
                                    }
                                    echo '</div>';
                                } else {
                                    echo "<p>No categories available.</p>";
                                }
                                ?>
                            </div>
                        </div>

                        <button class="clear-filters">Clear All Filters</button>
                    </aside>

                    <!-- Products Grid -->
                    <div class="products-content">
                        <div class="products-header">
                            <h2>Featured Products</h2>
                            <div class="products-controls">
                                <button class="filters-toggle" id="filtersToggle" aria-label="Toggle filters">
                                    <i class="fas fa-filter"></i>
                                    Filters
                                </button>
                                <select class="sort-select" aria-label="Sort products">
                                    <option value="featured">Featured</option>
                                    <option value="price-low">Price: Low to High</option>
                                    <option value="price-high">Price: High to Low</option>
                                    <option value="rating">Customer Rating</option>
                                </select>
                            </div>
                        </div>
                        <div id="toast-container" class="toast-container"></div>
                        <div class="products-grid" id="productsGrid">
                            <?php
                            // Get categories filter from URL
                            $filter = '';
                            if (isset($_GET['categories']) && !empty($_GET['categories'])) {
                                $categories = explode(',', $_GET['categories']);
                                $escaped = array_map(function($cat) use ($conn) {
                                    return "'" . $conn->real_escape_string($cat) . "'";
                                }, $categories);
                                $filter = "WHERE category IN (" . implode(",", $escaped) . ")";
                            }

                            // Get total count for pagination
                            $countSql = "SELECT COUNT(*) as total FROM shop_products $filter";
                            $countResult = $conn->query($countSql);
                            $totalItems = $countResult->fetch_assoc()['total'];
                            $totalPages = ceil($totalItems / $itemsPerPage);

                            // Get paginated products
                            $sql = "SELECT * FROM shop_products $filter LIMIT $offset, $itemsPerPage";
                            $result = $conn->query($sql);

                            if ($result && $result->num_rows > 0) {
                                while ($product = $result->fetch_assoc()) {
                                    $name = htmlspecialchars($product['name']);
                                    $price = number_format($product['price'], 2);
                                    $image = htmlspecialchars($product['image']);
                                    $id = intval($product['id']);
                                    $category = htmlspecialchars(strtolower($product['category']));

                                    echo <<<HTML
                                    <div class="product-card" data-category="{$category}">
                                        <div class="product-image">
                                            <img src="uploads/{$image}" alt="{$name}" loading="lazy" />
                                        </div>
                                        <div class="product-info">
                                            <h3 class="product-name">{$name}</h3>
                                            <div class="product-price">EUR {$price}</div>
                                            <form method="post" action="add_to_cart.php" class="add-to-cart-form">
                                                <input type="hidden" name="id" value="{$id}">
                                                <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                                            </form>
                                            <a href="product.php?id={$id}" class="view-details-link">View Details</a>
                                        </div>
                                    </div>
                                    HTML;
                                }
                            } else {
                                echo "<p>No products found.</p>";
                            }
                            ?>
                        </div>

                        <!-- Pagination Controls -->
                        <div class="pagination-container">
                            <nav class="pagination" aria-label="Product pagination">
                                <ul class="pagination-list">
                                    <?php if ($currentPage > 1): ?>
                                        <li class="pagination-item">
                                            <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $currentPage - 1])); ?>" class="pagination-link" aria-label="Previous page">
                                                &laquo; Prev
                                            </a>
                                        </li>
                                    <?php endif; ?>

                                    <?php
                                    // Show page numbers
                                    $startPage = max(1, $currentPage - 2);
                                    $endPage = min($totalPages, $currentPage + 2);
                                    
                                    for ($i = $startPage; $i <= $endPage; $i++): 
                                        $isActive = ($i == $currentPage) ? 'active' : '';
                                    ?>
                                        <li class="pagination-item <?php echo $isActive; ?>">
                                            <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $i])); ?>" class="pagination-link">
                                                <?php echo $i; ?>
                                            </a>
                                        </li>
                                    <?php endfor; ?>

                                    <?php if ($currentPage < $totalPages): ?>
                                        <li class="pagination-item">
                                            <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $currentPage + 1])); ?>" class="pagination-link" aria-label="Next page">
                                                Next &raquo;
                                            </a>
                                        </li>
                                    <?php endif; ?>
                                </ul>
                            </nav>
                            <div class="pagination-info">
                                Showing <?php echo ($offset + 1); ?>-<?php echo min($offset + $itemsPerPage, $totalItems); ?> of <?php echo $totalItems; ?> products
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h4>About ShopHub</h4>
                    <ul>
                        <li><a href="#">About Us</a></li>
                        <li><a href="#">Careers</a></li>
                        <li><a href="#">Press</a></li>
                        <li><a href="#">Investor Relations</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Customer Service</h4>
                    <ul>
                        <li><a href="#">Help Center</a></li>
                        <li><a href="#">Contact Us</a></li>
                        <li><a href="#">Returns</a></li>
                        <li><a href="#">Shipping Info</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Policies</h4>
                    <ul>
                        <li><a href="#">Privacy Policy</a></li>
                        <li><a href="#">Terms of Service</a></li>
                        <li><a href="#">Cookie Policy</a></li>
                        <li><a href="#">Accessibility</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Connect With Us</h4>
                    <div class="social-links">
                        <a href="#" aria-label="Facebook"><i class="fab fa-facebook"></i></a>
                        <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                        <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin"></i></a>
                    </div>
                    <div class="newsletter">
                        <h5>Newsletter</h5>
                        <form class="newsletter-form">
                            <input type="email" placeholder="Enter your email" aria-label="Email for newsletter">
                            <button type="submit" aria-label="Subscribe to newsletter">
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 ShopHub. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Overlay for mobile filters -->
    <div class="overlay" id="overlay"></div>

    <script>
    // Enhanced Toast Notification System
    function showToast(message, type = 'success', duration = 3000) {
        const container = document.getElementById('toast-container');
        
        // Create toast element
        const toast = document.createElement('div');
        toast.className = `toast ${type}`;
        toast.setAttribute('role', 'alert');
        toast.setAttribute('aria-live', 'assertive');
        
        // Add message and close button
        toast.innerHTML = `
            <span>${message}</span>
            <button class="toast-close" aria-label="Close notification">&times;</button>
        `;
        
        // Add to container
        container.appendChild(toast);
        
        // Show toast
        setTimeout(() => {
            toast.classList.add('show');
        }, 10);
        
        // Auto-remove after duration
        const timer = setTimeout(() => {
            removeToast(toast);
        }, duration);
        
        // Click to dismiss
        toast.querySelector('.toast-close').addEventListener('click', () => {
            clearTimeout(timer);
            removeToast(toast);
        });
    }

    function removeToast(toast) {
        toast.classList.remove('show');
        setTimeout(() => {
            toast.remove();
        }, 300);
    }

    // Live search functionality
    document.getElementById('searchInput').addEventListener('input', function () {
        const query = this.value.trim();
        
        if (query.length > 1) {
            fetch(`search_products.php?q=${encodeURIComponent(query)}`)
                .then(response => response.text())
                .then(data => {
                    document.getElementById('productsGrid').innerHTML = data;
                });
        } else {
            // Optionally reload default products if query is cleared
            fetch(`search_products.php?q=`)
                .then(response => response.text())
                .then(data => {
                    document.getElementById('productsGrid').innerHTML = data;
                });
        }
    });

    // Add to cart functionality
    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('.add-to-cart-form').forEach(form => {
            form.addEventListener('submit', async (e) => {
                e.preventDefault();

                const formData = new FormData(form);
                try {
                    const response = await fetch(form.action, {
                        method: form.method,
                        body: formData,
                        headers: { 'X-Requested-With': 'XMLHttpRequest' }
                    });

                    const data = await response.json();

                    if (data.success) {
                        // Update cart count
                        const cartCountElem = document.getElementById('cart-count');
                        if (cartCountElem) {
                            cartCountElem.textContent = data.cart_count;
                        }
                        // Show success toast
                        showToast('Product added to cart!', 'success');
                    } else {
                        // Show error toast
                        showToast(data.message || 'Failed to add product to cart.', 'error');
                    }
                } catch (err) {
                    console.error('Add to cart error:', err);
                    showToast('An error occurred. Please try again.', 'error');
                }
            });
        });
    });
    </script>

    <script src="script.js"></script>
</body>
</html>