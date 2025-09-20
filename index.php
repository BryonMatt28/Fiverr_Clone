<?php require_once 'client/classloader.php'; ?>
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
    <link rel="stylesheet" href="styles.css?v=<?php echo time(); ?>">
    <style>
      .dropdown-submenu {
        position: relative;
      }
      .dropdown-submenu .dropdown-menu {
        top: 0;
        left: 100%;
        margin-top: -1px;
      }
      .dropdown-submenu:hover .dropdown-menu {
        display: block;
      }
    </style>
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
  </head>
  <body class="fv-theme">
    <!-- Enhanced Professional Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-light">
      <div class="container">
        <a class="navbar-brand" href="index.php">
          Fiverr Clone
        </a>
        
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav mr-auto">
            <li class="nav-item">
              <a class="nav-link" href="index.php">
                <i class="fas fa-home"></i> Home
              </a>
            </li>
            <!-- Categories dropdown menu -->
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" id="categoriesDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
<i class="fas fa-th-large"></i> Categories
              </a>
              <div class="dropdown-menu" aria-labelledby="categoriesDropdown">
                <?php 
                // Load categories from database for dropdown
                $categories = $categoryObj->getCategories();
                foreach ($categories as $category) { 
                ?>
                  <div class="dropdown-submenu">
                    <a class="dropdown-item dropdown-toggle" href="#" data-toggle="dropdown">
                      <i class="fas fa-<?php echo $category['category_id'] == 1 ? 'briefcase' : ($category['category_id'] == 2 ? 'palette' : ($category['category_id'] == 3 ? 'chart-line' : ($category['category_id'] == 4 ? 'laptop-code' : 'pen-fancy'))); ?>"></i>
                      <?php echo $category['category_name']; ?>
                    </a>
                    <div class="dropdown-menu">
                      <?php 
                      // Load subcategories for each category
                      $subcategories = $subcategoryObj->getSubcategories(null, $category['category_id']);
                      foreach ($subcategories as $subcategory) { 
                      ?>
                        <a class="dropdown-item" href="client/login.php?category=<?php echo $subcategory['subcategory_id']; ?>">
                          <i class="fas fa-arrow-right"></i> <?php echo $subcategory['subcategory_name']; ?>
                        </a>
                      <?php } ?>
                    </div>
                  </div>
                <?php } ?>
              </div>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#services">
                <i class="fas fa-star"></i> Services
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#testimonials">
                <i class="fas fa-quote-left"></i> Testimonials
              </a>
            </li>
          </ul>
          
          <ul class="navbar-nav">
            <li class="nav-item">
              <a class="btn btn-outline-primary" href="admin/login.php">
                <i class="fas fa-user-shield"></i> Admin Login
              </a>
            </li>
          </ul>
        </div>
      </div>
    </nav>

    <?php 
    // Handle logout redirect - show message and redirect to clean URL
    if (isset($_GET['logout']) && $_GET['logout'] == '1') {
      echo '<div style="background: #d4edda; color: #155724; padding: 12px 16px; text-align: center; border-bottom: 1px solid #c3e6cb;">';
      echo 'You have been successfully logged out.';
      echo '</div>';
      echo '<script>setTimeout(function() { window.location.href = "index.php"; }, 2000);</script>';
    }
    ?>
    <header class="fv-hero">
      <div class="fv-container">
        <h1 class="fv-hero-title">Find the right freelance service, right away</h1>
        <p class="fv-hero-sub">Whatever you need, we have talents ready to help.</p>
        
        <div class="fv-pills" aria-label="Popular categories">
          <span class="fv-pill">Web Development</span>
          <span class="fv-pill">Mobile Apps</span>
          <span class="fv-pill">Content Writing</span>
          <span class="fv-pill">Graphic Design</span>
          <span class="fv-pill">SEO</span>
        </div>
      </div>
    </header>

    <main class="fv-container">
      <section style="margin-top: 24px;">
        <div class="fv-grid-2">
          <div class="fv-card">
            <img src="https://images.unsplash.com/photo-1549923746-c502d488b3ea?q=80&w=1171&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="client">
            <div class="fv-card-body">
              <h2>Are you looking for a talent?</h2>
              <p><a href="client/login.php">Get started here as client</a></p>
            </div>
          </div>
          <div class="fv-card">
            <img src="https://plus.unsplash.com/premium_photo-1661582394864-ebf82b779eb0?q=80&w=1170&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="freelancer">
            <div class="fv-card-body">
              <h2>Are you looking for a job?</h2>
              <p><a href="freelancer/login.php">Get started here as freelancer</a></p>
            </div>
          </div>
        </div>
      </section>

      <!-- Featured Services Section -->
      <section style="margin: 40px 0;">
        <h2 style="text-align:center; margin-bottom: 24px; font-size: 28px; font-weight: 600;">Featured Services</h2>
        <p style="text-align:center; color: var(--muted-color); margin-bottom: 32px;">Discover talented freelancers ready to help with your projects</p>
        
        <div class="fv-grid-3" style="margin-bottom: 32px;">
          <?php $getProposals = $proposalObj->getProposals(); ?>
          <?php $proposalCount = 0; ?>
          <?php foreach ($getProposals as $proposal) { ?>
            <?php if ($proposalCount >= 3) break; ?>
            <div class="fv-card">
              <img src="<?php echo 'images/' . $proposal['image']; ?>" alt="Service image" style="width:100%; height:200px; object-fit:cover; border-top-left-radius:12px; border-top-right-radius:12px;">
              <div class="fv-card-body">
                <h3 style="color: var(--primary); margin-bottom: 8px; font-size: 16px; font-weight: 600;">
                  <?php echo $proposal['username']; ?>
                </h3>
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
                <p style="color: var(--text-color); font-size: 14px; line-height: 1.4; margin-bottom: 12px;">
                  <?php echo substr($proposal['description'], 0, 100) . (strlen($proposal['description']) > 100 ? '...' : ''); ?>
                </p>
                <div style="display: flex; justify-content: space-between; align-items: center;">
                  <span style="color: var(--primary); font-weight: 600; font-size: 16px;">
                    ₱<?php echo number_format($proposal['min_price']) . " - ₱" . number_format($proposal['max_price']); ?>
                  </span>
                  <a href="client/login.php" 
                     style="background: var(--primary); color: white; padding: 6px 12px; border-radius: 4px; text-decoration: none; font-size: 12px; font-weight: 500;">
                    View Service
                  </a>
                </div>
              </div>
            </div>
            <?php $proposalCount++; ?>
          <?php } ?>
        </div>
        
        <?php if (count($getProposals) > 3): ?>
        <div style="text-align: center;">
          <a href="#browse-all-services" class="btn btn-primary" style="padding: 12px 24px;">
            View All Services
          </a>
        </div>
        <?php endif; ?>
      </section>

      <section class="fv-testimonials">
        <h2>Testimonials From Users</h2>
        <div class="fv-testimonial-grid">
          <img src="https://images.unsplash.com/photo-1508214751196-bcfd4ca60f91?auto=format&fit=crop&w=600&q=80" alt="Sarah Johnson" class="fv-testimonial-img" onclick="openModal('sarah')">
          <img src="https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=crop&w=600&q=80" alt="Emma Chen" class="fv-testimonial-img" onclick="openModal('emma')">
          <img src="https://images.unsplash.com/photo-1520813792240-56fc4a3765a7?auto=format&fit=crop&w=600&q=80" alt="Emily Rodriguez" class="fv-testimonial-img" onclick="openModal('emily')">
          <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=600&q=80" alt="Sophia Kim" class="fv-testimonial-img" onclick="openModal('sophia')">
          <img src="https://images.unsplash.com/photo-1511367461989-f85a21fda167?auto=format&fit=crop&w=600&q=80" alt="Alex Thompson" class="fv-testimonial-img" onclick="openModal('alex')">
          <img src="https://images.unsplash.com/photo-1527980965255-d3b416303d12?auto=format&fit=crop&w=600&q=80" alt="James Wilson" class="fv-testimonial-img" onclick="openModal('james')">
        </div>
      </section>

      <!-- Browse All Proposals Section -->
      <section id="browse-all-services" style="margin: 40px 0; padding: 40px 0; background: var(--bg-surface); border-radius: 12px;">
        <div class="fv-container">
          <form class="fv-search" action="#browse-all-services" method="GET" style="margin-bottom: 16px;">
            <input type="text" name="q" value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : '';?>" placeholder="Search services (e.g., logo design)">
            <button type="submit">Search</button>
          </form>
          <h2 style="text-align:center; margin-bottom: 24px; font-size: 28px; font-weight: 600;">Browse All Services</h2>
          <p style="text-align:center; color: var(--muted-color); margin-bottom: 32px;">Explore our complete catalog of freelance services</p>
          
          <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 24px; margin-bottom: 32px;">
            <?php 
              $allProposals = $proposalObj->getProposals();
              if (!empty($_GET['q'])) {
                $query = strtolower(trim($_GET['q']));
                $allProposals = array_filter($allProposals, function($p) use ($query) {
                  $haystack = strtolower(($p['description'] ?? '').' '.($p['category_name'] ?? '').' '.($p['subcategory_name'] ?? '').' '.($p['username'] ?? ''));
                  return strpos($haystack, $query) !== false;
                });
              }
            ?>
            <?php foreach ($allProposals as $proposal) { ?>
            <div class="fv-card">
              <img src="<?php echo 'images/' . $proposal['image']; ?>" alt="Service image" style="width:100%; height:200px; object-fit:cover; border-top-left-radius:12px; border-top-right-radius:12px;">
              <div class="fv-card-body">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                  <h3 style="color: var(--primary); margin: 0; font-size: 16px; font-weight: 600;">
                    <?php echo $proposal['username']; ?>
                  </h3>
                  <span style="color: var(--muted-color); font-size: 12px;">
                    <?php echo date('M j, Y', strtotime($proposal['proposals_date_added'])); ?>
                  </span>
                </div>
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
                <p style="color: var(--text-color); font-size: 14px; line-height: 1.4; margin-bottom: 12px;">
                  <?php echo substr($proposal['description'], 0, 120) . (strlen($proposal['description']) > 120 ? '...' : ''); ?>
                </p>
                <div style="display: flex; justify-content: space-between; align-items: center;">
                  <span style="color: var(--primary); font-weight: 600; font-size: 16px;">
                    ₱<?php echo number_format($proposal['min_price']) . " - ₱" . number_format($proposal['max_price']); ?>
                  </span>
                  <a href="client/login.php" 
                     style="background: var(--primary); color: white; padding: 8px 16px; border-radius: 6px; text-decoration: none; font-size: 14px; font-weight: 500; transition: all 0.2s ease;">
                    View Service
                  </a>
                </div>
              </div>
            </div>
            <?php } ?>
          </div>
          
        </div>
      </section>

      <!-- Modal Overlay -->
      <div id="modalOverlay" class="fv-modal-overlay" onclick="closeModal()">
        <div class="fv-modal" onclick="event.stopPropagation()">
          <button class="fv-modal-close" onclick="closeModal()">&times;</button>
          <div class="fv-modal-content">
            <img id="modalImg" src="" alt="" class="fv-modal-img">
            <div id="modalName" class="fv-modal-name"></div>
            <div id="modalRole" class="fv-modal-role"></div>
            <div id="modalQuote" class="fv-modal-quote"></div>
          </div>
        </div>
      </div>
    </main>

    <script>
      const testimonials = {
        sarah: {
          name: "Sarah Johnson",
          role: "E-commerce Business Owner",
          quote: "The freelancers on this platform delivered exceptional work for my online store. The quality and professionalism exceeded my expectations. I've hired multiple times and will continue to use this service."
        },
        emma: {
          name: "Emma Chen",
          role: "Startup Founder",
          quote: "As a startup founder, I needed quick and reliable services. This platform connected me with talented professionals who understood my vision and delivered results on time. Highly recommended!"
        },
        emily: {
          name: "Emily Rodriguez",
          role: "Marketing Director",
          quote: "The variety of services available is incredible. From graphic design to content writing, I've found everything I need for my marketing campaigns. The quality is consistently high."
        },
        sophia: {
          name: "Sophia Kim",
          role: "Software Developer",
          quote: "I've been offering my development services here for over a year. The platform is user-friendly and the clients are professional. It's been a great source of income and interesting projects."
        },
        alex: {
          name: "Alex Thompson",
          role: "Small Business Owner",
          quote: "Finding reliable freelancers used to be a challenge. This platform has made it so easy to connect with skilled professionals. The review system helps me make informed decisions."
        },
        james: {
          name: "James Wilson",
          role: "Content Creator",
          quote: "The community here is amazing. I've built lasting relationships with clients and other freelancers. The platform provides all the tools I need to grow my freelance business."
        }
      };

      function openModal(userId) {
        const testimonial = testimonials[userId];
        if (testimonial) {
          document.getElementById('modalImg').src = document.querySelector(`[onclick="openModal('${userId}')"]`).src;
          document.getElementById('modalImg').alt = testimonial.name;
          document.getElementById('modalName').textContent = testimonial.name;
          document.getElementById('modalRole').textContent = testimonial.role;
          document.getElementById('modalQuote').textContent = testimonial.quote;
          document.getElementById('modalOverlay').style.display = 'flex';
          document.body.style.overflow = 'hidden';
        }
      }

      function closeModal() {
        document.getElementById('modalOverlay').style.display = 'none';
        document.body.style.overflow = 'auto';
      }

      // Close modal with Escape key
      document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
          closeModal();
        }
      });
    </script>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script>
  </body>
</html>