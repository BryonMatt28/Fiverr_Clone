<?php require_once 'classloader.php'; ?>
<?php 
if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
}

// Check if user is an administrator - redirect to admin panel
if ($userObj->isAdministrator()) {
  header("Location: ../admin/index.php");
}

// Check if user is a client - redirect clients to their dashboard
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
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="../styles.css?v=<?php echo time(); ?>">
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
  </head>
  <body class="fv-theme">
    <?php include 'includes/navbar.php'; ?>
    <div class="fv-container">
      <div class="fv-dashboard">
        <!-- Dashboard Header -->
        <div class="fv-dashboard-header">
          <h1 class="fv-dashboard-title">Welcome back, <?php echo $_SESSION['username']; ?>!</h1>
          <p class="fv-dashboard-subtitle">Manage your proposals and track your freelance business</p>
        </div>

        <!-- Stats Cards -->
        <div class="fv-stats-grid">
          <div class="fv-stat-card">
            <div class="fv-stat-number"><?php echo count($proposalObj->getProposals()); ?></div>
            <div class="fv-stat-label">Active Proposals</div>
          </div>
          <div class="fv-stat-card">
            <div class="fv-stat-number">0</div>
            <div class="fv-stat-label">Total Offers</div>
          </div>
          <div class="fv-stat-card">
            <div class="fv-stat-number">0</div>
            <div class="fv-stat-label">Completed Jobs</div>
          </div>
          <div class="fv-stat-card">
            <div class="fv-stat-number">₱0</div>
            <div class="fv-stat-label">Total Earnings</div>
          </div>
        </div>

        <!-- Dashboard Grid -->
        <div class="fv-dashboard-grid">
          <!-- Add Proposal Section -->
          <div class="fv-dashboard-section">
            <h2 class="fv-section-title">Create New Proposal</h2>
            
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

            <form action="core/handleForms.php" method="POST" enctype="multipart/form-data" class="fv-proposal-form">
              <div class="fv-form-group">
                <label class="fv-form-label" for="description">Service Description</label>
                <input type="text" class="fv-form-input" name="description" id="description" placeholder="Describe your service..." required>
              </div>
              
              <!-- Category selection for proposal classification -->
              <div class="fv-form-group">
                <label class="fv-form-label" for="category_id">Category</label>
                <select class="fv-form-input" name="category_id" id="category_id" required onchange="loadSubcategories(this.value)">
                  <option value="">Select a category...</option>
                  <?php 
                  // Load available categories for freelancer to choose from
                  $categories = $categoryObj->getCategories();
                  foreach ($categories as $category) { 
                  ?>
                    <option value="<?php echo $category['category_id']; ?>"><?php echo $category['category_name']; ?></option>
                  <?php } ?>
                </select>
              </div>
              
              <!-- Subcategory selection (populated dynamically) -->
              <div class="fv-form-group">
                <label class="fv-form-label" for="subcategory_id">Subcategory</label>
                <select class="fv-form-input" name="subcategory_id" id="subcategory_id" required>
                  <option value="">Select a subcategory...</option>
                </select>
              </div>
              
              <div class="fv-form-group">
                <label class="fv-form-label" for="min_price">Minimum Price (₱)</label>
                <input type="number" class="fv-form-input" name="min_price" id="min_price" placeholder="500" required>
              </div>
              
              <div class="fv-form-group">
                <label class="fv-form-label" for="max_price">Maximum Price (₱)</label>
                <input type="number" class="fv-form-input" name="max_price" id="max_price" placeholder="2000" required>
              </div>
              
              <div class="fv-form-group">
                <label class="fv-form-label" for="image">Service Image</label>
                <input type="file" class="fv-form-input" name="image" id="image" accept="image/*" required>
              </div>
              
              <button type="submit" class="btn btn-primary" name="insertNewProposalBtn" style="margin-top: 8px;">
                Create Proposal
              </button>
            </form>
          </div>

          <!-- Browse Proposals Section -->
          <div class="fv-dashboard-section">
            <h2 class="fv-section-title">Browse Other Proposals</h2>
          <div style="max-height: 600px; overflow-y: auto;">
            <?php 
            // Handle category filtering
            if (isset($_GET['category']) && !empty($_GET['category'])) {
              $category_id = (int)$_GET['category'];
              $getProposals = $proposalObj->executeQuery("SELECT Proposals.*, fiverr_clone_users.*, 
                Proposals.date_added AS proposals_date_added,
                c.category_name, s.subcategory_name
                FROM Proposals 
                JOIN fiverr_clone_users ON Proposals.user_id = fiverr_clone_users.user_id
                LEFT JOIN categories c ON Proposals.category_id = c.category_id
                LEFT JOIN subcategories s ON Proposals.subcategory_id = s.subcategory_id
                WHERE s.subcategory_id = ?
                ORDER BY Proposals.date_added DESC", [$category_id]);
            } else {
              $getProposals = $proposalObj->getProposals();
            }
            ?>
            <?php foreach ($getProposals as $proposal) { ?>
              <div class="fv-proposal-card">
                <div class="fv-proposal-header">
                  <a href="other_profile_view.php?user_id=<?php echo $proposal['user_id']; ?>" class="fv-proposal-author">
                    <?php echo $proposal['username']; ?>
                  </a>
                  <span class="fv-proposal-date"><?php echo date('M j, Y', strtotime($proposal['proposals_date_added'])); ?></span>
                </div>
                
                <img src="<?php echo '../images/' . $proposal['image']; ?>" alt="Proposal image" class="fv-proposal-image">
                
                <?php if ($proposal['category_name'] || $proposal['subcategory_name']): ?>
                <div style="margin-bottom: 8px;">
                  <?php if ($proposal['category_name']): ?>
                    <span style="background: var(--primary); color: white; padding: 2px 8px; border-radius: 12px; font-size: 11px; font-weight: 500; margin-right: 4px;">
                      <?php echo $proposal['category_name']; ?>
                    </span>
                  <?php endif; ?>
                  <?php if ($proposal['subcategory_name']): ?>
                    <span style="background: var(--secondary); color: white; padding: 2px 8px; border-radius: 12px; font-size: 11px; font-weight: 500;">
                      <?php echo $proposal['subcategory_name']; ?>
                    </span>
                  <?php endif; ?>
                </div>
                <?php endif; ?>
                
                <p class="fv-proposal-description"><?php echo $proposal['description']; ?></p>
                
                <div class="fv-proposal-price">
                  ₱<?php echo number_format($proposal['min_price']) . " - ₱" . number_format($proposal['max_price']); ?>
                </div>
                
                <div class="fv-proposal-actions">
                  <a href="other_profile_view.php?user_id=<?php echo $proposal['user_id']; ?>" class="fv-btn-secondary">
                    View Profile
                  </a>
                </div>
              </div>
              <?php } ?>
            </div>
          </div>
        </div>
      </div>
    </div>
    <script>
    function loadSubcategories(categoryId) {
      const subcategorySelect = document.getElementById('subcategory_id');
      subcategorySelect.innerHTML = '<option value="">Select a subcategory...</option>';
      
      if (categoryId) {
        fetch(`core/get_subcategories.php?category_id=${categoryId}`)
          .then(response => response.json())
          .then(data => {
            data.forEach(subcategory => {
              const option = document.createElement('option');
              option.value = subcategory.subcategory_id;
              option.textContent = subcategory.subcategory_name;
              subcategorySelect.appendChild(option);
            });
          })
          .catch(error => console.error('Error loading subcategories:', error));
      }
    }
    </script>
  </body>
</html>