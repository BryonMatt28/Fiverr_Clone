<?php require_once 'classloader.php'; ?>

<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <link rel="stylesheet" href="../styles.css?v=<?php echo time(); ?>">
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <title>Freelancer Login - Fiverr Clone</title>
  </head>
  <body class="fv-theme">
    <div class="fv-container">
      <div class="fv-dashboard" style="min-height: 100vh; display: flex; align-items: center;">
        <div style="max-width: 400px; margin: 0 auto; width: 100%;">
          <div class="fv-dashboard-section">
            <div class="fv-dashboard-header" style="margin-bottom: 24px;">
              <h1 class="fv-dashboard-title" style="font-size: 24px; text-align: center;">Freelancer Login</h1>
              <p class="fv-dashboard-subtitle" style="text-align: center;">Welcome back! Sign in to your account</p>
            </div>
            
            <?php  
            if (isset($_SESSION['message']) && isset($_SESSION['status'])) {
              if ($_SESSION['status'] == "200") {
                echo "<div class='fv-success-message'>{$_SESSION['message']}</div>";
              } else {
                echo "<div class='fv-error-message'>{$_SESSION['message']}</div>"; 
              }
              unset($_SESSION['message']);
              unset($_SESSION['status']);
            }
            ?>

            <form action="core/handleForms.php" method="POST" class="fv-proposal-form">
              <div class="fv-form-group">
                <label class="fv-form-label" for="email">Email Address</label>
                <input type="email" class="fv-form-input" name="email" id="email" placeholder="Enter your email" required>
              </div>
              
              <div class="fv-form-group">
                <label class="fv-form-label" for="password">Password</label>
                <input type="password" class="fv-form-input" name="password" id="password" placeholder="Enter your password" required>
              </div>
              
              <button type="submit" class="btn btn-primary" name="loginUserBtn" style="width: 100%; margin-top: 8px;">
                Sign In
              </button>
            </form>
            
            <div style="text-align: center; margin-top: 16px;">
              <p style="color: var(--muted-color); font-size: 14px;">
                Don't have an account yet? 
                <a href="register.php" style="color: var(--primary); font-weight: 500;">Register here</a>
              </p>
              <div style="margin-top: 12px; padding-top: 12px; border-top: 1px solid var(--border-color);">
                <a href="../index.php" style="color: var(--muted-color); font-size: 14px; text-decoration: none;">
                  ← Return to Homepage
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </body>
</html>