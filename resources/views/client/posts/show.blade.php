@extends('layouts.app')
@section('title', $post->title . ' - ADMARKET')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <span class="badge bg-primary mb-2">{{ $post->category?->name }}</span>
            <h1 class="h2 fw-bold text-navy mb-2">{{ $post->title }}</h1>
            <div class="small text-muted mb-4">
                Đăng bởi <strong>{{ $post->author?->name }}</strong> &bull; {{ $post->published_at?->format('d/m/Y') }} &bull; {{ number_format($post->views_count) }} lượt xem
            </div>
            <img src="{{ $post->thumbnail_url }}" class="w-100 rounded-4 mb-4" style="max-height:400px;object-fit:cover;" alt="{{ $post->title }}">
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-5">
                {!! $post->content !!}
            </div>

            @if($relatedPosts->isNotEmpty())
                <h5 class="fw-bold text-navy mb-3">Bài viết liên quan</h5>
                <div class="row g-3">
                    @foreach($relatedPosts as $rel)
                        <div class="col-md-4">
                            <a href="{{ route('posts.show', $rel->slug) }}" class="card border-0 shadow-sm p-3 text-decoration-none h-100">
                                <div class="fw-bold text-navy small">{{ $rel->title }}</div>
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
