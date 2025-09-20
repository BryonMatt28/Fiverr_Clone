<?php require_once 'classloader.php'; ?>
<?php 
if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
}

if ($userObj->isClient()) {
  header("Location: ../client/index.php");
}  
?>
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
  </head>
  <body class="fv-theme">
    <?php include 'includes/navbar.php'; ?>
    <?php $userInfo = $userObj->getUsers($_SESSION['user_id']); ?>
    <div class="fv-container">
      <div class="fv-dashboard">
        <div class="fv-dashboard-header">
          <h1 class="fv-dashboard-title">Profile Settings</h1>
          <p class="fv-dashboard-subtitle">Manage your account information and preferences</p>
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

        <div class="fv-dashboard-grid">
          <!-- Profile Info -->
          <div class="fv-dashboard-section">
            <h2 class="fv-section-title">Profile Information</h2>
            <div style="text-align: center; margin-bottom: 24px;">
              <img src="https://cdn.pixabay.com/photo/2015/10/05/22/37/blank-profile-picture-973460_1280.png" 
                   style="width: 120px; height: 120px; border-radius: 50%; object-fit: cover; margin-bottom: 16px;" alt="Profile Picture">
              <h3 style="color: var(--text-color); margin-bottom: 8px;"><?php echo $userInfo['username']; ?></h3>
              <p style="color: var(--muted-color); margin-bottom: 4px;"><?php echo $userInfo['email']; ?></p>
              <p style="color: var(--muted-color);"><?php echo $userInfo['contact_number']; ?></p>
            </div>
          </div>

          <!-- Edit Profile Form -->
          <div class="fv-dashboard-section">
            <h2 class="fv-section-title">Edit Profile</h2>
            <form action="core/handleForms.php" method="POST" enctype="multipart/form-data" class="fv-proposal-form">
              <div class="fv-form-group">
                <label class="fv-form-label" for="username">Username</label>
                <input type="text" class="fv-form-input" name="username" id="username" value="<?php echo $userInfo['username']; ?>" disabled style="background-color: var(--bg-body);">
              </div>
              
              <div class="fv-form-group">
                <label class="fv-form-label" for="email">Email Address</label>
                <input type="email" class="fv-form-input" name="email" id="email" value="<?php echo $userInfo['email']; ?>" disabled style="background-color: var(--bg-body);">
              </div>
              
              <div class="fv-form-group">
                <label class="fv-form-label" for="contact_number">Contact Number</label>
                <input type="text" class="fv-form-input" name="contact_number" id="contact_number" value="<?php echo $userInfo['contact_number']; ?>" required>
              </div>
              
              <div class="fv-form-group">
                <label class="fv-form-label" for="bio_description">Bio Description</label>
                <textarea name="bio_description" id="bio_description" class="fv-form-input" rows="4" placeholder="Tell us about yourself..."><?php echo $userInfo['bio_description']; ?></textarea>
              </div>
              
              <div class="fv-form-group">
                <label class="fv-form-label" for="display_picture">Display Picture</label>
                <input type="file" class="fv-form-input" name="display_picture" id="display_picture" accept="image/*">
              </div>
              
              <button type="submit" class="btn btn-primary" name="updateUserBtn" style="margin-top: 8px;">
                Update Profile
              </button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </body>
</html>