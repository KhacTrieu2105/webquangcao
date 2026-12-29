@extends('layouts.app')
@section('title', 'Cổng thanh toán ' . strtoupper($order->payment_method) . ' - ADMARKET')

@section('content')
@php
    $isMomo = $order->payment_method === 'momo';
    $brandColor = $isMomo ? '#A50064' : '#005BAA';
    $brandName = $isMomo ? 'Ví MoMo' : 'Cổng thanh toán VNPAY';
    $qrData = urlencode("ADMARKET|{$order->order_code}|{$order->total_amount}|" . strtoupper($order->payment_method));
@endphp

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="p-4 text-white d-flex justify-content-between align-items-center" style="background: {{ $brandColor }};">
                    <div>
                        <div class="small opacity-75">Cổng thanh toán trực tuyến (Sandbox Demo)</div>
                        <h4 class="fw-bold mb-0">{{ $brandName }}</h4>
                    </div>
                    <div class="text-end">
                        <div class="small opacity-75">Hết hạn sau</div>
                        <div class="fw-bold fs-5" id="gatewayTimer">15:00</div>
                    </div>
                </div>

                <div class="p-4 p-md-5">
                    <div class="row g-4 align-items-center">
                        <div class="col-md-5 text-center border-end">
                            <p class="small fw-semibold text-muted mb-2">Quét mã QR bằng ứng dụng {{ $isMomo ? 'MoMo' : 'Ngân hàng / VNPAY' }}</p>
                            <div class="d-inline-block p-3 bg-white border rounded-4 shadow-sm mb-3">
                                <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data={{ $qrData }}" alt="QR Payment" width="190" height="190">
                            </div>
                            <div class="small text-muted">Mã giao dịch: <strong>{{ $order->order_code }}</strong></div>
                        </div>

                        <div class="col-md-7">
                            <h6 class="fw-bold text-navy mb-3">Thông tin đơn hàng</h6>
                            <div class="bg-light rounded-3 p-3 small mb-4">
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">Đơn vị thụ hưởng:</span>
                                    <strong>ADMARKET OOH</strong>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">Mã đơn hàng:</span>
                                    <strong>{{ $order->order_code }}</strong>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">Khách hàng:</span>
                                    <strong>{{ $order->customer_name }}</strong>
                                </div>
                                <hr class="my-2">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="fw-bold text-navy">Số tiền thanh toán:</span>
                                    <span class="h4 fw-bold mb-0" style="color: {{ $brandColor }};">{{ number_format($order->total_amount, 0, ',', '.') }}đ</span>
                                </div>
                            </div>

                            @if(!$isMomo)
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Chọn phương thức VNPAY</label>
                                <select class="form-select form-select-sm">
                                    <option>Ứng dụng thanh toán hỗ trợ VNPAY-QR</option>
                                    <option>Thẻ ATM / Tài khoản ngân hàng nội địa (NCB / Vietcombank / Techcombank)</option>
                                    <option>Thẻ thanh toán quốc tế (Visa / MasterCard / JCB)</option>
                                </select>
                            </div>
                            @endif

                            <form method="POST" action="{{ route('checkout.sandbox-pay', $order) }}" class="mb-2">
                                @csrf
                                <button type="submit" class="btn w-100 py-2 text-white fw-semibold" style="background: {{ $brandColor }};">
                                    Xác nhận thanh toán thành công
                                </button>
                            </form>

                            <a href="{{ route('account.orders.show', $order) }}" class="btn btn-outline-secondary w-100 btn-sm">
                                Thanh toán sau / Quay lại đơn hàng
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let sec = 15 * 60;
const timerEl = document.getElementById('gatewayTimer');
setInterval(() => {
    if (sec <= 0) return;
    sec--;
    const m = String(Math.floor(sec / 60)).padStart(2, '0');
    const s = String(sec % 60).padStart(2, '0');
    timerEl.textContent = `${m}:${s}`;
}, 1000);
</script>
@endpush
