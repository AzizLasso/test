<?php
require_once 'config.php';
require_once 'db.php';
require_once 'functions.php';

header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['count' => 0]);
    exit();
}

$user_id = $_SESSION['user_id'];

try {
    $count = getWishlistCount($conn, $user_id);
    echo json_encode(['count' => $count]);
} catch (Exception $e) {
    error_log("Get wishlist count error: " . $e->getMessage());
    echo json_encode(['count' => 0]);
}
?>
