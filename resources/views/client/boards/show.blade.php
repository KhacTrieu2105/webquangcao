@extends('layouts.app')
@section('title', $board->name . ' - ADMARKET')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
@endpush

@section('content')
<div class="container py-4">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Trang chủ</a></li>
            <li class="breadcrumb-item"><a href="{{ route('boards.index') }}">Biển quảng cáo</a></li>
            <li class="breadcrumb-item active">{{ $board->code }}</li>
        </ol>
    </nav>

    <div class="row g-4">
        <div class="col-lg-8">
            <!-- Gallery -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                <img id="mainBoardImage" src="{{ $board->primary_image_url }}" class="w-100" style="height:420px;object-fit:cover;" alt="{{ $board->name }}">
                @if($board->images->count() > 1)
                <div class="p-3 d-flex gap-2 overflow-auto bg-white">
                    @foreach($board->images as $img)
                        <img src="{{ $img->url }}" onclick="document.getElementById('mainBoardImage').src=this.src" class="rounded-2 border" style="width:84px;height:60px;object-fit:cover;cursor:pointer;">
                    @endforeach
                </div>
                @endif
            </div>

            <!-- Specs -->
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                    <div>
                        <span class="badge bg-primary mb-2">{{ $board->category?->name }}</span>
                        <span class="badge bg-{{ $board->status_color }} mb-2">{{ $board->status_label }}</span>
                        <h1 class="h3 fw-bold text-navy mb-1">{{ $board->name }}</h1>
                        <p class="text-muted mb-0">
                            <i data-lucide="map-pin" style="width:16px;"></i>
                            {{ $board->address }}, {{ $board->district }}, {{ $board->province }}
                        </p>
                    </div>
                    <div class="text-end">
                        <div class="small text-muted">Mã vị trí: <strong>{{ $board->code }}</strong></div>
                        <div class="small text-muted">{{ number_format($board->views_count) }} lượt xem</div>
                    </div>
                </div>

                <hr>

                <h5 class="fw-bold text-navy mb-3">Thông số kỹ thuật</h5>
                <div class="row g-3 small mb-4">
                    <div class="col-6 col-md-4"><div class="p-3 bg-light rounded-3"><div class="text-muted">Kích thước</div><strong>{{ $board->width }}m x {{ $board->height }}m ({{ $board->area }} m²)</strong></div></div>
                    <div class="col-6 col-md-4"><div class="p-3 bg-light rounded-3"><div class="text-muted">Hướng nhìn</div><strong>{{ $board->direction ?? 'Đa hướng' }}</strong></div></div>
                    <div class="col-6 col-md-4"><div class="p-3 bg-light rounded-3"><div class="text-muted">Lưu lượng ước tính</div><strong>{{ number_format($board->traffic_volume) }} lượt/ngày</strong></div></div>
                    <div class="col-6 col-md-4"><div class="p-3 bg-light rounded-3"><div class="text-muted">Chiếu sáng</div><strong>{{ $board->lighting ?? 'Tiêu chuẩn' }}</strong></div></div>
                    <div class="col-6 col-md-4"><div class="p-3 bg-light rounded-3"><div class="text-muted">Vị trí lắp đặt</div><strong>{{ $board->installation_position ?? 'Ngoài trời' }}</strong></div></div>
                    <div class="col-6 col-md-4"><div class="p-3 bg-light rounded-3"><div class="text-muted">Thuê tối thiểu</div><strong>{{ $board->minimum_rental_days }} ngày</strong></div></div>
                </div>

                <h5 class="fw-bold text-navy mb-2">Mô tả chi tiết</h5>
                <p class="text-muted">{{ $board->description }}</p>

                <h5 class="fw-bold text-navy mt-4 mb-3">Vị trí trên bản đồ ({{ $board->latitude }}, {{ $board->longitude }})</h5>
                <div id="detailMap" class="rounded-3 border" style="height:300px;"></div>
            </div>

            <!-- Reviews -->
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h5 class="fw-bold text-navy mb-3">Đánh giá từ khách hàng ({{ $board->reviews->count() }})</h5>
                @forelse($board->reviews as $rev)
                    <div class="border-bottom pb-3 mb-3">
                        <div class="d-flex justify-content-between">
                            <strong>{{ $rev->user->name }}</strong>
                            <span class="text-warning">{!! str_repeat('★', $rev->rating) !!}</span>
                        </div>
                        <p class="small text-muted mb-1">{{ $rev->created_at->format('d/m/Y') }}</p>
                        <p class="mb-2">{{ $rev->comment }}</p>
                        @if($rev->seller_reply)
                            <div class="bg-light p-2 rounded-2 small"><strong>Phản hồi đối tác:</strong> {{ $rev->seller_reply }}</div>
                        @endif
                    </div>
                @empty
                    <p class="text-muted small mb-0">Chưa có đánh giá nào cho vị trí này.</p>
                @endforelse
            </div>
        </div>

        <!-- Booking Sidebar -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 sticky-top" style="top:90px;">
                <div class="mb-3">
                    <div class="small text-muted">Giá thuê niêm yết</div>
                    <div class="h3 fw-bold text-primary mb-0">{{ number_format($board->base_price, 0, ',', '.') }}đ <span class="fs-6 text-muted fw-normal">/ {{ $board->price_unit_label }}</span></div>
                </div>

                @if($board->prices->isNotEmpty())
                <div class="mb-3">
                    <div class="small fw-semibold text-navy mb-2">Gói thuê ưu đãi:</div>
                    @foreach($board->prices as $pkg)
                        <div class="d-flex justify-content-between small border-bottom py-1">
                            <span>{{ $pkg->name }}</span>
                            <strong>{{ number_format($pkg->price, 0, ',', '.') }}đ</strong>
                        </div>
                    @endforeach
                </div>
                @endif

                <form method="POST" action="{{ route('cart.add') }}" id="bookingForm">
                    @csrf
                    <input type="hidden" name="board_id" value="{{ $board->id }}">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Ngày bắt đầu</label>
                        <input type="date" name="start_date" id="startDate" min="{{ now()->toDateString() }}" value="{{ now()->addDays(1)->toDateString() }}" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Ngày kết thúc</label>
                        <input type="date" name="end_date" id="endDate" min="{{ now()->addDays(2)->toDateString() }}" value="{{ now()->addDays($board->minimum_rental_days)->toDateString() }}" class="form-control" required>
                    </div>

                    <div id="availabilityBox" class="alert alert-light border small py-2 mb-3">
                        Nhấn kiểm tra hoặc chọn ngày để tính giá dự kiến.
                    </div>

                    <button type="submit" name="buy_now" value="1" class="btn btn-primary w-100 py-2 fw-semibold mb-2">Đặt thuê ngay</button>
                    <button type="submit" class="btn btn-outline-primary w-100 py-2 fw-semibold mb-3">Thêm vào giỏ hàng</button>
                </form>

                <div class="d-flex gap-2">
                    @auth
                    <form method="POST" action="{{ route('account.wishlist.toggle', $board) }}" class="flex-grow-1">
                        @csrf
                        <button type="submit" class="btn btn-outline-secondary btn-sm w-100">
                            {{ $isWishlisted ? 'Đã yêu thích' : 'Yêu thích' }}
                        </button>
                    </form>
                    @endauth
                    <button type="button" class="btn btn-outline-secondary btn-sm flex-grow-1" onclick="navigator.clipboard.writeText(window.location.href);Swal.fire({icon:'success',title:'Đã sao chép liên kết',timer:1500,showConfirmButton:false});">Chia sẻ</button>
                    <a href="{{ route('contact.index') }}" class="btn btn-outline-secondary btn-sm flex-grow-1">Liên hệ</a>
                </div>

                @if($board->seller)
                <hr>
                <div class="small">
                    <div class="text-muted">Đơn vị cung cấp:</div>
                    <div class="fw-bold text-navy">{{ $board->seller->sellerProfile?->company_name ?? $board->seller->name }}</div>
                    <div class="text-muted">Hotline: {{ $board->seller->sellerProfile?->phone ?? $board->seller->phone }}</div>
                </div>
                @endif
            </div>
        </div>
    </div>

    @if($similarBoards->isNotEmpty())
    <div class="mt-5">
        <h4 class="fw-bold text-navy mb-4">Vị trí quảng cáo tương tự</h4>
        <div class="row g-4">
            @foreach($similarBoards as $sim)
                <div class="col-md-6 col-lg-3">
                    <x-board-card :board="$sim" />
                </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
const map = L.map('detailMap').setView([{{ $board->latitude }}, {{ $board->longitude }}], 15);
const googleStreets = L.tileLayer('https://mt{s}.google.com/vt/lyrs=m&hl=vi&x={x}&y={y}&z={z}', {
    maxZoom: 20, subdomains: ['0', '1', '2', '3'], attribution: '&copy; Google Maps'
}).addTo(map);
const googleHybrid = L.tileLayer('https://mt{s}.google.com/vt/lyrs=y&hl=vi&x={x}&y={y}&z={z}', {
    maxZoom: 20, subdomains: ['0', '1', '2', '3'], attribution: '&copy; Google Maps'
});
L.control.layers({ 'Google Maps': googleStreets, 'Vệ tinh': googleHybrid }).addTo(map);
L.marker([{{ $board->latitude }}, {{ $board->longitude }}]).addTo(map)
    .bindPopup(`<strong>{{ e($board->name) }}</strong><br>{{ e($board->address) }}`).openPopup();

function checkBoardAvailability() {
    const start = document.getElementById('startDate').value;
    const end = document.getElementById('endDate').value;
    if (!start || !end) return;
    fetch(`/api/boards/{{ $board->id }}/availability?start_date=${start}&end_date=${end}`)
        .then(r => r.json())
        .then(res => {
            const box = document.getElementById('availabilityBox');
            const total = new Intl.NumberFormat('vi-VN').format(res.pricing.subtotal);
            if (res.available && res.minimum_days_met) {
                box.className = 'alert alert-success small py-2 mb-3';
                box.innerHTML = `<strong>Còn trống!</strong> ${res.pricing.days} ngày — Tạm tính: <strong>${total}đ</strong>`;
            } else if (!res.minimum_days_met) {
                box.className = 'alert alert-warning small py-2 mb-3';
                box.innerHTML = `Thời gian thuê tối thiểu là ${res.minimum_rental_days} ngày.`;
            } else {
                box.className = 'alert alert-danger small py-2 mb-3';
                box.innerHTML = res.message;
            }
        });
}
document.getElementById('startDate').addEventListener('change', checkBoardAvailability);
document.getElementById('endDate').addEventListener('change', checkBoardAvailability);
checkBoardAvailability();
</script>
@endpush
