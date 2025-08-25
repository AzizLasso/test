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

$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['product_id']) || !is_numeric($input['product_id'])) {
    echo json_encode(['success' => false, 'error' => 'Invalid product ID']);
    exit();
}

$product_id = intval($input['product_id']);
$quantity = isset($input['quantity']) ? intval($input['quantity']) : 1;

if ($quantity <= 0) {
    echo json_encode(['success' => false, 'error' => 'Invalid quantity']);
    exit();
}

// Check if product exists and is active
$product = getProductById($conn, $product_id);
if (!$product || !$product['is_active']) {
    echo json_encode(['success' => false, 'error' => 'Product not found']);
    exit();
}

// Check stock availability
if ($product['stock'] < $quantity) {
    echo json_encode(['success' => false, 'error' => 'Insufficient stock']);
    exit();
}

$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
$session_id = getSessionId();

try {
    // Check if item already exists in cart
    if ($user_id) {
        $existing_query = "SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ?";
        $existing = getRow($conn, $existing_query, [$user_id, $product_id], 'ii');
    } else {
        $existing_query = "SELECT id, quantity FROM cart WHERE session_id = ? AND product_id = ?";
        $existing = getRow($conn, $existing_query, [$session_id, $product_id], 'si');
    }

    if ($existing) {
        // Update existing cart item
        $new_quantity = $existing['quantity'] + $quantity;
        
        // Check if new quantity exceeds stock
        if ($new_quantity > $product['stock']) {
            echo json_encode(['success' => false, 'error' => 'Not enough stock available']);
            exit();
        }
        
        $update_query = "UPDATE cart SET quantity = ?, updated_at = NOW() WHERE id = ?";
        $result = executeQuery($conn, $update_query, [$new_quantity, $existing['id']], 'ii');
    } else {
        // Add new cart item
        if ($user_id) {
            $insert_query = "INSERT INTO cart (user_id, product_id, quantity, created_at) VALUES (?, ?, ?, NOW())";
            $result = executeQuery($conn, $insert_query, [$user_id, $product_id, $quantity], 'iii');
        } else {
            $insert_query = "INSERT INTO cart (session_id, product_id, quantity, created_at) VALUES (?, ?, ?, NOW())";
            $result = executeQuery($conn, $insert_query, [$session_id, $product_id, $quantity], 'sii');
        }
    }

    if ($result) {
        // Get updated cart count
        $cart_count = getCartCount($conn, $user_id, $session_id);
        echo json_encode([
            'success' => true, 
            'message' => 'Product added to cart',
            'cart_count' => $cart_count
        ]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Failed to add product to cart']);
    }

} catch (Exception $e) {
    error_log("Add to cart error: " . $e->getMessage());
    echo json_encode(['success' => false, 'error' => 'Database error']);
}
?>
