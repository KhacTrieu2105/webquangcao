@extends('layouts.dashboard')
@section('title', 'Cài đặt website - Admin')
@section('panel_badge', 'ADMIN')
@section('page_title', 'Cài đặt hệ thống')
@section('sidebar') @include('admin._sidebar') @endsection

@section('content')
<div class="card border-0 shadow-sm rounded-3 p-4">
    <form method="POST" action="{{ route('admin.settings.update') }}">
        @csrf
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label small fw-semibold">Tên website</label><input type="text" name="site_name" value="{{ $settings['site_name'] ?? 'ADMARKET' }}" class="form-control"></div>
            <div class="col-md-6"><label class="form-label small fw-semibold">Hotline</label><input type="text" name="hotline" value="{{ $settings['hotline'] ?? '1900 6868' }}" class="form-control"></div>
            <div class="col-md-6"><label class="form-label small fw-semibold">Email hỗ trợ</label><input type="email" name="support_email" value="{{ $settings['support_email'] ?? 'support@admarket.vn' }}" class="form-control"></div>
            <div class="col-md-6"><label class="form-label small fw-semibold">Địa chỉ công ty</label><input type="text" name="company_address" value="{{ $settings['company_address'] ?? '' }}" class="form-control"></div>
            <div class="col-md-4"><label class="form-label small fw-semibold">Ngân hàng nhận CK</label><input type="text" name="bank_name" value="{{ $settings['bank_name'] ?? '' }}" class="form-control"></div>
            <div class="col-md-4"><label class="form-label small fw-semibold">Số tài khoản</label><input type="text" name="bank_account_number" value="{{ $settings['bank_account_number'] ?? '' }}" class="form-control"></div>
            <div class="col-md-4"><label class="form-label small fw-semibold">Chủ tài khoản</label><input type="text" name="bank_account_name" value="{{ $settings['bank_account_name'] ?? '' }}" class="form-control"></div>
            <div class="col-md-4"><label class="form-label small fw-semibold">Phí dịch vụ (%)</label><input type="number" name="service_fee_percent" value="{{ $settings['service_fee_percent'] ?? 5 }}" class="form-control"></div>
            <div class="col-md-4"><label class="form-label small fw-semibold">Hoa hồng đối tác (%)</label><input type="number" name="commission_rate" value="{{ $settings['commission_rate'] ?? 10 }}" class="form-control"></div>
            <div class="col-md-4"><label class="form-label small fw-semibold">Thời gian giữ chỗ đơn (phút)</label><input type="number" name="order_hold_minutes" value="{{ $settings['order_hold_minutes'] ?? 30 }}" class="form-control"></div>
        </div>
        <button class="btn btn-primary mt-3">Lưu cài đặt</button>
    </form>
</div>
@endsection
