<?php
require_once 'config.php';
require_once 'db.php';
require_once 'functions.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
    exit();
}

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'login_required']);
    exit();
}

$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['product_id']) || !is_numeric($input['product_id'])) {
    echo json_encode(['success' => false, 'error' => 'Invalid product ID']);
    exit();
}

$product_id = intval($input['product_id']);
$user_id = $_SESSION['user_id'];

// Check if product exists and is active
$product = getProductById($conn, $product_id);
if (!$product || !$product['is_active']) {
    echo json_encode(['success' => false, 'error' => 'Product not found']);
    exit();
}

try {
    // Check if item already exists in wishlist
    $existing_query = "SELECT id FROM wishlist WHERE user_id = ? AND product_id = ?";
    $existing = getRow($conn, $existing_query, [$user_id, $product_id], 'ii');

    if ($existing) {
        echo json_encode(['success' => false, 'error' => 'Product already in wishlist']);
        exit();
    }

    // Add to wishlist
    $insert_query = "INSERT INTO wishlist (user_id, product_id, created_at) VALUES (?, ?, NOW())";
    $result = executeQuery($conn, $insert_query, [$user_id, $product_id], 'ii');

    if ($result) {
        // Get updated wishlist count
        $wishlist_count = getWishlistCount($conn, $user_id);
        echo json_encode([
            'success' => true, 
            'message' => 'Product added to wishlist',
            'wishlist_count' => $wishlist_count
        ]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Failed to add product to wishlist']);
    }

} catch (Exception $e) {
    error_log("Add to wishlist error: " . $e->getMessage());
    echo json_encode(['success' => false, 'error' => 'Database error']);
}
?>
