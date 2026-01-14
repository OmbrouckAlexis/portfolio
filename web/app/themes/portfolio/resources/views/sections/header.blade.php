<header class="banner bg-white">
  <div class="flex w-full items-center justify-between px-6 py-4 lg:px-8 lg:py-6">
    <!-- Logo à gauche -->
    <div class="flex items-center">
      <a href="{{ home_url('/') }}" class="flex items-center">
        <img 
          src="{{ get_template_directory_uri() }}/resources/images/logo.webp" 
          alt="{{ get_bloginfo('name') }}" 
          class="h-10 w-auto"
          onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
        />
      </a>
    </div>
    
    <!-- Right section: Navigation + Button Contact -->
    <div class="flex items-center gap-8 lg:gap-12">
      <!-- Navigation -->
      <nav class="hidden md:flex items-center">
        @if (has_nav_menu('primary_navigation'))
          {!! wp_nav_menu([
            'theme_location' => 'primary_navigation',
            'menu_class' => 'flex items-center gap-8',
            'container' => false,
            'container_class' => '',
            'items_wrap' => '<ul class="%2$s">%3$s</ul>',
            'item_class' => '',
            'link_class' => 'text-dark-gray font-medium transition-colors',
            'fallback_cb' => false,
            'echo' => false,
          ]) !!}
        @endif
      </nav>
      
      <!-- Button Contact -->
      <div class="hidden md:block">
        <a href="#contact" class="bg-brown text-white font-medium py-2.5 px-6 rounded transition-colors no-underline">
          Contact
        </a>
      </div>
      
      <!-- Menu mobile -->
      <div class="flex md:hidden">
        <button class="dropdown-btn mobile-menu-toggle">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-dark-gray" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
          </svg>
        </button>
        
        <div class="mobile-menu-dropdown hidden absolute top-full left-0 right-0 bg-white rounded-b-2xl shadow-lg mt-2 py-4 px-6">
          @if (has_nav_menu('primary_navigation'))
            {!! wp_nav_menu([
              'theme_location' => 'primary_navigation',
              'menu_class' => 'flex flex-col space-y-4',
              'container' => false,
              'link_class' => 'text-dark-gray font-medium transition-colors block py-2',
              'fallback_cb' => false,
              'echo' => false,
            ]) !!}
          @endif
          <a href="#contact" class="mt-4 block text-center w-full bg-brown text-white py-3 px-6 rounded transition-colors no-underline">
            Contact
          </a>
        </div>
      </div>
    </div>
  </div>
</header>
