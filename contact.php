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

DESCRIPTION: Contact Page
This page allows visitors to send messages with comprehensive input validation,
security checks, and database integration. It has been implemented and tested
by the team to ensure message integrity and prevent abuse.
================================================================================
*/

session_start();
include 'db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Verify CSRF token
    if (!isset($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
        $error = 'Security token validation failed. Please try again.';
    } else {
        // Get and sanitize input
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $subject = trim($_POST['subject'] ?? '');
        $message = trim($_POST['message'] ?? '');
        
        // Validate input
        if (empty($name)) {
            $error = 'Name is required.';
        } elseif (strlen($name) < 2 || strlen($name) > 100) {
            $error = 'Name must be between 2 and 100 characters.';
        } elseif (empty($email)) {
            $error = 'Email is required.';
        } elseif (!isValidEmail($email)) {
            $error = 'Please enter a valid email address.';
        } elseif (empty($subject)) {
            $error = 'Subject is required.';
        } elseif (strlen($subject) < 3 || strlen($subject) > 150) {
            $error = 'Subject must be between 3 and 150 characters.';
        } elseif (empty($message)) {
            $error = 'Message is required.';
        } elseif (strlen($message) < 10 || strlen($message) > 5000) {
            $error = 'Message must be between 10 and 5000 characters.';
        } else {
            // Insert message using prepared statement
            $query = "INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)";
            $stmt = executeQuery($conn, $query, "ssss", array($name, $email, $subject, $message));
            
            if ($stmt) {
                $success = 'Thank you for your message! We will get back to you soon.';
                $_POST = array();
            } else {
                $error = 'Error sending message. Please try again later.';
                error_log("Failed to insert contact message from: " . $email);
            }
        }
    }
}

$page_title = 'Contact Us - App Development Services';
include 'header.php';
?>

<section style="background-color: #0066cc; color: white; padding: 40px 0; text-align: center;">
    <div class="container">
        <h1 style="font-weight: bold; margin-bottom: 10px;">Contact Us</h1>
        <p style="font-size: 1.1rem; opacity: 0.95;">Get in touch with our team. We'd love to hear from you!</p>
    </div>
</section>

<section style="padding: 60px 0;">
    <div class="container">
        <div class="row">
            <div class="col-md-6 mb-4">
                <h3 style="color: #0066cc; font-weight: bold; margin-bottom: 20px;">Contact Information</h3>
                
                <div style="margin-bottom: 20px;">
                    <h5 style="color: #333; font-weight: bold;">Email</h5>
                    <p style="color: #666;">info@appdev.com</p>
                </div>
                
                <div style="margin-bottom: 20px;">
                    <h5 style="color: #333; font-weight: bold;">Phone</h5>
                    <p style="color: #666;">+1 (555) 123-4567</p>
                </div>
                
                <div style="margin-bottom: 20px;">
                    <h5 style="color: #333; font-weight: bold;">Address</h5>
                    <p style="color: #666;">123 Tech Street<br>Silicon Valley, CA 94025</p>
                </div>
                
                <div style="margin-top: 30px;">
                    <h5 style="color: #333; font-weight: bold;">Follow Us</h5>
                    <a href="#" style="color: #0066cc; margin-right: 15px; text-decoration: none;">Facebook</a>
                    <a href="#" style="color: #0066cc; margin-right: 15px; text-decoration: none;">Twitter</a>
                    <a href="#" style="color: #0066cc; margin-right: 15px; text-decoration: none;">LinkedIn</a>
                    <a href="#" style="color: #0066cc; text-decoration: none;">Instagram</a>
                </div>
            </div>
            
            <div class="col-md-6">
                <h3 style="color: #0066cc; font-weight: bold; margin-bottom: 20px;">Send us a Message</h3>
                
                <?php if (!empty($error)): ?>
                    <div style="background-color: #f8d7da; color: #721c24; padding: 12px; border-radius: 4px; margin-bottom: 20px; border: 1px solid #f5c6cb;">
                        <?php echo sanitize($error); ?>
                    </div>
                <?php endif; ?>
                
                <?php if (!empty($success)): ?>
                    <div style="background-color: #d4edda; color: #155724; padding: 12px; border-radius: 4px; margin-bottom: 20px; border: 1px solid #c3e6cb;">
                        <?php echo sanitize($success); ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                    
                    <div class="mb-3">
                        <label for="name" style="color: #333; font-weight: 500;">Full Name *</label>
                        <input type="text" class="form-control" id="name" name="name" 
                               value="<?php echo sanitize($_POST['name'] ?? ''); ?>" required style="border-color: #0066cc;">
                    </div>
                    
                    <div class="mb-3">
                        <label for="email" style="color: #333; font-weight: 500;">Email Address *</label>
                        <input type="email" class="form-control" id="email" name="email" 
                               value="<?php echo sanitize($_POST['email'] ?? ''); ?>" required style="border-color: #0066cc;">
                    </div>
                    
                    <div class="mb-3">
                        <label for="subject" style="color: #333; font-weight: 500;">Subject *</label>
                        <input type="text" class="form-control" id="subject" name="subject" 
                               value="<?php echo sanitize($_POST['subject'] ?? ''); ?>" required style="border-color: #0066cc;">
                    </div>
                    
                    <div class="mb-3">
                        <label for="message" style="color: #333; font-weight: 500;">Message *</label>
                        <textarea class="form-control" id="message" name="message" rows="5" required style="border-color: #0066cc;"><?php echo sanitize($_POST['message'] ?? ''); ?></textarea>
                        <small style="color: #666;">Minimum 10 characters</small>
                    </div>
                    
                    <button type="submit" class="btn btn-success w-100" style="background-color: #00cc66; border: none; padding: 10px; font-weight: bold;">
                        Send Message
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
