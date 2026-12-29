@props(['board'])

<div class="board-card">
    <div class="board-card-img-wrap">
        <a href="{{ route('boards.show', $board->slug) }}">
            <img src="{{ $board->primary_image_url }}" alt="{{ $board->name }}" loading="lazy">
        </a>
        <span class="badge bg-{{ $board->status_color }} board-badge-status">{{ $board->status_label }}</span>
        @auth
            <form method="POST" action="{{ route('account.wishlist.toggle', $board) }}">
                @csrf
                <button type="submit" class="board-wishlist-btn" title="Thêm vào yêu thích">
                    <i data-lucide="heart" style="width:16px;height:16px;"></i>
                </button>
            </form>
        @endauth
    </div>

    <div class="board-card-body">
        <div class="d-flex justify-content-between align-items-center mb-1">
            <span class="badge bg-light text-primary border">{{ $board->category?->name }}</span>
            <span class="small text-muted">{{ $board->code }}</span>
        </div>

        <h6 class="fw-bold mb-1">
            <a href="{{ route('boards.show', $board->slug) }}" class="text-navy text-decoration-none stretched-link-title">
                {{ \Illuminate\Support\Str::limit($board->name, 58) }}
            </a>
        </h6>

        <p class="small text-muted mb-2">
            <i data-lucide="map-pin" style="width:14px;height:14px;"></i>
            {{ $board->district }}, {{ $board->province }}
        </p>

        <div class="d-flex justify-content-between small text-muted mb-3">
            <span>Kích thước: <strong>{{ $board->width }}m x {{ $board->height }}m</strong></span>
            <span><i data-lucide="eye" style="width:14px;height:14px;"></i> {{ number_format($board->views_count) }}</span>
        </div>

        <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center">
            <div>
                <div class="board-price">{{ number_format($board->base_price, 0, ',', '.') }}đ</div>
                <div class="small text-muted">/ {{ $board->price_unit_label }}</div>
            </div>
            <a href="{{ route('boards.show', $board->slug) }}" class="btn btn-sm btn-primary">Xem chi tiết</a>
        </div>
    </div>
</div>
