@extends('layouts.app')
@section('title', 'Đặt thuê thành công - ADMARKET')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5">
                <div class="text-center mb-4">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-success bg-opacity-10 text-success mb-3" style="width:64px;height:64px;">
                        <i data-lucide="check-circle" style="width:36px;height:36px;"></i>
                    </div>
                    <h2 class="fw-bold text-navy">Đặt thuê vị trí thành công!</h2>
                    <p class="text-muted">Mã đơn hàng của bạn là <strong class="text-primary">{{ $order->order_code }}</strong></p>
                </div>

                <div class="bg-light rounded-3 p-3 mb-4 small">
                    <div class="row g-2">
                        <div class="col-md-6"><strong>Phương thức:</strong> {{ $order->payment_method_label }}</div>
                        <div class="col-md-6"><strong>Tổng thanh toán:</strong> <span class="text-primary fw-bold">{{ number_format($order->total_amount, 0, ',', '.') }}đ</span></div>
                        <div class="col-md-6"><strong>Trạng thái đơn:</strong> {{ $order->order_status_label }}</div>
                        <div class="col-md-6"><strong>Thanh toán:</strong> {{ $order->payment_status_label }}</div>
                    </div>
                </div>

                @if($order->payment_method === 'bank_transfer' && $order->payment_status !== 'paid')
                    <div class="alert alert-info">
                        <h6 class="fw-bold">Thông tin chuyển khoản</h6>
                        <p class="small mb-1">Ngân hàng: <strong>{{ \App\Models\Setting::getValue('bank_name') }}</strong></p>
                        <p class="small mb-1">Số tài khoản: <strong>{{ \App\Models\Setting::getValue('bank_account_number') }}</strong></p>
                        <p class="small mb-1">Chủ tài khoản: <strong>{{ \App\Models\Setting::getValue('bank_account_name') }}</strong></p>
                        <p class="small mb-3">Nội dung CK: <strong>{{ $order->order_code }}</strong></p>

                        <form method="POST" action="{{ route('checkout.proof', $order) }}" enctype="multipart/form-data" class="row g-2 align-items-end">
                            @csrf
                            <div class="col-md-7">
                                <label class="form-label small fw-semibold">Tải lên ảnh chụp chuyển khoản</label>
                                <input type="file" name="proof_image" class="form-control form-control-sm" accept="image/*" required>
                            </div>
                            <div class="col-md-5">
                                <button type="submit" class="btn btn-primary btn-sm w-100">Gửi xác nhận chuyển khoản</button>
                            </div>
                        </form>
                    </div>
                @elseif(in_array($order->payment_method, ['vnpay', 'momo']) && $order->payment_status !== 'paid')
                    <div class="alert alert-warning">
                        <p class="small mb-2">Cổng thanh toán {{ strtoupper($order->payment_method) }} chưa được cấu hình API Key thực tế trong <code>.env</code>. Bạn có thể nhấn nút bên dưới để mô phỏng thanh toán thành công (Sandbox).</p>
                        <form method="POST" action="{{ route('checkout.sandbox-pay', $order) }}">
                            @csrf
                            <button type="submit" class="btn btn-warning btn-sm fw-semibold">Xác nhận thanh toán Sandbox</button>
                        </form>
                    </div>
                @endif

                <div class="d-flex justify-content-center gap-2 mt-4">
                    <a href="{{ route('account.orders.show', $order) }}" class="btn btn-primary">Theo dõi đơn hàng</a>
                    <a href="{{ route('home') }}" class="btn btn-outline-secondary">Về trang chủ</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
