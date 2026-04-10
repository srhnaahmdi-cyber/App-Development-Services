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

DESCRIPTION: User Login Page
This page handles user authentication with secure password verification,
session management, and comprehensive error handling. It has been implemented
and tested by the team to ensure account security.
================================================================================
*/

session_start();
include 'db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Verify CSRF token
    if (!isset($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
        $error = 'Security token validation failed. Please try again.';
    } else {
        // Get and sanitize input
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        
        // Validate input
        if (empty($email)) {
            $error = 'Email is required.';
        } elseif (!isValidEmail($email)) {
            $error = 'Please enter a valid email address.';
        } elseif (empty($password)) {
            $error = 'Password is required.';
        } else {
            // Fetch user by email using prepared statement
            $user = fetchRow($conn, "SELECT id, name, email, password FROM users WHERE email = ?", "s", array($email));
            
            if ($user && verifyPassword($password, $user['password'])) {
                // Set session variables
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['login_time'] = time();
                
                // Redirect to dashboard
                header("Location: dashboard.php");
                exit();
            } else {
                $error = 'Invalid email or password.';
                error_log("Failed login attempt for email: " . $email);
            }
        }
    }
}

$page_title = 'Login - App Development Services';
include 'header.php';
?>

<section style="padding: 60px 0; background-color: #f8f9fa; min-height: 70vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div style="background: white; padding: 40px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                    <h2 style="text-align: center; color: #0066cc; font-weight: bold; margin-bottom: 30px;">
                        Login
                    </h2>
                    
                    <?php if (!empty($error)): ?>
                        <div style="background-color: #f8d7da; color: #721c24; padding: 12px; border-radius: 4px; margin-bottom: 20px; border: 1px solid #f5c6cb;">
                            <?php echo sanitize($error); ?>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                        
                        <div class="mb-3">
                            <label for="email" style="color: #333; font-weight: 500;">Email Address *</label>
                            <input type="email" class="form-control" id="email" name="email" 
                                   value="<?php echo sanitize($_POST['email'] ?? ''); ?>" required style="border-color: #0066cc;">
                        </div>
                        
                        <div class="mb-3">
                            <label for="password" style="color: #333; font-weight: 500;">Password *</label>
                            <input type="password" class="form-control" id="password" name="password" required style="border-color: #0066cc;">
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100" style="background-color: #0066cc; border: none; padding: 10px; font-weight: bold;">
                            Login
                        </button>
                    </form>
                    
                    <p style="text-align: center; margin-top: 20px; color: #666;">
                        Don't have an account? 
                        <a href="register.php" style="color: #0066cc; text-decoration: none; font-weight: bold;">Register here</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
