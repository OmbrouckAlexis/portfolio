@extends('layouts.app')

@push('styles')
  @vite('resources/css/page-accueil.scss')
@endpush

@push('scripts')
  @vite('resources/js/page-accueil.js')
@endpush

@section('content')
  @while(have_posts()) @php(the_post())
    
    <section class="hero-section">
      <div class="hero-section__container">
        
        <div class="hero-section__content">
          <div>
            <p class="hero-section__greeting">
              {{ get_field('hero_hello_message') ?: 'HELLO, MY NAME IS' }}
            </p>
            <div class="hero-section__divider"></div>
          </div>
        
          <h1 class="hero-section__name">
            {{ get_field('hero_name') ?: 'Alex James' }}
          </h1>
          
          <h2 class="hero-section__role">
            {{ get_field('hero_role') ?: 'Web Developer' }}
          </h2>
          
          <div class="hero-section__contact-info">
            <p class="hero-section__contact-item">
              <svg class="hero-section__contact-icon" fill="currentColor" viewBox="0 0 20 20">
                <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" />
                <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" />
              </svg>
              <a href="mailto:{{ get_field('hero_email') ?: 'contact@example.com' }}" class="hero-section__contact-link">
                {{ get_field('hero_email') ?: 'contact@example.com' }}
              </a>
            </p>
            <p class="hero-section__contact-item">
              <svg class="hero-section__contact-icon" fill="currentColor" viewBox="0 0 20 20">
                <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z" />
              </svg>
              <a href="tel:{{ get_field('hero_phone') ?: '929-242-6868' }}" class="hero-section__contact-link">
                {{ get_field('hero_phone') ?: '929-242-6868' }}
              </a>
            </p>
            @if (get_field('hero_location'))
            <p class="hero-section__contact-item">
              <svg class="hero-section__contact-icon" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd" />
              </svg>
              {{ get_field('hero_location') }}
            </p>
            @endif
          </div>
        </div>
          
        <div class="hero-section__profile-wrapper">
          <div class="hero-section__bg-circle-wrapper">
            <div class="hero-section__bg-circle"></div>
          </div>
          <div class="hero-section__profile-pic">
            @if (get_field('hero_image'))
              <img 
                src="{{ get_field('hero_image')['url'] }}" 
                alt="{{ get_field('hero_name') ?: 'Profile' }}"
                class="hero-section__profile-img"
              />
            @else
              <div class="hero-section__fallback-img">
                <span class="hero-section__fallback-text">Photo</span>
              </div>
            @endif
          </div>
        </div>
      </div>
    </section>
    
    <section class="page-section page-section--white">
      <div class="page-section__container">
        <h2 class="page-section__title">
          À propos de moi
        </h2>
        
        <div class="page-section__intro-content">
          <div class="prose prose-lg">
            {!! get_field('about_content') ?: '<p>Rédigez votre présentation dans WordPress Admin.</p>' !!}
          </div>
        </div>
        
        @if (!empty($experiences))
          <div class="timeline">
            <div class="timeline__line"></div>
            
            @foreach ($experiences as $index => $experience)
              @php($is_even = $index % 2 == 0)
              <div class="timeline__item {{ $is_even ? 'timeline__item--left' : 'timeline__item--right' }}">
                <div class="timeline__dot-wrapper">
                  <div class="timeline__dot"></div>
                </div>
                
                <div class="timeline__content">
                  <div class="timeline__card">
                    <div class="timeline__card-header">
                      <div class="timeline__card-title-wrapper">
                        <h4 class="timeline__card-title">
                          {{ get_the_title($experience->ID) }}
                        </h4>
                      </div>
                      @php($exp_date = get_field('experience_date', $experience->ID))
                      @if ($exp_date)
                        <span class="timeline__card-date">{{ $exp_date }}</span>
                      @endif
                    </div>
                    @php($exp_description = get_field('experience_company', $experience->ID))
                    @if ($exp_description)
                      <div class="timeline__card-description">{!! $exp_description !!}</div>
                    @endif
                  </div>
                </div>
              </div>
            @endforeach
          </div>
        @endif
      </div>
    </section>
    
    <section class="page-section">
      <div class="page-section__container page-section__container--large">
        <h2 class="page-section__title">
          Compétences
        </h2>
        <div class="skills-grid">
          @foreach ($skills as $skill)
            @if (!empty($skill['name']))
              <div class="skill-card">
                <div class="skill-card__header">
                  <div class="skill-card__icon-wrapper">
                    <span class="skill-card__icon">{{ $skill['icon'] ?: '⚡' }}</span>
                  </div>
                  <h3 class="skill-card__title">{{ $skill['name'] }}</h3>
                </div>
                <p class="skill-card__description">{{ $skill['desc'] }}</p>
              </div>
            @endif
          @endforeach
        </div>
      </div>
    </section>
    
    <section class="page-section page-section--white">
      <div class="page-section__container page-section__container--large">
        <h2 class="page-section__title">
          Réalisations
        </h2>
        <div class="projects-grid">
          @if(!empty($realisations))
            @foreach($realisations as $realisation)
              <div class="project-card">
                @if (has_post_thumbnail($realisation->ID))
                  <div class="project-card__image-wrapper">
                    {!! get_the_post_thumbnail($realisation->ID, 'medium_large', ['class' => 'project-card__image']) !!}
                  </div>
                @else
                  <div class="project-card__image-placeholder"></div>
                @endif
                
                <div class="project-card__content">
                  <h3 class="project-card__title">
                    {{ get_the_title($realisation->ID) }}
                  </h3>
                  <p class="project-card__description">
                    {!! wp_trim_words(get_the_excerpt($realisation->ID), 20) !!}
                  </p>
                  @php($project_link = get_field('project_link', $realisation->ID))
                  <a href="{{ $project_link ?: get_permalink($realisation->ID) }}" class="btn btn-primary" @if($project_link) target="_blank" rel="noopener noreferrer" @endif>
                    {{ $project_link ? 'Voir le projet →' : 'Lire la suite →' }}
                  </a>
                </div>
              </div>
            @endforeach
          @else
            @for($i = 0; $i < 3; $i++)
              <div class="project-card">
                <div class="project-card__image-placeholder"></div>
                <div class="project-card__content">
                  <h3 class="project-card__title">
                    Projet {{ $i + 1 }}
                  </h3>
                  <p class="project-card__description">
                    Créez votre première réalisation dans WordPress
                  </p>
                </div>
              </div>
            @endfor
          @endif
        </div>
      </div>
    </section>

    {{-- Section Contact --}}
    <section id="contact" class="page-section page-section--contact">
      <div class="page-section__container">
        <h2 class="page-section__title">Contact</h2>
        
        <div class="contact-section">
          <div class="contact-section__intro">
            <p class="contact-section__text">
              Vous avez un projet en tête ou souhaitez simplement échanger ?<br>
              N'hésitez pas à me contacter via le formulaire ci-dessous.
            </p>
          </div>
          
          <div class="contact-section__form">
            {!! do_shortcode('[contact-form-7 id="44edd7c" title="Formulaire de contact"]') !!}
          </div>
        </div>
      </div>
    </section>
    
  @endwhile
@endsection
