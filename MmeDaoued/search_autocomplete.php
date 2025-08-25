<?php
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';

header('Content-Type: application/json');

// Check if search query exists
if (!isset($_GET['q']) || empty(trim($_GET['q']))) {
    echo json_encode([]);
    exit;
}

$search = trim($_GET['q']);
$results = [];

try {
    // Prepare the search query with parameter binding to prevent SQL injection
    $query = "SELECT p.id, p.name, p.slug, p.price, p.image, c.name as category_name 
              FROM products p 
              INNER JOIN categories c ON p.category_id = c.id 
              WHERE (p.name LIKE ? OR c.name LIKE ?) 
              AND p.is_active = 1 
              ORDER BY 
                CASE 
                    WHEN p.name LIKE ? THEN 1 
                    WHEN p.name LIKE ? THEN 2 
                    ELSE 3 
                END, 
                p.name
              LIMIT 8";
    
    $stmt = $conn->prepare($query);
    
    if ($stmt) {
        $searchTerm = "%$search%";
        $searchTermStart = "$search%";
        
        $stmt->bind_param("ssss", $searchTerm, $searchTerm, $searchTermStart, $searchTerm);
        $stmt->execute();
        $result = $stmt->get_result();
        
        while ($row = $result->fetch_assoc()) {
            $results[] = [
                'id' => $row['id'],
                'name' => $row['name'],
                'slug' => $row['slug'],
                'price' => number_format($row['price'], 3, '.', ' '),
                'image' => !empty($row['image']) ? 'assets/images/products/' . $row['image'] : 'assets/images/placeholder.jpg',
                'category_name' => $row['category_name']
            ];
        }
        
        $stmt->close();
    }
} catch (Exception $e) {
    // Log the error but don't expose it to the user
    error_log("Search error: " . $e->getMessage());
}

echo json_encode($results);
?>
