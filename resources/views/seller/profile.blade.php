@extends('layouts.dashboard')
@section('title', 'Hồ sơ doanh nghiệp đối tác - ADMARKET')
@section('panel_badge', 'SELLER')
@section('page_title', 'Hồ sơ doanh nghiệp / Đối tác')
@section('sidebar') @include('seller._sidebar') @endsection

@section('content')
<div class="card border-0 shadow-sm rounded-3 p-4">
    @if($profile)
        <div class="alert alert-{{ $profile->verification_status === 'approved' ? 'success' : 'warning' }} small">
            Trạng thái xác minh doanh nghiệp: <strong>{{ strtoupper($profile->verification_status) }}</strong>
        </div>
    @endif

    <form method="POST" action="{{ route('seller.profile.update') }}" enctype="multipart/form-data">
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Tên công ty / Đơn vị cung cấp *</label>
                <input type="text" name="company_name" value="{{ old('company_name', $profile?->company_name) }}" class="form-control" required>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Mã số thuế</label>
                <input type="text" name="tax_code" value="{{ old('tax_code', $profile?->tax_code) }}" class="form-control">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Người đại diện</label>
                <input type="text" name="representative_name" value="{{ old('representative_name', $profile?->representative_name ?? $user->name) }}" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Số điện thoại liên hệ *</label>
                <input type="text" name="phone" value="{{ old('phone', $profile?->phone ?? $user->phone) }}" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Email doanh nghiệp</label>
                <input type="email" name="email" value="{{ old('email', $profile?->email ?? $user->email) }}" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Địa chỉ trụ sở *</label>
                <input type="text" name="address" value="{{ old('address', $profile?->address ?? $user->address) }}" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Ngân hàng nhận thanh toán</label>
                <input type="text" name="bank_name" value="{{ old('bank_name', $profile?->bank_name) }}" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Số tài khoản</label>
                <input type="text" name="bank_account_number" value="{{ old('bank_account_number', $profile?->bank_account_number) }}" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Tên chủ tài khoản</label>
                <input type="text" name="bank_account_name" value="{{ old('bank_account_name', $profile?->bank_account_name) }}" class="form-control">
            </div>
            <div class="col-12">
                <label class="form-label small fw-semibold">Giới thiệu đơn vị</label>
                <textarea name="description" rows="3" class="form-control">{{ old('description', $profile?->description) }}</textarea>
            </div>
        </div>
        <button type="submit" class="btn btn-primary mt-3">Lưu hồ sơ đối tác</button>
    </form>
</div>
@endsection
