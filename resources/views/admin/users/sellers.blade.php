@extends('layouts.dashboard')
@section('title', 'Quản lý người bán - Admin')
@section('panel_badge', 'ADMIN')
@section('page_title', 'Quản lý Đối tác / Người bán')
@section('sidebar') @include('admin._sidebar') @endsection

@section('content')
<div class="card border-0 shadow-sm rounded-3 overflow-hidden">
    <table class="table align-middle small mb-0">
        <thead class="table-light"><tr><th>Đối tác</th><th>Doanh nghiệp</th><th>Xác minh</th><th>Tài khoản</th><th class="text-end">Thao tác</th></tr></thead>
        <tbody>
            @foreach($users as $u)
            <tr>
                <td><strong>{{ $u->name }}</strong><div class="text-muted">{{ $u->email }}</div></td>
                <td>{{ $u->sellerProfile?->company_name ?? 'Chưa cập nhật' }}<div class="text-muted">MST: {{ $u->sellerProfile?->tax_code ?? '-' }}</div></td>
                <td><span class="badge bg-{{ $u->sellerProfile?->verification_status === 'approved' ? 'success' : 'warning' }}">{{ $u->sellerProfile?->verification_status ?? 'none' }}</span></td>
                <td><span class="badge bg-{{ $u->status === 'active' ? 'success' : 'danger' }}">{{ $u->status }}</span></td>
                <td class="text-end">
                    @if($u->sellerProfile && $u->sellerProfile->verification_status !== 'approved')
                        <form method="POST" action="{{ route('admin.sellers.verify', $u->sellerProfile) }}" class="d-inline">@csrf
                            <input type="hidden" name="status" value="approved">
                            <button class="btn btn-sm btn-success">Duyệt hồ sơ</button>
                        </form>
                    @endif
                    <form method="POST" action="{{ route('admin.users.toggle-status', $u) }}" class="d-inline">@csrf
                        <button class="btn btn-sm btn-outline-{{ $u->status === 'active' ? 'danger' : 'success' }}">{{ $u->status === 'active' ? 'Khóa' : 'Mở' }}</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $users->links() }}</div>
@endsection
