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

DESCRIPTION: User Registration Page
This page handles user registration with comprehensive input validation,
security checks, and error handling. It has been implemented and tested
by the team to ensure data integrity and user account security.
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
        $password = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        $phone = trim($_POST['phone'] ?? '');
        $company = trim($_POST['company'] ?? '');
        
        // Validate input
        if (empty($name)) {
            $error = 'Name is required.';
        } elseif (strlen($name) < 2 || strlen($name) > 100) {
            $error = 'Name must be between 2 and 100 characters.';
        } elseif (empty($email)) {
            $error = 'Email is required.';
        } elseif (!isValidEmail($email)) {
            $error = 'Please enter a valid email address.';
        } elseif (empty($password)) {
            $error = 'Password is required.';
        } elseif (!isValidPassword($password)) {
            $error = 'Password must be at least 6 characters long.';
        } elseif ($password !== $confirm_password) {
            $error = 'Passwords do not match.';
        } elseif (!empty($phone) && !preg_match('/^[0-9\+\-\s\(\)]+$/', $phone)) {
            $error = 'Please enter a valid phone number.';
        } else {
            // Check if email already exists using prepared statement
            $existingUser = fetchRow($conn, "SELECT id FROM users WHERE email = ?", "s", array($email));
            
            if ($existingUser) {
                $error = 'This email address is already registered.';
            } else {
                // Hash password and insert user
                $hashedPassword = hashPassword($password);
                
                $query = "INSERT INTO users (name, email, password, phone, company) VALUES (?, ?, ?, ?, ?)";
                $stmt = executeQuery($conn, $query, "sssss", array($name, $email, $hashedPassword, $phone, $company));
                
                if ($stmt) {
                    $success = 'Registration successful! You can now log in.';
                    $_POST = array();
                } else {
                    $error = 'Registration failed. Please try again later.';
                }
            }
        }
    }
}

$page_title = 'Register - App Development Services';
include 'header.php';
?>

<section style="padding: 60px 0; background-color: #f8f9fa; min-height: 70vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div style="background: white; padding: 40px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                    <h2 style="text-align: center; color: #0066cc; font-weight: bold; margin-bottom: 30px;">
                        Create Account
                    </h2>
                    
                    <?php if (!empty($error)): ?>
                        <div style="background-color: #f8d7da; color: #721c24; padding: 12px; border-radius: 4px; margin-bottom: 20px; border: 1px solid #f5c6cb;">
                            <?php echo sanitize($error); ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($success)): ?>
                        <div style="background-color: #d4edda; color: #155724; padding: 12px; border-radius: 4px; margin-bottom: 20px; border: 1px solid #c3e6cb;">
                            <?php echo sanitize($success); ?>
                            <a href="login.php" style="color: #0066cc; text-decoration: none; font-weight: bold;"> Click here to login</a>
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
                            <label for="password" style="color: #333; font-weight: 500;">Password *</label>
                            <input type="password" class="form-control" id="password" name="password" required style="border-color: #0066cc;">
                            <small style="color: #666;">Minimum 6 characters</small>
                        </div>
                        
                        <div class="mb-3">
                            <label for="confirm_password" style="color: #333; font-weight: 500;">Confirm Password *</label>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" required style="border-color: #0066cc;">
                        </div>
                        
                        <div class="mb-3">
                            <label for="phone" style="color: #333; font-weight: 500;">Phone Number</label>
                            <input type="tel" class="form-control" id="phone" name="phone" 
                                   value="<?php echo sanitize($_POST['phone'] ?? ''); ?>" style="border-color: #0066cc;">
                        </div>
                        
                        <div class="mb-3">
                            <label for="company" style="color: #333; font-weight: 500;">Company Name</label>
                            <input type="text" class="form-control" id="company" name="company" 
                                   value="<?php echo sanitize($_POST['company'] ?? ''); ?>" style="border-color: #0066cc;">
                        </div>
                        
                        <button type="submit" class="btn btn-success w-100" style="background-color: #00cc66; border: none; padding: 10px; font-weight: bold;">
                            Create Account
                        </button>
                    </form>
                    
                    <p style="text-align: center; margin-top: 20px; color: #666;">
                        Already have an account? 
                        <a href="login.php" style="color: #0066cc; text-decoration: none; font-weight: bold;">Login here</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
