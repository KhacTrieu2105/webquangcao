<div class="card border-0 shadow-sm rounded-4 p-3">
    <div class="d-flex align-items-center gap-3 pb-3 border-bottom mb-3">
        <img src="{{ auth()->user()->avatar_url }}" class="rounded-circle" width="48" height="48" style="object-fit:cover;">
        <div>
            <div class="fw-bold text-navy">{{ auth()->user()->name }}</div>
            <div class="small text-muted">{{ auth()->user()->email }}</div>
        </div>
    </div>
    <div class="list-group list-group-flush small">
        <a href="{{ route('account.profile') }}" class="list-group-item list-group-item-action border-0 rounded-2 {{ request()->routeIs('account.profile') ? 'active' : '' }}">Hồ sơ &amp; Địa chỉ</a>
        <a href="{{ route('account.orders') }}" class="list-group-item list-group-item-action border-0 rounded-2 {{ request()->routeIs('account.orders*') ? 'active' : '' }}">Đơn đặt thuê</a>
        <a href="{{ route('account.payments') }}" class="list-group-item list-group-item-action border-0 rounded-2 {{ request()->routeIs('account.payments') ? 'active' : '' }}">Lịch sử thanh toán</a>
        <a href="{{ route('account.wishlist') }}" class="list-group-item list-group-item-action border-0 rounded-2 {{ request()->routeIs('account.wishlist') ? 'active' : '' }}">Vị trí yêu thích</a>
        <a href="{{ route('account.notifications') }}" class="list-group-item list-group-item-action border-0 rounded-2 {{ request()->routeIs('account.notifications') ? 'active' : '' }}">Thông báo</a>
    </div>
</div>
