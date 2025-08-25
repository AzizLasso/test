-- Mme Daoued Patisserie - Sample Data
-- Created: 2025-08-24
-- Description: Sample data for testing the e-commerce website

USE mme_daoued_db;

-- ====================================================================
-- SAMPLE PRODUCTS DATA
-- ====================================================================

-- Pâtisseries Orientales
INSERT INTO products (name, description, price, image, category_id, stock) VALUES
('Baklawa aux Pistaches', 'Délicieuse baklawa traditionnelle aux pistaches fraîches', 25.90, 'baklawa-pistaches.jpg', 1, 50),
('Makroudh aux Dattes', 'Makroudh traditionnel fourré aux dattes de Deglet Nour', 18.50, 'makroudh-dattes.jpg', 1, 30),
('Zlabiya au Miel', 'Zlabiya croustillante au miel d\'oranger', 22.00, 'zlabiya-miel.jpg', 1, 25),
('Cornes de Gazelle', 'Pâtisserie aux amandes parfumée à l\'eau de fleur d\'oranger', 28.90, 'cornes-gazelle.jpg', 1, 40),
('Qatayef aux Noix', 'Qatayef fourrées aux noix et parfumées à l\'eau de rose', 24.50, 'qatayef-noix.jpg', 1, 35);

-- Pâtisseries Françaises
INSERT INTO products (name, description, price, image, category_id, stock) VALUES
('Éclair au Chocolat', 'Éclair classique à la crème pâtissière et glaçage chocolat', 4.50, 'eclair-chocolat.jpg', 2, 20),
('Mille-feuille', 'Mille-feuille traditionnel à la crème pâtissière', 6.90, 'mille-feuille.jpg', 2, 15),
('Tarte aux Fraises', 'Tarte sablée aux fraises fraîches et crème pâtissière', 32.00, 'tarte-fraises.jpg', 2, 12),
('Profiteroles', 'Choux à la crème avec sauce chocolat chaud', 8.50, 'profiteroles.jpg', 2, 18),
('Paris-Brest', 'Pâte à choux pralinée traditionnelle', 7.20, 'paris-brest.jpg', 2, 10);

-- Gâteaux
INSERT INTO products (name, description, price, image, category_id, stock) VALUES
('Gâteau Forêt Noire', 'Gâteau au chocolat, cerises et chantilly (6-8 personnes)', 45.00, 'foret-noire.jpg', 3, 8),
('Cheesecake aux Fruits Rouges', 'Cheesecake onctueux aux fruits rouges (8 personnes)', 38.50, 'cheesecake-fruits.jpg', 3, 6),
('Opéra', 'Gâteau aux amandes, ganache chocolat et café (6 personnes)', 42.00, 'opera.jpg', 3, 5),
('Fraisier', 'Génoise aux fraises fraîches et crème mousseline (8 personnes)', 48.90, 'fraisier.jpg', 3, 7);

-- Confiseries
INSERT INTO products (name, description, price, image, category_id, stock) VALUES
('Loukoums à la Rose', 'Loukoums traditionnels parfumés à l\'eau de rose', 16.50, 'loukoums-rose.jpg', 4, 60),
('Chocolats Assortis', 'Assortiment de chocolats fins artisanaux', 35.00, 'chocolats-assortis.jpg', 4, 25),
('Nougat aux Amandes', 'Nougat tendre aux amandes de Provence', 22.90, 'nougat-amandes.jpg', 4, 40);

-- Épicerie Fine
INSERT INTO products (name, description, price, image, category_id, stock) VALUES
('Miel d\'Oranger', 'Miel d\'oranger pur de Nabeul (500g)', 28.00, 'miel-oranger.jpg', 5, 20),
('Huile d\'Olive Extra Vierge', 'Huile d\'olive première pression à froid (500ml)', 35.50, 'huile-olive.jpg', 5, 15),
('Confiture de Figues', 'Confiture artisanale de figues de Barbarie (350g)', 18.90, 'confiture-figues.jpg', 5, 30);

-- Sirops et Boissons
INSERT INTO products (name, description, price, image, category_id, stock) VALUES
('Sirop de Grenadine', 'Sirop artisanal de grenadine (750ml)', 12.50, 'sirop-grenadine.jpg', 6, 45),
('Sirop de Menthe', 'Sirop de menthe fraîche (750ml)', 11.90, 'sirop-menthe.jpg', 6, 50),
('Eau de Fleur d\'Oranger', 'Eau de fleur d\'oranger pure (250ml)', 15.00, 'eau-fleur-oranger.jpg', 6, 35);

-- Coffrets Cadeaux
INSERT INTO products (name, description, price, image, category_id, stock) VALUES
('Coffret Découverte Orient', 'Assortiment de pâtisseries orientales traditionnelles', 65.00, 'coffret-orient.jpg', 7, 12),
('Coffret Mariage', 'Coffret élégant pour célébrations (20 pièces)', 89.90, 'coffret-mariage.jpg', 7, 8),
('Coffret Gourmand', 'Sélection de nos meilleures spécialités', 75.50, 'coffret-gourmand.jpg', 7, 10);

-- ====================================================================
-- SAMPLE USERS DATA
-- ====================================================================
INSERT INTO users (name, email, phone, password, role) VALUES
('Amina Ben Ali', 'amina.benali@email.com', '+216 20 123 456', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer'),
('Mohamed Trabelsi', 'mohamed.trabelsi@email.com', '+216 25 789 012', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer'),
('Fatma Khelifi', 'fatma.khelifi@email.com', '+216 22 345 678', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer'),
('Sami Bouazizi', 'sami.bouazizi@email.com', '+216 98 765 432', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer');

-- ====================================================================
-- SAMPLE ORDERS DATA
-- ====================================================================

-- Order 1 - Registered user
INSERT INTO orders (user_id, fullname, email, phone, address, city, postal_code, total_price, status, payment_method) VALUES
(1, 'Amina Ben Ali', 'amina.benali@email.com', '+216 20 123 456', '15 Avenue Habib Bourguiba', 'Tunis', '1000', 89.40, 'delivered', 'cash_on_delivery');

-- Order items for order 1
INSERT INTO order_items (order_id, product_id, quantity, price) VALUES
(1, 1, 2, 25.90),  -- 2x Baklawa aux Pistaches
(1, 3, 1, 22.00),  -- 1x Zlabiya au Miel
(1, 6, 2, 4.50);   -- 2x Éclair au Chocolat

-- Order 2 - Guest order
INSERT INTO orders (user_id, fullname, email, phone, address, city, postal_code, total_price, status, payment_method) VALUES
(NULL, 'Leila Mansouri', 'leila.mansouri@email.com', '+216 55 444 333', '28 Rue de la République', 'Sfax', '3000', 45.00, 'confirmed', 'bank_transfer');

-- Order items for order 2
INSERT INTO order_items (order_id, product_id, quantity, price) VALUES
(2, 11, 1, 45.00);  -- 1x Gâteau Forêt Noire

-- Order 3 - Recent order
INSERT INTO orders (user_id, fullname, email, phone, address, city, postal_code, total_price, status, payment_method) VALUES
(2, 'Mohamed Trabelsi', 'mohamed.trabelsi@email.com', '+216 25 789 012', '42 Boulevard du 14 Janvier', 'Sousse', '4000', 127.40, 'processing', 'cash_on_delivery');

-- Order items for order 3
INSERT INTO order_items (order_id, product_id, quantity, price) VALUES
(3, 20, 1, 65.00),  -- 1x Coffret Découverte Orient
(3, 15, 2, 16.50),  -- 2x Loukoums à la Rose
(3, 18, 1, 28.00);  -- 1x Miel d'Oranger

-- ====================================================================
-- SAMPLE WISHLIST DATA
-- ====================================================================
INSERT INTO wishlist (user_id, product_id) VALUES
(1, 4),   -- Amina likes Cornes de Gazelle
(1, 12),  -- Amina likes Cheesecake aux Fruits Rouges
(1, 21),  -- Amina likes Coffret Mariage
(2, 1),   -- Mohamed likes Baklawa aux Pistaches
(2, 11),  -- Mohamed likes Gâteau Forêt Noire
(3, 8),   -- Fatma likes Tarte aux Fraises
(3, 16),  -- Fatma likes Chocolats Assortis
(4, 20),  -- Sami likes Coffret Découverte Orient
(4, 5);   -- Sami likes Qatayef aux Noix

-- ====================================================================
-- SAMPLE CART DATA (Current sessions)
-- ====================================================================
INSERT INTO cart (session_id, user_id, product_id, quantity) VALUES
('sess_guest_123', NULL, 2, 1),    -- Guest has Makroudh aux Dattes
('sess_guest_123', NULL, 17, 1),   -- Guest has Nougat aux Amandes
(NULL, 3, 7, 1),                   -- Fatma has Mille-feuille
(NULL, 3, 19, 2),                  -- Fatma has 2x Sirop de Menthe
(NULL, 4, 22, 1);                  -- Sami has Coffret Gourmand

-- ====================================================================
-- SAMPLE DATA COMPLETE
-- ====================================================================