@extends('layouts.dashboard')
@section('title', 'Biển quảng cáo của tôi - ADMARKET')
@section('panel_badge', 'SELLER')
@section('page_title', 'Quản lý biển quảng cáo')
@section('sidebar') @include('seller._sidebar') @endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <span class="small text-muted">Tổng cộng {{ $boards->total() }} vị trí</span>
    <a href="{{ route('seller.boards.create') }}" class="btn btn-primary btn-sm">+ Đăng biển mới</a>
</div>

<div class="card border-0 shadow-sm rounded-3 overflow-hidden">
    <div class="table-responsive">
        <table class="table align-middle small mb-0">
            <thead class="table-light">
                <tr>
                    <th>Biển quảng cáo</th>
                    <th>Khu vực</th>
                    <th>Giá thuê</th>
                    <th>Trạng thái</th>
                    <th>Duyệt</th>
                    <th>Lượt xem</th>
                    <th class="text-end">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($boards as $board)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <img src="{{ $board->primary_image_url }}" width="56" height="42" class="rounded" style="object-fit:cover;">
                            <div>
                                <div class="fw-bold text-navy">{{ $board->name }}</div>
                                <div class="text-muted">{{ $board->code }} &bull; {{ $board->category?->name }}</div>
                            </div>
                        </div>
                    </td>
                    <td>{{ $board->district }}, {{ $board->province }}</td>
                    <td class="fw-bold text-primary">{{ number_format($board->base_price, 0, ',', '.') }}đ/{{ $board->price_unit_label }}</td>
                    <td><span class="badge bg-{{ $board->status_color }}">{{ $board->status_label }}</span></td>
                    <td>
                        <span class="badge bg-{{ $board->approval_status === 'approved' ? 'success' : ($board->approval_status === 'rejected' ? 'danger' : 'warning') }}">
                            {{ $board->approval_status }}
                        </span>
                    </td>
                    <td>{{ number_format($board->views_count) }}</td>
                    <td class="text-end">
                        <a href="{{ route('seller.boards.edit', $board) }}" class="btn btn-sm btn-outline-primary">Sửa</a>
                        <form method="POST" action="{{ route('seller.boards.destroy', $board) }}" class="d-inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Xóa biển này?')">Xóa</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Bạn chưa đăng biển quảng cáo nào.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $boards->links() }}</div>
@endsection
