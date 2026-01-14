<footer class="site-footer">
  <div class="site-footer__container">
    <div class="site-footer__grid">
      
      <div class="site-footer__column">
        <a href="<?php echo e(home_url('/')); ?>" class="site-footer__logo">
          <img 
            src="<?php echo e(get_template_directory_uri()); ?>/resources/images/logo.webp" 
            alt="<?php echo e(get_bloginfo('name')); ?>" 
          />
        </a>
        <p class="site-footer__description">
          <?php if(get_field('hero_role')): ?>
            <?php echo e(get_field('hero_role')); ?>

          <?php else: ?>
            Portfolio Professionnel
          <?php endif; ?>
        </p>
      </div>
      
      <div class="site-footer__column">
        <div class="site-footer__contact-list">
          <?php if(get_field('hero_email')): ?>
            <p class="site-footer__contact-item">
              <svg class="site-footer__contact-icon" fill="currentColor" viewBox="0 0 20 20">
                <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" />
                <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" />
              </svg>
              <a href="mailto:<?php echo e(get_field('hero_email')); ?>" class="site-footer__contact-link">
                <?php echo e(get_field('hero_email')); ?>

              </a>
            </p>
          <?php endif; ?>
          <?php if(get_field('hero_phone')): ?>
            <p class="site-footer__contact-item">
              <svg class="site-footer__contact-icon" fill="currentColor" viewBox="0 0 20 20">
                <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z" />
              </svg>
              <a href="tel:<?php echo e(get_field('hero_phone')); ?>" class="site-footer__contact-link">
                <?php echo e(get_field('hero_phone')); ?>

              </a>
            </p>
          <?php endif; ?>
          <?php if(get_field('hero_location')): ?>
            <p class="site-footer__contact-item">
              <svg class="site-footer__contact-icon" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd" />
              </svg>
              <?php echo e(get_field('hero_location')); ?>

            </p>
          <?php endif; ?>
        </div>
      </div>
      
      <div class="site-footer__column">
        <nav class="site-footer__nav">
          <?php if(has_nav_menu('primary_navigation')): ?>
            <?php echo wp_nav_menu([
              'theme_location' => 'primary_navigation',
              'menu_class' => 'site-footer__menu',
              'container' => false,
              'items_wrap' => '<ul class="%2$s">%3$s</ul>',
              'item_class' => 'site-footer__menu-item',
              'link_class' => 'site-footer__menu-link',
              'fallback_cb' => false,
              'echo' => false,
            ]); ?>

          <?php endif; ?>
        </nav>
      </div>
      
    </div>
    
    <div class="site-footer__separator"></div>
    
    <div class="site-footer__copyright-section">
      <p class="site-footer__copyright-text">
        &copy; <?php echo e(date('Y')); ?> <?php echo e(get_bloginfo('name')); ?>. Tous droits réservés.
      </p>
    </div>
  </div>
</footer>
<?php /**PATH /Applications/MAMP/htdocs/portfolio/web/app/themes/portfolio-scss/resources/views/sections/footer.blade.php ENDPATH**/ ?>