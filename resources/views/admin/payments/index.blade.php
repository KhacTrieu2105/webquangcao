@extends('layouts.dashboard')
@section('title', 'Quản lý thanh toán - Admin')
@section('panel_badge', 'ADMIN')
@section('page_title', 'Quản lý giao dịch thanh toán')
@section('sidebar') @include('admin._sidebar') @endsection

@section('content')
<div class="card border-0 shadow-sm rounded-3 overflow-hidden">
    <div class="table-responsive">
        <table class="table align-middle small mb-0">
            <thead class="table-light"><tr><th>Mã GD</th><th>Đơn hàng</th><th>Khách hàng</th><th>Phương thức</th><th>Số tiền</th><th>Trạng thái</th><th>Ngày</th></tr></thead>
            <tbody>
                @foreach($payments as $p)
                <tr>
                    <td class="fw-bold">{{ $p->transaction_code }}</td>
                    <td><a href="{{ route('admin.orders.show', $p->order_id) }}">{{ $p->order->order_code }}</a></td>
                    <td>{{ $p->order->customer_name }}</td>
                    <td>{{ strtoupper($p->payment_method) }}</td>
                    <td class="fw-bold text-primary">{{ number_format($p->amount, 0, ',', '.') }}đ</td>
                    <td><span class="badge bg-{{ $p->status === 'completed' ? 'success' : 'warning' }}">{{ $p->status }}</span></td>
                    <td>{{ $p->created_at->format('d/m/Y H:i') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $payments->links() }}</div>
@endsection
