@extends('layouts.dashboard')
@section('title', 'Báo cáo thống kê - Admin')
@section('panel_badge', 'ADMIN')
@section('page_title', 'Báo cáo & Thống kê')
@section('sidebar') @include('admin._sidebar') @endsection

@section('content')
<div class="row g-4">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-3 p-4">
            <h6 class="fw-bold text-navy mb-3">Doanh thu theo Tỉnh / Thành phố</h6>
            <table class="table table-sm small">
                <thead><tr><th>Tỉnh / Thành</th><th>Số lượt đặt</th><th class="text-end">Doanh thu</th></tr></thead>
                <tbody>
                    @foreach($revenueByProvince as $rp)
                    <tr>
                        <td class="fw-bold">{{ $rp->province }}</td>
                        <td>{{ $rp->bookings }}</td>
                        <td class="text-end fw-bold text-primary">{{ number_format($rp->revenue, 0, ',', '.') }}đ</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-3 p-4">
            <h6 class="fw-bold text-navy mb-3">Top biển quảng cáo lượt xem cao nhất</h6>
            <table class="table table-sm small">
                <thead><tr><th>Biển quảng cáo</th><th>Lượt xem</th><th>Đơn đặt</th></tr></thead>
                <tbody>
                    @foreach($topBoards as $tb)
                    <tr>
                        <td>{{ $tb->name }}</td>
                        <td>{{ number_format($tb->views_count) }}</td>
                        <td>{{ $tb->order_items_count }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
