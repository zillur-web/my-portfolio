@extends('frontend.layouts.app')
@section('content')
<section class="page-top">
  <div class="container narrow">
    <div class="section-tag">Blog</div>
    <h1 class="section-title">Things I felt like <span class="gradient-text">writing down</span></h1>
    <p class="section-desc">{{ $current ? 'Filed under '.$current->label().'.' : 'Work stories, small fixes, and the occasional thing I do not want to forget.' }}</p>

    @if ($topics->isNotEmpty())
      <div class="topic-list">
        <a class="topic {{ $current ? '' : 'is-on' }}" href="{{ route('blog.index') }}">All</a>
        @foreach ($topics as $topic)
          <a class="topic {{ $current && $current->id === $topic->id ? 'is-on' : '' }}" href="{{ route('blog.category', $topic) }}">{{ $topic->name }}</a>
          @foreach ($topic->children as $child)
            <a class="topic sub {{ $current && $current->id === $child->id ? 'is-on' : '' }}" href="{{ route('blog.category', $child) }}">{{ $child->name }}</a>
          @endforeach
        @endforeach
      </div>
    @endif

    <div class="blog-list">
      @forelse ($posts as $post)
        <a class="blog-row" href="{{ route('blog.show', $post) }}">
          <span class="blog-date">{{ $post->published_at?->format('d M Y') }}@if($post->category)<br>{{ $post->category->label() }}@endif</span>
          <span>
            <span class="blog-title">{{ $post->title }}</span>
            <span class="blog-excerpt">{{ $post->summary() }}</span>
          </span>
        </a>
      @empty
        <p class="section-desc">Nothing here yet. The first note will show up when it is ready.</p>
      @endforelse
    </div>
  </div>
</section>
@endsection
