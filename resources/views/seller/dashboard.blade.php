@extends('layouts.dashboard')
@section('title', 'Kênh Đối tác - ADMARKET')
@section('panel_badge', 'SELLER')
@section('page_title', 'Tổng quan Đối tác')
@section('sidebar') @include('seller._sidebar') @endsection

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-3 rounded-3">
            <div class="small text-muted">Tổng biển đã đăng</div>
            <div class="h3 fw-bold text-navy mb-0">{{ $totalBoards }} <span class="fs-6 text-success">({{ $approvedBoards }} đã duyệt)</span></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-3 rounded-3">
            <div class="small text-muted">Đơn đặt thuê</div>
            <div class="h3 fw-bold text-primary mb-0">{{ $totalOrders }} <span class="fs-6 text-warning">({{ $pendingOrders }} chờ)</span></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-3 rounded-3">
            <div class="small text-muted">Tổng lượt xem</div>
            <div class="h3 fw-bold text-navy mb-0">{{ number_format($totalViews) }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-3 rounded-3">
            <div class="small text-muted">Doanh thu thực nhận</div>
            <div class="h3 fw-bold text-success mb-0">{{ number_format($totalRevenue, 0, ',', '.') }}đ</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm p-4 rounded-3 h-100">
            <h6 class="fw-bold text-navy mb-3">Biểu đồ doanh thu 6 tháng gần nhất</h6>
            <canvas id="sellerRevenueChart" height="140"></canvas>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm p-4 rounded-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold text-navy mb-0">Đơn đặt thuê mới</h6>
                <a href="{{ route('seller.orders.index') }}" class="small text-decoration-none">Xem tất cả</a>
            </div>
            @forelse($recentOrders as $item)
                <div class="border-bottom py-2 small">
                    <div class="d-flex justify-content-between">
                        <strong>{{ $item->order->order_code }}</strong>
                        <span class="text-primary fw-bold">{{ number_format($item->seller_earning, 0, ',', '.') }}đ</span>
                    </div>
                    <div class="text-muted">{{ $item->board_name }}</div>
                </div>
            @empty
                <p class="text-muted small mb-0">Chưa có đơn đặt thuê nào.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const labels = @json($monthlyRevenue->keys());
const values = @json($monthlyRevenue->values());
new Chart(document.getElementById('sellerRevenueChart'), {
    type: 'bar',
    data: {
        labels: labels.length ? labels : ['Tháng này'],
        datasets: [{ label: 'Doanh thu (VNĐ)', data: values.length ? values : [0], backgroundColor: '#2563EB', borderRadius: 6 }]
    }
});
</script>
@endpush
