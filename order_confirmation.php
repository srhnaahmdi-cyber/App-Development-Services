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

DESCRIPTION: Order Confirmation Page
This page displays the confirmation message after a user successfully places
an order. It has been implemented by the team to provide users with order
details and next steps.
================================================================================
*/

// Order Confirmation Page - Show confirmation after placing an order
include 'db.php';
include 'header.php';

$page_title = 'Order Confirmation - App Development Services';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

if (!isset($_GET['order_id'])) {
    header('Location: dashboard.php');
    exit();
}

$order_id = intval($_GET['order_id']);
$user_id = $_SESSION['user_id'];

$order_query = "SELECT o.*, s.name as service_name, s.price FROM orders o 
                JOIN services s ON o.service_id = s.id 
                WHERE o.id = $order_id AND o.user_id = $user_id";
$order_result = mysqli_query($conn, $order_query);

if (mysqli_num_rows($order_result) == 0) {
    header('Location: dashboard.php');
    exit();
}

$order = mysqli_fetch_assoc($order_result);
?>

<section style="padding: 80px 0; background-color: #f8f9fa; min-height: 70vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div style="background: white; padding: 40px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); text-align: center;">
                    <div style="font-size: 4rem; color: #00cc66; margin-bottom: 20px;">
                        ✓
                    </div>
                    
                    <h2 style="color: #0066cc; font-weight: bold; margin-bottom: 20px;">
                        Order Placed Successfully!
                    </h2>
                    
                    <p style="color: #666; font-size: 1.1rem; margin-bottom: 30px;">
                        Thank you for your order. We'll get started on your project right away.
                    </p>
                    
                    <div style="background-color: #f8f9fa; padding: 20px; border-radius: 8px; margin-bottom: 30px; text-align: left;">
                        <p style="color: #333; margin-bottom: 10px;">
                            <strong>Order ID:</strong> #<?php echo $order_id; ?>
                        </p>
                        <p style="color: #333; margin-bottom: 10px;">
                            <strong>Service:</strong> <?php echo htmlspecialchars($order['service_name']); ?>
                        </p>
                        <p style="color: #333; margin-bottom: 10px;">
                            <strong>Price:</strong> $<?php echo number_format($order['price'], 2); ?>
                        </p>
                        <p style="color: #333; margin-bottom: 0;">
                            <strong>Status:</strong> <span style="background-color: #ff9800; color: white; padding: 3px 8px; border-radius: 3px;">Pending</span>
                        </p>
                    </div>
                    
                    <p style="color: #666; margin-bottom: 30px;">
                        You will receive an email confirmation shortly. You can track your order status in your dashboard.
                    </p>
                    
                    <a href="dashboard.php" class="btn btn-primary" style="background-color: #0066cc; border: none; padding: 10px 30px; margin-right: 10px;">
                        View Dashboard
                    </a>
                    <a href="services.php" class="btn btn-success" style="background-color: #00cc66; border: none; padding: 10px 30px;">
                        Browse More Services
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
