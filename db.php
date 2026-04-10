<?php
/*
================================================================================
PROJECT: Internet Application Development Services
ACADEMIC YEAR: 2026
GROUP PROJECT - IT Students

TEAM MEMBERS:
- Raghad Al-Arifi
- Mieaad Al-Hatami
- Banan Al-Hatami
- Arjuana Bajouda
- Afnan Al-Sulami

DESCRIPTION: Database Connection and Helper Functions
This file manages database connections and provides utility functions for
secure database operations. It has been implemented and tested by the team
to ensure proper error handling and security.
================================================================================
*/

$db_host = 'localhost';
$db_user = 'root';
$db_password = '';
$db_name = 'app_dev_services';

$conn = mysqli_connect($db_host, $db_user, $db_password, $db_name);

if (!$conn) {
    error_log("Database connection failed: " . mysqli_connect_error());
    die("Database connection error. Please try again later.");
}

mysqli_set_charset($conn, "utf8mb4");

// Helper function to execute prepared statements safely
function executeQuery($conn, $query, $types = "", $params = array()) {
    $stmt = $conn->prepare($query);
    
    if (!$stmt) {
        error_log("Query preparation failed: " . $conn->error);
        return false;
    }
    
    if (!empty($types) && !empty($params)) {
        if (!$stmt->bind_param($types, ...$params)) {
            error_log("Parameter binding failed: " . $stmt->error);
            return false;
        }
    }
    
    if (!$stmt->execute()) {
        error_log("Query execution failed: " . $stmt->error);
        return false;
    }
    
    return $stmt;
}

// Helper function to fetch single row
function fetchRow($conn, $query, $types = "", $params = array()) {
    $stmt = executeQuery($conn, $query, $types, $params);
    
    if (!$stmt) {
        return false;
    }
    
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $stmt->close();
    
    return $row;
}

// Helper function to fetch all rows
function fetchAll($conn, $query, $types = "", $params = array()) {
    $stmt = executeQuery($conn, $query, $types, $params);
    
    if (!$stmt) {
        return array();
    }
    
    $result = $stmt->get_result();
    $rows = array();
    
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }
    
    $stmt->close();
    return $rows;
}

// Helper function to get last insert ID
function getLastId($conn) {
    return $conn->insert_id;
}

// Helper function to get affected rows
function getAffectedRows($conn) {
    return $conn->affected_rows;
}

// Helper function to validate email format
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

// Helper function to sanitize string output
function sanitize($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

// Helper function to validate password strength
function isValidPassword($password) {
    return strlen($password) >= 6;
}

// Helper function to hash password
function hashPassword($password) {
    return password_hash($password, PASSWORD_BCRYPT);
}

// Helper function to verify password
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

// Helper function to generate CSRF token
function generateCSRFToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Helper function to verify CSRF token
function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// Helper function to set session timeout
function setSessionTimeout($timeout = 1800) {
    if (isset($_SESSION['last_activity'])) {
        if ((time() - $_SESSION['last_activity']) > $timeout) {
            session_unset();
            session_destroy();
            return false;
        }
    }
    $_SESSION['last_activity'] = time();
    return true;
}
?>
