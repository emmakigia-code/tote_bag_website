<?php
// ============================================
// SESSION (ONLY ONCE)
// ============================================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ============================================
// DATABASE CONFIG
// ============================================
define('DB_HOST', 'localhost');
define('DB_NAME', 'totes');
define('DB_USER', 'root');
define('DB_PASS', '');

// ============================================
// PDO CONNECTION
// ============================================
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    die("Database connection failed.");
}

// ============================================
// SAFE HELPERS (NO DUPLICATES)
// ============================================

// Escape output
if (!function_exists('e')) {
    function e($str) {
        return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
    }
}

// ============================================
// CART
// ============================================
if (!function_exists('addToCart')) {
    function addToCart($productId) {
        $_SESSION['cart'] = $_SESSION['cart'] ?? [];

        if (isset($_SESSION['cart'][$productId])) {
            $_SESSION['cart'][$productId]++;
        } else {
            $_SESSION['cart'][$productId] = 1;
        }
    }
}

if (!function_exists('addToWishlist')) {
    function addToWishlist($productId) {
        $_SESSION['wishlist'] = $_SESSION['wishlist'] ?? [];

        if (!in_array($productId, $_SESSION['wishlist'])) {
            $_SESSION['wishlist'][] = $productId;
        }
    }
}

function cartCount() {
    return array_sum($_SESSION['cart'] ?? []);
}

function wishlistCount() {
    return count($_SESSION['wishlist'] ?? []);
}

// ============================================
// ADMIN
// ============================================
if (!function_exists('isAdmin')) {
    function isAdmin() {
        return isset($_SESSION['admin_id']) && ($_SESSION['admin_role'] ?? '') === 'admin';
    }
}

if (!function_exists('loginAdmin')) {
    function loginAdmin($pdo, $email, $password) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND role = 'admin' LIMIT 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['admin_id'] = $user['id'];
            $_SESSION['admin_name'] = $user['name'];
            $_SESSION['admin_role'] = $user['role'];
            return true;
        }

        return "Invalid email or password.";
    }
}

function requireAdmin() {
    if (!isAdmin()) {
        header("Location: admin_login.php");
        exit;
    }
}

function logoutAdmin() {
    session_unset();
    session_destroy();
    header("Location: admin_login.php");
    exit;
}

// ============================================
// PRODUCTS
// ============================================
function getBrands($pdo) {
    return $pdo->query("SELECT * FROM brands ORDER BY name ASC")->fetchAll();
}

function getProducts($pdo, $brandSlug = 'all') {
    if ($brandSlug === 'all') {
        $stmt = $pdo->query("
            SELECT p.*, b.name AS brand_name, b.slug AS brand_slug
            FROM products p
            LEFT JOIN brands b ON p.brand_id = b.id
            WHERE p.status = 1
            ORDER BY p.created_at DESC
        ");
        return $stmt->fetchAll();
    }

    $stmt = $pdo->prepare("
        SELECT p.*, b.name AS brand_name, b.slug AS brand_slug
        FROM products p
        LEFT JOIN brands b ON p.brand_id = b.id
        WHERE p.status = 1 AND b.slug = ?
        ORDER BY p.created_at DESC
    ");
    $stmt->execute([$brandSlug]);
    return $stmt->fetchAll();
}

function getCategories($pdo) {
    return $pdo->query("SELECT * FROM categories ORDER BY id ASC LIMIT 3")->fetchAll();
}

function getProductById($pdo, $id) {
    $stmt = $pdo->prepare("
        SELECT p.*, b.name AS brand_name, c.name AS category_name
        FROM products p
        LEFT JOIN brands b ON p.brand_id = b.id
        LEFT JOIN categories c ON p.category_id = c.id
        WHERE p.id = ?
    ");
    $stmt->execute([$id]);
    return $stmt->fetch();
}