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

DESCRIPTION: Services Page
This page displays all available services with pagination and proper security.
It has been implemented and tested by the team to provide detailed information
about each service with secure order processing.
================================================================================
*/

session_start();
include 'db.php';

$page_title = 'Services - App Development Services';

// Pagination setup
$items_per_page = 3;
$current_page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$current_page = max(1, $current_page);

// Get total number of services
$total_result = fetchAll($conn, "SELECT COUNT(*) as count FROM services");
$total_services = $total_result[0]['count'] ?? 0;
$total_pages = ceil($total_services / $items_per_page);
$current_page = min($current_page, $total_pages);

// Calculate offset
$offset = ($current_page - 1) * $items_per_page;

// Fetch services for current page
$services = fetchAll($conn, 
    "SELECT id, name, description, price, duration, features FROM services ORDER BY id LIMIT ? OFFSET ?",
    "ii",
    array($items_per_page, $offset)
);

include 'header.php';
?>

<section style="background-color: #0066cc; color: white; padding: 40px 0; text-align: center;">
    <div class="container">
        <h1 style="font-weight: bold; margin-bottom: 10px;">Our Services</h1>
        <p style="font-size: 1.1rem; opacity: 0.95;">Complete solutions for all your web and app development needs</p>
    </div>
</section>

<section style="padding: 60px 0; background-color: #f8f9fa;">
    <div class="container">
        <?php if (!empty($services)): ?>
            <?php foreach ($services as $service): ?>
                <div class="row mb-5" style="background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                    <div class="col-md-8">
                        <h3 style="color: #0066cc; font-weight: bold; margin-bottom: 15px;">
                            <?php echo sanitize($service['name']); ?>
                        </h3>
                        
                        <p style="color: #666; line-height: 1.6; margin-bottom: 15px;">
                            <?php echo sanitize($service['description']); ?>
                        </p>
                        
                        <p style="color: #666; margin-bottom: 10px;">
                            <strong>Duration:</strong> <?php echo sanitize($service['duration']); ?>
                        </p>
                        
                        <p style="color: #666; margin-bottom: 15px;">
                            <strong>Features:</strong> <?php echo sanitize($service['features']); ?>
                        </p>
                    </div>
                    
                    <div class="col-md-4" style="text-align: right;">
                        <p style="color: #00cc66; font-size: 2.5rem; font-weight: bold; margin-bottom: 20px;">
                            $<?php echo number_format($service['price'] / 100, 2); ?>
                        </p>
                        
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <a href="order_process.php?service_id=<?php echo sanitize($service['id']); ?>" class="btn btn-success btn-lg" style="background-color: #00cc66; border: none; width: 100%;">
                                Order Now
                            </a>
                        <?php else: ?>
                            <a href="login.php" class="btn btn-success btn-lg" style="background-color: #00cc66; border: none; width: 100%;">
                                Login to Order
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
            
            <!-- Pagination -->
            <?php if ($total_pages > 1): ?>
                <nav style="margin-top: 40px;">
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
            <div style="text-align: center; padding: 40px;">
                <p style="color: #666; font-size: 1.1rem;">No services available at the moment.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'footer.php'; ?>
