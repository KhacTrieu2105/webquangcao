@extends('layouts.dashboard')
@section('title', 'Chi tiết đơn hàng ' . $order->order_code)
@section('panel_badge', 'ADMIN')
@section('page_title', 'Đơn hàng ' . $order->order_code)
@section('sidebar') @include('admin._sidebar') @endsection

@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-3 p-4 mb-4">
            <h6 class="fw-bold text-navy mb-3">Danh sách biển quảng cáo</h6>
            <table class="table table-sm small">
                <thead><tr><th>Biển</th><th>Thời gian</th><th class="text-end">Thành tiền</th></tr></thead>
                <tbody>
                    @foreach($order->items as $item)
                    <tr>
                        <td><strong>{{ $item->board_name }}</strong><div class="text-muted">{{ $item->board_code }}</div></td>
                        <td>{{ $item->start_date->format('d/m/Y') }} - {{ $item->end_date->format('d/m/Y') }}</td>
                        <td class="text-end fw-bold">{{ number_format($item->subtotal, 0, ',', '.') }}đ</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="text-end small mt-3">
                <div>Tạm tính: {{ number_format($order->subtotal, 0, ',', '.') }}đ</div>
                <div>Phí dịch vụ: {{ number_format($order->service_fee, 0, ',', '.') }}đ</div>
                <div class="fs-5 fw-bold text-primary">Tổng cộng: {{ number_format($order->total_amount, 0, ',', '.') }}đ</div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-3 p-4 mb-3">
            <h6 class="fw-bold text-navy mb-3">Cập nhật trạng thái</h6>
            <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="mb-3">
                @csrf
                <select name="order_status" class="form-select form-select-sm mb-2">
                    @foreach(['pending','confirmed','active','completed','cancelled','rejected'] as $st)
                        <option value="{{ $st }}" {{ $order->order_status === $st ? 'selected' : '' }}>{{ $st }}</option>
                    @endforeach
                </select>
                <button class="btn btn-primary btn-sm w-100">Cập nhật trạng thái</button>
            </form>

            @if($order->payment_status !== 'paid')
                <form method="POST" action="{{ route('admin.orders.mark-paid', $order) }}">
                    @csrf
                    <button class="btn btn-success btn-sm w-100">Xác nhận đã thanh toán</button>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection
