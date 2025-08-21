// Admin Portal JavaScript

// Global variables
let products = JSON.parse(localStorage.getItem('adminProducts')) || [];
let categories = JSON.parse(localStorage.getItem('adminCategories')) || [
    { id: 1, name: 'Electronics', icon: 'fas fa-laptop', description: 'Electronic devices and gadgets' },
    { id: 2, name: 'Clothing', icon: 'fas fa-tshirt', description: 'Fashion and apparel' },
    { id: 3, name: 'Home & Garden', icon: 'fas fa-home', description: 'Home improvement and garden items' },
    { id: 4, name: 'Books', icon: 'fas fa-book', description: 'Books and literature' },
    { id: 5, name: 'Sports', icon: 'fas fa-futbol', description: 'Sports and fitness equipment' }
];

// Initialize admin portal
document.addEventListener('DOMContentLoaded', function() {
    initializeAdmin();
});

function initializeAdmin() {
    // Login form handler
    document.getElementById('loginForm').addEventListener('submit', handleLogin);
    
    // Navigation handlers
    document.querySelectorAll('.nav-btn').forEach(btn => {
        btn.addEventListener('click', (e) => {
            const section = e.currentTarget.getAttribute('data-section');
            switchSection(section);
        });
    });

    // Form handlers
    document.getElementById('productForm').addEventListener('submit', handleAddProduct);
    document.getElementById('categoryForm').addEventListener('submit', handleAddCategory);

    // Mobile menu toggle
    document.getElementById('mobileMenuToggle').addEventListener('click', toggleMobileMenu);

    // Load initial data
    loadCategories();
    loadProducts();
    updateStats();
}

// Authentication
async function handleLogin(e) {
    e.preventDefault();
    const username = document.getElementById('username').value;
    const password = document.getElementById('password').value;

    const response = await fetch('login.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: new URLSearchParams({ username, password })
    });
    const result = await response.json();

    if (result.success) {
        document.getElementById('loginScreen').style.display = 'none';
        document.getElementById('adminDashboard').style.display = 'block';
        showNotification('Login successful!', 'success');
        loadCategories();
        loadProducts();
    } else {
        showNotification(result.message, 'error');
    }
}


function logout() {
    document.getElementById('loginScreen').style.display = 'flex';
    document.getElementById('adminDashboard').style.display = 'none';
    document.getElementById('loginForm').reset();
}

// Navigation
function switchSection(sectionName) {
    // Hide all sections
    document.querySelectorAll('.admin-section').forEach(section => {
        section.classList.remove('active');
    });

    // Remove active class from nav buttons
    document.querySelectorAll('.nav-btn').forEach(btn => {
        btn.classList.remove('active');
    });

    // Show target section
    document.getElementById(`${sectionName}Section`).classList.add('active');
    document.querySelector(`[data-section="${sectionName}"]`).classList.add('active');

    // Hide any open forms
    hideAddProductForm();
    hideAddCategoryForm();
}

function toggleMobileMenu() {
    const adminNav = document.querySelector('.admin-nav');
    adminNav.classList.toggle('mobile-open');
}

// Product Management
function showAddProductForm() {
    document.getElementById('addProductForm').style.display = 'block';
    populateCategoryDropdown();
}

function hideAddProductForm() {
    document.getElementById('addProductForm').style.display = 'none';
    document.getElementById('productForm').reset();
}

function populateCategoryDropdown() {
    const select = document.getElementById('productCategory');
    select.innerHTML = '<option value="">Select Category</option>';
    
    categories.forEach(category => {
        const option = document.createElement('option');
        option.value = category.id;
        option.textContent = category.name;
        select.appendChild(option);
    });
}

function handleAddProduct(e) {
    e.preventDefault();

    const formData = new FormData();
    formData.append("name", document.getElementById("productName").value);
    formData.append("price", document.getElementById("productPrice").value);
    formData.append("stock", document.getElementById("productStock").value);
    formData.append("category", document.getElementById("productCategory").value);
    formData.append("description", document.getElementById("productDescription").value);
    formData.append("image", document.getElementById("productImage").value || 'https://via.placeholder.com/200x200?text=Product');

    fetch("save_product.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.json())
    .then(response => {
        if (response.success) {
            loadProducts();
            hideAddProductForm();
            showNotification("Product added successfully!", "success");
        }
    });
}


function loadProducts() {
    fetch('get_products.php')
    .then(res => res.json())
    .then(products => {
        const tbody = document.getElementById('productsTableBody');
        tbody.innerHTML = '';
        products.forEach(product => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td><img src="${product.image}" alt="${product.name}" class="product-thumb"></td>
                <td>${product.name}</td>
                <td>${product.category_name}</td>
                <td>EUR ${parseFloat(product.price).toFixed(2)}</td>
                <td>${product.stock}</td>
                <td>
                    <div class="action-buttons">
                        <button class="edit-btn" onclick="editProduct(${product.id})"><i class="fas fa-edit"></i></button>
                        <button class="delete-btn" onclick="deleteProduct(${product.id})"><i class="fas fa-trash"></i></button>
                    </div>
                </td>`;
            tbody.appendChild(row);
        });
        document.getElementById('totalProducts').textContent = products.length;
    });
}


function deleteProduct(productId) {
    if (confirm('Are you sure you want to delete this product?')) {
        products = products.filter(p => p.id !== productId);
        localStorage.setItem('adminProducts', JSON.stringify(products));
        loadProducts();
        updateStats();
        showNotification('Product deleted successfully!', 'success');
    }
}

function editProduct(productId) {
    // For demo purposes, just show notification
    showNotification('Edit functionality would be implemented here', 'info');
}

// Category Management
function handleAddCategory(e) {
    e.preventDefault();

    const formData = new FormData();
    formData.append("name", document.getElementById("categoryName").value);
    formData.append("icon", document.getElementById("categoryIcon").value);
    formData.append("description", document.getElementById("categoryDescription").value);

    fetch("save_category.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.json())
    .then(response => {
        if (response.success) {
            loadCategories();
            hideAddCategoryForm();
            showNotification("Category added successfully!", "success");
        }
    });
}


function loadCategories() {
    fetch('get_categories.php')
    .then(res => res.json())
    .then(categories => {
        const grid = document.getElementById('categoriesGrid');
        const select = document.getElementById('productCategory');
        grid.innerHTML = '';
        select.innerHTML = '<option value="">Select Category</option>';

        categories.forEach(category => {
            // Dropdown
            const option = document.createElement('option');
            option.value = category.id;
            option.textContent = category.name;
            select.appendChild(option);

            // Category card
            const categoryCard = document.createElement('div');
            categoryCard.className = 'category-card';
            categoryCard.innerHTML = `
                <div class="category-icon">
                    <i class="fas fa-tags"></i>
                </div>
                <div class="category-content">
                    <h3>${category.name}</h3>
                    <p>${category.description || 'No description'}</p>
                </div>`;
            grid.appendChild(categoryCard);
        });

        document.getElementById('totalCategories').textContent = categories.length;
    });
}


function deleteCategory(categoryId) {
    // Check if any products use this category
    const productsInCategory = products.filter(p => p.category == categoryId);
    
    if (productsInCategory.length > 0) {
        showNotification('Cannot delete category with existing products!', 'error');
        return;
    }

    if (confirm('Are you sure you want to delete this category?')) {
        categories = categories.filter(c => c.id !== categoryId);
        localStorage.setItem('adminCategories', JSON.stringify(categories));
        loadCategories();
        updateStats();
        showNotification('Category deleted successfully!', 'success');
    }
}

function editCategory(categoryId) {
    // For demo purposes, just show notification
    showNotification('Edit functionality would be implemented here', 'info');
}

// Statistics
function updateStats() {
    document.getElementById('totalProducts').textContent = products.length;
    document.getElementById('totalCategories').textContent = categories.length;
}

// Notification System
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `admin-notification ${type}`;
    
    const icon = type === 'success' ? 'check-circle' : 
                 type === 'error' ? 'exclamation-circle' : 
                 'info-circle';
    
    notification.innerHTML = `
        <i class="fas fa-${icon}"></i>
        <span>${message}</span>
    `;
    
    document.body.appendChild(notification);
    
    // Trigger animation
    setTimeout(() => notification.classList.add('show'), 10);
    
    // Remove notification
    setTimeout(() => {
        notification.classList.remove('show');
        setTimeout(() => document.body.removeChild(notification), 300);
    }, 3000);
}

// Window resize handler
window.addEventListener('resize', function() {
    if (window.innerWidth > 768) {
        document.querySelector('.admin-nav').classList.remove('mobile-open');
    }
});

// Close mobile menu when clicking outside
document.addEventListener('click', function(e) {
    const mobileMenu = document.querySelector('.admin-nav');
    const toggleBtn = document.getElementById('mobileMenuToggle');
    
    if (!mobileMenu.contains(e.target) && !toggleBtn.contains(e.target)) {
        mobileMenu.classList.remove('mobile-open');
    }
});