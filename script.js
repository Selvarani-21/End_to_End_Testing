// DOM Elements
const mobileMenuToggle = document.getElementById('mobileMenuToggle');
const mobileMenu = document.getElementById('mobileMenu');
const overlay = document.getElementById('overlay');
const filtersToggle = document.getElementById('filtersToggle');
const filtersSidebar = document.getElementById('filtersSidebar');
const closeFilters = document.getElementById('closeFilters');
const searchInput = document.getElementById('searchInput');
const searchSuggestions = document.getElementById('searchSuggestions');
const cartBadge = document.getElementById('cartBadge');
const productsGrid = document.getElementById('productsGrid');
const loadMoreBtn = document.getElementById('loadMoreBtn');
const priceRange = document.getElementById('priceRange');
const priceValue = document.getElementById('priceValue');
const carouselSlides = document.getElementById('carouselSlides');
const prevBtn = document.getElementById('prevBtn');
const nextBtn = document.getElementById('nextBtn');
const carouselIndicators = document.getElementById('carouselIndicators');

// State
let currentSlide = 0;
let cartCount = 0;
let productsLoaded = 0;
const productsPerPage = 12;

// Initialize the application
document.addEventListener('DOMContentLoaded', function() {
    initializeApp();
});

function initializeApp() {
    setupEventListeners();
    loadInitialProducts();
    initializeCarousel();
    updateCartBadge();
}

function setupEventListeners() {
    // Mobile menu toggle
    mobileMenuToggle?.addEventListener('click', toggleMobileMenu);
    overlay?.addEventListener('click', closeAllMenus);
    
    // Filters toggle
    filtersToggle?.addEventListener('click', toggleFilters);
    closeFilters?.addEventListener('click', closeFiltersMenu);
    
    // Search functionality
    searchInput?.addEventListener('input', handleSearch);
    searchInput?.addEventListener('focus', showSearchSuggestions);
    document?.addEventListener('click', hideSearchSuggestions);
    
    // Price range slider
    priceRange?.addEventListener('input', updatePriceDisplay);
    
    // Carousel controls
    prevBtn?.addEventListener('click', () => changeSlide(-1));
    nextBtn?.addEventListener('click', () => changeSlide(1));
    
    // Carousel indicators
    const indicators = document.querySelectorAll('.indicator');
    indicators.forEach((indicator, index) => {
        indicator.addEventListener('click', () => goToSlide(index));
    });
    
    // Load more products
    loadMoreBtn?.addEventListener('click', loadMoreProducts);
    
    // Filter event listeners
    document.querySelectorAll('.category-filter, .brand-filter').forEach(filter => {
        filter.addEventListener('change', applyFilters);
    });
    
    // Clear filters
    document.querySelector('.clear-filters')?.addEventListener('click', clearAllFilters);
    
    // Sticky header on scroll
    window.addEventListener('scroll', handleScroll);
    
    // Auto-play carousel
    setInterval(autoPlayCarousel, 5000);
}

// Mobile Menu Functions
function toggleMobileMenu() {
    const isActive = mobileMenu.classList.contains('active');
    
    if (isActive) {
        closeMobileMenu();
    } else {
        openMobileMenu();
    }
}

function openMobileMenu() {
    mobileMenu.classList.add('active');
    mobileMenuToggle.classList.add('active');
    overlay.classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeMobileMenu() {
    mobileMenu.classList.remove('active');
    mobileMenuToggle.classList.remove('active');
    overlay.classList.remove('active');
    document.body.style.overflow = '';
}

// Filters Functions
function toggleFilters() {
    const isActive = filtersSidebar.classList.contains('active');
    
    if (isActive) {
        closeFiltersMenu();
    } else {
        openFiltersMenu();
    }
}

function openFiltersMenu() {
    filtersSidebar.classList.add('active');
    overlay.classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeFiltersMenu() {
    filtersSidebar.classList.remove('active');
    overlay.classList.remove('active');
    document.body.style.overflow = '';
}

function closeAllMenus() {
    closeMobileMenu();
    closeFiltersMenu();
}

// Search Functions
function handleSearch(event) {
    const query = event.target.value.toLowerCase().trim();
    
    if (query.length > 0) {
        const filteredSuggestions = searchSuggestions_data.filter(suggestion => 
            suggestion.toLowerCase().includes(query)
        );
        
        displaySearchSuggestions(filteredSuggestions);
    } else {
        hideSearchSuggestions();
    }
}

function displaySearchSuggestions(suggestions) {
    if (suggestions.length === 0) {
        searchSuggestions.style.display = 'none';
        return;
    }
    
    const suggestionHTML = suggestions.map(suggestion => 
        `<div class="suggestion-item" onclick="selectSuggestion('${suggestion}')">${suggestion}</div>`
    ).join('');
    
    searchSuggestions.innerHTML = suggestionHTML;
    searchSuggestions.classList.add('active');
}

function selectSuggestion(suggestion) {
    searchInput.value = suggestion;
    hideSearchSuggestions();
    // Here you would typically trigger a search
    console.log('Searching for:', suggestion);
}

function showSearchSuggestions() {
    if (searchInput.value.trim().length > 0) {
        searchSuggestions.classList.add('active');
    }
}

function hideSearchSuggestions(event) {
    if (!event || !searchSuggestions.contains(event.target) && event.target !== searchInput) {
        searchSuggestions.classList.remove('active');
    }
}

// Price Range Functions
function updatePriceDisplay() {
    const value = priceRange.value;
    priceValue.textContent = `$${value}`;
    applyFilters();
}

// Carousel Functions
function initializeCarousel() {
    updateCarouselPosition();
}

function changeSlide(direction) {
    const totalSlides = document.querySelectorAll('.carousel-slide').length;
    currentSlide += direction;
    
    if (currentSlide >= totalSlides) {
        currentSlide = 0;
    } else if (currentSlide < 0) {
        currentSlide = totalSlides - 1;
    }
    
    updateCarouselPosition();
    updateCarouselIndicators();
}

function goToSlide(index) {
    currentSlide = index;
    updateCarouselPosition();
    updateCarouselIndicators();
}

function updateCarouselPosition() {
    const translateX = -currentSlide * 100;
    carouselSlides.style.transform = `translateX(${translateX}%)`;
}

function updateCarouselIndicators() {
    const indicators = document.querySelectorAll('.indicator');
    indicators.forEach((indicator, index) => {
        indicator.classList.toggle('active', index === currentSlide);
    });
}

function autoPlayCarousel() {
    changeSlide(1);
}

// Product Functions
function loadInitialProducts() {
    const initialProducts = sampleProducts.slice(0, productsPerPage);
    displayProducts(initialProducts);
    productsLoaded = productsPerPage;
    
    if (productsLoaded >= sampleProducts.length) {
        loadMoreBtn.style.display = 'none';
    }
}

function loadMoreProducts() {
    const nextProducts = sampleProducts.slice(productsLoaded, productsLoaded + productsPerPage);
    displayProducts(nextProducts, true);
    productsLoaded += nextProducts.length;
    
    if (productsLoaded >= sampleProducts.length) {
        loadMoreBtn.style.display = 'none';
    }
}

function displayProducts(products, append = false) {
    const productHTML = products.map(product => createProductCard(product)).join('');
    
    if (append) {
        productsGrid.innerHTML += productHTML;
    } else {
        productsGrid.innerHTML = productHTML;
    }
    
    // Add fade-in animation to new products
    const newProducts = productsGrid.querySelectorAll('.product-card');
    newProducts.forEach((product, index) => {
        setTimeout(() => {
            product.classList.add('fade-in');
        }, index * 100);
    });
}

function createProductCard(product) {
    const stars = generateStarRating(product.rating);
    const priceHTML = product.originalPrice 
        ? `<span class="current-price">$${product.price}</span>
           <span class="original-price">$${product.originalPrice}</span>
           ${product.discount ? `<span class="discount">${product.discount} OFF</span>` : ''}`
        : `<span class="current-price">$${product.price}</span>`;
    
    return `
        <div class="product-card" data-category="${product.category.toLowerCase()}" data-price="${product.price}">
            <div class="product-image">
                <div class="product-placeholder">
                    <i class="fas fa-image"></i>
                </div>
                <div class="product-actions">
                    <button class="action-btn" aria-label="Add to wishlist">
                        <i class="fas fa-heart"></i>
                    </button>
                    <button class="action-btn" aria-label="Quick view">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
            </div>
            <div class="product-info">
                <div class="product-category">${product.category}</div>
                <h3 class="product-name">${product.name}</h3>
                <div class="product-rating">
                    <div class="stars">${stars}</div>
                    <span class="rating-text">(${product.reviews})</span>
                </div>
                <div class="product-price">
                    ${priceHTML}
                </div>
                <button class="add-to-cart" onclick="addToCart(${product.id})">
                    Add to Cart
                </button>
            </div>
        </div>
    `;
}

function generateStarRating(rating) {
    const fullStars = Math.floor(rating);
    const hasHalfStar = rating % 1 !== 0;
    const emptyStars = 5 - fullStars - (hasHalfStar ? 1 : 0);
    
    let stars = '';
    
    // Full stars
    for (let i = 0; i < fullStars; i++) {
        stars += '<i class="fas fa-star star"></i>';
    }
    
    // Half star
    if (hasHalfStar) {
        stars += '<i class="fas fa-star-half-alt star"></i>';
    }
    
    // Empty stars
    for (let i = 0; i < emptyStars; i++) {
        stars += '<i class="far fa-star star empty"></i>';
    }
    
    return stars;
}

// Cart Functions
function addToCart(productId) {
    cartCount++;
    updateCartBadge();
    
    // Show success feedback
    const product = sampleProducts.find(p => p.id === productId);
    showNotification(`${product.name} added to cart!`);
}

function updateCartBadge() {
    if (cartBadge) {
        cartBadge.textContent = cartCount;
        cartBadge.style.display = cartCount > 0 ? 'flex' : 'none';
    }
}

// Filter Functions
function applyFilters() {
    const categoryFilters = Array.from(document.querySelectorAll('.category-filter:checked')).map(f => f.value);
    const brandFilters = Array.from(document.querySelectorAll('.brand-filter:checked')).map(f => f.value);
    const maxPrice = parseInt(priceRange.value);
    
    let filteredProducts = sampleProducts;
    
    // Apply category filter
    if (categoryFilters.length > 0) {
        filteredProducts = filteredProducts.filter(product => 
            categoryFilters.includes(product.category.toLowerCase())
        );
    }
    
    // Apply price filter
    filteredProducts = filteredProducts.filter(product => product.price <= maxPrice);
    
    displayProducts(filteredProducts);
    
    // Hide load more button when filters are active
    loadMoreBtn.style.display = 'none';
}

function clearAllFilters() {
    // Reset all checkboxes
    document.querySelectorAll('.category-filter, .brand-filter').forEach(filter => {
        filter.checked = false;
    });
    
    // Reset price slider
    priceRange.value = 500;
    updatePriceDisplay();
    
    // Reload all products
    loadInitialProducts();
}

// Scroll Functions
function handleScroll() {
    const header = document.getElementById('header');
    if (window.scrollY > 100) {
        header.style.boxShadow = '0 4px 20px rgba(0, 0, 0, 0.15)';
    } else {
        header.style.boxShadow = '0 2px 10px rgba(0, 0, 0, 0.1)';
    }
}

// Utility Functions
function showNotification(message) {
    // Create notification element
    const notification = document.createElement('div');
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: #2563eb;
        color: white;
        padding: 1rem 1.5rem;
        border-radius: 8px;
        z-index: 10000;
        animation: slideInRight 0.3s ease-out;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    `;
    notification.textContent = message;
    
    document.body.appendChild(notification);
    
    // Remove notification after 3 seconds
    setTimeout(() => {
        notification.style.animation = 'slideInRight 0.3s ease-out reverse';
        setTimeout(() => {
            document.body.removeChild(notification);
        }, 300);
    }, 3000);
}

// Newsletter subscription
document.querySelector('.newsletter-form')?.addEventListener('submit', function(e) {
    e.preventDefault();
    const email = this.querySelector('input[type="email"]').value;
    if (email) {
        showNotification('Thank you for subscribing to our newsletter!');
        this.querySelector('input[type="email"]').value = '';
    }
});

// Keyboard accessibility
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeAllMenus();
        hideSearchSuggestions();
    }
});

// Touch/swipe support for carousel on mobile
let touchStartX = 0;
let touchEndX = 0;

carouselSlides?.addEventListener('touchstart', function(e) {
    touchStartX = e.changedTouches[0].screenX;
});

carouselSlides?.addEventListener('touchend', function(e) {
    touchEndX = e.changedTouches[0].screenX;
    handleSwipe();
});

function handleSwipe() {
    const swipeThreshold = 50;
    const swipeDistance = touchEndX - touchStartX;
    
    if (Math.abs(swipeDistance) > swipeThreshold) {
        if (swipeDistance > 0) {
            changeSlide(-1); // Swipe right, go to previous slide
        } else {
            changeSlide(1); // Swipe left, go to next slide
        }
    }
}

// Intersection Observer for product animations
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.animation = 'fadeIn 0.6s ease-out forwards';
        }
    });
}, observerOptions);

// Observe product cards when they're added
function observeProducts() {
    const productCards = document.querySelectorAll('.product-card');
    productCards.forEach(card => {
        observer.observe(card);
    });
}

// Call observeProducts after loading products
const originalDisplayProducts = displayProducts;
displayProducts = function(products, append = false) {
    originalDisplayProducts(products, append);
    setTimeout(observeProducts, 100);
};