@extends('layouts.app')
@section('title', 'Đăng ký tài khoản - ADMARKET')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <div class="text-center mb-4">
                    <h3 class="fw-bold text-navy">Tạo tài khoản ADMARKET</h3>
                    <p class="text-muted small">Tham gia sàn giao dịch OOH hàng đầu Việt Nam</p>
                </div>

                <form method="POST" action="{{ route('register.post') }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-semibold">Loại tài khoản</label>
                            <select name="account_type" class="form-select">
                                <option value="customer" {{ old('account_type') === 'customer' ? 'selected' : '' }}>Khách hàng (Tìm & thuê biển quảng cáo)</option>
                                <option value="seller" {{ old('account_type') === 'seller' ? 'selected' : '' }}>Đối tác / Người bán (Đăng cho thuê vị trí)</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Họ và tên / Tên doanh nghiệp</label>
                            <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Số điện thoại</label>
                            <input type="text" name="phone" value="{{ old('phone') }}" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="email" value="{{ old('email') }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Mật khẩu (tối thiểu 8 ký tự)</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Xác nhận mật khẩu</label>
                            <input type="password" name="password_confirmation" class="form-control" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold mt-4">Đăng ký tài khoản</button>
                </form>

                <div class="mt-4 pt-3 border-top text-center small">
                    Đã có tài khoản? <a href="{{ route('login') }}" class="fw-semibold text-decoration-none">Đăng nhập</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
