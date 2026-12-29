@extends('layouts.dashboard')
@section('title', $title . ' - Admin')
@section('panel_badge', 'ADMIN')
@section('page_title', $title)
@section('sidebar') @include('admin._sidebar') @endsection

@section('content')
<div class="card border-0 shadow-sm rounded-3 p-3 mb-4">
    <h6 class="fw-bold text-navy mb-2">Tạo tài khoản mới</h6>
    <form method="POST" action="{{ route('admin.users.store') }}" class="row g-2">
        @csrf
        <div class="col-md-3"><input type="text" name="name" class="form-control form-control-sm" placeholder="Họ tên *" required></div>
        <div class="col-md-3"><input type="email" name="email" class="form-control form-control-sm" placeholder="Email *" required></div>
        <div class="col-md-2"><input type="text" name="phone" class="form-control form-control-sm" placeholder="SĐT"></div>
        <div class="col-md-2">
            <select name="role_id" class="form-select form-select-sm">
                @foreach($roles as $r)<option value="{{ $r->id }}">{{ $r->name }}</option>@endforeach
            </select>
        </div>
        <div class="col-md-2"><input type="password" name="password" class="form-control form-control-sm" placeholder="Mật khẩu *" required></div>
        <div class="col-12"><button class="btn btn-sm btn-primary">Tạo tài khoản</button></div>
    </form>
</div>

<div class="card border-0 shadow-sm rounded-3 overflow-hidden">
    <table class="table align-middle small mb-0">
        <thead class="table-light"><tr><th>Họ tên</th><th>Email</th><th>SĐT</th><th>Trạng thái</th><th class="text-end">Thao tác</th></tr></thead>
        <tbody>
            @foreach($users as $u)
            <tr>
                <td class="fw-bold">{{ $u->name }}</td>
                <td>{{ $u->email }}</td>
                <td>{{ $u->phone }}</td>
                <td><span class="badge bg-{{ $u->status === 'active' ? 'success' : 'danger' }}">{{ $u->status }}</span></td>
                <td class="text-end">
                    <form method="POST" action="{{ route('admin.users.toggle-status', $u) }}">@csrf
                        <button class="btn btn-sm btn-outline-{{ $u->status === 'active' ? 'danger' : 'success' }}">{{ $u->status === 'active' ? 'Khóa' : 'Mở khóa' }}</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $users->links() }}</div>
@endsection
