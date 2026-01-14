@extends('layouts.app')

@section('content')
  @include('partials.page-header')

  <div class="container mx-auto px-6 py-12 lg:py-16">
    @if (!have_posts())
      <x-alert type="warning">
        {!! __('Aucune réalisation trouvée.', 'sage') !!}
      </x-alert>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
      @while (have_posts()) @php(the_post())
        <article @php(post_class('bg-white rounded-lg overflow-hidden shadow-lg hover:shadow-xl transition-shadow'))>
          @if (has_post_thumbnail())
            <div class="overflow-hidden">
              {!! the_post_thumbnail('large', ['class' => 'w-full h-64 object-cover hover:scale-105 transition-transform duration-300']) !!}
            </div>
          @endif
          
          <div class="p-6">
            <h2 class="text-2xl font-bold mb-4 project-title">
              <a href="{{ get_permalink() }}" class="hover:text-brown transition-colors">
                {{ get_the_title() }}
              </a>
            </h2>
            
            <div class="prose max-w-none mb-4 project-description">
              {!! get_the_excerpt() !!}
            </div>
            
            <a href="{{ get_permalink() }}" class="inline-block bg-brown text-white px-4 py-2 rounded-lg hover:brightness-90 transition-colors no-underline">
              Voir le projet →
            </a>
          </div>
        </article>
      @endwhile
    </div>

    {!! get_the_posts_navigation() !!}
  </div>
@endsection

