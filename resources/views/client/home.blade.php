@extends('layouts.app')
@section('title', 'ADMARKET - Sàn giao dịch biển quảng cáo ngoài trời')

@section('content')
<section class="adm-hero">
    <div class="container">
        <div class="row align-items-center mb-4">
            <div class="col-lg-8">
                <span class="badge bg-warning text-dark fw-semibold mb-3 px-3 py-2">OOH ADVERTISING MARKETPLACE</span>
                <h1 class="display-5 fw-bold mb-3">Tìm kiếm &amp; Đặt thuê biển quảng cáo ngoài trời trên bản đồ thực tế</h1>
                <p class="lead text-white-50 mb-4">Kết nối trực tiếp với hàng trăm vị trí Billboard, Pano, Màn hình LED đắc địa trên toàn quốc. Minh bạch giá thuê, kiểm tra lịch trống tức thì.</p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('map.index') }}" class="btn btn-accent btn-lg px-4">
                        <i data-lucide="map-pinned" class="me-2" style="width:20px;"></i>Mở bản đồ vị trí
                    </a>
                    <a href="{{ route('boards.index') }}" class="btn btn-outline-light btn-lg px-4">Xem tất cả biển</a>
                </div>
            </div>
        </div>

        <!-- Big Search Bar -->
        <form action="{{ route('boards.index') }}" method="GET" class="adm-search-box">
            <div class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-muted mb-1">Tên / Mã biển</label>
                    <input type="text" name="q" class="form-control" placeholder="VD: Ngã 6 Phù Đổng, LED...">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold text-muted mb-1">Tỉnh / Thành phố</label>
                    <select name="province" class="form-select">
                        <option value="">Tất cả tỉnh thành</option>
                        @foreach($provinces as $prov)
                            <option value="{{ $prov }}">{{ $prov }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold text-muted mb-1">Quận / Huyện</label>
                    <input type="text" name="district" class="form-control" placeholder="Quận 1, Hoàn Kiếm...">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold text-muted mb-1">Loại biển</label>
                    <select name="category_id" class="form-select">
                        <option value="">Tất cả loại biển</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold text-muted mb-1">Mức giá tối đa</label>
                    <select name="max_price" class="form-select">
                        <option value="">Không giới hạn</option>
                        <option value="30000000">Dưới 30 triệu</option>
                        <option value="70000000">Dưới 70 triệu</option>
                        <option value="100000000">Dưới 100 triệu</option>
                        <option value="150000000">Dưới 150 triệu</option>
                    </select>
                </div>
                <div class="col-md-1">
                    <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">Tìm</button>
                </div>
            </div>
        </form>
    </div>
</section>

<!-- Categories -->
<section class="py-5 reveal-up">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="h4 fw-bold text-navy mb-1">Danh mục biển quảng cáo</h2>
                <p class="text-muted small mb-0">Đa dạng hình thức quảng cáo ngoài trời phù hợp mọi ngân sách</p>
            </div>
            <a href="{{ route('categories.index') }}" class="btn btn-sm btn-outline-primary">Xem tất cả</a>
        </div>
        <div class="row g-3">
            @foreach($categories as $cat)
                <div class="col-6 col-md-4 col-lg-3">
                    <a href="{{ route('boards.index', ['category_id' => $cat->id]) }}" class="card adm-cat-card shadow-sm text-decoration-none h-100 p-3 bg-white">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-3 bg-light p-2 text-primary">
                                <i data-lucide="{{ $cat->icon ?? 'layers' }}" style="width:24px;height:24px;"></i>
                            </div>
                            <div>
                                <div class="fw-bold text-navy small">{{ $cat->name }}</div>
                                <div class="text-muted" style="font-size:0.78rem;">{{ $cat->boards_count }} vị trí</div>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Featured Boards -->
<section class="py-4 bg-white reveal-up">
    <div class="container py-3">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="h4 fw-bold text-navy mb-1">Biển quảng cáo nổi bật</h2>
                <p class="text-muted small mb-0">Những vị trí đắc địa có lưu lượng tiếp cận cao nhất</p>
            </div>
            <a href="{{ route('boards.index') }}" class="btn btn-sm btn-outline-primary">Xem thêm</a>
        </div>
        <div class="row g-4">
            @foreach($featuredBoards as $board)
                <div class="col-md-6 col-lg-3">
                    <x-board-card :board="$board" />
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Latest & Most Viewed -->
<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="h4 fw-bold text-navy mb-0">Biển quảng cáo mới đăng</h2>
            <a href="{{ route('boards.index', ['sort' => 'latest']) }}" class="btn btn-sm btn-outline-primary">Tất cả vị trí mới</a>
        </div>
        <div class="row g-4 mb-5">
            @foreach($latestBoards->take(4) as $board)
                <div class="col-md-6 col-lg-3">
                    <x-board-card :board="$board" />
                </div>
            @endforeach
        </div>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="h4 fw-bold text-navy mb-0">Vị trí có lượt xem cao</h2>
            <a href="{{ route('boards.index', ['sort' => 'views_desc']) }}" class="btn btn-sm btn-outline-primary">Xem bảng xếp hạng</a>
        </div>
        <div class="row g-4">
            @foreach($mostViewedBoards as $board)
                <div class="col-md-6 col-lg-3">
                    <x-board-card :board="$board" />
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Provinces & Booking Steps -->
<section class="py-5 bg-white">
    <div class="container">
        <h2 class="h4 fw-bold text-navy mb-4">Khu vực quảng cáo trọng điểm</h2>
        <div class="row g-3 mb-5">
            @foreach($provinceStats as $ps)
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="{{ route('boards.index', ['province' => $ps->province]) }}" class="card border text-decoration-none p-3 text-center h-100">
                        <div class="fw-bold text-navy">{{ $ps->province }}</div>
                        <div class="small text-primary">{{ $ps->total }} vị trí</div>
                    </a>
                </div>
            @endforeach
        </div>

        <h2 class="h4 fw-bold text-navy mb-4 text-center">Quy trình đặt thuê biển quảng cáo</h2>
        <div class="row g-4">
            @php
                $steps = [
                    ['1', 'Tìm trên bản đồ', 'Lọc theo tỉnh thành, bán kính 1-20km, lưu lượng & ngân sách trên bản đồ số.'],
                    ['2', 'Chọn lịch thuê', 'Kiểm tra lịch trống theo thời gian thực và xem báo giá tự động.'],
                    ['3', 'Đặt thuê & Giữ chỗ', 'Hệ thống giữ chỗ tạm thời chống trùng lịch trong quá trình thanh toán.'],
                    ['4', 'Triển khai chiến dịch', 'Đối tác xác nhận, nghiệm thu hình ảnh thực tế và theo dõi đơn hàng.'],
                ];
            @endphp
            @foreach($steps as $s)
                <div class="col-md-3">
                    <div class="card border-0 bg-light p-4 h-100 text-center">
                        <div class="mx-auto mb-3 rounded-circle bg-navy text-white fw-bold d-flex align-items-center justify-content-center" style="width:44px;height:44px;">{{ $s[0] }}</div>
                        <h6 class="fw-bold text-navy">{{ $s[1] }}</h6>
                        <p class="small text-muted mb-0">{{ $s[2] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Reviews & News -->
<section class="py-5">
    <div class="container">
        @if($testimonials->isNotEmpty())
        <h2 class="h4 fw-bold text-navy mb-4">Đánh giá từ khách hàng</h2>
        <div class="row g-4 mb-5">
            @foreach($testimonials->take(3) as $rev)
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm p-4 h-100">
                        <div class="text-warning mb-2">{!! str_repeat('★', $rev->rating) !!}</div>
                        <p class="small text-muted mb-3">"{{ $rev->comment }}"</p>
                        <div class="mt-auto">
                            <div class="fw-bold small text-navy">{{ $rev->user->name }}</div>
                            <div class="small text-muted">{{ $rev->board->name }}</div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        @endif

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="h4 fw-bold text-navy mb-0">Tin tức &amp; Kiến thức OOH</h2>
            <a href="{{ route('posts.index') }}" class="btn btn-sm btn-outline-primary">Xem tất cả bài viết</a>
        </div>
        <div class="row g-4">
            @foreach($posts as $post)
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100 overflow-hidden">
                        <img src="{{ $post->thumbnail_url }}" class="card-img-top" style="height:180px;object-fit:cover;" alt="{{ $post->title }}">
                        <div class="card-body d-flex flex-column">
                            <span class="badge bg-light text-primary align-self-start mb-2">{{ $post->category?->name }}</span>
                            <h6 class="fw-bold text-navy">{{ $post->title }}</h6>
                            <p class="small text-muted">{{ \Illuminate\Support\Str::limit($post->excerpt, 100) }}</p>
                            <a href="{{ route('posts.show', $post->slug) }}" class="mt-auto small fw-semibold text-decoration-none">Đọc tiếp &rarr;</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
