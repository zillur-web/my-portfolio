@extends('frontend.layouts.app')
@section('content')
@php
    $template = $post->templateKey();
    $cover = $post->image ? asset('storage/'.$post->image) : null;
@endphp
<article class="post-shell is-{{ $template }}">
  @if ($template === 'feature')
    <header class="feature-hero" @if ($cover) style="background-image: url('{{ $cover }}')" @endif>
      <div class="feature-shade">
        <div class="container narrow">
          <a class="back-link" href="{{ route('blog.index') }}">All notes</a>
          <p class="blog-date">
            {{ $post->published_at?->format('d M Y') }}
            @if ($post->category)
              · <a href="{{ route('blog.category', $post->category) }}">{{ $post->category->label() }}</a>
            @endif
          </p>
          <h1 class="section-title">{{ $post->title }}</h1>
          @if ($post->excerpt)
            <p class="feature-lead">{{ $post->excerpt }}</p>
          @endif
        </div>
      </div>
    </header>
    <div class="container narrow post-sheet">
      <div class="post-body">{!! $post->html() !!}</div>
    </div>
  @elseif ($template === 'magazine')
    <div class="container magazine-wrap">
      <a class="back-link" href="{{ route('blog.index') }}">All notes</a>
      <header class="magazine-head">
        <div>
          <p class="blog-date">
            {{ $post->published_at?->format('d M Y') }}
            @if ($post->category)
              · <a href="{{ route('blog.category', $post->category) }}">{{ $post->category->label() }}</a>
            @endif
          </p>
          <h1 class="section-title">{{ $post->title }}</h1>
        </div>
        @if ($post->excerpt)
          <p class="magazine-lead">{{ $post->excerpt }}</p>
        @endif
      </header>
      @if ($cover)
        <img class="post-cover magazine-cover" src="{{ $cover }}" alt="{{ $post->title }}">
      @endif
      <div class="magazine-body">
        <div class="post-body">{!! $post->html() !!}</div>
      </div>
    </div>
  @else
    <div class="container narrow page-top">
      <a class="back-link" href="{{ route('blog.index') }}">All notes</a>
      <p class="blog-date">
        {{ $post->published_at?->format('d M Y') }}
        @if ($post->category)
          · <a href="{{ route('blog.category', $post->category) }}">{{ $post->category->label() }}</a>
        @endif
      </p>
      <h1 class="section-title">{{ $post->title }}</h1>
      @if ($cover)
        <img class="post-cover" src="{{ $cover }}" alt="{{ $post->title }}">
      @endif
      <div class="post-body">{!! $post->html() !!}</div>
    </div>
  @endif
</article>
@endsection

@push('meta')
@php
    $article = [
        '@context' => 'https://schema.org',
        '@type' => 'Article',
        'headline' => $post->title,
        'datePublished' => $post->published_at?->toAtomString(),
        'author' => [
            '@type' => 'Person',
            'name' => trim(($site['first_name'] ?? 'Zillur').' '.($site['last_name'] ?? 'Rahman')),
        ],
        'mainEntityOfPage' => route('blog.show', $post),
    ];
@endphp
<script type="application/ld+json">{!! json_encode($article, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
@endpush
