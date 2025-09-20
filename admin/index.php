<?php require_once __DIR__ . '/classloader.php'; ?>
<?php 
if (!$userObj->isLoggedIn()) {
  header("Location: ../client/login.php");
}

// Check if user is an administrator
if (!$userObj->isAdministrator()) {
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
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="../styles.css?v=<?php echo time(); ?>">
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <title>Admin Dashboard - Fiverr Clone</title>
  </head>
  <body class="fv-theme">
    <?php include 'includes/navbar.php'; ?>

    <div class="fv-container">
      <div class="fv-dashboard">
        <!-- Dashboard Header -->
        <div class="fv-dashboard-header">
          <h1 class="fv-dashboard-title">Admin Dashboard</h1>
          <p class="fv-dashboard-subtitle">Welcome, <?php echo $_SESSION['username']; ?>! Manage categories, subcategories, and system settings</p>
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

        <!-- Stats Cards -->
        <div class="fv-stats-grid">
          <div class="fv-stat-card">
            <div class="fv-stat-number"><?php echo count($categoryObj->getCategories()); ?></div>
            <div class="fv-stat-label">Active Categories</div>
          </div>
          <div class="fv-stat-card">
            <div class="fv-stat-number"><?php echo count($subcategoryObj->getSubcategories()); ?></div>
            <div class="fv-stat-label">Active Subcategories</div>
          </div>
          <div class="fv-stat-card">
            <div class="fv-stat-number"><?php echo count($proposalObj->getProposals()); ?></div>
            <div class="fv-stat-label">Total Proposals</div>
          </div>
          <div class="fv-stat-card">
            <div class="fv-stat-number"><?php echo count($offerObj->getOffers()); ?></div>
            <div class="fv-stat-label">Total Offers</div>
          </div>
        </div>

        <!-- Quick Actions -->
        <div class="fv-dashboard-grid">
          <!-- Categories Management -->
          <div class="fv-dashboard-section">
            <h2 class="fv-section-title">Categories Management</h2>
            <p style="color: var(--muted-color); margin-bottom: 16px;">Manage service categories</p>
            
            <div style="margin-bottom: 16px;">
              <a href="categories.php" class="btn btn-primary" style="margin-right: 8px;">View All Categories</a>
              <a href="categories.php?action=add" class="btn btn-secondary">Add New Category</a>
            </div>

            <!-- Recent Categories -->
            <h4 style="color: var(--text-color); margin-bottom: 12px; font-size: 16px;">Recent Categories</h4>
            <div style="max-height: 200px; overflow-y: auto;">
              <?php $recentCategories = array_slice($categoryObj->getCategories(), 0, 5); ?>
              <?php foreach ($recentCategories as $category) { ?>
              <div class="fv-proposal-card" style="margin-bottom: 8px; padding: 12px;">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                  <div>
                    <h5 style="color: var(--primary); margin: 0; font-size: 14px;"><?php echo $category['category_name']; ?></h5>
                    <p style="color: var(--muted-color); margin: 0; font-size: 12px;"><?php echo substr($category['category_description'], 0, 50) . '...'; ?></p>
                  </div>
                  <a href="categories.php?action=edit&id=<?php echo $category['category_id']; ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                </div>
              </div>
              <?php } ?>
            </div>
          </div>

          <!-- Subcategories Management -->
          <div class="fv-dashboard-section">
            <h2 class="fv-section-title">Subcategories Management</h2>
            <p style="color: var(--muted-color); margin-bottom: 16px;">Manage service subcategories</p>
            
            <div style="margin-bottom: 16px;">
              <a href="subcategories.php" class="btn btn-primary" style="margin-right: 8px;">View All Subcategories</a>
              <a href="subcategories.php?action=add" class="btn btn-secondary">Add New Subcategory</a>
            </div>

            <!-- Recent Subcategories -->
            <h4 style="color: var(--text-color); margin-bottom: 12px; font-size: 16px;">Recent Subcategories</h4>
            <div style="max-height: 200px; overflow-y: auto;">
              <?php $recentSubcategories = array_slice($subcategoryObj->getSubcategories(), 0, 5); ?>
              <?php foreach ($recentSubcategories as $subcategory) { ?>
              <div class="fv-proposal-card" style="margin-bottom: 8px; padding: 12px;">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                  <div>
                    <h5 style="color: var(--primary); margin: 0; font-size: 14px;"><?php echo $subcategory['subcategory_name']; ?></h5>
                    <p style="color: var(--muted-color); margin: 0; font-size: 12px;"><?php echo $subcategory['category_name']; ?></p>
                  </div>
                  <a href="subcategories.php?action=edit&id=<?php echo $subcategory['subcategory_id']; ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                </div>
              </div>
              <?php } ?>
            </div>
          </div>
        </div>

        <!-- System Overview -->
        <div class="fv-dashboard-section" style="margin-top: 32px;">
          <h2 class="fv-section-title">System Overview</h2>
          <div class="fv-dashboard-grid">
            <div>
              <h4 style="color: var(--text-color); margin-bottom: 12px;">Quick Actions</h4>
              <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                <a href="../client/index.php" class="btn btn-outline-primary">Switch to Client View</a>
                <a href="../freelancer/index.php" class="btn btn-outline-secondary">Switch to Freelancer View</a>
                <a href="categories.php?action=add" class="btn btn-outline-success">Add Category</a>
                <a href="subcategories.php?action=add" class="btn btn-outline-info">Add Subcategory</a>
              </div>
            </div>
            <div>
              <h4 style="color: var(--text-color); margin-bottom: 12px;">System Information</h4>
              <div style="background: var(--bg-surface); padding: 16px; border-radius: 8px; border: 1px solid var(--border-color);">
                <p style="margin: 0; color: var(--muted-color); font-size: 14px;">
                  <strong>Admin User:</strong> <?php echo $_SESSION['username']; ?><br>
                  <strong>Session ID:</strong> <?php echo session_id(); ?><br>
                  <strong>Last Login:</strong> <?php echo date('Y-m-d H:i:s'); ?>
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </body>
</html>
