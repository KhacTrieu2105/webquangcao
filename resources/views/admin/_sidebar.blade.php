<a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i data-lucide="layout-dashboard" style="width:17px;"></i>1. Dashboard</a>
<a href="{{ route('admin.boards.index') }}" class="sidebar-link {{ request()->routeIs('admin.boards.index', 'admin.boards.create', 'admin.boards.edit') ? 'active' : '' }}"><i data-lucide="monitor" style="width:17px;"></i>2. Biển quảng cáo</a>
<a href="{{ route('admin.categories.index') }}" class="sidebar-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}"><i data-lucide="folder" style="width:17px;"></i>3. Danh mục</a>
<a href="{{ route('admin.orders.index') }}" class="sidebar-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}"><i data-lucide="shopping-bag" style="width:17px;"></i>4. Đơn hàng</a>
<a href="{{ route('admin.payments.index') }}" class="sidebar-link {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}"><i data-lucide="credit-card" style="width:17px;"></i>5. Thanh toán</a>
<a href="{{ route('admin.users.customers') }}" class="sidebar-link {{ request()->routeIs('admin.users.customers') ? 'active' : '' }}"><i data-lucide="users" style="width:17px;"></i>6. Khách hàng</a>
<a href="{{ route('admin.users.sellers') }}" class="sidebar-link {{ request()->routeIs('admin.users.sellers') ? 'active' : '' }}"><i data-lucide="briefcase" style="width:17px;"></i>7. Người bán</a>
<a href="{{ route('admin.boards.map') }}" class="sidebar-link {{ request()->routeIs('admin.boards.map') ? 'active' : '' }}"><i data-lucide="map-pinned" style="width:17px;"></i>8. Vị trí bản đồ</a>
<a href="{{ route('admin.availabilities.index') }}" class="sidebar-link {{ request()->routeIs('admin.availabilities.*') ? 'active' : '' }}"><i data-lucide="calendar" style="width:17px;"></i>9. Lịch thuê</a>
<a href="{{ route('admin.coupons.index') }}" class="sidebar-link {{ request()->routeIs('admin.coupons.*') ? 'active' : '' }}"><i data-lucide="ticket" style="width:17px;"></i>10. Khuyến mãi</a>
<a href="{{ route('admin.reviews.index') }}" class="sidebar-link {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}"><i data-lucide="star" style="width:17px;"></i>11. Đánh giá</a>
<a href="{{ route('admin.posts.index') }}" class="sidebar-link {{ request()->routeIs('admin.posts.*') ? 'active' : '' }}"><i data-lucide="file-text" style="width:17px;"></i>12. Bài viết</a>
<a href="{{ route('admin.banners.index') }}" class="sidebar-link {{ request()->routeIs('admin.banners.*') ? 'active' : '' }}"><i data-lucide="image" style="width:17px;"></i>13. Banner</a>
<a href="{{ route('admin.contacts.index') }}" class="sidebar-link {{ request()->routeIs('admin.contacts.*') ? 'active' : '' }}"><i data-lucide="mail" style="width:17px;"></i>14. Liên hệ</a>
<a href="{{ route('admin.reports.index') }}" class="sidebar-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}"><i data-lucide="bar-chart-3" style="width:17px;"></i>15. Báo cáo</a>
<a href="{{ route('admin.settings.index') }}" class="sidebar-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}"><i data-lucide="settings" style="width:17px;"></i>16. Cài đặt website</a>
<a href="{{ route('admin.roles.index') }}" class="sidebar-link {{ request()->routeIs('admin.roles.*') ? 'active' : '' }}"><i data-lucide="shield" style="width:17px;"></i>17. Phân quyền</a>
