# 🛒 PHP Grocery Store Tutorial - Learn Backend Development Step by Step

> **Perfect for beginners!** This tutorial explains every PHP function and concept used in this project.

---

## 📚 Table of Contents
1. [What You'll Learn](#what-youll-learn)
2. [Project Overview](#project-overview)
3. [File-by-File Tutorial](#file-by-file-tutorial)
4. [PHP Functions Explained](#php-functions-explained)
5. [Database Concepts](#database-concepts)
6. [Security Concepts](#security-concepts)
7. [Practice Exercises](#practice-exercises)

---

## 🎯 What You'll Learn

By the end of this tutorial, you'll understand:
- ✅ How to connect PHP to MySQL database
- ✅ How to use PHP sessions to store data
- ✅ How to handle forms and user input
- ✅ How to prevent common security vulnerabilities
- ✅ How to create a shopping cart system

---

## 🗂️ Project Overview

This is a **simple grocery store** with:
- **Product catalog** - Display items from database
- **Shopping cart** - Add/remove items
- **Receipt** - Show total price

### How It Works (Simple Flow)
```
1. User visits index.php → sees products
2. User clicks "Add to Cart" → goes to add_to_cart.php
3. add_to_cart.php saves item to session → redirects back
4. index.php shows updated cart in receipt section
5. User can + / - / Remove items via update_cart.php
```

---

## 📁 File-by-File Tutorial

### 1. `db.php` - Database Connection

**Purpose:** Connect to MySQL database

```php
<?php
// Database configuration - like a login credentials
$host = "localhost";      // Server address (localhost = your computer)
$dbname = "practice";     // Database name
$user = "root";           // Username (default for XAMPP)
$pass = "";              // Password (empty for XAMPP default)

try {
    // Create connection using PDO (PHP Data Objects)
    // PDO is the modern way to connect to databases in PHP
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    
    // Set error mode to throw exceptions when errors occur
    // This helps us catch and handle database errors
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
} catch (PDOException $e) {
    // If connection fails, stop execution and show error message
    die("DB Error: " . $e->getMessage());
}
?>
```

#### 🔍 Functions Explained:

| Function | What It Does | Example |
|----------|-------------|---------|
| `new PDO()` | Creates database connection | `new PDO("mysql:host=localhost;dbname=practice", "root", "")` |
| `setAttribute()` | Sets connection settings | `$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION)` |
| `die()` | Stops execution and prints message | `die("Error: " . $message)` |

---

### 2. `index.php` - Main Page (Catalog + Receipt)

**Purpose:** Display products and shopping cart receipt

```php
<?php
// Start or resume a session
// Sessions store data that persists across page loads
// Think of it like a temporary storage for each visitor
session_start();

// Include the database connection file
// 'require' means this file MUST exist, or PHP will stop
require 'db.php';

// ============================================
// PART 1: FETCH ALL PRODUCTS FROM DATABASE
// ============================================

// Query the database to get all products
// query() is used for simple SELECT statements without variables
$stmt = $conn->query("SELECT * FROM products");

// Fetch all results as an array
// PDO::FETCH_ASSOC means return data as associative array (column names as keys)
$products = $stmt->fetchAll();

// ============================================
// PART 2: FETCH CART ITEMS FROM DATABASE
// ============================================

// Get cart from session, or empty array if not set
// ?? is the "null coalescing operator" - provides default value if null
$cart = $_SESSION['cart'] ?? [];

// Initialize variables for cart display
$cartTotal = 0;      // Will store total price
$cartItems = [];     // Will store product details from DB

// Only query database if cart is not empty
if (!empty($cart)) {
    
    // Get all product IDs from cart (array_keys gets the keys)
    $ids = array_keys($cart);
    
    // Create placeholders for prepared statement
    // If cart has 3 items, this creates "?,?,?"
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    
    // Prepare SQL statement with placeholders
    // This prevents SQL injection attacks
    $stmt = $conn->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
    
    // Execute with actual values
    $stmt->execute($ids);
    
    // Fetch results
    $cartItems = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
```

#### 🔍 Functions Explained:

| Function | What It Does | Example |
|----------|-------------|---------|
| `session_start()` | Starts/resumes user session | Must be called before any output |
| `require 'file'` | Includes another PHP file | `require 'db.php'` |
| `$conn->query()` | Execute simple SQL query | `$conn->query("SELECT * FROM products")` |
| `fetchAll()` | Get all results as array | `$stmt->fetchAll(PDO::FETCH_ASSOC)` |
| `$_SESSION['cart']` | Access session data | `$_SESSION['cart'] ?? []` |
| `array_keys()` | Get all keys from array | `array_keys(['1'=>2, '2'=>3])` returns `[1,2]` |
| `array_fill()` | Fill array with values | `array_fill(0, 3, '?')` returns `['?','?','?']` |
| `implode()` | Join array into string | `implode(',', ['?','?'])` returns `"?,?"` |
| `count()` | Count items in array | `count([1,2,3])` returns `3` |
| `!empty()` | Check if not empty | `!empty($cart)` returns true if cart has items |
| `$conn->prepare()` | Prepare SQL statement | `$conn->prepare("SELECT * FROM table WHERE id=?")` |
| `$stmt->execute()` | Execute prepared statement | `$stmt->execute([$id])` |

#### HTML/PHP Mixed Section Explained:

```php
<!-- Loop through each product and display it -->
<?php foreach ($products as $product): ?>
    <form method="POST" action="add_to_cart.php">
        
        <!-- htmlspecialchars() prevents XSS attacks -->
        <!-- It converts special characters to HTML entities -->
        <div class="product-name">
            <?= htmlspecialchars($product['name']) ?>
        </div>
        
        <!-- number_format() formats numbers with decimals -->
        <div class="product-price">
            RM <?= number_format($product['price'], 2) ?>
        </div>
        
        <!-- Hidden input sends product ID without showing it -->
        <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
        
        <button type="submit">Add to Cart</button>
    </form>
<?php endforeach; ?>
```

| Function | What It Does | Why We Use It |
|----------|-------------|---------------|
| `foreach` | Loop through array | Display each product |
| `htmlspecialchars()` | Convert special chars to HTML | **Security:** Prevents XSS attacks |
| `number_format($num, 2)` | Format with 2 decimals | Show price as "2.50" instead of "2.5" |
| `type="hidden"` | Hidden form field | Send data without displaying it |

---

### 3. `add_to_cart.php` - Add Items to Cart

**Purpose:** Handle "Add to Cart" button clicks

```php
<?php
// Start session to access cart data
session_start();

// ============================================
// STEP 1: VALIDATE USER INPUT
// ============================================

// filter_input() gets and validates input in one step
// INPUT_POST means we're looking at POST data (form submission)
// FILTER_VALIDATE_INT ensures the value is an integer
$id = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);

// Check if validation failed or ID is less than 1
if (!$id || $id < 1) {
    // Redirect back to main page if invalid
    header("Location: index.php");
    exit;  // Stop execution immediately
}

// ============================================
// STEP 2: INITIALIZE CART IF NEEDED
// =========================================

// Check if cart doesn't exist in session yet
if (!isset($_SESSION['cart'])) {
    // Create empty cart array
    $_SESSION['cart'] = [];
}

// ============================================
// STEP 3: ADD OR UPDATE ITEM
// =========================================

// Check if product already in cart
if (isset($_SESSION['cart'][$id])) {
    // Product exists → increase quantity by 1
    $_SESSION['cart'][$id]++;
} else {
    // Product not in cart → add with quantity 1
    $_SESSION['cart'][$id] = 1;
}

// ============================================
// STEP 4: REDIRECT BACK
// =========================================

// Send user back to main page
header("Location: index.php");
exit;  // Always use exit after header redirect
?>
```

#### 🔍 Functions Explained:

| Function | What It Does | Example |
|----------|-------------|---------|
| `filter_input()` | Get and validate input | `filter_input(INPUT_POST, 'field', FILTER_VALIDATE_INT)` |
| `INPUT_POST` | Look in POST data | Form submissions |
| `FILTER_VALIDATE_INT` | Ensure value is integer | Returns `false` if not valid integer |
| `!$id` | Check if false/null | `!false` is `true` |
| `isset()` | Check if variable exists | `isset($_SESSION['cart'])` |
| `!isset()` | Check if variable NOT exists | `!isset($variable)` |
| `header("Location: ...")` | Redirect to another page | `header("Location: index.php")` |
| `exit` | Stop script execution | Always use after redirect |

#### 🧠 Logic Flow:

```
User clicks "Add to Cart"
        ↓
Form submits to add_to_cart.php with product_id
        ↓
Validate: Is product_id a valid number?
        ↓
No → Redirect back (security!)
        ↓
Yes → Check if cart exists
        ↓
No cart → Create empty cart
        ↓
Check if product already in cart
        ↓
Yes → Increase quantity
No → Add with quantity 1
        ↓
Redirect back to index.php
```

---

### 4. `update_cart.php` - Modify Cart Quantities

**Purpose:** Handle +, -, and Remove buttons

```php
<?php
session_start();

// ============================================
// STEP 1: VALIDATE INPUTS
// =========================================

// Get and validate product ID
$id = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);

// Get action (increase, decrease, or remove)
// FILTER_SANITIZE_SPECIAL_CHARS removes special characters
$action = filter_input(INPUT_POST, 'action', FILTER_SANITIZE_SPECIAL_CHARS);

// Check if ID is invalid or product not in cart
if (!$id || $id < 1 || !isset($_SESSION['cart'][$id])) {
    header("Location: index.php");
    exit;
}

// ============================================
// STEP 2: VALIDATE ACTION (SECURITY!)
// =========================================

// Define allowed actions - WHITELIST approach
$allowed_actions = ['increase', 'decrease', 'remove'];

// Check if submitted action is in allowed list
// in_array() checks if value exists in array
// true means strict type checking
if (!in_array($action, $allowed_actions, true)) {
    header("Location: index.php");
    exit;
}

// ============================================
// STEP 3: PERFORM ACTION
// =========================================

// switch is like multiple if-else statements
// It's cleaner when checking one variable against many values
switch ($action) {
    
    case 'increase':
        // Add 1 to quantity
        $_SESSION['cart'][$id]++;
        break;  // Exit switch statement
    
    case 'decrease':
        // Subtract 1 from quantity
        $_SESSION['cart'][$id]--;
        
        // If quantity reaches 0 or less, remove item
        if ($_SESSION['cart'][$id] <= 0) {
            // unset() removes variable/array element
            unset($_SESSION['cart'][$id]);
        }
        break;
    
    case 'remove':
        // Remove item completely regardless of quantity
        unset($_SESSION['cart'][$id]);
        break;
}

// ============================================
// STEP 4: REDIRECT BACK
// =========================================

header("Location: index.php");
exit;
?>
```

#### 🔍 Functions Explained:

| Function | What It Does | Example |
|----------|-------------|---------|
| `FILTER_SANITIZE_SPECIAL_CHARS` | Remove special HTML characters | Prevents XSS in text fields |
| `in_array($val, $array, true)` | Check if value exists in array | `in_array('increase', $allowed, true)` |
| `switch ($var)` | Multiple condition checking | Cleaner than many if-else |
| `case 'value':` | Match value in switch | `case 'increase':` |
| `break` | Exit switch/if/loop | Stop execution of current block |
| `unset()` | Delete variable/array element | `unset($_SESSION['cart'][$id])` |

#### 🧠 Logic Flow:

```
User clicks +, -, or Remove
        ↓
Form submits to update_cart.php
        ↓
Validate: Is product_id valid?
        ↓
No → Redirect back
        ↓
Yes → Is action in allowed list?
        ↓
No → Redirect back (security!)
        ↓
Yes → Perform action:
        • increase → quantity + 1
        • decrease → quantity - 1 (remove if 0)
        • remove → delete item
        ↓
Redirect back to index.php
```

---

### 5. `cart.php` - Standalone Receipt Page

**Purpose:** Display full-page cart (optional, not used in main flow)

> **Note:** This file is similar to index.php's receipt section but as a standalone page.

Key concepts are the same as index.php:
- `session_start()` - Access session
- `require 'db.php'` - Database connection
- Prepared statements - Secure database queries
- `htmlspecialchars()` - XSS prevention

---

## 🔐 Security Concepts Explained

### 1. SQL Injection Prevention

**❌ BAD - Never do this:**
```php
// DANGEROUS! User can inject malicious SQL
$id = $_POST['product_id'];
$stmt = $conn->query("SELECT * FROM products WHERE id = $id");
// Hacker can send: 1; DROP TABLE products; --
```

**✅ GOOD - Use prepared statements:**
```php
// SAFE! Database treats input as data only
$id = $_POST['product_id'];
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
// Even if hacker sends malicious code, it's treated as text
```

### 2. XSS (Cross-Site Scripting) Prevention

**❌ BAD - Never do this:**
```php
// DANGEROUS! User can inject JavaScript
echo $product['name'];
// Hacker can set name to: <script>alert('hacked')</script>
```

**✅ GOOD - Use htmlspecialchars():**
```php
// SAFE! Special characters are converted to HTML entities
echo htmlspecialchars($product['name']);
// <script> becomes <script> - harmless text
```

### 3. Input Validation

**Always validate before using:**
```php
// Check if it's a valid integer
$id = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);

// Check if it's in allowed list
$allowed = ['increase', 'decrease', 'remove'];
if (!in_array($action, $allowed, true)) {
    exit; // Reject invalid action
}
```

### 4. Database-Driven Pricing

**❌ BAD - Trusting client-side prices:**
```php
// User can modify price in browser before submitting
$price = $_POST['price']; // DON'T DO THIS!
```

**✅ GOOD - Always get price from database:**
```php
// Price always comes from trusted database
$stmt = $conn->prepare("SELECT price FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();
$price = $product['price']; // SAFE!
```

---

## 🗄️ Database Setup

Run this SQL in phpMyAdmin or MySQL:

```sql
-- Create database
CREATE DATABASE practice;
USE practice;

-- Create products table
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL
);

-- Add sample products
INSERT INTO products (name, price) VALUES
('Apple', 2.50),
('Banana', 1.80),
('Milk', 5.00),
('Bread', 3.20),
('Eggs', 6.00),
('Rice', 12.00);
```

---

## 📝 Practice Exercises

### Beginner Level
1. **Add a new product** to the database and see it appear
2. **Change a product price** in database and watch it update in cart
3. **Add product images** - store image URL in database and display it

### Intermediate Level
4. **Add quantity selector** - Let users choose quantity when adding to cart
5. **Add cart total item count** - Show "3 items in cart" in header
6. **Add empty cart button** - Clear entire cart at once

### Advanced Level
7. **Add user login system** - Save cart to database per user
8. **Add checkout process** - Create orders table and save purchases
9. **Add inventory tracking** - Decrease stock when purchased

---

## 🐛 Common Errors & Solutions

| Error | Cause | Solution |
|-------|-------|----------|
| `session_start(): Cannot start session` | Output before session_start() | Put `session_start()` at very top of file |
| `Undefined index: cart` | Trying to access session that doesn't exist | Use `$_SESSION['cart'] ?? []` |
| `SQLSTATE[HY000] [1049] Unknown database` | Database doesn't exist | Create database in phpMyAdmin |
| `PDOException: could not find driver` | PDO MySQL extension not enabled | Enable `extension=pdo_mysql` in php.ini |
| `headers already sent` | Output before header() redirect | Remove echo/print before header() |

---

## 📖 PHP Functions Quick Reference

### Session Functions
- `session_start()` - Start/resume session
- `$_SESSION['key']` - Access session data
- `unset($_SESSION['key'])` - Remove session data

### Database Functions (PDO)
- `new PDO($dsn, $user, $pass)` - Create connection
- `$conn->query($sql)` - Simple query
- `$conn->prepare($sql)` - Prepare statement
- `$stmt->execute($params)` - Execute prepared statement
- `$stmt->fetch()` - Get one row
- `$stmt->fetchAll()` - Get all rows

### Array Functions
- `array_keys($array)` - Get all keys
- `array_fill($start, $count, $value)` - Fill array
- `implode($glue, $array)` - Join array to string
- `count($array)` - Count elements
- `isset($var)` - Check if exists
- `unset($var)` - Delete variable
- `in_array($val, $array)` - Check if value exists

### String/Number Functions
- `htmlspecialchars($str)` - Prevent XSS
- `number_format($num, $decimals)` - Format number
- `filter_input($type, $var, $filter)` - Validate input

### Control Structures
- `if ($condition) { }` - Conditional
- `foreach ($array as $item) { }` - Loop through array
- `switch ($var) { case 'val': ... }` - Multiple conditions
- `??` - Null coalescing (provide default)

---

## 🚀 Next Steps

1. **Study the code** - Read through each file and understand every line
2. **Make small changes** - Try modifying prices, adding products
3. **Add features** - Try the practice exercises
4. **Learn more** - Study PHP documentation at php.net
5. **Build your own** - Create a similar project from scratch

---

## 📚 Resources

- [PHP Official Documentation](https://www.php.net/docs.php)
- [PDO Tutorial](https://www.php.net/manual/en/pdo.prepared-statements.php)
- [PHP Security Guide](https://www.php.net/manual/en/security.php)

---

**Happy Coding! 🎉**

Remember: Every expert was once a beginner. Take your time, experiment, and don't be afraid to break things - that's how you learn!
