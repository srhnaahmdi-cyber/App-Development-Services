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

DESCRIPTION: Edit Profile Page
This page allows users to update their profile information and change their
password with comprehensive validation and security. It has been implemented
and tested by the team to protect user data.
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
$error = '';
$success = '';

// Fetch user information
$user = fetchRow($conn, "SELECT id, name, email, phone, company FROM users WHERE id = ?", "i", array($user_id));

if (!$user) {
    session_destroy();
    header('Location: login.php?error=user_not_found');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Verify CSRF token
    if (!isset($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
        $error = 'Security token validation failed. Please try again.';
    } else {
        // Get and sanitize input
        $name = trim($_POST['name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $company = trim($_POST['company'] ?? '');
        $new_password = $_POST['new_password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        
        // Validate input
        if (empty($name)) {
            $error = 'Name is required.';
        } elseif (strlen($name) < 2 || strlen($name) > 100) {
            $error = 'Name must be between 2 and 100 characters.';
        } elseif (!empty($phone) && !preg_match('/^[0-9\+\-\s\(\)]+$/', $phone)) {
            $error = 'Please enter a valid phone number.';
        } elseif (!empty($new_password)) {
            // Validate password change
            if (!isValidPassword($new_password)) {
                $error = 'Password must be at least 6 characters long.';
            } elseif ($new_password !== $confirm_password) {
                $error = 'Passwords do not match.';
            } else {
                // Update profile with new password
                $hashedPassword = hashPassword($new_password);
                $query = "UPDATE users SET name = ?, phone = ?, company = ?, password = ? WHERE id = ?";
                $stmt = executeQuery($conn, $query, "ssssi", array($name, $phone, $company, $hashedPassword, $user_id));
                
                if ($stmt) {
                    $success = 'Profile updated successfully!';
                    $_SESSION['user_name'] = $name;
                    $user['name'] = $name;
                    $user['phone'] = $phone;
                    $user['company'] = $company;
                } else {
                    $error = 'Error updating profile. Please try again later.';
                }
            }
        } else {
            // Update profile without password change
            $query = "UPDATE users SET name = ?, phone = ?, company = ? WHERE id = ?";
            $stmt = executeQuery($conn, $query, "sssi", array($name, $phone, $company, $user_id));
            
            if ($stmt) {
                $success = 'Profile updated successfully!';
                $_SESSION['user_name'] = $name;
                $user['name'] = $name;
                $user['phone'] = $phone;
                $user['company'] = $company;
            } else {
                $error = 'Error updating profile. Please try again later.';
            }
        }
    }
}

$page_title = 'Edit Profile - App Development Services';
include 'header.php';
?>

<section style="background-color: #0066cc; color: white; padding: 40px 0; text-align: center;">
    <div class="container">
        <h1 style="font-weight: bold; margin-bottom: 10px;">Edit Profile</h1>
        <p style="font-size: 1.1rem; opacity: 0.95;">Update your account information</p>
    </div>
</section>

<section style="padding: 60px 0; background-color: #f8f9fa; min-height: 70vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div style="background: white; padding: 40px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                    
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
                                   value="<?php echo sanitize($user['name']); ?>" required style="border-color: #0066cc;">
                        </div>
                        
                        <div class="mb-3">
                            <label for="email" style="color: #333; font-weight: 500;">Email Address (Cannot be changed)</label>
                            <input type="email" class="form-control" id="email" name="email" 
                                   value="<?php echo sanitize($user['email']); ?>" disabled style="border-color: #0066cc; background-color: #f8f9fa;">
                        </div>
                        
                        <div class="mb-3">
                            <label for="phone" style="color: #333; font-weight: 500;">Phone Number</label>
                            <input type="tel" class="form-control" id="phone" name="phone" 
                                   value="<?php echo sanitize($user['phone'] ?? ''); ?>" style="border-color: #0066cc;">
                        </div>
                        
                        <div class="mb-3">
                            <label for="company" style="color: #333; font-weight: 500;">Company Name</label>
                            <input type="text" class="form-control" id="company" name="company" 
                                   value="<?php echo sanitize($user['company'] ?? ''); ?>" style="border-color: #0066cc;">
                        </div>
                        
                        <hr style="margin: 30px 0;">
                        
                        <h5 style="color: #0066cc; font-weight: bold; margin-bottom: 20px;">Change Password (Optional)</h5>
                        
                        <div class="mb-3">
                            <label for="new_password" style="color: #333; font-weight: 500;">New Password</label>
                            <input type="password" class="form-control" id="new_password" name="new_password" style="border-color: #0066cc;">
                            <small style="color: #666;">Leave empty to keep current password. Minimum 6 characters if changing.</small>
                        </div>
                        
                        <div class="mb-3">
                            <label for="confirm_password" style="color: #333; font-weight: 500;">Confirm Password</label>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" style="border-color: #0066cc;">
                        </div>
                        
                        <button type="submit" class="btn btn-success w-100" style="background-color: #00cc66; border: none; padding: 10px; font-weight: bold; margin-bottom: 10px;">
                            Save Changes
                        </button>
                        
                        <a href="dashboard.php" class="btn btn-secondary w-100" style="background-color: #6c757d; border: none; padding: 10px; font-weight: bold;">
                            Back to Dashboard
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
