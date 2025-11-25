<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "bookstore_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Escape helper
function esc($str) {
    global $conn;
    return $conn->real_escape_string(trim($str));
}

// Query helpers
function q($sql) {
    global $conn;
    return $conn->query($sql);
}

function fetch_one($sql) {
    $res = q($sql);
    return $res ? $res->fetch_assoc() : null;
}

function fetch_all($sql) {
    $res = q($sql);
    return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
}

// Authentication helpers
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function current_user() {
    if (!is_logged_in()) return null;
    return fetch_one("SELECT * FROM user WHERE ID=" . intval($_SESSION['user_id']));
}

// Role helpers
function is_staff() {
    return is_logged_in() && isset($_SESSION['role']) && $_SESSION['role'] === 'staff';
}

function is_user() {
    return is_logged_in() && isset($_SESSION['role']) && $_SESSION['role'] === 'user';
}

// Redirect helpers
function require_login() {
    if (!is_logged_in()) {
        header("Location: login.php");
        exit;
    }
}

function require_staff() {
    if (!is_staff()) {
        die("Access denied");
    }
}
