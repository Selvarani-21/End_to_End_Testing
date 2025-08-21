
<?php 
include 'includes/db.php'; 
include 'includes/functions.php'; 
include 'includes/auth.php'; 

$cart_count = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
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
                    <div class="search-bar">
                        <select class="category-dropdown" aria-label="Select category">
                            <option value="">All Categories</option>
                            <option value="electronics">Electronics</option>
                            <option value="clothing">Clothing</option>
                            <option value="home">Home & Garden</option>
                            <option value="books">Books</option>
                            <option value="sports">Sports</option>
                        </select>
                        <input type="search" placeholder="Search for products..." aria-label="Search products" class="search-input" id="searchInput">
                        <button type="submit" class="search-btn" aria-label="Search">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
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
                <li><a href="#" class="mobile-nav-link">Electronics</a></li>
                <li><a href="#" class="mobile-nav-link">Clothing</a></li>
                <li><a href="#" class="mobile-nav-link">Home & Garden</a></li>
                <li><a href="#" class="mobile-nav-link">Books</a></li>
                <li><a href="#" class="mobile-nav-link">Sports</a></li>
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
                                <p>On orders over $50</p>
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
                                <label class="filter-option">
                                    <input type="checkbox" value="electronics" class="category-filter">
                                    <span class="checkmark"></span>
                                    Electronics
                                </label>
                                <label class="filter-option">
                                    <input type="checkbox" value="clothing" class="category-filter">
                                    <span class="checkmark"></span>
                                    Clothing
                                </label>
                                <label class="filter-option">
                                    <input type="checkbox" value="home" class="category-filter">
                                    <span class="checkmark"></span>
                                    Home & Garden
                                </label>
                                <label class="filter-option">
                                    <input type="checkbox" value="books" class="category-filter">
                                    <span class="checkmark"></span>
                                    Books
                                </label>
                            </div>
                        </div>

                        <div class="filter-group">
                            <h4>Price Range</h4>
                            <div class="price-range">
                                <input type="range" id="priceRange" min="0" max="1000" value="500" class="price-slider">
                                <div class="price-display">
                                    <span>$0</span>
                                    <span id="priceValue">$500</span>
                                </div>
                            </div>
                        </div>

                        <div class="filter-group">
                            <h4>Brand</h4>
                            <div class="filter-options">
                                <label class="filter-option">
                                    <input type="checkbox" value="apple" class="brand-filter">
                                    <span class="checkmark"></span>
                                    Apple
                                </label>
                                <label class="filter-option">
                                    <input type="checkbox" value="samsung" class="brand-filter">
                                    <span class="checkmark"></span>
                                    Samsung
                                </label>
                                <label class="filter-option">
                                    <input type="checkbox" value="nike" class="brand-filter">
                                    <span class="checkmark"></span>
                                    Nike
                                </label>
                                <label class="filter-option">
                                    <input type="checkbox" value="adidas" class="brand-filter">
                                    <span class="checkmark"></span>
                                    Adidas
                                </label>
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
                            <!-- Products will be dynamically loaded here -->
                             <div class="products-grid" id="productsGrid">
    <?php
    // Example: fetch products from DB - adjust table/column names as needed
    $sql = "SELECT * FROM products LIMIT 20"; // add filters/order if you want
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        while ($product = $result->fetch_assoc()) {
            // Sanitize output for safety
            $name = htmlspecialchars($product['name']);
            $price = number_format($product['price'], 2);
            $image = htmlspecialchars($product['image']); // assuming stored image filename
            $id = intval($product['id']);

            echo <<<HTML
            <div class="product-card">
                <div class="product-image">
                    <img src="uploads/{$image}" alt="{$name}" loading="lazy" />
                    <div class="product-hover-icons">
                        <button class="quick-view-btn" aria-label="Quick view of {$name}">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button class="wishlist-btn" aria-label="Add {$name} to wishlist">
                            <i class="fas fa-heart"></i>
                        </button>
                    </div>
                </div>
                <div class="product-info">
                    <h3 class="product-name">{$name}</h3>
                    <div class="product-rating" aria-label="4 out of 5 stars">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
                    </div>
                    <div class="product-price">EUR {$price}</div>
                    <form method="post" action="add_to_cart.php" class="add-to-cart-form">
                        <input type="hidden" name="id" value="{$id}">
                        <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                    </form>
                </div>
            </div>
            HTML;
        }
    } else {
        echo "<p>No products found.</p>";
    }
    ?>
</div>

                        </div>

                        <div class="load-more-container">
                            <button class="load-more-btn" id="loadMoreBtn">Load More Products</button>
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
        <!-- Add this at the bottom of your body (before script.js) -->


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

// Example usage:
// showToast('Product added to cart!', 'success');
// showToast('Failed to add product', 'error');
// showToast('Only 3 items left', 'warning');
</script>

    </footer>

    <!-- Overlay for mobile filters -->
    <div class="overlay" id="overlay"></div>
    <script>document.addEventListener('DOMContentLoaded', () => {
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