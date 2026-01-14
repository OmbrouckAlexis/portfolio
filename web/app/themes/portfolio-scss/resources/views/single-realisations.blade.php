@extends('layouts.app')

@section('content')
  @while (have_posts()) @php(the_post())
    <article @php(post_class())>
      <header class="py-16 px-6 bg-white">
        <div class="container mx-auto max-w-5xl">
          <h1 class="text-4xl md:text-5xl font-bold mb-4 project-title">
            {!! get_the_title() !!}
          </h1>
          
          @if (has_post_thumbnail())
            <div class="mb-8 rounded-lg overflow-hidden">
              {!! the_post_thumbnail('large', ['class' => 'w-full h-auto']) !!}
            </div>
          @endif
        </div>
      </header>

      <div class="py-12 px-6 bg-white">
        <div class="container mx-auto max-w-5xl prose prose-lg max-w-none">
          @php(the_content())

          @php(wp_link_pages(['echo' => 0, 'before' => '<nav class="page-nav"><p>' . __('Pages:', 'sage'), 'after' => '</p></nav>']))
        </div>
      </div>

      @if (get_field('project_link'))
        <div class="py-8 px-6 bg-white">
          <div class="container mx-auto max-w-5xl text-center">
            <a href="{{ get_field('project_link') }}" target="_blank" rel="noopener noreferrer" class="inline-block bg-brown text-white px-6 py-3 rounded-lg hover:brightness-90 transition-colors no-underline text-lg">
              Voir le projet en ligne →
            </a>
          </div>
        </div>
      @endif
    </article>
  @endwhile
@endsection

