<?php require_once 'classloader.php'; ?>
<?php 
if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
}

// Check if user is an administrator - redirect to admin panel
if ($userObj->isAdministrator()) {
  header("Location: ../admin/index.php");
}

// Check if user is a client - redirect freelancers to their dashboard
if (!$userObj->isClient()) {
  header("Location: ../freelancer/index.php");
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
          <p class="fv-dashboard-subtitle">Browse services and manage your project requests</p>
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
            <div class="fv-stat-number"><?php echo count($offerObj->getOffers()); ?></div>
            <div class="fv-stat-label">Offers Submitted</div>
          </div>
          <div class="fv-stat-card">
            <div class="fv-stat-number"><?php echo count($proposalObj->getProposals()); ?></div>
            <div class="fv-stat-label">Available Services</div>
          </div>
          <div class="fv-stat-card">
            <div class="fv-stat-number">0</div>
            <div class="fv-stat-label">Active Projects</div>
          </div>
          <div class="fv-stat-card">
            <div class="fv-stat-number">₱0</div>
            <div class="fv-stat-label">Total Spent</div>
          </div>
        </div>

        <!-- Services Section -->
        <div class="fv-dashboard-section">
          <h2 class="fv-section-title">Available Services</h2>
          <p style="color: var(--muted-color); margin-bottom: 24px;">Browse and submit offers to freelancers</p>
          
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
              
              <img src="<?php echo '../images/'.$proposal['image']; ?>" alt="Service image" class="fv-proposal-image">
              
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

              <!-- Offer Form -->
              <div style="margin-top: 16px; padding-top: 16px; border-top: 1px solid var(--border-color);">
                <h4 style="color: var(--text-color); margin-bottom: 12px; font-size: 16px;">Submit an Offer</h4>
                <form action="core/handleForms.php" method="POST" class="fv-proposal-form">
                  <div class="fv-form-group">
                    <label class="fv-form-label" for="description_<?php echo $proposal['proposal_id']; ?>">Project Description</label>
                    <textarea name="description" id="description_<?php echo $proposal['proposal_id']; ?>" class="fv-form-input" rows="3" placeholder="Describe your project requirements..."></textarea>
                    <input type="hidden" name="proposal_id" value="<?php echo $proposal['proposal_id']; ?>">
                  </div>
                  <button type="submit" class="btn btn-primary" name="insertOfferBtn">
                    Submit Offer
                  </button>
                </form>
              </div>

              <!-- My Offers for this Proposal -->
              <?php $getOffersByProposalID = $offerObj->getOffersByProposalID($proposal['proposal_id']); ?>
              <?php $myOffers = array_filter($getOffersByProposalID, function($offer) { return $offer['user_id'] == $_SESSION['user_id']; }); ?>
              <?php if (!empty($myOffers)): ?>
              <div style="margin-top: 16px; padding-top: 16px; border-top: 1px solid var(--border-color);">
                <h4 style="color: var(--text-color); margin-bottom: 12px; font-size: 16px;">My Offers</h4>
                <?php foreach ($myOffers as $offer) { ?>
                <div class="fv-proposal-card" style="margin-bottom: 12px; padding: 12px;">
                  <div class="fv-proposal-header">
                    <span style="color: var(--primary); font-weight: 600;">My Offer</span>
                    <span class="fv-proposal-date"><?php echo date('M j, Y', strtotime($offer['offer_date_added'])); ?></span>
                  </div>
                  <p style="color: var(--text-color); font-size: 14px; margin-bottom: 8px;"><?php echo $offer['description']; ?></p>
                  
                  <div style="display: flex; gap: 8px;">
                    <form action="core/handleForms.php" method="POST" style="display: inline;">
                      <input type="hidden" name="offer_id" value="<?php echo $offer['offer_id']; ?>">
                      <button type="submit" name="deleteOfferBtn" class="btn btn-danger" style="padding: 4px 8px; font-size: 12px;" onclick="return confirm('Are you sure you want to delete this offer?')">
                        Delete
                      </button>
                    </form>
                    
                    <button type="button" class="btn btn-secondary" style="padding: 4px 8px; font-size: 12px;" onclick="toggleEditForm(<?php echo $offer['offer_id']; ?>)">
                      Edit
                    </button>
                  </div>

                  <!-- Edit Form (Hidden by default) -->
                  <form action="core/handleForms.php" method="POST" class="updateOfferForm d-none" id="editForm_<?php echo $offer['offer_id']; ?>" style="margin-top: 12px; padding-top: 12px; border-top: 1px solid var(--border-color);">
                    <div class="fv-form-group">
                      <label class="fv-form-label" for="edit_description_<?php echo $offer['offer_id']; ?>">Edit Description</label>
                      <textarea name="description" id="edit_description_<?php echo $offer['offer_id']; ?>" class="fv-form-input" rows="2"><?php echo $offer['description']; ?></textarea>
                      <input type="hidden" name="offer_id" value="<?php echo $offer['offer_id']; ?>">
                    </div>
                    <button type="submit" class="btn btn-primary" name="updateOfferBtn" style="padding: 6px 12px; font-size: 12px;">
                      Update Offer
                    </button>
                  </form>
                </div>
                <?php } ?>
              </div>
              <?php endif; ?>
            </div>
            <?php } ?>
          </div>
        </div>
      </div>
    </div>
    <script>
       function toggleEditForm(offerId) {
          var editForm = document.getElementById('editForm_' + offerId);
          editForm.classList.toggle('d-none');
        }
    </script>
  </body>
</html>