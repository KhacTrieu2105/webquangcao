@extends('layouts.app')
@section('title', 'Giỏ hàng của bạn - ADMARKET')

@section('content')
<div class="container py-5">
    <h1 class="h3 fw-bold text-navy mb-4">Giỏ hàng &amp; Dự toán chiến dịch</h1>

    @if($cart->items->isEmpty())
        <div class="card border-0 shadow-sm p-5 text-center rounded-4">
            <i data-lucide="shopping-cart" class="mx-auto text-muted mb-3" style="width:48px;height:48px;"></i>
            <h5 class="fw-bold text-navy">Giỏ hàng của bạn đang trống</h5>
            <p class="text-muted small mb-4">Khám phá hàng trăm vị trí biển quảng cáo trên bản đồ thực tế và thêm vào giỏ hàng.</p>
            <div class="d-flex justify-content-center gap-2">
                <a href="{{ route('map.index') }}" class="btn btn-primary">Mở bản đồ vị trí</a>
                <a href="{{ route('boards.index') }}" class="btn btn-outline-primary">Xem danh sách biển</a>
            </div>
        </div>
    @else
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Biển quảng cáo</th>
                                    <th>Thời gian thuê</th>
                                    <th class="text-end">Thành tiền</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($cart->items as $item)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                <img src="{{ $item->board->primary_image_url }}" width="72" height="54" class="rounded-2" style="object-fit:cover;">
                                                <div>
                                                    <a href="{{ route('boards.show', $item->board->slug) }}" class="fw-bold text-navy text-decoration-none">{{ $item->board->name }}</a>
                                                    <div class="small text-muted">{{ $item->board->code }} &bull; {{ $item->board->province }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="small">
                                            {{ $item->start_date->format('d/m/Y') }} &rarr; {{ $item->end_date->format('d/m/Y') }}
                                            <div class="text-muted">({{ $item->start_date->diffInDays($item->end_date) + 1 }} ngày)</div>
                                        </td>
                                        <td class="text-end fw-bold text-primary">{{ number_format($item->total_price, 0, ',', '.') }}đ</td>
                                        <td class="text-end">
                                            <form method="POST" action="{{ route('cart.remove', $item) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Xóa</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 p-4">
                    <h5 class="fw-bold text-navy mb-3">Tóm tắt đơn hàng</h5>

                    <form method="POST" action="{{ route('cart.coupon.apply') }}" class="input-group input-group-sm mb-3">
                        @csrf
                        <input type="text" name="coupon_code" class="form-control" placeholder="Mã giảm giá (VD: ADMARKET10)" value="{{ $cart->coupon_code }}">
                        <button class="btn btn-outline-primary" type="submit">Áp dụng</button>
                    </form>

                    @if($cart->coupon_code)
                        <form method="POST" action="{{ route('cart.coupon.remove') }}" class="mb-3">
                            @csrf
                            @method('DELETE')
                            <span class="badge bg-success">Đang dùng: {{ $cart->coupon_code }}</span>
                            <button type="submit" class="btn btn-link btn-sm text-danger p-0 ms-2">Gỡ mã</button>
                        </form>
                    @endif

                    <div class="d-flex justify-content-between small mb-2">
                        <span class="text-muted">Tạm tính tiền thuê:</span>
                        <strong>{{ number_format($summary['subtotal'], 0, ',', '.') }}đ</strong>
                    </div>
                    <div class="d-flex justify-content-between small mb-2">
                        <span class="text-muted">Phí dịch vụ ({{ $summary['service_fee_rate'] }}%):</span>
                        <strong>{{ number_format($summary['service_fee'], 0, ',', '.') }}đ</strong>
                    </div>
                    @if($summary['discount'] > 0)
                    <div class="d-flex justify-content-between small text-success mb-2">
                        <span>Giảm giá:</span>
                        <strong>-{{ number_format($summary['discount'], 0, ',', '.') }}đ</strong>
                    </div>
                    @endif
                    <hr>
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="fw-bold text-navy">Tổng thanh toán:</span>
                        <span class="h4 fw-bold text-primary mb-0">{{ number_format($summary['total'], 0, ',', '.') }}đ</span>
                    </div>

                    <a href="{{ route('checkout.index') }}" class="btn btn-primary w-100 py-2 fw-semibold">Tiến hành đặt thuê</a>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
