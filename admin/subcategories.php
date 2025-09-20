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
    <title>Subcategories Management - Admin Panel</title>
  </head>
  <body class="fv-theme">
    <?php include 'includes/navbar.php'; ?>

    <div class="fv-container">
      <div class="fv-dashboard">
        <!-- Dashboard Header -->
        <div class="fv-dashboard-header">
          <h1 class="fv-dashboard-title">Subcategories Management</h1>
          <p class="fv-dashboard-subtitle">Manage service subcategories for each category</p>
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

        <!-- Add/Edit Subcategory Form -->
        <?php 
        $action = isset($_GET['action']) ? $_GET['action'] : '';
        $edit_subcategory = null;
        
        if ($action == 'edit' && isset($_GET['id'])) {
            $edit_subcategory = $subcategoryObj->getSubcategories($_GET['id']);
        }
        ?>

        <?php if ($action == 'add' || $action == 'edit'): ?>
        <div class="fv-dashboard-section">
          <h2 class="fv-section-title">
            <?php echo $action == 'edit' ? 'Edit Subcategory' : 'Add New Subcategory'; ?>
          </h2>
          
          <form action="core/handleForms.php" method="POST" class="fv-proposal-form">
            <?php if ($action == 'edit'): ?>
            <input type="hidden" name="subcategory_id" value="<?php echo $edit_subcategory['subcategory_id']; ?>">
            <?php endif; ?>
            
            <div class="fv-form-group">
              <label class="fv-form-label" for="category_id">Category</label>
              <select class="fv-form-input" name="category_id" id="category_id" required>
                <option value="">Select a category</option>
                <?php $categories = $categoryObj->getCategories(); ?>
                <?php foreach ($categories as $category) { ?>
                <option value="<?php echo $category['category_id']; ?>" 
                        <?php echo ($edit_subcategory && $edit_subcategory['category_id'] == $category['category_id']) ? 'selected' : ''; ?>>
                  <?php echo $category['category_name']; ?>
                </option>
                <?php } ?>
              </select>
            </div>
            
            <div class="fv-form-group">
              <label class="fv-form-label" for="subcategory_name">Subcategory Name</label>
              <input type="text" class="fv-form-input" name="subcategory_name" id="subcategory_name" 
                     value="<?php echo $edit_subcategory ? $edit_subcategory['subcategory_name'] : ''; ?>" 
                     placeholder="Enter subcategory name" required>
            </div>
            
            <div class="fv-form-group">
              <label class="fv-form-label" for="subcategory_description">Subcategory Description</label>
              <textarea name="subcategory_description" id="subcategory_description" class="fv-form-input" rows="3" 
                        placeholder="Enter subcategory description"><?php echo $edit_subcategory ? $edit_subcategory['subcategory_description'] : ''; ?></textarea>
            </div>
            
            <div style="display: flex; gap: 12px;">
              <button type="submit" class="btn btn-primary" name="<?php echo $action == 'edit' ? 'updateSubcategoryBtn' : 'createSubcategoryBtn'; ?>">
                <?php echo $action == 'edit' ? 'Update Subcategory' : 'Create Subcategory'; ?>
              </button>
              <a href="subcategories.php" class="btn btn-secondary">Cancel</a>
            </div>
          </form>
        </div>
        <?php endif; ?>

        <!-- Subcategories List -->
        <div class="fv-dashboard-section">
          <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
            <h2 class="fv-section-title">All Subcategories</h2>
            <a href="subcategories.php?action=add" class="btn btn-primary">Add New Subcategory</a>
          </div>
          
          <div style="max-height: 600px; overflow-y: auto;">
            <?php $subcategories = $subcategoryObj->getSubcategories(); ?>
            <?php if (empty($subcategories)): ?>
              <div style="text-align: center; padding: 48px 24px;">
                <h3 style="color: var(--muted-color); margin-bottom: 16px;">No subcategories found</h3>
                <p style="color: var(--muted-color); margin-bottom: 24px;">Create your first subcategory to get started</p>
                <a href="subcategories.php?action=add" class="btn btn-primary">Add Subcategory</a>
              </div>
            <?php else: ?>
              <?php foreach ($subcategories as $subcategory) { ?>
              <div class="fv-proposal-card">
                <div class="fv-proposal-header">
                  <h3 style="color: var(--text-color); margin: 0;"><?php echo $subcategory['subcategory_name']; ?></h3>
                  <span class="fv-proposal-date"><?php echo date('M j, Y', strtotime($subcategory['date_added'])); ?></span>
                </div>
                
                <p class="fv-proposal-description">
                  <strong>Category:</strong> <?php echo $subcategory['category_name']; ?><br>
                  <?php echo $subcategory['subcategory_description']; ?>
                </p>
                
                <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 16px;">
                  <div>
                    <span style="color: var(--primary); font-weight: 600;">
                      ID: <?php echo $subcategory['subcategory_id']; ?>
                    </span>
                  </div>
                  
                  <div style="display: flex; gap: 8px;">
                    <a href="subcategories.php?action=edit&id=<?php echo $subcategory['subcategory_id']; ?>" class="btn btn-sm btn-outline-primary">
                      Edit
                    </a>
                    <form action="core/handleForms.php" method="POST" style="display: inline;">
                      <input type="hidden" name="subcategory_id" value="<?php echo $subcategory['subcategory_id']; ?>">
                      <button type="submit" name="deleteSubcategoryBtn" class="btn btn-sm btn-outline-danger" 
                              onclick="return confirm('Are you sure you want to delete this subcategory?')">
                        Delete
                      </button>
                    </form>
                  </div>
                </div>
              </div>
              <?php } ?>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </body>
</html>
