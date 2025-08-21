
<?php
function getCategories($conn) {
    return $conn->query("SELECT * FROM categories");
}
?>
