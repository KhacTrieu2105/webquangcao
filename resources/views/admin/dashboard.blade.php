@extends('layouts.dashboard')
@section('title', 'Admin Dashboard - ADMARKET')
@section('panel_badge', 'ADMIN')
@section('page_title', 'Dashboard Quản trị')
@section('sidebar') @include('admin._sidebar') @endsection

@section('content')
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3"><div class="card border-0 shadow-sm p-3 rounded-3"><div class="small text-muted">Tổng doanh thu</div><div class="h4 fw-bold text-primary mb-0">{{ number_format($stats['total_revenue'], 0, ',', '.') }}đ</div></div></div>
    <div class="col-6 col-xl-3"><div class="card border-0 shadow-sm p-3 rounded-3"><div class="small text-muted">Đơn hàng (Chờ xử lý)</div><div class="h4 fw-bold text-navy mb-0">{{ $stats['total_orders'] }} <span class="fs-6 text-warning">({{ $stats['pending_orders'] }})</span></div></div></div>
    <div class="col-6 col-xl-3"><div class="card border-0 shadow-sm p-3 rounded-3"><div class="small text-muted">Biển (Trống / Đã thuê)</div><div class="h4 fw-bold text-navy mb-0">{{ $stats['total_boards'] }} <span class="fs-6 text-success">({{ $stats['available_boards'] }}/{{ $stats['booked_boards'] }})</span></div></div></div>
    <div class="col-6 col-xl-3"><div class="card border-0 shadow-sm p-3 rounded-3"><div class="small text-muted">Khách hàng / Đối tác</div><div class="h4 fw-bold text-navy mb-0">{{ $stats['total_customers'] }} / {{ $stats['total_sellers'] }}</div></div></div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm p-4 rounded-3">
            <h6 class="fw-bold text-navy mb-3">Biểu đồ doanh thu</h6>
            <canvas id="adminRevenueChart" height="140"></canvas>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm p-4 rounded-3">
            <h6 class="fw-bold text-navy mb-3">Biểu đồ số lượng đơn hàng</h6>
            <canvas id="adminOrderChart" height="140"></canvas>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm p-4 rounded-3">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold text-navy mb-0">Đơn hàng mới nhất</h6>
                <a href="{{ route('admin.orders.index') }}" class="small text-decoration-none">Xem tất cả</a>
            </div>
            <div class="table-responsive">
                <table class="table table-sm align-middle small mb-0">
                    <thead><tr><th>Mã đơn</th><th>Khách hàng</th><th>Tổng tiền</th><th>Trạng thái</th></tr></thead>
                    <tbody>
                        @foreach($recentOrders as $o)
                        <tr>
                            <td><a href="{{ route('admin.orders.show', $o) }}" class="fw-bold">{{ $o->order_code }}</a></td>
                            <td>{{ $o->customer_name }}</td>
                            <td class="fw-bold text-primary">{{ number_format($o->total_amount, 0, ',', '.') }}đ</td>
                            <td><span class="badge bg-{{ $o->order_status_badge }}">{{ $o->order_status_label }}</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm p-4 rounded-3">
            <h6 class="fw-bold text-navy mb-3">Biển quảng cáo chờ duyệt</h6>
            @forelse($pendingBoards as $pb)
                <div class="border-bottom py-2 d-flex justify-content-between align-items-center small">
                    <div>
                        <div class="fw-bold">{{ $pb->name }}</div>
                        <div class="text-muted">{{ $pb->seller->name }} &bull; {{ $pb->province }}</div>
                    </div>
                    <form method="POST" action="{{ route('admin.boards.approve', $pb) }}">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-success">Duyệt</button>
                    </form>
                </div>
            @empty
                <p class="text-muted small mb-0">Không có biển nào đang chờ duyệt.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const rows = @json($revenueByMonth);
const labels = rows.length ? rows.map(r => r.month) : ['Hiện tại'];
const revenues = rows.length ? rows.map(r => r.revenue) : [0];
const counts = rows.length ? rows.map(r => r.orders_count) : [0];

new Chart(document.getElementById('adminRevenueChart'), {
    type: 'line',
    data: { labels, datasets: [{ label: 'Doanh thu (VNĐ)', data: revenues, borderColor: '#2563EB', tension: 0.3, fill: true, backgroundColor: 'rgba(37,99,235,0.1)' }] }
});
new Chart(document.getElementById('adminOrderChart'), {
    type: 'bar',
    data: { labels, datasets: [{ label: 'Số đơn hàng', data: counts, backgroundColor: '#F59E0B', borderRadius: 6 }] }
});
</script>
@endpush
