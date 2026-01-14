<footer class="bg-white rounded-b-2xl mx-5 mb-0 shadow-sm">
  <div class="container mx-auto px-6 py-12 lg:px-8 lg:py-16">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 lg:gap-12">
      
      <!-- Colonne 1: Nom et description -->
      <div class="text-center md:text-left">
        <h3 class="text-2xl font-bold mb-4" style="color: var(--color-primary); font-family: 'Nunito', sans-serif;">
          {{ get_bloginfo('name') }}
        </h3>
        <p class="text-gray-600" style="font-family: 'Comfortaa', cursive;">
          @if (get_field('hero_role'))
            {{ get_field('hero_role') }}
          @else
            Portfolio Professionnel
          @endif
        </p>
      </div>
      
      <!-- Colonne 2: Navigation -->
      <div class="text-center md:text-left">
        <h4 class="text-lg font-semibold mb-4" style="font-family: 'Nunito', sans-serif; color: var(--color-text-dark);">
          Navigation
        </h4>
        <nav class="flex flex-col space-y-2">
          @if (has_nav_menu('primary_navigation'))
            {!! wp_nav_menu([
              'theme_location' => 'primary_navigation',
              'menu_class' => 'flex flex-col space-y-2',
              'container' => false,
              'items_wrap' => '<ul class="flex flex-col space-y-2">%3$s</ul>',
              'item_class' => '',
              'link_class' => 'text-gray-600 transition-colors',
              'fallback_cb' => false,
              'echo' => false,
            ]) !!}
          @endif
        </nav>
      </div>
      
      <!-- Colonne 3: Contact -->
      <div class="text-center md:text-left">
        <h4 class="text-lg font-semibold mb-4" style="font-family: 'Nunito', sans-serif; color: var(--color-text-dark);">
          Contact
        </h4>
        <div class="space-y-2">
          @if (get_field('hero_email'))
            <p class="flex items-center justify-center md:justify-start text-gray-600" style="font-family: 'Comfortaa', cursive;">
              <svg class="w-5 h-5 mr-2" style="color: var(--color-primary);" fill="currentColor" viewBox="0 0 20 20">
                <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" />
                <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" />
              </svg>
              <a href="mailto:{{ get_field('hero_email') }}" class="transition-colors">
                {{ get_field('hero_email') }}
              </a>
            </p>
          @endif
          @if (get_field('hero_phone'))
            <p class="flex items-center justify-center md:justify-start text-gray-600" style="font-family: 'Comfortaa', cursive;">
              <svg class="w-5 h-5 mr-2" style="color: var(--color-primary);" fill="currentColor" viewBox="0 0 20 20">
                <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z" />
              </svg>
              <a href="tel:{{ get_field('hero_phone') }}" class="transition-colors">
                {{ get_field('hero_phone') }}
              </a>
            </p>
          @endif
          @if (get_field('hero_location'))
            <p class="flex items-center justify-center md:justify-start text-gray-600" style="font-family: 'Comfortaa', cursive;">
              <svg class="w-5 h-5 mr-2" style="color: var(--color-primary);" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd" />
              </svg>
              {{ get_field('hero_location') }}
            </p>
          @endif
        </div>
      </div>
    </div>
    
    <!-- Ligne de séparation -->
    <div class="border-t border-gray-200 my-8"></div>
    
    <!-- Copyright -->
    <div class="flex flex-col md:flex-row justify-between items-center space-y-4 md:space-y-0">
      <p class="text-sm text-gray-600" style="font-family: 'Comfortaa', cursive;">
        &copy; {{ date('Y') }} {{ get_bloginfo('name') }}. Tous droits réservés.
      </p>
      <p class="text-sm text-gray-500" style="font-family: 'Comfortaa', cursive;">
        Fait avec ❤️
      </p>
    </div>
  </div>
</footer>
