@extends('layouts.app')
@section('title', 'Lịch sử thanh toán - ADMARKET')

@section('content')
<div class="container py-5">
    <div class="row g-4">
        <div class="col-lg-3">@include('client.account._nav')</div>
        <div class="col-lg-9">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h5 class="fw-bold text-navy mb-3">Lịch sử giao dịch thanh toán</h5>
                @if($payments->isEmpty())
                    <p class="text-muted small mb-0">Chưa có giao dịch thanh toán nào.</p>
                @else
                    <div class="table-responsive">
                        <table class="table table-sm align-middle small">
                            <thead class="table-light">
                                <tr><th>Mã GD</th><th>Đơn hàng</th><th>Phương thức</th><th>Số tiền</th><th>Trạng thái</th><th>Thời gian</th></tr>
                            </thead>
                            <tbody>
                                @foreach($payments as $p)
                                <tr>
                                    <td class="fw-semibold">{{ $p->transaction_code }}</td>
                                    <td><a href="{{ route('account.orders.show', $p->order_id) }}">{{ $p->order->order_code }}</a></td>
                                    <td>{{ strtoupper($p->payment_method) }}</td>
                                    <td class="fw-bold text-primary">{{ number_format($p->amount, 0, ',', '.') }}đ</td>
                                    <td><span class="badge bg-{{ $p->status === 'completed' ? 'success' : 'warning' }}">{{ $p->status }}</span></td>
                                    <td>{{ $p->created_at->format('d/m/Y H:i') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    {{ $payments->links() }}
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
