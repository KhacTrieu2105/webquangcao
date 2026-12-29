@extends('layouts.dashboard')
@section('title', 'Quản lý đơn hàng - Admin')
@section('panel_badge', 'ADMIN')
@section('page_title', 'Quản lý đơn hàng')
@section('sidebar') @include('admin._sidebar') @endsection

@section('content')
<form class="d-flex flex-wrap gap-2 mb-3" method="GET">
    <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" style="max-width:240px;" placeholder="Mã đơn hoặc tên khách...">
    <select name="order_status" class="form-select form-select-sm" style="max-width:180px;">
        <option value="">Tất cả trạng thái</option>
        <option value="pending" {{ request('order_status') === 'pending' ? 'selected' : '' }}>Chờ xác nhận</option>
        <option value="confirmed" {{ request('order_status') === 'confirmed' ? 'selected' : '' }}>Đã xác nhận</option>
        <option value="completed" {{ request('order_status') === 'completed' ? 'selected' : '' }}>Hoàn thành</option>
        <option value="cancelled" {{ request('order_status') === 'cancelled' ? 'selected' : '' }}>Đã hủy</option>
    </select>
    <button class="btn btn-sm btn-outline-primary">Lọc</button>
</form>

<div class="card border-0 shadow-sm rounded-3 overflow-hidden">
    <div class="table-responsive">
        <table class="table align-middle small mb-0">
            <thead class="table-light"><tr><th>Mã đơn</th><th>Khách hàng</th><th>Tổng tiền</th><th>Thanh toán</th><th>Trạng thái</th><th class="text-end">Thao tác</th></tr></thead>
            <tbody>
                @foreach($orders as $o)
                <tr>
                    <td class="fw-bold">{{ $o->order_code }}</td>
                    <td>{{ $o->customer_name }}<div class="text-muted">{{ $o->customer_phone }}</div></td>
                    <td class="fw-bold text-primary">{{ number_format($o->total_amount, 0, ',', '.') }}đ</td>
                    <td><span class="badge bg-{{ $o->payment_status === 'paid' ? 'success' : 'secondary' }}">{{ $o->payment_status_label }}</span></td>
                    <td><span class="badge bg-{{ $o->order_status_badge }}">{{ $o->order_status_label }}</span></td>
                    <td class="text-end">
                        <a href="{{ route('admin.orders.show', $o) }}" class="btn btn-sm btn-outline-primary">Chi tiết</a>
                        <a href="{{ route('admin.orders.invoice', $o) }}" target="_blank" class="btn btn-sm btn-outline-secondary">Hóa đơn</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $orders->links() }}</div>
@endsection
