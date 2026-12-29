@extends('layouts.dashboard')
@section('title', 'Quản lý lịch thuê - Admin')
@section('panel_badge', 'ADMIN')
@section('page_title', 'Lịch thuê & Giữ chỗ vị trí')
@section('sidebar') @include('admin._sidebar') @endsection

@section('content')
<div class="card border-0 shadow-sm rounded-3 overflow-hidden">
    <div class="table-responsive">
        <table class="table align-middle small mb-0">
            <thead class="table-light"><tr><th>Biển quảng cáo</th><th>Đơn hàng</th><th>Từ ngày</th><th>Đến ngày</th><th>Loại</th><th>Ghi chú</th></tr></thead>
            <tbody>
                @foreach($availabilities as $av)
                <tr>
                    <td class="fw-bold">{{ $av->board?->name }}</td>
                    <td>{{ $av->order?->order_code ?? '-' }}</td>
                    <td>{{ $av->start_date->format('d/m/Y') }}</td>
                    <td>{{ $av->end_date->format('d/m/Y') }}</td>
                    <td><span class="badge bg-{{ $av->status === 'booked' ? 'danger' : ($av->status === 'held' ? 'warning' : 'secondary') }}">{{ $av->status }}</span></td>
                    <td>{{ $av->note }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $availabilities->links() }}</div>
@endsection
