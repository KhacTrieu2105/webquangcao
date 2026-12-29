@extends('layouts.dashboard')
@section('title', 'Quản lý biển quảng cáo - Admin')
@section('panel_badge', 'ADMIN')
@section('page_title', 'Quản lý biển quảng cáo')
@section('sidebar') @include('admin._sidebar') @endsection

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <form class="d-flex gap-2" method="GET">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Tên hoặc mã biển...">
        <select name="approval_status" class="form-select form-select-sm">
            <option value="">Tất cả duyệt</option>
            <option value="pending" {{ request('approval_status') === 'pending' ? 'selected' : '' }}>Chờ duyệt</option>
            <option value="approved" {{ request('approval_status') === 'approved' ? 'selected' : '' }}>Đã duyệt</option>
            <option value="rejected" {{ request('approval_status') === 'rejected' ? 'selected' : '' }}>Từ chối</option>
        </select>
        <button class="btn btn-sm btn-outline-primary">Lọc</button>
    </form>
    <a href="{{ route('admin.boards.create') }}" class="btn btn-sm btn-primary">+ Thêm biển mới</a>
</div>

<div class="card border-0 shadow-sm rounded-3 overflow-hidden">
    <div class="table-responsive">
        <table class="table align-middle small mb-0">
            <thead class="table-light">
                <tr><th>Biển quảng cáo</th><th>Đối tác</th><th>Giá thuê</th><th>Trạng thái</th><th>Duyệt</th><th class="text-end">Thao tác</th></tr>
            </thead>
            <tbody>
                @foreach($boards as $board)
                <tr>
                    <td>
                        <div class="fw-bold text-navy">{{ $board->name }}</div>
                        <div class="text-muted">{{ $board->code }} &bull; {{ $board->province }}</div>
                    </td>
                    <td>{{ $board->seller?->name }}</td>
                    <td class="fw-bold text-primary">{{ number_format($board->base_price, 0, ',', '.') }}đ</td>
                    <td><span class="badge bg-{{ $board->status_color }}">{{ $board->status_label }}</span></td>
                    <td><span class="badge bg-{{ $board->approval_status === 'approved' ? 'success' : ($board->approval_status === 'rejected' ? 'danger' : 'warning') }}">{{ $board->approval_status }}</span></td>
                    <td class="text-end">
                        @if($board->approval_status !== 'approved')
                            <form method="POST" action="{{ route('admin.boards.approve', $board) }}" class="d-inline">@csrf<button class="btn btn-sm btn-success">Duyệt</button></form>
                        @endif
                        <a href="{{ route('admin.boards.edit', $board) }}" class="btn btn-sm btn-outline-primary">Sửa</a>
                        <form method="POST" action="{{ route('admin.boards.destroy', $board) }}" class="d-inline">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" onclick="return confirm('Xóa biển này?')">Xóa</button></form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $boards->links() }}</div>
@endsection
