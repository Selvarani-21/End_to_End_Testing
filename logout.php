<?php
session_start();
session_destroy();

// Redirect to login page or homepage
header("Location: index.php");
exit();
?>
