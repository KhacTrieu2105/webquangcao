@extends('layouts.dashboard')
@section('title', 'Quản lý danh mục - Admin')
@section('panel_badge', 'ADMIN')
@section('page_title', 'Danh mục biển quảng cáo')
@section('sidebar') @include('admin._sidebar') @endsection

@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-3 p-4">
            <h6 class="fw-bold text-navy mb-3">Thêm danh mục</h6>
            <form method="POST" action="{{ route('admin.categories.store') }}">
                @csrf
                <div class="mb-2"><label class="form-label small">Tên danh mục *</label><input type="text" name="name" class="form-control form-control-sm" required></div>
                <div class="mb-2"><label class="form-label small">Icon Lucide</label><input type="text" name="icon" class="form-control form-control-sm" value="monitor"></div>
                <div class="mb-3"><label class="form-label small">Mô tả</label><textarea name="description" rows="2" class="form-control form-control-sm"></textarea></div>
                <button class="btn btn-primary btn-sm w-100">Thêm danh mục</button>
            </form>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
            <table class="table align-middle small mb-0">
                <thead class="table-light"><tr><th>Danh mục</th><th>Số lượng biển</th><th class="text-end">Thao tác</th></tr></thead>
                <tbody>
                    @foreach($categories as $cat)
                    <tr>
                        <td><strong>{{ $cat->name }}</strong><div class="text-muted">{{ $cat->description }}</div></td>
                        <td><span class="badge bg-primary">{{ $cat->advertising_boards_count }}</span></td>
                        <td class="text-end">
                            <form method="POST" action="{{ route('admin.categories.destroy', $cat) }}">@csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Xóa</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
