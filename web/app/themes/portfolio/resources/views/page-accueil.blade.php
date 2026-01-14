@extends('layouts.app')

@push('styles')
  @if (is_page('accueil'))
    @vite('resources/css/page-accueil.css')
  @endif
@endpush

@push('scripts')
  @if (is_page('accueil'))
    @vite('resources/js/page-accueil.js')
  @endif
@endpush

@section('content')
  @while(have_posts()) @php(the_post())
    
    <!-- Hero Section -->
    <section class="hero min-h-[calc(100vh-200px)] flex items-center justify-center py-16 px-6">
      <div class="container mx-auto flex flex-col lg:flex-row items-center gap-12 max-w-7xl">
        
        <!-- Left Section: Text Content -->
        <div class="flex-1 text-center lg:text-left space-y-6">
          <div>
            <p class="text-sm text-gray-500 uppercase tracking-widest mb-4">
              {{ get_field('hero_hello_message') ?: 'HELLO, MY NAME IS' }}
            </p>
            <div class="w-20 h-0.5 bg-gray-300 mb-6"></div>
        </div>
        
          <h1 class="text-5xl md:text-6xl font-bold">
            {{ get_field('hero_name') ?: 'Alex James' }}
          </h1>
          
          <h2 class="text-xl md:text-2xl">
            {{ get_field('hero_role') ?: 'Web Developer' }}
          </h2>
          
          <div class="infos-contact space-y-4 pt-4">
            <p class="flex items-center justify-center lg:justify-start text-sm">
              <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" />
                <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" />
              </svg>
              <a href="mailto:{{ get_field('hero_email') ?: 'contact@example.com' }}" class="hover:underline">
                {{ get_field('hero_email') ?: 'contact@example.com' }}
              </a>
            </p>
            <p class="flex items-center justify-center lg:justify-start text-sm">
              <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z" />
              </svg>
              <a href="tel:{{ get_field('hero_phone') ?: '929-242-6868' }}" class="hover:underline">
                {{ get_field('hero_phone') ?: '929-242-6868' }}
              </a>
            </p>
            @if (get_field('hero_location'))
            <p class="flex items-center justify-center lg:justify-start text-sm">
              <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd" />
              </svg>
              {{ get_field('hero_location') }}
            </p>
            @endif
          </div>
          </div>
          
        <!-- Right Section: Profile Picture -->
        <div class="flex-1 flex justify-center lg:justify-end relative">
          <!-- Background circle -->
          <div class="absolute inset-0 flex items-center justify-center">
            <div class="w-96 h-96 opacity-20 hero-bg-circle"></div>
          </div>
          <!-- Profile picture -->
          <div class="relative w-72 h-72 lg:w-80 lg:h-80 rounded-full overflow-hidden shadow-2xl border-8 border-white">
            @if (get_field('hero_image'))
              <img 
                src="{{ get_field('hero_image')['url'] }}" 
                alt="{{ get_field('hero_name') ?: 'Profile' }}" 
                class="object-cover w-full h-full"
              />
            @else
              <!-- Fallback image -->
              <div class="w-full h-full bg-gray-200 flex items-center justify-center hero-fallback">
                <span class="text-gray-400 text-2xl">Photo</span>
              </div>
            @endif
          </div>
        </div>
      </div>
    </section>
    
    <!-- Section À propos -->
    <section class="py-16 px-6 bg-white">
      <div class="container mx-auto max-w-5xl">
        <h2 class="text-4xl font-bold text-center mb-16 page-section-title">
          À propos de moi
        </h2>
        
        <!-- Paragraphe d'introduction -->
        <div class="mx-auto mb-16">
          <div class="prose prose-lg max-w-none">
            {!! get_field('about_content') ?: '<p class="text-gray-600">Rédigez votre présentation dans WordPress Admin.</p>' !!}
          </div>
        </div>
        
        <!-- Timeline des expériences -->
        @if (!empty($experiences))
          
          <div class="relative max-w-5xl mx-auto">
            <!-- Ligne verticale de la timeline -->
            <div class="hidden md:block absolute left-1/2 top-0 bottom-0 w-1 bg-brown opacity-20 transform -translate-x-1/2"></div>
            @foreach ($experiences as $index => $experience)
              @php($is_even = $index % 2 == 0)
              <div class="relative mb-12 flex items-center {{ $is_even ? '' : 'md:flex-row-reverse' }}">
                <!-- Point de la timeline -->
                <div class="hidden md:flex absolute left-1/2 transform -translate-x-1/2 z-10">
                  <div class="w-4 h-4 bg-brown rounded-full border-4 border-white shadow-lg"></div>
                </div>
                
                <!-- Contenu de l'expérience -->
                <div class="w-full md:w-[calc(50%-2rem)] {{ $is_even ? 'md:pr-8' : 'md:pl-8' }}">
                  <div class="bg-white rounded-2xl p-6 hover:-translate-y-1 transition-all duration-300" style="box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);">
                    <div class="flex items-start justify-between mb-3 gap-4 flex-col sm:flex-row">
                      <div class="flex-1">
                        <h4 class="text-xl font-bold text-brown mb-2">{{ get_the_title($experience->ID) }}</h4>
                      </div>
                      @php($exp_date = get_field('experience_date', $experience->ID))
                      @if ($exp_date)
                        <span class="text-sm text-gray-500 bg-gray-50 px-3 py-1.5 rounded-full font-medium whitespace-nowrap self-start">{{ $exp_date }}</span>
                      @endif
                    </div>
                    @php($exp_description = get_field('experience_company', $experience->ID))
                    @if ($exp_description)
                      <div class="text-gray-600 leading-relaxed">{!! $exp_description !!}</div>
                    @endif
                  </div>
                </div>
              </div>
            @endforeach
          </div>
        @endif
      </div>
    </section>
    
    <!-- Section Compétences -->
    <section class="py-16 px-6 page-section">
      <div class="container mx-auto max-w-6xl">
        <h2 class="text-4xl font-bold text-center mb-12 page-section-title">
          Compétences
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
          @foreach ($skills as $skill)
            @if (!empty($skill['name']))
              <div class="bg-white rounded-lg p-6 shadow-md hover:shadow-lg transition-shadow">
                <div class="flex items-center mb-4">
                  <div class="w-12 h-12 rounded-full flex items-center justify-center skill-icon-wrapper">
                    <span class="text-2xl">{{ $skill['icon'] ?: '⚡' }}</span>
                  </div>
                  <h3 class="text-xl font-bold ml-4 skill-title">{{ $skill['name'] }}</h3>
                </div>
                <p class="text-gray-600 skill-description">{{ $skill['desc'] }}</p>
              </div>
            @endif
          @endforeach
        </div>
      </div>
    </section>
    
    <!-- Section Réalisations -->
    <section class="py-16 px-6 bg-white">
      <div class="container mx-auto max-w-6xl">
        <h2 class="text-4xl font-bold text-center mb-12 page-section-title">
          Réalisations
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
          @if(!empty($realisations))
            @foreach($realisations as $realisation)
              <div class="bg-white rounded-lg overflow-hidden shadow-lg hover:shadow-xl transition-shadow group">
                @if (has_post_thumbnail($realisation->ID))
                  <div class="overflow-hidden">
                    {!! get_the_post_thumbnail($realisation->ID, 'medium_large', ['class' => 'w-full h-48 object-cover group-hover:scale-105 transition-transform duration-300']) !!}
                  </div>
                @else
                  <div class="h-48 bg-gray-200"></div>
                @endif
                
                <div class="p-6">
                  <h3 class="text-xl font-bold mb-3 project-title">
                    {{ get_the_title($realisation->ID) }}
                  </h3>
                  <p class="text-gray-600 mb-4 project-description">
                    {!! wp_trim_words(get_the_excerpt($realisation->ID), 20) !!}
                  </p>
                  @php($project_link = get_field('project_link', $realisation->ID))
                  @if ($project_link)
                    <a href="{{ get_permalink($realisation->ID) }}" class="inline-block bg-brown text-white px-4 py-2 rounded-lg hover:brightness-90 transition-colors no-underline">
                      Voir le projet →
                    </a>
                  @else
                    <a href="{{ get_permalink($realisation->ID) }}" class="inline-block bg-brown text-white px-4 py-2 rounded-lg hover:brightness-90 transition-colors no-underline">
                      Lire la suite →
                    </a>
                  @endif
                </div>
              </div>
            @endforeach
          @else
            <!-- Message si aucune réalisation -->
            @for($i = 0; $i < 3; $i++)
              <div class="bg-white rounded-lg overflow-hidden shadow-lg hover:shadow-xl transition-shadow">
                <div class="h-48 bg-gray-200"></div>
                <div class="p-6">
                  <h3 class="text-xl font-bold mb-3 project-title">
                    Projet {{ $i + 1 }}
                  </h3>
                  <p class="text-gray-600 mb-4 project-description">
                    Créez votre première réalisation dans WordPress
                  </p>
                </div>
              </div>
            @endfor
    @endif
        </div>
      </div>
    </section>
    
  @endwhile
@endsection

