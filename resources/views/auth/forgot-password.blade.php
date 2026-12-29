@extends('layouts.app')
@section('title', 'Quên mật khẩu - ADMARKET')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h4 class="fw-bold text-navy mb-2">Khôi phục mật khẩu</h4>
                <p class="text-muted small mb-4">Nhập email đã đăng ký để nhận hướng dẫn đặt lại mật khẩu.</p>
                <form method="POST" action="{{ route('password.email') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Gửi yêu cầu</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
