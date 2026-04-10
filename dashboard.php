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

DESCRIPTION: User Dashboard Page
This page displays the user's profile information and order history with
proper session validation and security. It has been implemented and tested
by the team to provide users with a secure account management interface.
================================================================================
*/

session_start();
include 'db.php';

// Check session timeout
if (!setSessionTimeout(1800)) {
    session_destroy();
    header('Location: login.php?error=session_expired');
    exit();
}

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = (int)$_SESSION['user_id'];

// Fetch user information using prepared statement
$user = fetchRow($conn, "SELECT id, name, email, phone, company, created_at FROM users WHERE id = ?", "i", array($user_id));

if (!$user) {
    session_destroy();
    header('Location: login.php?error=user_not_found');
    exit();
}

// Fetch user orders with pagination
$items_per_page = 5;
$current_page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$current_page = max(1, $current_page);

// Get total orders count
$total_result = fetchAll($conn, "SELECT COUNT(*) as count FROM orders WHERE user_id = ?", "i", array($user_id));
$total_orders = $total_result[0]['count'] ?? 0;
$total_pages = ceil($total_orders / $items_per_page);
$current_page = min($current_page, $total_pages);

$offset = ($current_page - 1) * $items_per_page;

// Fetch orders
$orders = fetchAll($conn,
    "SELECT o.id, o.service_id, o.status, o.order_date, o.due_date, s.name as service_name, s.price 
     FROM orders o 
     JOIN services s ON o.service_id = s.id 
     WHERE o.user_id = ? 
     ORDER BY o.order_date DESC 
     LIMIT ? OFFSET ?",
    "iii",
    array($user_id, $items_per_page, $offset)
);

$page_title = 'Dashboard - App Development Services';
include 'header.php';
?>

<section style="background-color: #0066cc; color: white; padding: 40px 0;">
    <div class="container">
        <h1 style="font-weight: bold; margin-bottom: 10px;">Welcome, <?php echo sanitize($user['name']); ?>!</h1>
        <p style="font-size: 1.1rem; opacity: 0.95;">Manage your profile and view your orders</p>
    </div>
</section>

<section style="padding: 60px 0; background-color: #f8f9fa;">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4">
                <div style="background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                    <h3 style="color: #0066cc; font-weight: bold; margin-bottom: 20px;">My Profile</h3>
                    
                    <p style="color: #666; margin-bottom: 10px;">
                        <strong>Name:</strong> <?php echo sanitize($user['name']); ?>
                    </p>
                    
                    <p style="color: #666; margin-bottom: 10px;">
                        <strong>Email:</strong> <?php echo sanitize($user['email']); ?>
                    </p>
                    
                    <?php if (!empty($user['phone'])): ?>
                        <p style="color: #666; margin-bottom: 10px;">
                            <strong>Phone:</strong> <?php echo sanitize($user['phone']); ?>
                        </p>
                    <?php endif; ?>
                    
                    <?php if (!empty($user['company'])): ?>
                        <p style="color: #666; margin-bottom: 10px;">
                            <strong>Company:</strong> <?php echo sanitize($user['company']); ?>
                        </p>
                    <?php endif; ?>
                    
                    <p style="color: #666; margin-bottom: 20px;">
                        <strong>Member Since:</strong> <?php echo sanitize(date('M d, Y', strtotime($user['created_at']))); ?>
                    </p>
                    
                    <a href="edit_profile.php" class="btn btn-primary" style="background-color: #0066cc; border: none; width: 100%; margin-bottom: 10px;">
                        Edit Profile
                    </a>
                    <a href="logout.php" class="btn btn-danger" style="background-color: #dc3545; border: none; width: 100%;">
                        Logout
                    </a>
                </div>
            </div>
            
            <div class="col-md-8">
                <div style="background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                    <h3 style="color: #0066cc; font-weight: bold; margin-bottom: 20px;">My Orders</h3>
                    
                    <?php if (!empty($orders)): ?>
                        <div class="table-responsive">
                            <table class="table" style="margin-bottom: 0;">
                                <thead style="background-color: #f8f9fa;">
                                    <tr>
                                        <th style="color: #0066cc;">Service</th>
                                        <th style="color: #0066cc;">Price</th>
                                        <th style="color: #0066cc;">Status</th>
                                        <th style="color: #0066cc;">Order Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($orders as $order): ?>
                                        <tr>
                                            <td><?php echo sanitize($order['service_name']); ?></td>
                                            <td>$<?php echo number_format($order['price'] / 100, 2); ?></td>
                                            <td>
                                                <?php
                                                $status_color = match($order['status']) {
                                                    'pending' => '#ffc107',
                                                    'in_progress' => '#17a2b8',
                                                    'completed' => '#28a745',
                                                    'cancelled' => '#dc3545',
                                                    default => '#6c757d'
                                                };
                                                ?>
                                                <span style="background-color: <?php echo $status_color; ?>; color: white; padding: 5px 10px; border-radius: 4px; font-size: 0.9rem;">
                                                    <?php echo sanitize(ucfirst($order['status'])); ?>
                                                </span>
                                            </td>
                                            <td><?php echo sanitize(date('M d, Y', strtotime($order['order_date']))); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Pagination -->
                        <?php if ($total_pages > 1): ?>
                            <nav style="margin-top: 20px;">
                                <ul class="pagination justify-content-center">
                                    <?php if ($current_page > 1): ?>
                                        <li class="page-item">
                                            <a class="page-link" href="?page=1" style="color: #0066cc;">First</a>
                                        </li>
                                        <li class="page-item">
                                            <a class="page-link" href="?page=<?php echo $current_page - 1; ?>" style="color: #0066cc;">Previous</a>
                                        </li>
                                    <?php endif; ?>
                                    
                                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                        <?php if ($i == $current_page): ?>
                                            <li class="page-item active">
                                                <span class="page-link" style="background-color: #0066cc; border-color: #0066cc;"><?php echo $i; ?></span>
                                            </li>
                                        <?php else: ?>
                                            <li class="page-item">
                                                <a class="page-link" href="?page=<?php echo $i; ?>" style="color: #0066cc;"><?php echo $i; ?></a>
                                            </li>
                                        <?php endif; ?>
                                    <?php endfor; ?>
                                    
                                    <?php if ($current_page < $total_pages): ?>
                                        <li class="page-item">
                                            <a class="page-link" href="?page=<?php echo $current_page + 1; ?>" style="color: #0066cc;">Next</a>
                                        </li>
                                        <li class="page-item">
                                            <a class="page-link" href="?page=<?php echo $total_pages; ?>" style="color: #0066cc;">Last</a>
                                        </li>
                                    <?php endif; ?>
                                </ul>
                            </nav>
                        <?php endif; ?>
                    <?php else: ?>
                        <p style="color: #666; text-align: center; padding: 20px;">
                            You haven't placed any orders yet. <a href="services.php" style="color: #0066cc;">Browse services</a>
                        </p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
