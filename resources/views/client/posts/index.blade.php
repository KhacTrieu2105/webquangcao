@extends('layouts.app')
@section('title', 'Tin tức & Kiến thức OOH - ADMARKET')

@section('content')
<div class="container py-5">
    <div class="row align-items-center mb-4 g-3">
        <div class="col-md-7">
            <h1 class="h3 fw-bold text-navy mb-1">Tin tức &amp; Kiến thức quảng cáo ngoài trời</h1>
            <p class="text-muted small mb-0">Cập nhật xu hướng DOOH, kinh nghiệm triển khai chiến dịch hiệu quả</p>
        </div>
        <div class="col-md-5">
            <form method="GET" action="{{ route('posts.index') }}" class="input-group">
                <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Tìm kiếm bài viết...">
                <button class="btn btn-primary" type="submit">Tìm</button>
            </form>
        </div>
    </div>

    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="{{ route('posts.index') }}" class="btn btn-sm {{ !request('category') ? 'btn-primary' : 'btn-outline-secondary' }}">Tất cả</a>
        @foreach($categories as $cat)
            <a href="{{ route('posts.index', ['category' => $cat->slug]) }}" class="btn btn-sm {{ request('category') === $cat->slug ? 'btn-primary' : 'btn-outline-secondary' }}">{{ $cat->name }} ({{ $cat->posts_count }})</a>
        @endforeach
    </div>

    <div class="row g-4">
        @forelse($posts as $post)
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden">
                    <img src="{{ $post->thumbnail_url }}" style="height:190px;object-fit:cover;" class="card-img-top" alt="{{ $post->title }}">
                    <div class="card-body d-flex flex-column">
                        <span class="badge bg-light text-primary align-self-start mb-2">{{ $post->category?->name }}</span>
                        <h6 class="fw-bold text-navy">{{ $post->title }}</h6>
                        <p class="small text-muted">{{ \Illuminate\Support\Str::limit($post->excerpt, 110) }}</p>
                        <a href="{{ route('posts.show', $post->slug) }}" class="mt-auto small fw-semibold text-decoration-none">Đọc bài viết &rarr;</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12"><div class="alert alert-light text-center">Chưa có bài viết nào phù hợp.</div></div>
        @endforelse
    </div>

    <div class="mt-4">{{ $posts->links() }}</div>
</div>
@endsection
