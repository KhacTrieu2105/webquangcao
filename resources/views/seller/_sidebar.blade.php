<a href="{{ route('seller.dashboard') }}" class="sidebar-link {{ request()->routeIs('seller.dashboard') ? 'active' : '' }}">
    <i data-lucide="layout-dashboard" style="width:18px;"></i>Tổng quan đối tác
</a>
<a href="{{ route('seller.boards.index') }}" class="sidebar-link {{ request()->routeIs('seller.boards.*') ? 'active' : '' }}">
    <i data-lucide="monitor" style="width:18px;"></i>Biển quảng cáo của tôi
</a>
<a href="{{ route('seller.boards.create') }}" class="sidebar-link">
    <i data-lucide="plus-circle" style="width:18px;"></i>Đăng biển mới
</a>
<a href="{{ route('seller.orders.index') }}" class="sidebar-link {{ request()->routeIs('seller.orders.*') ? 'active' : '' }}">
    <i data-lucide="shopping-bag" style="width:18px;"></i>Đơn đặt thuê
</a>
<a href="{{ route('seller.revenue') }}" class="sidebar-link {{ request()->routeIs('seller.revenue') ? 'active' : '' }}">
    <i data-lucide="wallet" style="width:18px;"></i>Doanh thu &amp; Giao dịch
</a>
<a href="{{ route('seller.reviews') }}" class="sidebar-link {{ request()->routeIs('seller.reviews') ? 'active' : '' }}">
    <i data-lucide="star" style="width:18px;"></i>Đánh giá khách hàng
</a>
<a href="{{ route('seller.profile') }}" class="sidebar-link {{ request()->routeIs('seller.profile') ? 'active' : '' }}">
    <i data-lucide="building-2" style="width:18px;"></i>Hồ sơ doanh nghiệp
</a>
