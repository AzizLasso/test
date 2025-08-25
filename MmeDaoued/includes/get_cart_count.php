<?php
require_once 'config.php';
require_once 'db.php';
require_once 'functions.php';

header('Content-Type: application/json');

$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
$session_id = getSessionId();

try {
    $count = getCartCount($conn, $user_id, $session_id);
    echo json_encode(['count' => $count]);
} catch (Exception $e) {
    error_log("Get cart count error: " . $e->getMessage());
    echo json_encode(['count' => 0]);
}
?>
