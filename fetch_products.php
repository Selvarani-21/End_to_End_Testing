<?php
include "includes/db.php";

$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$limit = 12;
$offset = ($page - 1) * $limit;

// Filter and sort
$filter = '';
$sort = '';
$categories = isset($_GET['categories']) ? explode(',', $_GET['categories']) : [];
$sort_option = $_GET['sort'] ?? '';

if (!empty($categories)) {
    $escaped = array_map(fn($cat) => "'" . $conn->real_escape_string($cat) . "'", $categories);
    $filter = "WHERE category IN (" . implode(",", $escaped) . ")";
}

switch ($sort_option) {
    case 'price-low':
        $sort = "ORDER BY price ASC";
        break;
    case 'price-high':
        $sort = "ORDER BY price DESC";
        break;
    case 'rating':
        $sort = "ORDER BY rating DESC";
        break;
    default:
        $sort = "ORDER BY id DESC"; // Default latest
}

// Get total products count
$count_sql = "SELECT COUNT(*) as total FROM products $filter";
$total_result = $conn->query($count_sql);
$total = $total_result->fetch_assoc()['total'] ?? 0;
$total_pages = ceil($total / $limit);

// Get products
$sql = "SELECT * FROM products $filter $sort LIMIT $limit OFFSET $offset";
$result = $conn->query($sql);

$output = '';
if ($result && $result->num_rows > 0) {
    while ($product = $result->fetch_assoc()) {
        $id = $product['id'];
        $name = htmlspecialchars($product['name']);
        $price = number_format($product['price'], 2);
        $image = htmlspecialchars($product['image']);
        $category = htmlspecialchars(strtolower($product['category']));

        $output .= <<<HTML
        <div class="product-card" data-category="$category">
            <div class="product-image">
                <img src="uploads/$image" alt="$name" loading="lazy" />
            </div>
            <div class="product-info">
                <h3 class="product-name">$name</h3>
                <div class="product-price">EUR $price</div>
                <form method="post" action="add_to_cart.php" class="add-to-cart-form">
                    <input type="hidden" name="id" value="$id">
                    <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                </form>
                <a href="product.php?id=$id" class="view-details-link">View Details</a>
            </div>
        </div>
        HTML;
    }
} else {
    $output .= "<p>No products found.</p>";
}

// Pagination UI
$pagination = '<div class="pagination">';

if ($page > 1) {
    $pagination .= "<button class='page-btn' onclick='goToPage(1)'>&laquo;</button>";
}

$range = 2;
$start = max(1, $page - $range);
$end = min($total_pages, $page + $range);

if ($start > 1) {
    $pagination .= "<button class='page-btn' onclick='goToPage(1)'>1</button>";
    if ($start > 2) $pagination .= "<span class='dots'>...</span>";
}

for ($i = $start; $i <= $end; $i++) {
    $active = ($i == $page) ? 'active' : '';
    $pagination .= "<button class='page-btn $active' onclick='goToPage($i)'>$i</button>";
}

if ($end < $total_pages) {
    if ($end < $total_pages - 1) $pagination .= "<span class='dots'>...</span>";
    $pagination .= "<button class='page-btn' onclick='goToPage($total_pages)'>$total_pages</button>";
}

if ($page < $total_pages) {
    $pagination .= "<button class='page-btn' onclick='goToPage(" . ($page + 1) . ")'>&raquo;</button>";
}

$pagination .= '</div>';

// Output: product cards + pagination split by token
echo $output . '<!--SPLIT-->' . $pagination;
