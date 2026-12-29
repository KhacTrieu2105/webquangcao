@extends('layouts.dashboard')
@section('title', 'Quản lý khuyến mãi - Admin')
@section('panel_badge', 'ADMIN')
@section('page_title', 'Mã khuyến mãi')
@section('sidebar') @include('admin._sidebar') @endsection

@section('content')
<div class="card border-0 shadow-sm rounded-3 p-3 mb-4">
    <form method="POST" action="{{ route('admin.coupons.store') }}" class="row g-2 align-items-end">
        @csrf
        <div class="col-md-2"><label class="form-label small">Mã *</label><input type="text" name="code" class="form-control form-control-sm" required></div>
        <div class="col-md-3"><label class="form-label small">Tên chương trình *</label><input type="text" name="name" class="form-control form-control-sm" required></div>
        <div class="col-md-2"><label class="form-label small">Loại</label><select name="type" class="form-select form-select-sm"><option value="percent">Phần trăm (%)</option><option value="fixed">Số tiền (VNĐ)</option></select></div>
        <div class="col-md-2"><label class="form-label small">Giá trị *</label><input type="number" name="value" class="form-control form-control-sm" required></div>
        <div class="col-md-2"><label class="form-label small">Hết hạn</label><input type="date" name="expires_at" class="form-control form-control-sm"></div>
        <div class="col-md-1"><button class="btn btn-primary btn-sm w-100">Tạo</button></div>
    </form>
</div>
<div class="card border-0 shadow-sm rounded-3 overflow-hidden">
    <table class="table align-middle small mb-0">
        <thead class="table-light"><tr><th>Mã</th><th>Tên</th><th>Giảm</th><th>Đã dùng</th><th>Trạng thái</th><th class="text-end"></th></tr></thead>
        <tbody>
            @foreach($coupons as $c)
            <tr>
                <td class="fw-bold text-primary">{{ $c->code }}</td>
                <td>{{ $c->name }}</td>
                <td>{{ $c->type === 'percent' ? $c->value . '%' : number_format($c->value) . 'đ' }}</td>
                <td>{{ $c->used_count }} / {{ $c->usage_limit ?? '∞' }}</td>
                <td><span class="badge bg-{{ $c->is_active ? 'success' : 'secondary' }}">{{ $c->is_active ? 'Hoạt động' : 'Tắt' }}</span></td>
                <td class="text-end">
                    <form method="POST" action="{{ route('admin.coupons.toggle', $c) }}">@csrf<button class="btn btn-sm btn-outline-primary">Bật/Tắt</button></form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
