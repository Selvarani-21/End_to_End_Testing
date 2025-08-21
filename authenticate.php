<?php
session_start();
include 'includes/db.php';

$email = trim($_POST['email']);
$password = $_POST['password'];

// Fetch user by email
$stmt = $conn->prepare("SELECT u.*, r.name AS role_name 
                        FROM users u 
                        LEFT JOIN roles r ON u.role_id = r.id 
                        WHERE u.email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($user && password_verify($password, $user['password'])) {
    // Store session data
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_name'] = $user['name'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['branch_id'] = $user['branch_id'];

    header("Location: index.php");
    exit;
} else {
    header("Location: login.php?error=Invalid email or password");
    exit;
}
