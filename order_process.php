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

DESCRIPTION: Order Processing Handler
This file processes service orders with comprehensive validation and security.
It has been implemented and tested by the team to handle order creation safely.
================================================================================
*/

session_start();
include 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Validate service_id parameter
if (!isset($_GET['service_id']) || !is_numeric($_GET['service_id'])) {
    header('Location: services.php?error=invalid_service');
    exit();
}

$user_id = (int)$_SESSION['user_id'];
$service_id = (int)$_GET['service_id'];

// Verify service exists using prepared statement
$service = fetchRow($conn, "SELECT id, name, price FROM services WHERE id = ?", "i", array($service_id));

if (!$service) {
    header('Location: services.php?error=service_not_found');
    exit();
}

// Create order using prepared statement
$query = "INSERT INTO orders (user_id, service_id, status) VALUES (?, ?, 'pending')";
$stmt = executeQuery($conn, $query, "ii", array($user_id, $service_id));

if ($stmt) {
    $order_id = getLastId($conn);
    header('Location: order_confirmation.php?order_id=' . $order_id);
    exit();
} else {
    error_log("Failed to create order for user: " . $user_id . ", service: " . $service_id);
    header('Location: services.php?error=order_failed');
    exit();
}
?>
