<?php
/**
 * ADMIN REGISTRATION PAGE
 * Dedicated registration page for creating new administrators
 */

require_once __DIR__ . '/../client/classloader.php';

// Check if admin is already logged in
if ($userObj->isLoggedIn() && $userObj->isAdministrator()) {
    header("Location: index.php");
    exit;
}

// Handle registration form submission
if (isset($_POST['adminRegisterBtn'])) {
    $username = htmlspecialchars(trim($_POST['username']));
    $email = htmlspecialchars(trim($_POST['email']));
    $contact_number = htmlspecialchars(trim($_POST['contact_number']));
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    if (!empty($username) && !empty($email) && !empty($password) && !empty($confirm_password)) {
        if ($password == $confirm_password) {
            if (!$userObj->usernameExists($username)) {
                // Register as administrator (is_client = 1, is_administrator = 1)
                if ($userObj->registerUser($username, $email, $password, $contact_number, 1, 1)) {
                    $success_message = "Administrator account created successfully! You can now login.";
                } else {
                    $error_message = "An error occurred while creating the account. Please try again.";
                }
            } else {
                $error_message = "Username '$username' is already taken.";
            }
        } else {
            $error_message = "Passwords do not match. Please try again.";
        }
    } else {
        $error_message = "Please fill in all required fields.";
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Admin Registration - Fiverr Clone</title>
    
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="../styles.css?v=<?php echo time(); ?>">
    
    <style>
        body {
            background: linear-gradient(135deg, #1DBF73, #19a463);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px 0;
        }
        .admin-register-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            padding: 40px;
            width: 100%;
            max-width: 500px;
        }
        .admin-logo {
            text-align: center;
            margin-bottom: 30px;
        }
        .admin-logo i {
            font-size: 48px;
            color: #1DBF73;
            margin-bottom: 15px;
        }
        .admin-logo h2 {
            color: #333;
            font-weight: 700;
            margin: 0;
        }
        .admin-logo p {
            color: #666;
            margin: 5px 0 0 0;
            font-size: 14px;
        }
        .form-group label {
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
        }
        .form-control {
            border: 2px solid #e9ecef;
            border-radius: 8px;
            padding: 12px 15px;
            font-size: 16px;
            transition: all 0.3s ease;
        }
        .form-control:focus {
            border-color: #1DBF73;
            box-shadow: 0 0 0 0.2rem rgba(29, 191, 115, 0.25);
        }
        .btn-admin-register {
            background: linear-gradient(135deg, #1DBF73, #19a463);
            border: none;
            border-radius: 8px;
            padding: 12px 30px;
            font-weight: 600;
            font-size: 16px;
            width: 100%;
            transition: all 0.3s ease;
        }
        .btn-admin-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(29, 191, 115, 0.3);
        }
        .alert {
            border-radius: 8px;
            border: none;
            margin-bottom: 20px;
        }
        .back-to-home {
            text-align: center;
            margin-top: 20px;
        }
        .back-to-home a {
            color: #1DBF73;
            text-decoration: none;
            font-weight: 500;
        }
        .back-to-home a:hover {
            text-decoration: underline;
        }
        .login-link {
            text-align: center;
            margin-top: 15px;
        }
        .login-link a {
            color: #1DBF73;
            text-decoration: none;
            font-weight: 500;
        }
        .login-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="admin-register-container">
        <div class="admin-logo">
            <i class="fas fa-user-plus"></i>
            <h2>Admin Registration</h2>
            <p>Create a new administrator account</p>
        </div>

        <?php if (isset($error_message)): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-triangle"></i> <?php echo $error_message; ?>
            </div>
        <?php endif; ?>

        <?php if (isset($success_message)): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?php echo $success_message; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="username">
                    <i class="fas fa-user"></i> Username
                </label>
                <input type="text" class="form-control" id="username" name="username" 
                       placeholder="Enter username" required 
                       value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
            </div>

            <div class="form-group">
                <label for="email">
                    <i class="fas fa-envelope"></i> Email Address
                </label>
                <input type="email" class="form-control" id="email" name="email" 
                       placeholder="admin@example.com" required 
                       value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
            </div>

            <div class="form-group">
                <label for="contact_number">
                    <i class="fas fa-phone"></i> Contact Number
                </label>
                <input type="tel" class="form-control" id="contact_number" name="contact_number" 
                       placeholder="Enter contact number" required 
                       value="<?php echo isset($_POST['contact_number']) ? htmlspecialchars($_POST['contact_number']) : ''; ?>">
            </div>

            <div class="form-group">
                <label for="password">
                    <i class="fas fa-lock"></i> Password
                </label>
                <input type="password" class="form-control" id="password" name="password" 
                       placeholder="Enter password" required>
            </div>

            <div class="form-group">
                <label for="confirm_password">
                    <i class="fas fa-lock"></i> Confirm Password
                </label>
                <input type="password" class="form-control" id="confirm_password" name="confirm_password" 
                       placeholder="Confirm password" required>
            </div>

            <button type="submit" name="adminRegisterBtn" class="btn btn-primary btn-admin-register">
                <i class="fas fa-user-plus"></i> Create Administrator Account
            </button>
        </form>

        <div class="login-link">
            <a href="login.php">
                <i class="fas fa-sign-in-alt"></i> Already have an admin account? Login here
            </a>
        </div>

        <div class="back-to-home">
            <a href="../index.php">
                <i class="fas fa-arrow-left"></i> Back to Homepage
            </a>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
