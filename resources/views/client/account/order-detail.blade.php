@extends('layouts.app')
@section('title', 'Chi tiết đơn hàng ' . $order->order_code)

@section('content')
<div class="container py-5">
    <div class="row g-4">
        <div class="col-lg-3">@include('client.account._nav')</div>
        <div class="col-lg-9">
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                    <div>
                        <h5 class="fw-bold text-navy mb-0">Đơn hàng {{ $order->order_code }}</h5>
                        <span class="small text-muted">Đặt lúc {{ $order->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                    <div class="d-flex gap-2">
                        <span class="badge bg-{{ $order->order_status_badge }} fs-6">{{ $order->order_status_label }}</span>
                        @if(in_array($order->payment_method, ['vnpay', 'momo']) && $order->payment_status !== 'paid' && !in_array($order->order_status, ['cancelled', 'rejected']))
                            <a href="{{ route('checkout.gateway', $order) }}" class="btn btn-sm btn-primary">Thanh toán {{ strtoupper($order->payment_method) }}</a>
                        @endif
                        @can('cancel', $order)
                            <form method="POST" action="{{ route('account.orders.cancel', $order) }}">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Xác nhận hủy đơn hàng này?')">Hủy đơn</button>
                            </form>
                        @endcan
                    </div>
                </div>

                <div class="row g-3 small bg-light p-3 rounded-3 mb-4">
                    <div class="col-md-6"><strong>Khách hàng:</strong> {{ $order->customer_name }} ({{ $order->customer_phone }})</div>
                    <div class="col-md-6"><strong>Email:</strong> {{ $order->customer_email }}</div>
                    <div class="col-md-6"><strong>Phương thức:</strong> {{ $order->payment_method_label }}</div>
                    <div class="col-md-6"><strong>Thanh toán:</strong> {{ $order->payment_status_label }}</div>
                </div>

                <h6 class="fw-bold text-navy">Danh sách vị trí quảng cáo</h6>
                <div class="table-responsive mb-3">
                    <table class="table table-sm align-middle small">
                        <thead class="table-light">
                            <tr>
                                <th>Biển quảng cáo</th>
                                <th>Thời gian thuê</th>
                                <th class="text-end">Thành tiền</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                            <tr>
                                <td>
                                    <strong>{{ $item->board_name }}</strong>
                                    <div class="text-muted">{{ $item->board_code }}</div>
                                </td>
                                <td>{{ $item->start_date->format('d/m/Y') }} &rarr; {{ $item->end_date->format('d/m/Y') }} ({{ $item->rental_days }} ngày)</td>
                                <td class="text-end fw-bold">{{ number_format($item->subtotal, 0, ',', '.') }}đ</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="text-end small">
                    <div>Tạm tính: <strong>{{ number_format($order->subtotal, 0, ',', '.') }}đ</strong></div>
                    <div>Phí dịch vụ: <strong>{{ number_format($order->service_fee, 0, ',', '.') }}đ</strong></div>
                    @if($order->discount_amount > 0)
                        <div class="text-success">Giảm giá: <strong>-{{ number_format($order->discount_amount, 0, ',', '.') }}đ</strong></div>
                    @endif
                    <div class="fs-5 fw-bold text-primary mt-1">Tổng cộng: {{ number_format($order->total_amount, 0, ',', '.') }}đ</div>
                </div>
            </div>

            @if($order->order_status === 'completed')
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h6 class="fw-bold text-navy mb-3">Gửi đánh giá dịch vụ</h6>
                @foreach($order->items as $item)
                    <form method="POST" action="{{ route('account.reviews.store', $item->board_id) }}" enctype="multipart/form-data" class="border rounded-3 p-3 mb-3">
                        @csrf
                        <input type="hidden" name="order_id" value="{{ $order->id }}">
                        <div class="fw-semibold small mb-2">{{ $item->board_name }}</div>
                        <div class="row g-2">
                            <div class="col-md-3">
                                <select name="rating" class="form-select form-select-sm">
                                    <option value="5">5 Sao - Xuất sắc</option>
                                    <option value="4">4 Sao - Tốt</option>
                                    <option value="3">3 Sao - Bình thường</option>
                                    <option value="2">2 Sao - Kém</option>
                                    <option value="1">1 Sao - Rất tệ</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <input type="text" name="comment" class="form-control form-control-sm" placeholder="Nhận xét thực tế về vị trí..." required>
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-primary btn-sm w-100">Gửi đánh giá</button>
                            </div>
                        </div>
                    </form>
                @endforeach
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
