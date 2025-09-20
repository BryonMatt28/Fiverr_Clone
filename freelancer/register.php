<?php require_once 'classloader.php'; ?>

<html lang="en">
<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
  <link rel="stylesheet" href="../styles.css?v=<?php echo time(); ?>">
  <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
  <title>Freelancer Registration - Fiverr Clone</title>
</head>
<body class="fv-theme">
  <div class="fv-container">
    <div class="fv-dashboard" style="min-height: 100vh; display: flex; align-items: center;">
      <div style="max-width: 500px; margin: 0 auto; width: 100%;">
        <div class="fv-dashboard-section">
          <div class="fv-dashboard-header" style="margin-bottom: 24px;">
            <h1 class="fv-dashboard-title" style="font-size: 24px; text-align: center;">Join as Freelancer</h1>
            <p class="fv-dashboard-subtitle" style="text-align: center;">Create your account and start offering services</p>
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
              <label class="fv-form-label" for="username">Username</label>
              <input type="text" class="fv-form-input" name="username" id="username" placeholder="Choose a username" required>
            </div>
            
            <div class="fv-form-group">
              <label class="fv-form-label" for="email">Email Address</label>
              <input type="email" class="fv-form-input" name="email" id="email" placeholder="Enter your email" required>
            </div>
            
            <div class="fv-form-group">
              <label class="fv-form-label" for="contact_number">Contact Number</label>
              <input type="text" class="fv-form-input" name="contact_number" id="contact_number" placeholder="Enter your phone number" required>
            </div>
            
            <div class="fv-form-group">
              <label class="fv-form-label" for="password">Password</label>
              <input type="password" class="fv-form-input" name="password" id="password" placeholder="Create a password" required>
            </div>
            
            <div class="fv-form-group">
              <label class="fv-form-label" for="confirm_password">Confirm Password</label>
              <input type="password" class="fv-form-input" name="confirm_password" id="confirm_password" placeholder="Confirm your password" required>
            </div>
            
            <button type="submit" class="btn btn-primary" name="insertNewUserBtn" style="width: 100%; margin-top: 8px;">
              Create Account
            </button>
          </form>
          
          <div style="text-align: center; margin-top: 16px;">
            <p style="color: var(--muted-color); font-size: 14px;">
              Already have an account? 
              <a href="login.php" style="color: var(--primary); font-weight: 500;">Sign in here</a>
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>