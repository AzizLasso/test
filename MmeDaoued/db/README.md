# Mme Daoued Patisserie - Database Documentation

## Overview
Complete MySQL database schema for the "Mme Daoued" patisserie e-commerce website.

## Database Setup

### 1. Create Database
```sql
mysql -u root -p < schema.sql
```

### 2. Load Sample Data (Optional)
```sql
mysql -u root -p < sample_data.sql
```

## Database Structure

### Core Tables

#### **categories**
- Stores product categories (Pâtisseries Orientales, Françaises, etc.)
- Fields: `id`, `name`, `slug`, `description`, `image`

#### **products** 
- All patisserie products with pricing and inventory
- Fields: `id`, `name`, `description`, `price`, `image`, `category_id`, `stock`, `is_active`
- **Foreign Key**: `category_id` → `categories.id`

#### **users**
- Customer accounts (optional registration)
- Fields: `id`, `name`, `email`, `phone`, `password`, `role`
- Supports both customers and admin users

#### **admin_users**
- Separate admin authentication system
- Fields: `id`, `username`, `password`, `role`, `full_name`, `email`
- Roles: `super_admin`, `admin`, `manager`

### E-commerce Tables

#### **orders**
- Both guest and registered user orders
- Fields: `id`, `user_id` (nullable), `fullname`, `email`, `phone`, `address`, `total_price`, `status`
- **Foreign Key**: `user_id` → `users.id` (nullable for guest orders)

#### **order_items**
- Individual items within each order
- Fields: `id`, `order_id`, `product_id`, `quantity`, `price`
- **Foreign Keys**: 
  - `order_id` → `orders.id`
  - `product_id` → `products.id`

#### **wishlist**
- User wishlist functionality (requires login)
- Fields: `id`, `user_id`, `product_id`
- **Foreign Keys**: 
  - `user_id` → `users.id`
  - `product_id` → `products.id`

#### **cart**
- Session-based shopping cart
- Fields: `id`, `session_id`, `user_id`, `product_id`, `quantity`
- Supports both guest sessions and logged-in users

## Key Features

### Guest Checkout Support
- Orders table accepts `NULL` user_id for guest purchases
- Guest info stored directly in orders table
- No account required for purchasing

### Automatic Stock Management
- **Trigger**: `update_stock_after_order` - Reduces stock when order placed
- **Trigger**: `restore_stock_after_cancel` - Restores stock when order cancelled

### Performance Optimization
- Comprehensive indexing on frequently queried fields
- Optimized foreign key relationships
- Database views for common queries

### Database Views

#### **product_details**
```sql
SELECT p.*, c.name as category_name, c.slug as category_slug
FROM products p INNER JOIN categories c ON p.category_id = c.id
```

#### **order_summary** 
```sql
SELECT o.*, COUNT(oi.id) as item_count, SUM(oi.quantity) as total_quantity
FROM orders o LEFT JOIN order_items oi ON o.id = oi.order_id
GROUP BY o.id
```

## Default Data

### Admin Access
- **Username**: `admin`
- **Password**: `admin123`
- **Role**: `super_admin`

### Sample Categories
1. Pâtisseries Orientales
2. Pâtisseries Françaises  
3. Gâteaux
4. Confiseries
5. Épicerie Fine
6. Sirops et Boissons
7. Coffrets Cadeaux

### Sample Products
- 22 authentic patisserie products across all categories
- Realistic pricing in Tunisian Dinars
- Stock quantities for inventory management

## Security Notes

- All passwords hashed with PHP `password_hash()`
- Foreign key constraints prevent data integrity issues
- Separate admin authentication system
- Input validation required at application level

## Usage Examples

### Get products by category
```sql
SELECT * FROM product_details WHERE category_slug = 'patisseries-orientales';
```

### Get user's wishlist
```sql
SELECT p.* FROM products p 
INNER JOIN wishlist w ON p.id = w.product_id 
WHERE w.user_id = 1;
```

### Get order details
```sql
SELECT * FROM order_summary WHERE order_id = 1;
```