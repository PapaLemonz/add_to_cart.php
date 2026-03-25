# Secure Catalog Product Page - Practice Guide

This is a simple PHP grocery store application demonstrating **secure catalog product page** architecture with database-driven pricing.

## 📁 Project Structure

```
├── index.php          # Product catalog + receipt (single page)
├── add_to_cart.php    # Add items to cart handler
├── update_cart.php    # Update/remove cart items
├── db.php             # Database connection
├── styles.css         # Simple styling
└── cart.php           # Standalone receipt page (optional)
```

## 🔒 Security Features

### 1. **Database-Driven Pricing (CRITICAL)**
- **Price is ALWAYS fetched from database** - never trust client-side data
- Cart calculations use fresh DB prices on every page load
- Prevents price manipulation attacks

```php
// SECURE: Price comes from database
$stmt = $conn->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
$stmt->execute($ids);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calculate totals using DB price
$subtotal = $product['price'] * $qty;
```

### 2. **SQL Injection Prevention**
- Uses **prepared statements** with parameter binding
- Never concatenate user input directly into SQL

```php
// SECURE: Prepared statement
$placeholders = implode(',', array_fill(0, count($ids), '?'));
$stmt = $conn->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
$stmt->execute($ids);

// UNSAFE - NEVER DO THIS:
// $stmt = $conn->query("SELECT * FROM products WHERE id IN ($ids)");
```

### 3. **Input Validation**
- All user inputs are validated before processing
- Uses `filter_input()` for type checking

```php
// Validate product ID is a positive integer
$id = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    header("Location: index.php");
    exit;
}
```

### 4. **Output Escaping**
- All displayed data uses `htmlspecialchars()` to prevent XSS

```php
// Prevent XSS attacks
<td><?= htmlspecialchars($product['name']) ?></td>
```

### 5. **Action Whitelisting**
- Only allowed actions can be performed
- Prevents unauthorized operations

```php
$allowed_actions = ['increase', 'decrease', 'remove'];
if (!in_array($action, $allowed_actions, true)) {
    header("Location: cart.php");
    exit;
}
```

## 🗄️ Database Setup

```sql
CREATE DATABASE practice;
USE practice;

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL
);

INSERT INTO products (name, price) VALUES
('Apple', 2.50),
('Banana', 1.80),
('Milk', 5.00),
('Bread', 3.20);
```

## 🎯 Key Concepts for Practice

### Why Database-Driven Pricing?
1. **User cannot manipulate prices** - they only send product IDs
2. **Price updates are instant** - change in DB reflects immediately
3. **Audit trail** - all prices are authoritative from database

### Session-Based Cart Storage
- Cart stored in `$_SESSION` (server-side)
- User only sends product IDs and quantities
- Server validates everything against database

### Security Checklist
- [ ] Never trust client-side prices
- [ ] Use prepared statements for all DB queries
- [ ] Validate all inputs (type, range, format)
- [ ] Escape all output with `htmlspecialchars()`
- [ ] Whitelist allowed actions/values
- [ ] Use POST for state-changing operations

## 🚀 How to Use

1. Import the database schema above
2. Configure `db.php` with your database credentials
3. Access `index.php` to view products and receipt on the same page
4. Click "Add to Cart" on any product - receipt updates instantly below
5. Use + / - / Remove buttons in the receipt to modify quantities
6. Total price is always calculated from database prices

### Single-Page Design
- **Top section**: Product catalog with "Add to Cart" buttons
- **Bottom section**: Live receipt showing cart items, quantities, and total
- **No page refresh needed**: All cart operations happen on index.php

## ⚠️ Common Vulnerabilities to Avoid

| Vulnerability | How This Project Prevents It |
|--------------|------------------------------|
| Price Tampering | Price always fetched from DB |
| SQL Injection | Prepared statements used |
| XSS | `htmlspecialchars()` on output |
| Invalid Input | `filter_input()` validation |
| Unauthorized Actions | Action whitelisting |

## 📝 Practice Exercises

1. **Add a product detail page** that also fetches price from DB
2. **Add a checkout process** that re-verifies all prices from DB
3. **Add user authentication** and associate carts with users
4. **Add inventory check** - verify stock before allowing purchase
5. **Add price history** - track when prices change

## 🔗 Files Explained

- **index.php**: Single page with product catalog (top) and live receipt (bottom)
- **cart.php**: Standalone receipt page (optional, not used in single-page flow)
- **add_to_cart.php**: Validates input, adds to session cart, redirects back to index
- **update_cart.php**: Validates input/action, updates cart quantities, redirects back to index
- **db.php**: PDO connection with error handling
- **styles.css**: Simple styling with receipt section styling
