<?php
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';

// Get latest 6 products for featured section
$featured_products_query = "SELECT p.*, c.name as category_name FROM products p 
                           INNER JOIN categories c ON p.category_id = c.id 
                           WHERE p.is_active = 1 
                           ORDER BY p.created_at DESC 
                           LIMIT 6";
$featured_products = mysqli_query($conn, $featured_products_query);

// Get categories for navigation
$categories_query = "SELECT * FROM categories ORDER BY name";
$categories = mysqli_query($conn, $categories_query);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mme Daoued - Pâtisserie Tunisienne Artisanale</title>
    <meta name="description" content="Découvrez les délicieuses pâtisseries tunisiennes et orientales de Mme Daoued. Livraison rapide dans toute la Tunisie !">
    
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
        
        /* Navigation */
        .navbar {
            background-color: var(--white);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 0.75rem 0;
        }
        
        .navbar-brand {
            font-weight: 600;
            color: var(--primary-pink) !important;
            font-size: 1.5rem;
            padding: 0.5rem 0;
        }
        
        .navbar-toggler {
            border: none;
            padding: 0.5rem;
        }
        
        .navbar-toggler:focus {
            box-shadow: 0 0 0 0.25rem rgba(210, 42, 155, 0.25);
        }
        
        .nav-link {
            color: var(--dark-chocolate) !important;
            font-weight: 500;
            padding: 0.75rem 1rem !important;
            transition: all 0.3s ease;
            border-radius: 0.375rem;
            margin: 0.25rem 0;
        }
        
        .nav-link:hover, 
        .nav-link.active,
        .nav-link:focus {
            color: var(--primary-pink) !important;
            background-color: rgba(210, 42, 155, 0.05);
        }
        
        .dropdown-menu {
            border: none;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
            border-radius: 0.5rem;
            padding: 0.5rem 0;
        }
        
        .dropdown-item {
            padding: 0.5rem 1.5rem;
            color: var(--dark-chocolate);
            transition: all 0.2s ease;
        }
        
        .dropdown-item:hover,
        .dropdown-item:focus {
            background-color: rgba(210, 42, 155, 0.05);
            color: var(--primary-pink);
        }
        
        /* Mobile menu */
        @media (max-width: 767.98px) {
            .navbar-collapse {
                background: white;
                padding: 1rem;
                margin: 0 -1rem;
                border-radius: 0 0 0.5rem 0.5rem;
                box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            }
            
            .nav-item {
                margin: 0.25rem 0;
            }
            
            .dropdown-menu {
                box-shadow: none;
                border-left: 2px solid var(--primary-pink);
                margin-left: 1rem;
                padding: 0.25rem 0;
            }
        }
        
        .btn {
            padding: 0.625rem 1.5rem;
            font-weight: 500;
            border-radius: 25px;
            transition: all 0.3s ease;
            min-width: 44px; /* Minimum touch target size */
            min-height: 44px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        
        .btn-sm {
            padding: 0.4rem 1rem;
            min-width: 36px;
            min-height: 36px;
        }
        
        .btn-lg {
            padding: 0.75rem 2rem;
            min-width: 52px;
            min-height: 52px;
        }
        
        /* Make sure all interactive elements have proper touch targets */
        a, button, input, select, textarea, label, [role="button"], [role="tab"], [tabindex] {
            touch-action: manipulation;
        }
        
        .hero-section {
            background: linear-gradient(135deg, var(--light-beige) 0%, var(--soft-white) 100%);
            padding: 80px 0;
            position: relative;
            overflow: hidden;
        }
        
        .hero-content {
            z-index: 2;
            position: relative;
        }
        
        .hero-title {
            font-size: 3.5rem;
            font-weight: bold;
            color: var(--dark-chocolate);
            margin-bottom: 1.5rem;
        }
        
        .hero-subtitle {
            font-size: 1.3rem;
            color: var(--primary-pink);
            margin-bottom: 2rem;
        }
        
        .featured-section {
            padding: 80px 0;
            background-color: var(--white);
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
        
        .product-info {
            padding: 1.5rem;
        }
        
        .product-title {
            font-size: 1.2rem;
            font-weight: bold;
            color: var(--dark-chocolate);
            margin-bottom: 0.5rem;
        }
        
        .product-category {
            color: var(--primary-pink);
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }
        
        .product-price {
            font-size: 1.3rem;
            font-weight: bold;
            color: var(--bright-green);
            margin-bottom: 1rem;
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
        
        .cart-badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background-color: var(--primary-pink);
            color: var(--white);
            border-radius: 50%;
            padding: 0.25rem 0.5rem;
            font-size: 0.7rem;
            min-width: 22px;
            height: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            border: 2px solid var(--white);
        }
        
        /* Search Styles */
        .search-container {
            width: 100%;
            max-width: 500px;
            margin: 0 auto 1rem;
        }
        
        @media (min-width: 768px) {
            .search-container {
                min-width: 250px;
                margin: 0 1rem 0 0;
            }
        }
        
        .search-input {
            border-radius: 20px !important;
            border-color: var(--primary-pink);
            padding: 0.5rem 1rem;
            transition: all 0.3s ease;
        }
        
        .search-input:focus {
            box-shadow: 0 0 0 0.25rem rgba(210, 42, 155, 0.25);
            border-color: var(--primary-pink);
        }
        
        .search-button {
            border-radius: 0 20px 20px 0 !important;
            border-color: var(--primary-pink);
            color: var(--primary-pink);
            transition: all 0.3s ease;
        }
        
        .search-button:hover {
            background-color: var(--primary-pink);
            color: white;
        }
        
        .autocomplete-results {
            width: 100%;
            max-height: 300px;
            overflow-y: auto;
            background: white;
            border: 1px solid #dee2e6;
            border-radius: 0.375rem;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
            z-index: 1000;
            margin-top: 0.25rem;
        }
        
        .autocomplete-item {
            padding: 0.75rem 1rem;
            cursor: pointer;
            transition: background-color 0.2s;
            display: flex;
            align-items: center;
            border-bottom: 1px solid #f8f9fa;
        }
        
        .autocomplete-item:last-child {
            border-bottom: none;
        }
        
        .autocomplete-item:hover {
            background-color: #f8f9fa;
        }
        
        .autocomplete-item img {
            width: 40px;
            height: 40px;
            object-fit: cover;
            border-radius: 4px;
            margin-right: 10px;
        }
        
        .autocomplete-item .product-info {
            flex: 1;
        }
        
        .autocomplete-item .product-name {
            font-weight: 500;
            margin-bottom: 2px;
            color: var(--dark-chocolate);
        }
        
        .autocomplete-item .product-category {
            font-size: 0.8rem;
            color: #6c757d;
        }
        
        .autocomplete-item .product-price {
            font-weight: 600;
            color: var(--primary-pink);
            margin-left: 10px;
        }
        
        .categories-section {
            padding: 60px 0;
            background-color: var(--light-beige);
        }
        
        .category-card {
            background: var(--white);
            border-radius: 10px;
            padding: 2rem;
            text-align: center;
            transition: transform 0.3s ease;
            margin-bottom: 2rem;
        }
        
        .category-card:hover {
            transform: translateY(-5px);
        }
        
        .category-icon {
            font-size: 3rem;
            color: var(--primary-pink);
            margin-bottom: 1rem;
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
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" 
                    aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
                <span class="sr-only">Menu</span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav" style="transition: all 0.3s ease-in-out;">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">Accueil</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="categoriesDropdown" role="button" data-bs-toggle="dropdown">
                            Nos Produits
                        </a>
                        <ul class="dropdown-menu">
                            <?php while($category = mysqli_fetch_assoc($categories)): ?>
                            <li><a class="dropdown-item" href="products.php?category=<?php echo $category['slug']; ?>">
                                <?php echo htmlspecialchars($category['name']); ?>
                            </a></li>
                            <?php endwhile; ?>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="products.php">Tous les produits</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="about.php">À Propos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact.php">Contact</a>
                    </li>
                </ul>
                
                <div class="d-flex flex-column flex-md-row align-items-center w-100 mt-3 mt-md-0">
                    <!-- Search Form with Autocomplete -->
                    <div class="search-container position-relative w-100 mb-3 mb-md-0 me-md-3">
                        <form class="d-flex search-form" action="search.php" method="GET" id="searchForm">
                            <div class="input-group flex-nowrap">
                                <input class="form-control search-input" type="search" name="q" id="searchInput" 
                                       placeholder="Rechercher des pâtisseries..." autocomplete="off"
                                       aria-label="Rechercher des produits">
                                <button class="btn btn-outline-secondary search-button" type="submit" aria-label="Rechercher">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                            <div class="autocomplete-results position-absolute d-none" id="autocompleteResults"></div>
                        </form>
                    </div>
                    
                    <!-- Wishlist -->
                    <a href="wishlist.php" class="btn btn-outline-primary me-2 position-relative mb-2 mb-md-0" aria-label="Liste de souhaits">
                        <i class="fas fa-heart"></i>
                        <span class="cart-badge" id="wishlist-count">0</span>
                    </a>
                    
                    <!-- Cart -->
                    <a href="cart.php" class="btn btn-outline-success me-0 me-md-3 position-relative" aria-label="Panier">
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

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="hero-content">
                        <h1 class="hero-title">Mme Daoued Patisserie<br><span style="color: var(--primary-pink);">The Taste of Tradition</span></h1>
                        <p class="hero-subtitle">Découvrez l'art de la pâtisserie tunisienne traditionnelle</p>
                        <p class="lead mb-4">Des saveurs authentiques, des recettes transmises de génération en génération, et un savoir-faire artisanal unique pour ravir vos papilles.</p>
                        <div class="hero-buttons">
                            <a href="products.php" class="btn btn-primary btn-lg me-3">
                                <i class="fas fa-shopping-bag me-2"></i>Découvrir nos produits
                            </a>
                            <a href="about.php" class="btn btn-outline-dark btn-lg">
                                <i class="fas fa-info-circle me-2"></i>Notre Histoire
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="text-center">
                        <img src="assets/images/hero-patisserie.jpg" alt="Pâtisseries Mme Daoued" class="img-fluid rounded-3 shadow-lg" style="max-height: 500px; object-fit: cover;">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="categories-section">
        <div class="container">
            <h2 class="section-title">Nos Spécialités</h2>
            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <div class="category-card">
                        <div class="category-icon">
                            <i class="fas fa-star"></i>
                        </div>
                        <h4>Pâtisseries Orientales</h4>
                        <p>Baklawa, Makroudh, Zlabiya et bien d'autres délices orientaux traditionnels</p>
                        <a href="products.php?category=patisseries-orientales" class="btn btn-primary">Découvrir</a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="category-card">
                        <div class="category-icon">
                            <i class="fas fa-birthday-cake"></i>
                        </div>
                        <h4>Pâtisseries Françaises</h4>
                        <p>Éclairs, mille-feuilles, tartes aux fruits et autres classiques français</p>
                        <a href="products.php?category=patisseries-francaises" class="btn btn-primary">Découvrir</a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="category-card">
                        <div class="category-icon">
                            <i class="fas fa-gift"></i>
                        </div>
                        <h4>Coffrets Cadeaux</h4>
                        <p>Coffrets élégants pour toutes vos occasions spéciales</p>
                        <a href="products.php?category=coffrets-cadeaux" class="btn btn-primary">Découvrir</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Products -->
    <section class="featured-section">
        <div class="container">
            <h2 class="section-title">Nos Dernières Créations</h2>
            <div class="row">
                <?php while($product = mysqli_fetch_assoc($featured_products)): ?>
                <div class="col-lg-4 col-md-6">
                    <div class="product-card">
                        <img src="assets/images/products/<?php echo htmlspecialchars($product['image']); ?>" 
                             alt="<?php echo htmlspecialchars($product['name']); ?>" 
                             class="product-image"
                             onerror="this.src='assets/images/placeholder-product.jpg'">
                        <div class="product-info">
                            <div class="product-category"><?php echo htmlspecialchars($product['category_name']); ?></div>
                            <h5 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                            <p class="text-muted"><?php echo substr(htmlspecialchars($product['description']), 0, 80); ?>...</p>
                            <div class="product-price"><?php echo number_format($product['price'], 2); ?> DT</div>
                            <div class="d-flex gap-2">
                                <a href="product_detail.php?id=<?php echo $product['id']; ?>" class="btn btn-primary flex-fill">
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
                <?php endwhile; ?>
            </div>
            <div class="text-center mt-4">
                <a href="products.php" class="btn btn-outline-primary btn-lg">
                    <i class="fas fa-th-large me-2"></i>Voir tous nos produits
                </a>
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
        // Search functionality
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            const autocompleteResults = document.getElementById('autocompleteResults');
            let searchTimeout;
            
            // Initialize cart and wishlist counts
            updateCartCount();
            updateWishlistCount();
            
            // Search input event listener
            if (searchInput) {
                searchInput.addEventListener('input', handleSearchInput);
                searchInput.addEventListener('focus', handleSearchInput);
                document.addEventListener('click', handleClickOutside);
            }
            
            function handleSearchInput(e) {
                const query = e.target.value.trim();
                
                // Clear previous timeout
                clearTimeout(searchTimeout);
                
                // Hide results if query is empty
                if (query.length === 0) {
                    autocompleteResults.classList.add('d-none');
                    return;
                }
                
                // Show loading state
                autocompleteResults.innerHTML = '<div class="p-3 text-muted">Recherche en cours...</div>';
                autocompleteResults.classList.remove('d-none');
                
                // Debounce search
                searchTimeout = setTimeout(() => {
                    fetchSearchResults(query);
                }, 300);
            }
            
            function fetchSearchResults(query) {
                fetch(`search_autocomplete.php?q=${encodeURIComponent(query)}`)
                    .then(response => response.json())
                    .then(data => {
                        displayResults(data);
                    })
                    .catch(error => {
                        console.error('Search error:', error);
                        autocompleteResults.innerHTML = '<div class="p-3 text-danger">Erreur lors de la recherche</div>';
                    });
            }
            
            function displayResults(products) {
                if (products.length === 0) {
                    autocompleteResults.innerHTML = '<div class="p-3 text-muted">Aucun résultat trouvé</div>';
                    return;
                }
                
                const resultsHtml = products.map(product => `
                    <a href="product_detail.php?id=${product.id}" class="autocomplete-item text-decoration-none">
                        <img src="${product.image || 'assets/images/placeholder.jpg'}" alt="${product.name}">
                        <div class="product-info">
                            <div class="product-name">${product.name}</div>
                            <div class="product-category">${product.category_name}</div>
                        </div>
                        <div class="product-price">${product.price} DT</div>
                    </a>
                `).join('');
                
                autocompleteResults.innerHTML = resultsHtml;
                autocompleteResults.classList.remove('d-none');
            }
            
            function handleClickOutside(e) {
                if (!searchInput.contains(e.target) && !autocompleteResults.contains(e.target)) {
                    autocompleteResults.classList.add('d-none');
                }
            }
            
            // Close autocomplete when clicking outside
        });
        
        function addToCart(productId) {
            // Add to cart functionality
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
            // Add to wishlist functionality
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
            // Simple toast notification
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