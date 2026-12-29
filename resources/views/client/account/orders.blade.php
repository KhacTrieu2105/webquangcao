@extends('layouts.app')
@section('title', 'Đơn đặt thuê - ADMARKET')

@section('content')
<div class="container py-5">
    <div class="row g-4">
        <div class="col-lg-3">@include('client.account._nav')</div>
        <div class="col-lg-9">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h5 class="fw-bold text-navy mb-3">Lịch sử đơn đặt thuê</h5>
                @if($orders->isEmpty())
                    <p class="text-muted small mb-0">Bạn chưa có đơn đặt thuê nào.</p>
                @else
                    <div class="table-responsive">
                        <table class="table align-middle small">
                            <thead class="table-light">
                                <tr>
                                    <th>Mã đơn</th>
                                    <th>Ngày đặt</th>
                                    <th>Tổng tiền</th>
                                    <th>Thanh toán</th>
                                    <th>Trạng thái</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($orders as $order)
                                <tr>
                                    <td class="fw-bold text-navy">{{ $order->order_code }}</td>
                                    <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                    <td class="fw-bold text-primary">{{ number_format($order->total_amount, 0, ',', '.') }}đ</td>
                                    <td>{{ $order->payment_status_label }}</td>
                                    <td><span class="badge bg-{{ $order->order_status_badge }}">{{ $order->order_status_label }}</span></td>
                                    <td class="text-end"><a href="{{ route('account.orders.show', $order) }}" class="btn btn-sm btn-outline-primary">Chi tiết</a></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    {{ $orders->links() }}
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
