<?php
// Mme Daoued Patisserie - Helper Functions
// Created: 2025-08-24

require_once 'config.php';
require_once 'db.php';

// Product Functions
function getProductById($conn, $id) {
    $sql = "SELECT p.*, c.name as category_name, c.slug as category_slug 
            FROM products p 
            INNER JOIN categories c ON p.category_id = c.id 
            WHERE p.id = ? AND p.is_active = 1";
    return getRow($conn, $sql, [$id], 'i');
}

function getProductsByCategory($conn, $category_slug, $limit = null) {
    $sql = "SELECT p.*, c.name as category_name, c.slug as category_slug 
            FROM products p 
            INNER JOIN categories c ON p.category_id = c.id 
            WHERE c.slug = ? AND p.is_active = 1 
            ORDER BY p.created_at DESC";
    
    if ($limit) {
        $sql .= " LIMIT " . intval($limit);
    }
    
    return getRows($conn, $sql, [$category_slug], 's');
}

function getFeaturedProducts($conn, $limit = 6) {
    $sql = "SELECT p.*, c.name as category_name, c.slug as category_slug 
            FROM products p 
            INNER JOIN categories c ON p.category_id = c.id 
            WHERE p.is_active = 1 
            ORDER BY p.created_at DESC 
            LIMIT ?";
    return getRows($conn, $sql, [$limit], 'i');
}

function searchProducts($conn, $query, $limit = null) {
    $searchTerm = '%' . $query . '%';
    $sql = "SELECT p.*, c.name as category_name, c.slug as category_slug 
            FROM products p 
            INNER JOIN categories c ON p.category_id = c.id 
            WHERE (p.name LIKE ? OR p.description LIKE ? OR c.name LIKE ?) 
            AND p.is_active = 1 
            ORDER BY p.created_at DESC";
    
    if ($limit) {
        $sql .= " LIMIT " . intval($limit);
    }
    
    return getRows($conn, $sql, [$searchTerm, $searchTerm, $searchTerm], 'sss');
}

// Category Functions
function getAllCategories($conn) {
    $sql = "SELECT * FROM categories ORDER BY name";
    return getRows($conn, $sql);
}

function getCategoryBySlug($conn, $slug) {
    $sql = "SELECT * FROM categories WHERE slug = ?";
    return getRow($conn, $sql, [$slug], 's');
}

// Cart Functions
function getCartItems($conn, $session_id, $user_id = null) {
    if ($user_id) {
        $sql = "SELECT c.*, p.name, p.price, p.image, p.stock 
                FROM cart c 
                INNER JOIN products p ON c.product_id = p.id 
                WHERE c.user_id = ? AND p.is_active = 1";
        return getRows($conn, $sql, [$user_id], 'i');
    } else {
        $sql = "SELECT c.*, p.name, p.price, p.image, p.stock 
                FROM cart c 
                INNER JOIN products p ON c.product_id = p.id 
                WHERE c.session_id = ? AND p.is_active = 1";
        return getRows($conn, $sql, [$session_id], 's');
    }
}

function addToCart($conn, $product_id, $quantity, $session_id, $user_id = null) {
    // Check if product exists and is active
    $product = getProductById($conn, $product_id);
    if (!$product || $product['stock'] < $quantity) {
        return false;
    }
    
    // Check if item already exists in cart
    if ($user_id) {
        $existing = getRow($conn, "SELECT * FROM cart WHERE user_id = ? AND product_id = ?", [$user_id, $product_id], 'ii');
    } else {
        $existing = getRow($conn, "SELECT * FROM cart WHERE session_id = ? AND product_id = ?", [$session_id, $product_id], 'si');
    }
    
    if ($existing) {
        // Update quantity
        $new_quantity = $existing['quantity'] + $quantity;
        if ($new_quantity > $product['stock']) {
            return false;
        }
        
        $sql = "UPDATE cart SET quantity = ?, updated_at = NOW() WHERE id = ?";
        return updateData($conn, $sql, [$new_quantity, $existing['id']], 'ii');
    } else {
        // Insert new item
        if ($user_id) {
            $sql = "INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)";
            return insertData($conn, $sql, [$user_id, $product_id, $quantity], 'iii');
        } else {
            $sql = "INSERT INTO cart (session_id, product_id, quantity) VALUES (?, ?, ?)";
            return insertData($conn, $sql, [$session_id, $product_id, $quantity], 'sii');
        }
    }
}

function updateCartQuantity($conn, $cart_id, $quantity, $user_id = null, $session_id = null) {
    if ($user_id) {
        $sql = "UPDATE cart SET quantity = ?, updated_at = NOW() WHERE id = ? AND user_id = ?";
        return updateData($conn, $sql, [$quantity, $cart_id, $user_id], 'iii');
    } else {
        $sql = "UPDATE cart SET quantity = ?, updated_at = NOW() WHERE id = ? AND session_id = ?";
        return updateData($conn, $sql, [$quantity, $cart_id, $session_id], 'iis');
    }
}

function removeFromCart($conn, $cart_id, $user_id = null, $session_id = null) {
    if ($user_id) {
        $sql = "DELETE FROM cart WHERE id = ? AND user_id = ?";
        return updateData($conn, $sql, [$cart_id, $user_id], 'ii');
    } else {
        $sql = "DELETE FROM cart WHERE id = ? AND session_id = ?";
        return updateData($conn, $sql, [$cart_id, $session_id], 'is');
    }
}

function getCartCount($conn, $session_id, $user_id = null) {
    if ($user_id) {
        $sql = "SELECT SUM(quantity) as count FROM cart WHERE user_id = ?";
        $result = getRow($conn, $sql, [$user_id], 'i');
    } else {
        $sql = "SELECT SUM(quantity) as count FROM cart WHERE session_id = ?";
        $result = getRow($conn, $sql, [$session_id], 's');
    }
    
    return $result ? intval($result['count']) : 0;
}

function getCartTotal($conn, $session_id, $user_id = null) {
    if ($user_id) {
        $sql = "SELECT SUM(c.quantity * p.price) as total 
                FROM cart c 
                INNER JOIN products p ON c.product_id = p.id 
                WHERE c.user_id = ? AND p.is_active = 1";
        $result = getRow($conn, $sql, [$user_id], 'i');
    } else {
        $sql = "SELECT SUM(c.quantity * p.price) as total 
                FROM cart c 
                INNER JOIN products p ON c.product_id = p.id 
                WHERE c.session_id = ? AND p.is_active = 1";
        $result = getRow($conn, $sql, [$session_id], 's');
    }
    
    return $result ? floatval($result['total']) : 0;
}

// Wishlist Functions
function addToWishlist($conn, $user_id, $product_id) {
    if (!$user_id) {
        return false;
    }
    
    // Check if already in wishlist
    $existing = getRow($conn, "SELECT * FROM wishlist WHERE user_id = ? AND product_id = ?", [$user_id, $product_id], 'ii');
    if ($existing) {
        return true; // Already in wishlist
    }
    
    $sql = "INSERT INTO wishlist (user_id, product_id) VALUES (?, ?)";
    return insertData($conn, $sql, [$user_id, $product_id], 'ii');
}

function removeFromWishlist($conn, $user_id, $product_id) {
    $sql = "DELETE FROM wishlist WHERE user_id = ? AND product_id = ?";
    return updateData($conn, $sql, [$user_id, $product_id], 'ii');
}

function getWishlistItems($conn, $user_id) {
    $sql = "SELECT w.*, p.name, p.price, p.image, p.description, c.name as category_name 
            FROM wishlist w 
            INNER JOIN products p ON w.product_id = p.id 
            INNER JOIN categories c ON p.category_id = c.id 
            WHERE w.user_id = ? AND p.is_active = 1 
            ORDER BY w.created_at DESC";
    return getRows($conn, $sql, [$user_id], 'i');
}

function getWishlistCount($conn, $user_id) {
    if (!$user_id) {
        return 0;
    }
    
    $sql = "SELECT COUNT(*) as count FROM wishlist WHERE user_id = ?";
    $result = getRow($conn, $sql, [$user_id], 'i');
    return $result ? intval($result['count']) : 0;
}

function isInWishlist($conn, $user_id, $product_id) {
    if (!$user_id) {
        return false;
    }
    
    $sql = "SELECT id FROM wishlist WHERE user_id = ? AND product_id = ?";
    $result = getRow($conn, $sql, [$user_id, $product_id], 'ii');
    return $result !== null;
}

// User Functions
function getUserById($conn, $id) {
    $sql = "SELECT * FROM users WHERE id = ?";
    return getRow($conn, $sql, [$id], 'i');
}

function getUserByEmail($conn, $email) {
    $sql = "SELECT * FROM users WHERE email = ?";
    return getRow($conn, $sql, [$email], 's');
}

function createUser($conn, $name, $email, $phone, $password) {
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $sql = "INSERT INTO users (name, email, phone, password) VALUES (?, ?, ?, ?)";
    return insertData($conn, $sql, [$name, $email, $phone, $hashed_password], 'ssss');
}

function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

// Order Functions
function createOrder($conn, $order_data) {
    $sql = "INSERT INTO orders (user_id, fullname, email, phone, address, city, postal_code, total_price, payment_method, notes) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    return insertData($conn, $sql, [
        $order_data['user_id'],
        $order_data['fullname'],
        $order_data['email'],
        $order_data['phone'],
        $order_data['address'],
        $order_data['city'],
        $order_data['postal_code'],
        $order_data['total_price'],
        $order_data['payment_method'],
        $order_data['notes']
    ], 'issssssdss');
}

function addOrderItem($conn, $order_id, $product_id, $quantity, $price) {
    $sql = "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)";
    return insertData($conn, $sql, [$order_id, $product_id, $quantity, $price], 'iiid');
}

function getOrdersByUser($conn, $user_id, $limit = null) {
    $sql = "SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC";
    if ($limit) {
        $sql .= " LIMIT " . intval($limit);
    }
    return getRows($conn, $sql, [$user_id], 'i');
}

function getOrderById($conn, $order_id, $user_id = null) {
    if ($user_id) {
        $sql = "SELECT * FROM orders WHERE id = ? AND user_id = ?";
        return getRow($conn, $sql, [$order_id, $user_id], 'ii');
    } else {
        $sql = "SELECT * FROM orders WHERE id = ?";
        return getRow($conn, $sql, [$order_id], 'i');
    }
}

function getOrderItems($conn, $order_id) {
    $sql = "SELECT oi.*, p.name, p.image 
            FROM order_items oi 
            INNER JOIN products p ON oi.product_id = p.id 
            WHERE oi.order_id = ?";
    return getRows($conn, $sql, [$order_id], 'i');
}

// Utility Functions
function generateSessionId() {
    if (!isset($_SESSION['session_id'])) {
        $_SESSION['session_id'] = 'sess_' . uniqid();
    }
    return $_SESSION['session_id'];
}

function cleanOldCartItems($conn) {
    // Remove cart items older than 7 days for guest users
    $sql = "DELETE FROM cart WHERE session_id IS NOT NULL AND user_id IS NULL AND created_at < DATE_SUB(NOW(), INTERVAL 7 DAY)";
    return updateData($conn, $sql);
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function validatePhone($phone) {
    // Basic phone validation for Tunisian numbers
    return preg_match('/^(\+216|216)?[2-9][0-9]{7}$/', str_replace(' ', '', $phone));
}

function generateSlug($text) {
    // Convert to lowercase and replace spaces with hyphens
    $slug = strtolower(trim($text));
    $slug = preg_replace('/[^a-z0-9-]/', '-', $slug);
    $slug = preg_replace('/-+/', '-', $slug);
    return trim($slug, '-');
}

function timeAgo($datetime) {
    $time = time() - strtotime($datetime);
    
    if ($time < 60) return 'à l\'instant';
    if ($time < 3600) return floor($time/60) . ' min';
    if ($time < 86400) return floor($time/3600) . ' h';
    if ($time < 2592000) return floor($time/86400) . ' j';
    if ($time < 31536000) return floor($time/2592000) . ' mois';
    
    return floor($time/31536000) . ' an' . (floor($time/31536000) > 1 ? 's' : '');
}
?>