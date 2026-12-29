@extends('layouts.dashboard')
@section('title', 'Quản lý đơn đặt thuê - ADMARKET')
@section('panel_badge', 'SELLER')
@section('page_title', 'Đơn đặt thuê vị trí')
@section('sidebar') @include('seller._sidebar') @endsection

@section('content')
<div class="card border-0 shadow-sm rounded-3 overflow-hidden">
    <div class="table-responsive">
        <table class="table align-middle small mb-0">
            <thead class="table-light">
                <tr>
                    <th>Mã đơn</th>
                    <th>Khách hàng</th>
                    <th>Biển quảng cáo</th>
                    <th>Thời gian thuê</th>
                    <th>Thực nhận</th>
                    <th>Trạng thái</th>
                    <th class="text-end">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                <tr>
                    <td class="fw-bold text-navy">{{ $item->order->order_code }}</td>
                    <td>
                        <div>{{ $item->order->customer_name }}</div>
                        <div class="text-muted">{{ $item->order->customer_phone }}</div>
                    </td>
                    <td>{{ $item->board_name }}</td>
                    <td>{{ $item->start_date->format('d/m/Y') }} - {{ $item->end_date->format('d/m/Y') }}</td>
                    <td class="fw-bold text-success">{{ number_format($item->seller_earning, 0, ',', '.') }}đ</td>
                    <td><span class="badge bg-{{ $item->item_status === 'confirmed' ? 'success' : ($item->item_status === 'pending' ? 'warning' : 'secondary') }}">{{ $item->item_status }}</span></td>
                    <td class="text-end">
                        @if($item->item_status === 'pending')
                            <form method="POST" action="{{ route('seller.orders.confirm', $item) }}" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success">Xác nhận</button>
                            </form>
                            <form method="POST" action="{{ route('seller.orders.reject', $item) }}" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-danger">Từ chối</button>
                            </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Chưa có đơn đặt thuê nào.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $items->links() }}</div>
@endsection
