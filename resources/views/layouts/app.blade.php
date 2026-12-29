<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ADMARKET - Sàn giao dịch biển quảng cáo ngoài trời')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/admarket.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg adm-navbar sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold text-navy fs-4" href="{{ route('home') }}">
                <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-navy text-white px-2 py-1" style="font-size:1rem;">
                    <i data-lucide="map-pinned" style="width:20px;height:20px;"></i>
                </span>
                <span>AD<span style="color:#2563EB;">MARKET</span></span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-3 gap-1">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Trang chủ</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('boards.*') ? 'active' : '' }}" href="{{ route('boards.index') }}">Biển quảng cáo</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('map.index') ? 'active' : '' }}" href="{{ route('map.index') }}">
                            <i data-lucide="map" class="me-1" style="width:16px;height:16px;"></i>Bản đồ vị trí
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('categories.index') ? 'active' : '' }}" href="{{ route('categories.index') }}">Danh mục</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('posts.*') ? 'active' : '' }}" href="{{ route('posts.index') }}">Tin tức</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('contact.*') ? 'active' : '' }}" href="{{ route('contact.index') }}">Liên hệ</a>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('cart.index') }}" class="btn btn-outline-secondary position-relative d-inline-flex align-items-center gap-1">
                        <i data-lucide="shopping-cart" style="width:18px;height:18px;"></i>
                        <span class="d-none d-sm-inline">Giỏ hàng</span>
                    </a>

                    @auth
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-outline-primary">Admin</a>
                        @endif
                        @if(auth()->user()->isSeller())
                            <a href="{{ route('seller.dashboard') }}" class="btn btn-sm btn-outline-dark">Kênh Đối tác</a>
                        @else
                            <a href="{{ route('seller.register') }}" class="btn btn-sm btn-accent">Đăng bán biển</a>
                        @endif

                        <div class="dropdown">
                            <button class="btn btn-light border dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown">
                                <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}" class="rounded-circle" width="24" height="24" style="object-fit:cover;">
                                <span class="d-none d-md-inline small fw-semibold">{{ auth()->user()->name }}</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                <li><a class="dropdown-item" href="{{ route('account.profile') }}">Hồ sơ tài khoản</a></li>
                                <li><a class="dropdown-item" href="{{ route('account.orders') }}">Đơn đặt thuê</a></li>
                                <li><a class="dropdown-item" href="{{ route('account.wishlist') }}">Vị trí yêu thích</a></li>
                                <li><a class="dropdown-item" href="{{ route('account.payments') }}">Lịch sử thanh toán</a></li>
                                <li><a class="dropdown-item" href="{{ route('account.notifications') }}">Thông báo</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">Đăng xuất</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-primary">Đăng nhập</a>
                        <a href="{{ route('register') }}" class="btn btn-primary">Đăng ký</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1">
        @yield('content')
    </main>

    @if(!request()->routeIs('map.index'))
    <footer class="bg-navy text-white pt-5 pb-4 mt-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <h4 class="fw-bold mb-3">AD<span style="color:#F59E0B;">MARKET</span></h4>
                    <p class="text-white-50 small">Nền tảng thương mại điện tử mua bán và cho thuê vị trí biển quảng cáo ngoài trời (OOH) minh bạch với bản đồ số trực quan tại Việt Nam.</p>
                    <p class="small mb-1 text-white-50"><i data-lucide="phone" class="me-2" style="width:15px;"></i>Hotline: {{ \App\Models\Setting::getValue('hotline', '1900 6868') }}</p>
                    <p class="small mb-0 text-white-50"><i data-lucide="mail" class="me-2" style="width:15px;"></i>{{ \App\Models\Setting::getValue('support_email', 'support@admarket.vn') }}</p>
                </div>
                <div class="col-6 col-lg-2">
                    <h6 class="fw-semibold mb-3">Khám phá</h6>
                    <ul class="list-unstyled small d-grid gap-2">
                        <li><a href="{{ route('boards.index') }}" class="text-white-50 text-decoration-none">Tất cả biển quảng cáo</a></li>
                        <li><a href="{{ route('map.index') }}" class="text-white-50 text-decoration-none">Bản đồ vị trí OOH</a></li>
                        <li><a href="{{ route('categories.index') }}" class="text-white-50 text-decoration-none">Danh mục quảng cáo</a></li>
                        <li><a href="{{ route('posts.index') }}" class="text-white-50 text-decoration-none">Tin tức & Kiến thức</a></li>
                    </ul>
                </div>
                <div class="col-6 col-lg-3">
                    <h6 class="fw-semibold mb-3">Dành cho đối tác</h6>
                    <ul class="list-unstyled small d-grid gap-2">
                        <li><a href="{{ route('seller.register') }}" class="text-white-50 text-decoration-none">Đăng ký đối tác cho thuê</a></li>
                        <li><a href="{{ route('contact.index') }}" class="text-white-50 text-decoration-none">Trung tâm hỗ trợ</a></li>
                        <li><a href="{{ route('cart.index') }}" class="text-white-50 text-decoration-none">Giỏ hàng & Báo giá</a></li>
                    </ul>
                </div>
                <div class="col-lg-3">
                    <h6 class="fw-semibold mb-3">Trụ sở chính</h6>
                    <p class="small text-white-50">{{ \App\Models\Setting::getValue('company_address', 'Quận 10, TP. Hồ Chí Minh') }}</p>
                </div>
            </div>
            <hr class="border-secondary my-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center small text-white-50">
                <span>&copy; {{ date('Y') }} ADMARKET OOH Marketplace. All rights reserved.</span>
                <span>Vận hành trên nền tảng Laravel 12 &amp; OpenStreetMap</span>
            </div>
        </div>
    </footer>
    @endif

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        lucide.createIcons();
        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    revealObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.08 });
        document.querySelectorAll('.reveal-up').forEach(el => revealObserver.observe(el));

        @if(session('success'))
            Swal.fire({ icon: 'success', title: 'Thành công', text: @json(session('success')), timer: 3000, showConfirmButton: false });
        @endif
        @if(session('error'))
            Swal.fire({ icon: 'error', title: 'Thông báo', text: @json(session('error')) });
        @endif
        @if($errors->any())
            Swal.fire({ icon: 'warning', title: 'Kiểm tra lại dữ liệu', text: @json($errors->first()) });
        @endif
    </script>
    @stack('scripts')
</body>
</html>
