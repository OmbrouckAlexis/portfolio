<header class="banner">
  <div class="header-container">
    <div class="brand">
      <a href="<?php echo e(home_url('/')); ?>">
        <img 
          src="<?php echo e(get_template_directory_uri()); ?>/resources/images/logo.webp" 
          alt="<?php echo e(get_bloginfo('name')); ?>" 
          onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
        />
      </a>
    </div>
    
    <div class="nav-wrapper">
      <nav class="nav-primary menu-desktop">
        <?php if(has_nav_menu('primary_navigation')): ?>
          <?php echo wp_nav_menu([
            'theme_location' => 'primary_navigation',
            'menu_class' => 'menu',
            'container' => false,
            'container_class' => '',
            'items_wrap' => '<ul class="%2$s">%3$s</ul>',
            'item_class' => '',
            'link_class' => '',
            'fallback_cb' => false,
            'echo' => false,
          ]); ?>

        <?php endif; ?>
      </nav>
      
      <div class="menu-desktop">
        <a href="#contact" class="btn btn-primary">
          Contact
        </a>
      </div>
      
      <div class="menu-mobile">
        <button class="mobile-menu-toggle" aria-label="Ouvrir le menu">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
          </svg>
        </button>
        
        <div class="mobile-menu-dropdown hidden">
          <div class="mobile-menu-content">
            <button class="mobile-menu-close" aria-label="Fermer le menu">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
            
            <?php if(has_nav_menu('primary_navigation')): ?>
              <?php echo wp_nav_menu([
                'theme_location' => 'primary_navigation',
                'menu_class' => 'menu',
                'container' => false,
                'link_class' => '',
                'fallback_cb' => false,
                'echo' => false,
              ]); ?>

            <?php endif; ?>
            
            <a href="#contact" class="btn btn-primary btn-mobile-contact">
              Contact
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</header>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const toggleBtn = document.querySelector('.mobile-menu-toggle');
  const closeBtn = document.querySelector('.mobile-menu-close');
  const dropdown = document.querySelector('.mobile-menu-dropdown');
  
  if (toggleBtn && dropdown) {
    toggleBtn.addEventListener('click', function() {
      dropdown.classList.remove('hidden');
      document.body.style.overflow = 'hidden';
    });
  }
  
  if (closeBtn && dropdown) {
    closeBtn.addEventListener('click', function() {
      dropdown.classList.add('hidden');
      document.body.style.overflow = '';
    });
  }
  
  // Fermer en cliquant sur le fond
  if (dropdown) {
    dropdown.addEventListener('click', function(e) {
      if (e.target === dropdown) {
        dropdown.classList.add('hidden');
        document.body.style.overflow = '';
      }
    });
  }
  
  // Fermer en cliquant sur un lien
  const menuLinks = document.querySelectorAll('.mobile-menu-content .menu a');
  menuLinks.forEach(function(link) {
    link.addEventListener('click', function() {
      dropdown.classList.add('hidden');
      document.body.style.overflow = '';
    });
  });
});
</script>
<?php /**PATH /Applications/MAMP/htdocs/portfolio/web/app/themes/portfolio-scss/resources/views/sections/header.blade.php ENDPATH**/ ?>