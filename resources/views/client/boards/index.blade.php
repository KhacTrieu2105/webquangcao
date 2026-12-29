@extends('layouts.app')
@section('title', 'Danh sách biển quảng cáo - ADMARKET')

@section('content')
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h3 fw-bold text-navy mb-1">Danh sách biển quảng cáo ngoài trời</h1>
            <p class="small text-muted mb-0">Lọc nhanh theo vị trí, kích thước, lưu lượng và ngân sách</p>
        </div>
        <a href="{{ route('map.index') }}" class="btn btn-accent">
            <i data-lucide="map" class="me-1" style="width:18px;"></i>Chuyển sang chế độ Bản đồ
        </a>
    </div>

    <div class="row g-4">
        <div class="col-lg-3">
            <form id="boardFilterForm" action="{{ route('boards.index') }}" method="GET" class="card border-0 shadow-sm p-3 rounded-4">
                <h6 class="fw-bold text-navy mb-3">Bộ lọc tìm kiếm</h6>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Từ khóa</label>
                    <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" class="form-control form-control-sm" placeholder="Tên, mã, đường...">
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Tỉnh / Thành phố</label>
                    <select name="province" class="form-select form-select-sm">
                        <option value="">Tất cả</option>
                        @foreach($provinces as $prov)
                            <option value="{{ $prov }}" {{ ($filters['province'] ?? '') === $prov ? 'selected' : '' }}>{{ $prov }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Quận / Huyện</label>
                    <input type="text" name="district" value="{{ $filters['district'] ?? '' }}" class="form-control form-control-sm" placeholder="VD: Quận 1">
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Loại biển</label>
                    <select name="category_id" class="form-select form-select-sm">
                        <option value="">Tất cả</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ (string)($filters['category_id'] ?? '') === (string)$cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Giá từ (đ)</label>
                        <input type="number" name="min_price" value="{{ $filters['min_price'] ?? '' }}" class="form-control form-control-sm">
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Giá đến (đ)</label>
                        <input type="number" name="max_price" value="{{ $filters['max_price'] ?? '' }}" class="form-control form-control-sm">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Diện tích tối thiểu (m²)</label>
                    <input type="number" name="min_area" value="{{ $filters['min_area'] ?? '' }}" class="form-control form-control-sm" placeholder="VD: 30">
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Hướng nhìn</label>
                    <input type="text" name="direction" value="{{ $filters['direction'] ?? '' }}" class="form-control form-control-sm" placeholder="Đông, Nam...">
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Trạng thái</label>
                    <select name="status" class="form-select form-select-sm">
                        <option value="">Tất cả</option>
                        <option value="available" {{ ($filters['status'] ?? '') === 'available' ? 'selected' : '' }}>Đang còn vị trí</option>
                        <option value="booked" {{ ($filters['status'] ?? '') === 'booked' ? 'selected' : '' }}>Đã được đặt</option>
                        <option value="pending" {{ ($filters['status'] ?? '') === 'pending' ? 'selected' : '' }}>Chờ xác nhận</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Sắp xếp</label>
                    <select name="sort" class="form-select form-select-sm">
                        <option value="latest" {{ ($filters['sort'] ?? '') === 'latest' ? 'selected' : '' }}>Mới nhất</option>
                        <option value="price_asc" {{ ($filters['sort'] ?? '') === 'price_asc' ? 'selected' : '' }}>Giá tăng dần</option>
                        <option value="price_desc" {{ ($filters['sort'] ?? '') === 'price_desc' ? 'selected' : '' }}>Giá giảm dần</option>
                        <option value="views_desc" {{ ($filters['sort'] ?? '') === 'views_desc' ? 'selected' : '' }}>Lượt xem cao</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary btn-sm w-100 mb-2">Áp dụng bộ lọc</button>
                <a href="{{ route('boards.index') }}" class="btn btn-outline-secondary btn-sm w-100">Đặt lại</a>
            </form>
        </div>

        <div class="col-lg-9" id="ajaxBoardList">
            @include('client.boards._list', ['boards' => $boards])
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('boardFilterForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    const params = new URLSearchParams(new FormData(this)).toString();
    fetch(`{{ route('boards.index') }}?${params}`, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
        .then(r => r.json())
        .then(res => {
            document.getElementById('ajaxBoardList').innerHTML = res.html;
            history.replaceState(null, '', `?${params}`);
            lucide.createIcons();
        });
});
</script>
@endpush
