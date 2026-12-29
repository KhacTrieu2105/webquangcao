<div class="d-flex justify-content-between align-items-center mb-3">
    <span class="small text-muted">Tìm thấy <strong>{{ $boards->total() }}</strong> vị trí quảng cáo</span>
</div>

@if($boards->isEmpty())
    <div class="card border-0 shadow-sm p-5 text-center">
        <i data-lucide="search-x" class="mx-auto text-muted mb-3" style="width:42px;height:42px;"></i>
        <h5 class="fw-bold text-navy">Không tìm thấy biển quảng cáo phù hợp</h5>
        <p class="text-muted small">Hãy thử thay đổi bộ lọc khu vực, mức giá hoặc xem trực tiếp trên bản đồ.</p>
        <a href="{{ route('map.index') }}" class="btn btn-primary btn-sm mx-auto">Mở bản đồ vị trí</a>
    </div>
@else
    <div class="row g-4" id="boardsGridContainer">
        @foreach($boards as $board)
            <div class="col-md-6 col-xl-4">
                <x-board-card :board="$board" />
            </div>
        @endforeach
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $boards->links() }}
    </div>
@endif
