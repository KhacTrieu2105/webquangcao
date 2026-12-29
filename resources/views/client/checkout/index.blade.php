@extends('layouts.app')
@section('title', 'Thanh toán & Xác nhận đặt thuê - ADMARKET')

@section('content')
<div class="container py-5">
    <h1 class="h3 fw-bold text-navy mb-4">Xác nhận đặt thuê &amp; Thanh toán</h1>

    <form method="POST" action="{{ route('checkout.store') }}">
        @csrf
        <div class="row g-4">
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                    <h5 class="fw-bold text-navy mb-3">1. Thông tin khách hàng / Doanh nghiệp</h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Họ tên người đặt *</label>
                            <input type="text" name="customer_name" value="{{ old('customer_name', $user->name) }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Email nhận hợp đồng *</label>
                            <input type="email" name="customer_email" value="{{ old('customer_email', $user->email) }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Số điện thoại *</label>
                            <input type="text" name="customer_phone" value="{{ old('customer_phone', $user->phone) }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Tên công ty (nếu xuất hóa đơn)</label>
                            <input type="text" name="customer_company" value="{{ old('customer_company') }}" class="form-control">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Địa chỉ liên hệ *</label>
                            <input type="text" name="customer_address" value="{{ old('customer_address', $user->address ?? 'TP. Hồ Chí Minh') }}" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Ghi chú chiến dịch</label>
                            <textarea name="note" rows="2" class="form-control" placeholder="Yêu cầu in ấn, thi công hoặc xuất VAT...">{{ old('note') }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4 p-4">
                    <h5 class="fw-bold text-navy mb-3">2. Phương thức thanh toán</h5>
                    <div class="d-grid gap-2">
                        <label class="border rounded-3 p-3 d-flex align-items-center gap-3" style="cursor:pointer;">
                            <input type="radio" name="payment_method" value="bank_transfer" checked class="form-check-input mt-0">
                            <div>
                                <div class="fw-bold text-navy">Chuyển khoản ngân hàng</div>
                                <div class="small text-muted">Chuyển khoản theo thông tin tài khoản ADMARKET và tải lên biên lai.</div>
                            </div>
                        </label>
                        <label class="border rounded-3 p-3 d-flex align-items-center gap-3" style="cursor:pointer;">
                            <input type="radio" name="payment_method" value="cod_confirm" class="form-check-input mt-0">
                            <div>
                                <div class="fw-bold text-navy">Thanh toán khi được xác nhận</div>
                                <div class="small text-muted">Ký hợp đồng và thanh toán sau khi đối tác xác nhận lịch trống.</div>
                            </div>
                        </label>
                        <label class="border rounded-3 p-3 d-flex align-items-center gap-3" style="cursor:pointer;">
                            <input type="radio" name="payment_method" value="vnpay" class="form-check-input mt-0">
                            <div>
                                <div class="fw-bold text-navy">Cổng thanh toán VNPay</div>
                                <div class="small text-muted">Thanh toán qua thẻ ATM nội địa, Visa/Mastercard hoặc VNPAY-QR.</div>
                            </div>
                        </label>
                        <label class="border rounded-3 p-3 d-flex align-items-center gap-3" style="cursor:pointer;">
                            <input type="radio" name="payment_method" value="momo" class="form-check-input mt-0">
                            <div>
                                <div class="fw-bold text-navy">Ví điện tử MoMo</div>
                                <div class="small text-muted">Quét mã QR hoặc thanh toán nhanh qua ứng dụng MoMo.</div>
                            </div>
                        </label>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card border-0 shadow-sm rounded-4 p-4">
                    <h5 class="fw-bold text-navy mb-3">Đơn hàng của bạn ({{ $cart->items->count() }} vị trí)</h5>
                    @foreach($cart->items as $item)
                        <div class="d-flex justify-content-between small border-bottom py-2">
                            <div>
                                <div class="fw-semibold text-navy">{{ $item->board->name }}</div>
                                <div class="text-muted">{{ $item->start_date->format('d/m/Y') }} - {{ $item->end_date->format('d/m/Y') }}</div>
                            </div>
                            <strong class="text-nowrap ms-2">{{ number_format($item->total_price, 0, ',', '.') }}đ</strong>
                        </div>
                    @endforeach

                    <div class="mt-3 d-flex justify-content-between small">
                        <span class="text-muted">Tạm tính</span>
                        <strong>{{ number_format($summary['subtotal'], 0, ',', '.') }}đ</strong>
                    </div>
                    <div class="d-flex justify-content-between small mt-1">
                        <span class="text-muted">Phí dịch vụ ({{ $summary['service_fee_rate'] }}%)</span>
                        <strong>{{ number_format($summary['service_fee'], 0, ',', '.') }}đ</strong>
                    </div>
                    @if($summary['discount'] > 0)
                    <div class="d-flex justify-content-between small text-success mt-1">
                        <span>Giảm giá</span>
                        <strong>-{{ number_format($summary['discount'], 0, ',', '.') }}đ</strong>
                    </div>
                    @endif
                    <hr>
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="fw-bold text-navy">Tổng cộng</span>
                        <span class="h4 fw-bold text-primary mb-0">{{ number_format($summary['total'], 0, ',', '.') }}đ</span>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">Xác nhận đặt thuê</button>
                    <p class="small text-muted text-center mt-2 mb-0">Hệ thống sẽ giữ chỗ tạm thời trong {{ \App\Models\Setting::getValue('order_hold_minutes', 30) }} phút.</p>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
