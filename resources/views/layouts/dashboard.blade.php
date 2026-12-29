<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Quản trị hệ thống - ADMARKET')</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/admarket.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
<div class="adm-dashboard-wrap">
    <aside class="adm-sidebar" id="dashboardSidebar">
        <div class="p-3 border-bottom border-secondary d-flex align-items-center justify-content-between">
            <a href="{{ route('home') }}" class="text-white text-decoration-none fw-bold fs-5">
                AD<span style="color:#F59E0B;">MARKET</span>
            </a>
            <span class="badge bg-primary">@yield('panel_badge', 'PANEL')</span>
        </div>

        <nav class="py-3 flex-grow-1 overflow-auto">
            @yield('sidebar')
        </nav>

        <div class="p-3 border-top border-secondary">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline-light btn-sm w-100 d-flex align-items-center justify-content-center gap-2">
                    <i data-lucide="log-out" style="width:16px;height:16px;"></i>Đăng xuất
                </button>
            </form>
        </div>
    </aside>

    <div class="adm-dashboard-main">
        <header class="bg-white border-bottom px-4 py-3 d-flex justify-content-between align-items-center sticky-top">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-outline-secondary btn-sm d-lg-none" type="button" onclick="document.getElementById('dashboardSidebar').classList.toggle('show')">
                    <i data-lucide="menu" style="width:18px;height:18px;"></i>
                </button>
                <h5 class="mb-0 fw-bold text-navy">@yield('page_title', 'Dashboard')</h5>
            </div>
            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('home') }}" class="btn btn-sm btn-outline-primary">Xem trang chủ</a>
                <div class="d-flex align-items-center gap-2">
                    <img src="{{ auth()->user()->avatar_url }}" class="rounded-circle" width="32" height="32" style="object-fit:cover;">
                    <span class="small fw-semibold d-none sm:inline">{{ auth()->user()->name }}</span>
                </div>
            </div>
        </header>

        <div class="p-4 flex-grow-1">
            @yield('content')
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script src="https://unpkg.com/lucide@latest"></script>
<script>
    lucide.createIcons();
    @if(session('success'))
        Swal.fire({ icon: 'success', title: 'Thành công', text: @json(session('success')), timer: 3000, showConfirmButton: false });
    @endif
    @if(session('error'))
        Swal.fire({ icon: 'error', title: 'Thông báo', text: @json(session('error')) });
    @endif
</script>
@stack('scripts')
</body>
</html>
