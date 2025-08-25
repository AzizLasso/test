<?php
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';

// Get product ID from URL
$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if (!$product_id) {
    header('Location: products.php');
    exit();
}

// Get product details
$product = getProductById($conn, $product_id);

if (!$product) {
    header('Location: products.php');
    exit();
}

// Get related products from same category
$related_products_query = "SELECT p.*, c.name as category_name FROM products p 
                          INNER JOIN categories c ON p.category_id = c.id 
                          WHERE p.category_id = ? AND p.id != ? AND p.is_active = 1 
                          ORDER BY RAND() LIMIT 4";
$related_products = getRows($conn, $related_products_query, [$product['category_id'], $product_id], 'ii');

// Check if product is in user's wishlist
$in_wishlist = false;
if (isset($_SESSION['user_id'])) {
    $in_wishlist = isInWishlist($conn, $_SESSION['user_id'], $product_id);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['name']); ?> - Mme Daoued</title>
    <meta name="description" content="<?php echo htmlspecialchars(substr($product['description'], 0, 160)); ?>">
    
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
        
        .product-detail-section {
            padding: 60px 0;
        }
        
        .product-image-main {
            width: 100%;
            height: 500px;
            object-fit: cover;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .product-info {
            padding-left: 2rem;
        }
        
        .product-category {
            color: var(--primary-pink);
            font-size: 1rem;
            font-weight: 500;
            margin-bottom: 0.5rem;
        }
        
        .product-title {
            font-size: 2.5rem;
            font-weight: bold;
            color: var(--dark-chocolate);
            margin-bottom: 1rem;
        }
        
        .product-price {
            font-size: 2rem;
            font-weight: bold;
            color: var(--bright-green);
            margin-bottom: 1.5rem;
        }
        
        .product-description {
            font-size: 1.1rem;
            line-height: 1.6;
            color: #666;
            margin-bottom: 2rem;
        }
        
        .stock-info {
            background: var(--light-beige);
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 2rem;
        }
        
        .stock-available {
            color: var(--bright-green);
        }
        
        .stock-low {
            color: #ff9800;
        }
        
        .stock-out {
            color: #f44336;
        }
        
        .quantity-selector {
            display: flex;
            align-items: center;
            margin-bottom: 2rem;
        }
        
        .quantity-btn {
            width: 40px;
            height: 40px;
            border: 1px solid var(--primary-pink);
            background: var(--white);
            color: var(--primary-pink);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .quantity-btn:hover {
            background: var(--primary-pink);
            color: var(--white);
        }
        
        .quantity-input {
            width: 80px;
            height: 40px;
            text-align: center;
            border: 1px solid var(--primary-pink);
            border-left: none;
            border-right: none;
        }
        
        .product-actions {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
        }
        
        .related-products {
            padding: 60px 0;
            background: var(--white);
        }
        
        .section-title {
            text-align: center;
            font-size: 2.5rem;
            font-weight: bold;
            color: var(--dark-chocolate);
            margin-bottom: 3rem;
        }
        
        .product-card {
            background: var(--white);
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            overflow: hidden;
            margin-bottom: 2rem;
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
        
        .breadcrumb {
            background: transparent;
            padding: 0;
        }
        
        .breadcrumb-item a {
            color: var(--primary-pink);
            text-decoration: none;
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
    <!-- Navigation -->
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
                        <a class="nav-link" href="products.php">Nos Produits</a>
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
                        <input class="form-control me-2" type="search" name="search" placeholder="Rechercher..." style="width: 200px;">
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

    <!-- Product Detail Section -->
    <section class="product-detail-section">
        <div class="container">
            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Accueil</a></li>
                    <li class="breadcrumb-item"><a href="products.php">Produits</a></li>
                    <li class="breadcrumb-item"><a href="products.php?category=<?php echo $product['category_slug']; ?>"><?php echo htmlspecialchars($product['category_name']); ?></a></li>
                    <li class="breadcrumb-item active"><?php echo htmlspecialchars($product['name']); ?></li>
                </ol>
            </nav>

            <div class="row">
                <!-- Product Image -->
                <div class="col-lg-6">
                    <img src="assets/images/products/<?php echo htmlspecialchars($product['image']); ?>" 
                         alt="<?php echo htmlspecialchars($product['name']); ?>" 
                         class="product-image-main"
                         onerror="this.src='assets/images/placeholder-product.jpg'">
                </div>

                <!-- Product Info -->
                <div class="col-lg-6">
                    <div class="product-info">
                        <div class="product-category"><?php echo htmlspecialchars($product['category_name']); ?></div>
                        <h1 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h1>
                        <div class="product-price"><?php echo number_format($product['price'], 2); ?> DT</div>
                        
                        <div class="product-description">
                            <?php echo nl2br(htmlspecialchars($product['description'])); ?>
                        </div>

                        <!-- Stock Info -->
                        <div class="stock-info">
                            <strong>Disponibilité: </strong>
                            <?php if ($product['stock'] > 10): ?>
                                <span class="stock-available"><i class="fas fa-check-circle me-1"></i>En stock (<?php echo $product['stock']; ?> disponibles)</span>
                            <?php elseif ($product['stock'] > 0): ?>
                                <span class="stock-low"><i class="fas fa-exclamation-triangle me-1"></i>Stock limité (<?php echo $product['stock']; ?> restants)</span>
                            <?php else: ?>
                                <span class="stock-out"><i class="fas fa-times-circle me-1"></i>Rupture de stock</span>
                            <?php endif; ?>
                        </div>

                        <?php if ($product['stock'] > 0): ?>
                        <!-- Quantity Selector -->
                        <div class="quantity-selector">
                            <label class="me-3"><strong>Quantité:</strong></label>
                            <div class="d-flex">
                                <button type="button" class="quantity-btn" onclick="decreaseQuantity()">
                                    <i class="fas fa-minus"></i>
                                </button>
                                <input type="number" id="quantity" class="quantity-input" value="1" min="1" max="<?php echo $product['stock']; ?>">
                                <button type="button" class="quantity-btn" onclick="increaseQuantity()">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Product Actions -->
                        <div class="product-actions">
                            <button class="btn btn-success btn-lg flex-fill" onclick="addToCartWithQuantity(<?php echo $product['id']; ?>)">
                                <i class="fas fa-cart-plus me-2"></i>Ajouter au panier
                            </button>
                            <button class="btn btn-outline-danger btn-lg" onclick="toggleWishlist(<?php echo $product['id']; ?>)" id="wishlist-btn">
                                <i class="fas fa-heart<?php echo $in_wishlist ? '' : '-o'; ?>"></i>
                            </button>
                        </div>
                        <?php else: ?>
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            Ce produit est actuellement en rupture de stock. Veuillez nous contacter pour plus d'informations.
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Related Products -->
    <?php if (!empty($related_products)): ?>
    <section class="related-products">
        <div class="container">
            <h2 class="section-title">Produits Similaires</h2>
            <div class="row">
                <?php foreach($related_products as $related_product): ?>
                <div class="col-lg-3 col-md-6">
                    <div class="product-card">
                        <img src="assets/images/products/<?php echo htmlspecialchars($related_product['image']); ?>" 
                             alt="<?php echo htmlspecialchars($related_product['name']); ?>" 
                             class="product-image"
                             onerror="this.src='assets/images/placeholder-product.jpg'">
                        <div class="product-info p-3">
                            <div class="product-category text-muted small"><?php echo htmlspecialchars($related_product['category_name']); ?></div>
                            <h5 class="product-title"><?php echo htmlspecialchars($related_product['name']); ?></h5>
                            <div class="product-price text-success fw-bold"><?php echo number_format($related_product['price'], 2); ?> DT</div>
                            <div class="d-flex gap-2 mt-3">
                                <a href="product_detail.php?id=<?php echo $related_product['id']; ?>" class="btn btn-outline-primary flex-fill">
                                    <i class="fas fa-eye me-1"></i>Voir
                                </a>
                                <button class="btn btn-success" onclick="addToCart(<?php echo $related_product['id']; ?>)">
                                    <i class="fas fa-cart-plus"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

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
                        <li><a href="products.php?category=patisseries-orientales">Pâtisseries Orientales</a></li>
                        <li><a href="products.php?category=patisseries-francaises">Pâtisseries Françaises</a></li>
                        <li><a href="products.php?category=gateaux">Gâteaux</a></li>
                        <li><a href="products.php?category=coffrets-cadeaux">Coffrets Cadeaux</a></li>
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
        let inWishlist = <?php echo $in_wishlist ? 'true' : 'false'; ?>;
        
        // Initialize cart and wishlist counts
        document.addEventListener('DOMContentLoaded', function() {
            updateCartCount();
            updateWishlistCount();
        });
        
        function increaseQuantity() {
            const input = document.getElementById('quantity');
            const max = parseInt(input.getAttribute('max'));
            if (parseInt(input.value) < max) {
                input.value = parseInt(input.value) + 1;
            }
        }
        
        function decreaseQuantity() {
            const input = document.getElementById('quantity');
            if (parseInt(input.value) > 1) {
                input.value = parseInt(input.value) - 1;
            }
        }
        
        function addToCartWithQuantity(productId) {
            const quantity = parseInt(document.getElementById('quantity').value);
            
            fetch('includes/add_to_cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    product_id: productId,
                    quantity: quantity
                })
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    updateCartCount();
                    showToast(`${quantity} produit(s) ajouté(s) au panier !`, 'success');
                } else {
                    showToast('Erreur lors de l\'ajout au panier', 'error');
                }
            });
        }
        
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
        
        function toggleWishlist(productId) {
            const action = inWishlist ? 'remove' : 'add';
            
            fetch(`includes/${action}_to_wishlist.php`, {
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
                    inWishlist = !inWishlist;
                    const btn = document.getElementById('wishlist-btn');
                    const icon = btn.querySelector('i');
                    
                    if (inWishlist) {
                        icon.className = 'fas fa-heart';
                        showToast('Produit ajouté à la liste de souhaits !', 'success');
                    } else {
                        icon.className = 'fas fa-heart-o';
                        showToast('Produit retiré de la liste de souhaits', 'info');
                    }
                    
                    updateWishlistCount();
                } else if(data.error === 'login_required') {
                    showToast('Veuillez vous connecter pour gérer votre liste de souhaits', 'warning');
                    setTimeout(() => {
                        window.location.href = 'login.php';
                    }, 2000);
                } else {
                    showToast('Erreur lors de la modification de la liste de souhaits', 'error');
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
            toast.className = `alert alert-${type === 'success' ? 'success' : type === 'warning' ? 'warning' : type === 'info' ? 'info' : 'danger'} position-fixed`;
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