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

try {
    // Remove from wishlist
    $delete_query = "DELETE FROM wishlist WHERE user_id = ? AND product_id = ?";
    $result = executeQuery($conn, $delete_query, [$user_id, $product_id], 'ii');

    if ($result) {
        // Get updated wishlist count
        $wishlist_count = getWishlistCount($conn, $user_id);
        echo json_encode([
            'success' => true, 
            'message' => 'Product removed from wishlist',
            'wishlist_count' => $wishlist_count
        ]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Failed to remove product from wishlist']);
    }

} catch (Exception $e) {
    error_log("Remove from wishlist error: " . $e->getMessage());
    echo json_encode(['success' => false, 'error' => 'Database error']);
}
?>
