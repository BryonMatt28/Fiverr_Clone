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
          <h1 class="fv-dashboard-title">Offers from Clients</h1>
          <p class="fv-dashboard-subtitle">Review and manage offers for your proposals</p>
        </div>

        <div style="max-width: 1200px; margin: 0 auto;">
          <?php $getProposalsByUserID = $proposalObj->getProposalsByUserID($_SESSION['user_id']); ?>
          <?php if (empty($getProposalsByUserID)): ?>
            <div class="fv-dashboard-section" style="text-align: center; padding: 48px 24px;">
              <h3 style="color: var(--muted-color); margin-bottom: 16px;">No proposals yet</h3>
              <p style="color: var(--muted-color); margin-bottom: 24px;">Create proposals to start receiving offers from clients</p>
              <a href="index.php" class="btn btn-primary">Create Proposal</a>
            </div>
          <?php else: ?>
            <?php foreach ($getProposalsByUserID as $proposal) { ?>
            <div class="fv-dashboard-section" style="margin-bottom: 32px;">
              <div class="fv-dashboard-grid">
                <!-- Proposal Info -->
                <div>
                  <h2 class="fv-section-title"><?php echo $proposal['username']; ?></h2>
                  <img src="<?php echo '../images/'.$proposal['image']; ?>" class="fv-proposal-image" alt="Proposal image">
                  <p class="fv-proposal-description"><?php echo $proposal['description']; ?></p>
                  <div class="fv-proposal-price">
                    ₱<?php echo number_format($proposal['min_price']) . " - ₱" . number_format($proposal['max_price']); ?>
                  </div>
                </div>

                <!-- Offers Section -->
                <div>
                  <h2 class="fv-section-title">Client Offers</h2>
                  <div style="max-height: 400px; overflow-y: auto; border: 1px solid var(--border-color); border-radius: 8px; padding: 16px;">
                    <?php $getOffersByProposalID = $offerObj->getOffersByProposalID($proposal['proposal_id']); ?>
                    <?php if (empty($getOffersByProposalID)): ?>
                      <div style="text-align: center; padding: 32px 16px; color: var(--muted-color);">
                        <p>No offers yet for this proposal</p>
                      </div>
                    <?php else: ?>
                      <?php foreach ($getOffersByProposalID as $offer) { ?>
                      <div class="fv-proposal-card" style="margin-bottom: 16px; padding: 16px;">
                        <div class="fv-proposal-header">
                          <h4 style="color: var(--primary); margin: 0;"><?php echo $offer['username']; ?></h4>
                          <span class="fv-proposal-date"><?php echo date('M j, Y', strtotime($offer['offer_date_added'])); ?></span>
                        </div>
                        <p style="color: var(--muted-color); font-size: 14px; margin: 4px 0;">
                          <strong>Contact:</strong> <?php echo $offer['contact_number']; ?>
                        </p>
                        <p class="fv-proposal-description" style="margin-bottom: 0;"><?php echo $offer['description']; ?></p>
                      </div>
                      <?php } ?>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
            </div>
            <?php } ?>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </body>
</html>