@extends('layouts.dashboard')
@section('title', 'Doanh thu đối tác - ADMARKET')
@section('panel_badge', 'SELLER')
@section('page_title', 'Doanh thu & Giao dịch')
@section('sidebar') @include('seller._sidebar') @endsection

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm p-3 rounded-3">
            <div class="small text-muted">Tổng doanh thu tích lũy</div>
            <div class="h3 fw-bold text-success mb-0">{{ number_format($totalEarning, 0, ',', '.') }}đ</div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm p-3 rounded-3">
            <div class="small text-muted">Đã đối soát / chi trả</div>
            <div class="h3 fw-bold text-primary mb-0">{{ number_format($totalPayout, 0, ',', '.') }}đ</div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-3 overflow-hidden">
    <div class="table-responsive">
        <table class="table align-middle small mb-0">
            <thead class="table-light">
                <tr><th>Loại</th><th>Đơn hàng</th><th>Mô tả</th><th class="text-end">Số tiền</th><th>Trạng thái</th><th>Ngày</th></tr>
            </thead>
            <tbody>
                @forelse($transactions as $tx)
                <tr>
                    <td><span class="badge bg-light text-dark border">{{ $tx->type }}</span></td>
                    <td>{{ $tx->order?->order_code ?? '-' }}</td>
                    <td>{{ $tx->description }}</td>
                    <td class="text-end fw-bold text-success">{{ number_format($tx->amount, 0, ',', '.') }}đ</td>
                    <td>{{ $tx->status }}</td>
                    <td>{{ $tx->created_at->format('d/m/Y H:i') }}</td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Chưa có giao dịch nào.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $transactions->links() }}</div>
@endsection
