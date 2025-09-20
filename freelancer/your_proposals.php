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
    <div class="fv-container">
      <div class="fv-dashboard">
        <div class="fv-dashboard-header">
          <h1 class="fv-dashboard-title">My Proposals</h1>
          <p class="fv-dashboard-subtitle">Manage your service proposals - double click to edit</p>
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

        <div style="max-width: 800px; margin: 0 auto;">
          <?php $getProposalsByUserID = $proposalObj->getProposalsByUserID($_SESSION['user_id']); ?>
          <?php if (empty($getProposalsByUserID)): ?>
            <div class="fv-dashboard-section" style="text-align: center; padding: 48px 24px;">
              <h3 style="color: var(--muted-color); margin-bottom: 16px;">No proposals yet</h3>
              <p style="color: var(--muted-color); margin-bottom: 24px;">Create your first service proposal to start earning</p>
              <a href="index.php" class="btn btn-primary">Create Proposal</a>
            </div>
          <?php else: ?>
            <?php foreach ($getProposalsByUserID as $proposal) { ?>
            <div class="fv-proposal-card proposalCard" style="cursor: pointer;">
              <div class="fv-proposal-header">
                <h3 style="color: var(--text-color); margin: 0;"><?php echo $proposal['username']; ?></h3>
                <span class="fv-proposal-date"><?php echo date('M j, Y', strtotime($proposal['proposals_date_added'])); ?></span>
              </div>
              
              <img src="<?php echo "../images/".$proposal['image']; ?>" class="fv-proposal-image" alt="Proposal image">
              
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
                <form action="core/handleForms.php" method="POST" style="display: inline;">
                  <input type="hidden" name="proposal_id" value="<?php echo $proposal['proposal_id']; ?>">
                  <input type="hidden" name="image" value="<?php echo $proposal['image']; ?>">
                  <button type="submit" name="deleteProposalBtn" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this proposal?')">
                    Delete
                  </button>
                </form>
              </div>

              <!-- Edit Form (Hidden by default) -->
              <form action="core/handleForms.php" method="POST" class="updateProposalForm d-none" style="margin-top: 16px; padding-top: 16px; border-top: 1px solid var(--border-color);">
                <div class="fv-proposal-form">
                  <div class="fv-form-group">
                    <label class="fv-form-label" for="description_<?php echo $proposal['proposal_id']; ?>">Description</label>
                    <input type="hidden" name="proposal_id" value="<?php echo $proposal['proposal_id']; ?>">
                    <textarea name="description" id="description_<?php echo $proposal['proposal_id']; ?>" class="fv-form-input" rows="3"><?php echo $proposal['description']; ?></textarea>
                  </div>
                  
                  <div class="fv-form-group">
                    <label class="fv-form-label" for="category_id_<?php echo $proposal['proposal_id']; ?>">Category</label>
                    <select class="fv-form-input" name="category_id" id="category_id_<?php echo $proposal['proposal_id']; ?>" onchange="loadSubcategoriesForEdit(this.value, <?php echo $proposal['proposal_id']; ?>)">
                      <option value="">Select a category...</option>
                      <?php 
                      $categories = $categoryObj->getCategories();
                      foreach ($categories as $category) { 
                      ?>
                        <option value="<?php echo $category['category_id']; ?>" <?php echo ($proposal['category_id'] == $category['category_id']) ? 'selected' : ''; ?>>
                          <?php echo $category['category_name']; ?>
                        </option>
                      <?php } ?>
                    </select>
                  </div>
                  
                  <div class="fv-form-group">
                    <label class="fv-form-label" for="subcategory_id_<?php echo $proposal['proposal_id']; ?>">Subcategory</label>
                    <select class="fv-form-input" name="subcategory_id" id="subcategory_id_<?php echo $proposal['proposal_id']; ?>">
                      <option value="">Select a subcategory...</option>
                      <?php 
                      if ($proposal['category_id']) {
                        $subcategories = $subcategoryObj->getSubcategories(null, $proposal['category_id']);
                        foreach ($subcategories as $subcategory) { 
                      ?>
                        <option value="<?php echo $subcategory['subcategory_id']; ?>" <?php echo ($proposal['subcategory_id'] == $subcategory['subcategory_id']) ? 'selected' : ''; ?>>
                          <?php echo $subcategory['subcategory_name']; ?>
                        </option>
                      <?php 
                        }
                      } 
                      ?>
                    </select>
                  </div>
                  
                  <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                    <div class="fv-form-group">
                      <label class="fv-form-label" for="min_price_<?php echo $proposal['proposal_id']; ?>">Minimum Price (₱)</label>
                      <input type="number" class="fv-form-input" name="min_price" id="min_price_<?php echo $proposal['proposal_id']; ?>" value="<?php echo $proposal['min_price']; ?>">
                    </div>
                    <div class="fv-form-group">
                      <label class="fv-form-label" for="max_price_<?php echo $proposal['proposal_id']; ?>">Maximum Price (₱)</label>
                      <input type="number" class="fv-form-input" name="max_price" id="max_price_<?php echo $proposal['proposal_id']; ?>" value="<?php echo $proposal['max_price']; ?>">
                    </div>
                  </div>
                  
                  <button type="submit" class="btn btn-primary" name="updateProposalBtn">
                    Update Proposal
                  </button>
                </div>
              </form>
            </div>
            <?php } ?>
          <?php endif; ?>
        </div>
      </div>
    </div>
    <script>
       $('.proposalCard').on('dblclick', function (event) {
          var updateProposalForm = $(this).find('.updateProposalForm');
          updateProposalForm.toggleClass('d-none');
        });
        
        function loadSubcategoriesForEdit(categoryId, proposalId) {
          const subcategorySelect = document.getElementById('subcategory_id_' + proposalId);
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