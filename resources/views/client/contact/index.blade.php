@extends('layouts.app')
@section('title', 'Liên hệ & Hỗ trợ - ADMARKET')

@section('content')
<div class="container py-5">
    <div class="row g-4">
        <div class="col-lg-5">
            <h1 class="h3 fw-bold text-navy mb-3">Liên hệ &amp; Hỗ trợ khách hàng</h1>
            <p class="text-muted small mb-4">Đội ngũ tư vấn chiến dịch OOH của ADMARKET luôn sẵn sàng hỗ trợ báo giá, khảo sát vị trí và thủ tục pháp lý.</p>

            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                <div class="mb-3"><strong>Hotline:</strong> {{ \App\Models\Setting::getValue('hotline', '1900 6868') }}</div>
                <div class="mb-3"><strong>Email:</strong> {{ \App\Models\Setting::getValue('support_email', 'support@admarket.vn') }}</div>
                <div><strong>Địa chỉ:</strong> {{ \App\Models\Setting::getValue('company_address') }}</div>
            </div>

            <div class="accordion" id="faqAccordion">
                <div class="accordion-item">
                    <h2 class="accordion-header"><button class="accordion-button small fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">Làm sao để biết biển quảng cáo còn trống?</button></h2>
                    <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion"><div class="accordion-body small text-muted">Bạn có thể xem trạng thái màu xanh lá trên bản đồ hoặc chọn ngày bắt đầu/kết thúc ngay tại trang chi tiết biển để hệ thống kiểm tra tự động.</div></div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header"><button class="accordion-button collapsed small fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">Tôi muốn đăng cho thuê biển quảng cáo của mình?</button></h2>
                    <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion"><div class="accordion-body small text-muted">Hãy đăng ký tài khoản Đối tác / Người bán để quản lý vị trí, tọa độ bản đồ, lịch thuê và doanh thu trực tiếp.</div></div>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h5 class="fw-bold text-navy mb-3">Gửi yêu cầu hỗ trợ</h5>
                <form method="POST" action="{{ route('contact.store') }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Họ và tên *</label>
                            <input type="text" name="name" value="{{ old('name', auth()->user()?->name) }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Email *</label>
                            <input type="email" name="email" value="{{ old('email', auth()->user()?->email) }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Số điện thoại</label>
                            <input type="text" name="phone" value="{{ old('phone', auth()->user()?->phone) }}" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Chủ đề *</label>
                            <input type="text" name="subject" value="{{ old('subject') }}" class="form-control" placeholder="Tư vấn vị trí, hợp đồng..." required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Nội dung *</label>
                            <textarea name="message" rows="5" class="form-control" required>{{ old('message') }}</textarea>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary mt-3 px-4">Gửi yêu cầu</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
