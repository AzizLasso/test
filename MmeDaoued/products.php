<?php
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';

// Get filter parameters
$category_filter = isset($_GET['category']) ? sanitizeInput($_GET['category']) : '';
$search_query = isset($_GET['search']) ? sanitizeInput($_GET['search']) : '';
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$per_page = PRODUCTS_PER_PAGE;
$offset = ($page - 1) * $per_page;

// Build query based on filters
$where_conditions = ["p.is_active = 1"];
$params = [];
$types = '';

if ($category_filter) {
    $where_conditions[] = "c.slug = ?";
    $params[] = $category_filter;
    $types .= 's';
}

if ($search_query) {
    $where_conditions[] = "(p.name LIKE ? OR p.description LIKE ?)";
    $search_term = '%' . $search_query . '%';
    $params[] = $search_term;
    $params[] = $search_term;
    $types .= 'ss';
}

$where_clause = implode(' AND ', $where_conditions);

// Get products with pagination
$products_query = "SELECT p.*, c.name as category_name, c.slug as category_slug 
                   FROM products p 
                   INNER JOIN categories c ON p.category_id = c.id 
                   WHERE $where_clause 
                   ORDER BY p.created_at DESC 
                   LIMIT $per_page OFFSET $offset";

$products_result = executeQuery($conn, $products_query, $params, $types);
$products = $products_result ? $products_result->fetch_all(MYSQLI_ASSOC) : [];

// Get total count for pagination
$count_query = "SELECT COUNT(*) as total 
                FROM products p 
                INNER JOIN categories c ON p.category_id = c.id 
                WHERE $where_clause";
$count_result = executeQuery($conn, $count_query, $params, $types);
$total_products = $count_result ? $count_result->fetch_assoc()['total'] : 0;
$total_pages = ceil($total_products / $per_page);

// Get all categories for sidebar
$categories = getAllCategories($conn);

// Get current category info if filtered
$current_category = null;
if ($category_filter) {
    $current_category = getCategoryBySlug($conn, $category_filter);
}

// Page title
$page_title = 'Nos Produits';
if ($current_category) {
    $page_title = $current_category['name'];
} elseif ($search_query) {
    $page_title = 'Recherche: ' . $search_query;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?> - Mme Daoued</title>
    <meta name="description" content="Découvrez notre gamme complète de pâtisseries tunisiennes et orientales artisanales.">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    
    <style>
        :root {
            --primary-pink: #D22A9B;
            --bright-green: #4CAF50;
            --black: #000000;
            --white: #FFFFFF;
            --soft-white: #FAFAFA;
            --light-beige: #F9F5F0;
            --dark-chocolate: #4B2E2B;
            --soft-gold: #D4AF37;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--soft-white);
        }
        
        .navbar-brand {
            font-weight: bold;
            font-size: 1.8rem;
            color: var(--primary-pink) !important;
        }
        
        .navbar {
            background-color: var(--white) !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .nav-link {
            color: var(--dark-chocolate) !important;
            font-weight: 500;
            transition: color 0.3s ease;
        }
        
        .nav-link:hover {
            color: var(--primary-pink) !important;
        }
        
        .btn-primary {
            background-color: var(--primary-pink);
            border-color: var(--primary-pink);
        }
        
        .btn-primary:hover {
            background-color: #b8237f;
            border-color: #b8237f;
        }
        
        .btn-success {
            background-color: var(--bright-green);
            border-color: var(--bright-green);
        }
        
        .page-header {
            background: linear-gradient(135deg, var(--light-beige) 0%, var(--soft-white) 100%);
            padding: 60px 0 40px;
        }
        
        .page-title {
            font-size: 2.5rem;
            font-weight: bold;
            color: var(--dark-chocolate);
            margin-bottom: 1rem;
        }
        
        .breadcrumb {
            background: transparent;
            padding: 0;
        }
        
        .breadcrumb-item a {
            color: var(--primary-pink);
            text-decoration: none;
        }
        
        .sidebar {
            background: var(--white);
            border-radius: 10px;
            padding: 2rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }
        
        .sidebar h5 {
            color: var(--dark-chocolate);
            font-weight: bold;
            margin-bottom: 1.5rem;
        }
        
        .category-list {
            list-style: none;
            padding: 0;
        }
        
        .category-list li {
            margin-bottom: 0.5rem;
        }
        
        .category-list a {
            color: var(--dark-chocolate);
            text-decoration: none;
            padding: 0.5rem 0;
            display: block;
            transition: color 0.3s ease;
        }
        
        .category-list a:hover,
        .category-list a.active {
            color: var(--primary-pink);
            font-weight: 500;
        }
        
        .products-section {
            padding: 40px 0;
        }
        
        .product-card {
            background: var(--white);
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            overflow: hidden;
            margin-bottom: 2rem;
            height: 100%;
        }
        
        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
        }
        
        .product-image {
            width: 100%;
            height: 250px;
            object-fit: cover;
            background: var(--light-beige);
        }
        
        .product-info {
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            height: calc(100% - 250px);
        }
        
        .product-category {
            color: var(--primary-pink);
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }
        
        .product-title {
            font-size: 1.2rem;
            font-weight: bold;
            color: var(--dark-chocolate);
            margin-bottom: 0.5rem;
        }
        
        .product-description {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 1rem;
            flex-grow: 1;
        }
        
        .product-price {
            font-size: 1.3rem;
            font-weight: bold;
            color: var(--bright-green);
            margin-bottom: 1rem;
        }
        
        .product-actions {
            margin-top: auto;
        }
        
        .cart-badge {
            background-color: var(--primary-pink);
            color: var(--white);
            border-radius: 50%;
            padding: 2px 6px;
            font-size: 0.8rem;
            position: absolute;
            top: -8px;
            right: -8px;
        }
        
        .pagination .page-link {
            color: var(--primary-pink);
            border-color: var(--primary-pink);
        }
        
        .pagination .page-item.active .page-link {
            background-color: var(--primary-pink);
            border-color: var(--primary-pink);
        }
        
        .pagination .page-link:hover {
            background-color: var(--light-beige);
            border-color: var(--primary-pink);
        }
        
        .filter-info {
            background: var(--light-beige);
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 2rem;
        }
        
        .clear-filters {
            color: var(--primary-pink);
            text-decoration: none;
        }
        
        .clear-filters:hover {
            color: var(--dark-chocolate);
        }
        
        .footer {
            background-color: var(--dark-chocolate);
            color: var(--white);
            padding: 50px 0 20px;
        }
        
        .footer h5 {
            color: var(--soft-gold);
            margin-bottom: 1.5rem;
        }
        
        .footer a {
            color: var(--white);
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        .footer a:hover {
            color: var(--primary-pink);
        }
        
        .social-icons a {
            display: inline-block;
            width: 40px;
            height: 40px;
            background-color: var(--primary-pink);
            color: var(--white);
            text-align: center;
            line-height: 40px;
            border-radius: 50%;
            margin-right: 10px;
            transition: background-color 0.3s ease;
        }
        
        .social-icons a:hover {
            background-color: var(--bright-green);
        }
    </style>
</head>
<body>
    <!-- Navigation (same as index.php) -->
    <nav class="navbar navbar-expand-lg navbar-light sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-birthday-cake me-2"></i>Mme Daoued
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="products.php">Nos Produits</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="about.php">À Propos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact.php">Contact</a>
                    </li>
                </ul>
                
                <div class="d-flex align-items-center">
                    <!-- Search -->
                    <form class="d-flex me-3" action="products.php" method="GET">
                        <input class="form-control me-2" type="search" name="search" 
                               placeholder="Rechercher..." value="<?php echo htmlspecialchars($search_query); ?>" 
                               style="width: 200px;">
                        <button class="btn btn-outline-secondary" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </form>
                    
                    <!-- Wishlist -->
                    <a href="wishlist.php" class="btn btn-outline-primary me-2 position-relative">
                        <i class="fas fa-heart"></i>
                        <span class="cart-badge" id="wishlist-count">0</span>
                    </a>
                    
                    <!-- Cart -->
                    <a href="cart.php" class="btn btn-outline-success me-3 position-relative">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="cart-badge" id="cart-count">0</span>
                    </a>
                    
                    <!-- User Account -->
                    <?php if(isset($_SESSION['user_id'])): ?>
                    <div class="dropdown">
                        <button class="btn btn-outline-dark dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user"></i> <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="profile.php">Mon Profil</a></li>
                            <li><a class="dropdown-item" href="orders.php">Mes Commandes</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="logout.php">Déconnexion</a></li>
                        </ul>
                    </div>
                    <?php else: ?>
                    <a href="login.php" class="btn btn-primary me-2">Connexion</a>
                    <a href="register.php" class="btn btn-outline-primary">Inscription</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.php">Accueil</a></li>
                            <?php if ($current_category): ?>
                            <li class="breadcrumb-item"><a href="products.php">Produits</a></li>
                            <li class="breadcrumb-item active"><?php echo htmlspecialchars($current_category['name']); ?></li>
                            <?php else: ?>
                            <li class="breadcrumb-item active">Produits</li>
                            <?php endif; ?>
                        </ol>
                    </nav>
                    <h1 class="page-title"><?php echo htmlspecialchars($page_title); ?></h1>
                    <?php if ($current_category && $current_category['description']): ?>
                    <p class="lead"><?php echo htmlspecialchars($current_category['description']); ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section class="products-section">
        <div class="container">
            <div class="row">
                <!-- Sidebar -->
                <div class="col-lg-3">
                    <div class="sidebar">
                        <h5><i class="fas fa-filter me-2"></i>Catégories</h5>
                        <ul class="category-list">
                            <li>
                                <a href="products.php" class="<?php echo !$category_filter ? 'active' : ''; ?>">
                                    <i class="fas fa-th-large me-2"></i>Tous les produits
                                </a>
                            </li>
                            <?php foreach($categories as $category): ?>
                            <li>
                                <a href="products.php?category=<?php echo urlencode($category['slug']); ?>" 
                                   class="<?php echo $category_filter === $category['slug'] ? 'active' : ''; ?>">
                                    <i class="fas fa-tag me-2"></i><?php echo htmlspecialchars($category['name']); ?>
                                </a>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>

                <!-- Products Grid -->
                <div class="col-lg-9">
                    <!-- Filter Info -->
                    <?php if ($category_filter || $search_query): ?>
                    <div class="filter-info">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <?php if ($search_query): ?>
                                <strong>Recherche:</strong> "<?php echo htmlspecialchars($search_query); ?>" - 
                                <?php endif; ?>
                                <strong><?php echo $total_products; ?></strong> produit<?php echo $total_products > 1 ? 's' : ''; ?> trouvé<?php echo $total_products > 1 ? 's' : ''; ?>
                            </div>
                            <a href="products.php" class="clear-filters">
                                <i class="fas fa-times me-1"></i>Effacer les filtres
                            </a>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Products Grid -->
                    <?php if (empty($products)): ?>
                    <div class="text-center py-5">
                        <i class="fas fa-search fa-3x text-muted mb-3"></i>
                        <h4>Aucun produit trouvé</h4>
                        <p class="text-muted">Essayez de modifier vos critères de recherche.</p>
                        <a href="products.php" class="btn btn-primary">Voir tous les produits</a>
                    </div>
                    <?php else: ?>
                    <div class="row">
                        <?php foreach($products as $product): ?>
                        <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 col-12">
                            <div class="product-card">
                                <img src="assets/images/products/<?php echo htmlspecialchars($product['image']); ?>" 
                                     alt="<?php echo htmlspecialchars($product['name']); ?>" 
                                     class="product-image"
                                     onerror="this.src='assets/images/placeholder-product.jpg'">
                                <div class="product-info">
                                    <div class="product-category"><?php echo htmlspecialchars($product['category_name']); ?></div>
                                    <h5 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                                    <p class="product-description"><?php echo substr(htmlspecialchars($product['description']), 0, 100); ?>...</p>
                                    <div class="product-price"><?php echo number_format($product['price'], 2); ?> DT</div>
                                    <div class="product-actions">
                                        <div class="d-flex gap-2 mb-2">
                                            <a href="product_detail.php?id=<?php echo $product['id']; ?>" class="btn btn-outline-primary flex-fill">
                                                <i class="fas fa-eye me-1"></i>Voir
                                            </a>
                                            <button class="btn btn-success" onclick="addToCart(<?php echo $product['id']; ?>)">
                                                <i class="fas fa-cart-plus"></i>
                                            </button>
                                            <button class="btn btn-outline-danger" onclick="addToWishlist(<?php echo $product['id']; ?>)">
                                                <i class="fas fa-heart"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Pagination -->
                    <?php if ($total_pages > 1): ?>
                    <nav aria-label="Products pagination" class="mt-4">
                        <ul class="pagination justify-content-center">
                            <?php if ($page > 1): ?>
                            <li class="page-item">
                                <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['page' => $page - 1])); ?>">
                                    <i class="fas fa-chevron-left"></i>
                                </a>
                            </li>
                            <?php endif; ?>
                            
                            <?php for ($i = max(1, $page - 2); $i <= min($total_pages, $page + 2); $i++): ?>
                            <li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">
                                <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['page' => $i])); ?>">
                                    <?php echo $i; ?>
                                </a>
                            </li>
                            <?php endfor; ?>
                            
                            <?php if ($page < $total_pages): ?>
                            <li class="page-item">
                                <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['page' => $page + 1])); ?>">
                                    <i class="fas fa-chevron-right"></i>
                                </a>
                            </li>
                            <?php endif; ?>
                        </ul>
                    </nav>
                    <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <h5><i class="fas fa-birthday-cake me-2"></i>Mme Daoued</h5>
                    <p>Votre pâtisserie tunisienne de référence depuis plus de 20 ans. Nous perpétuons les traditions culinaires avec passion et authenticité.</p>
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                        <a href="#"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
                
                <div class="col-lg-2 col-md-6 mb-4">
                    <h5>Navigation</h5>
                    <ul class="list-unstyled">
                        <li><a href="index.php">Accueil</a></li>
                        <li><a href="products.php">Nos Produits</a></li>
                        <li><a href="about.php">À Propos</a></li>
                        <li><a href="contact.php">Contact</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5>Nos Spécialités</h5>
                    <ul class="list-unstyled">
                        <?php foreach(array_slice($categories, 0, 4) as $category): ?>
                        <li><a href="products.php?category=<?php echo $category['slug']; ?>"><?php echo htmlspecialchars($category['name']); ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5>Contact</h5>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-map-marker-alt me-2"></i>123 Avenue Habib Bourguiba<br>Tunis, Tunisie</li>
                        <li><i class="fas fa-phone me-2"></i>+216 71 123 456</li>
                        <li><i class="fas fa-envelope me-2"></i>contact@mmedaoued.tn</li>
                        <li><i class="fas fa-clock me-2"></i>Lun-Sam: 8h-20h<br>Dim: 9h-18h</li>
                    </ul>
                </div>
            </div>
            
            <hr style="border-color: var(--soft-gold);">
            
            <div class="row">
                <div class="col-md-6">
                    <p>&copy; 2024 Mme Daoued. Tous droits réservés.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <a href="#" class="me-3">Mentions légales</a>
                    <a href="#" class="me-3">Politique de confidentialité</a>
                    <a href="#">CGV</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
    <script src="assets/js/main.js"></script>
    <script src="assets/js/cart.js"></script>
    
    <script>
        // Initialize cart and wishlist counts
        document.addEventListener('DOMContentLoaded', function() {
            updateCartCount();
            updateWishlistCount();
        });
        
        function addToCart(productId) {
            fetch('includes/add_to_cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    product_id: productId,
                    quantity: 1
                })
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    updateCartCount();
                    showToast('Produit ajouté au panier !', 'success');
                } else {
                    showToast('Erreur lors de l\'ajout au panier', 'error');
                }
            });
        }
        
        function addToWishlist(productId) {
            fetch('includes/add_to_wishlist.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    product_id: productId
                })
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    updateWishlistCount();
                    showToast('Produit ajouté à la liste de souhaits !', 'success');
                } else if(data.error === 'login_required') {
                    showToast('Veuillez vous connecter pour ajouter à la liste de souhaits', 'warning');
                    setTimeout(() => {
                        window.location.href = 'login.php';
                    }, 2000);
                } else {
                    showToast('Erreur lors de l\'ajout à la liste de souhaits', 'error');
                }
            });
        }
        
        function updateCartCount() {
            fetch('includes/get_cart_count.php')
            .then(response => response.json())
            .then(data => {
                document.getElementById('cart-count').textContent = data.count || 0;
            });
        }
        
        function updateWishlistCount() {
            fetch('includes/get_wishlist_count.php')
            .then(response => response.json())
            .then(data => {
                document.getElementById('wishlist-count').textContent = data.count || 0;
            });
        }
        
        function showToast(message, type) {
            const toast = document.createElement('div');
            toast.className = `alert alert-${type === 'success' ? 'success' : type === 'warning' ? 'warning' : 'danger'} position-fixed`;
            toast.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
            toast.innerHTML = `
                ${message}
                <button type="button" class="btn-close" onclick="this.parentElement.remove()"></button>
            `;
            document.body.appendChild(toast);
            
            setTimeout(() => {
                if(toast.parentElement) {
                    toast.remove();
                }
            }, 5000);
        }
    </script>
</body>
</html>