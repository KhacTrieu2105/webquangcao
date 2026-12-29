@extends('layouts.dashboard')
@section('title', 'Quản lý bài viết - Admin')
@section('panel_badge', 'ADMIN')
@section('page_title', 'Tin tức & Bài viết')
@section('sidebar') @include('admin._sidebar') @endsection

@section('content')
<div class="card border-0 shadow-sm rounded-3 p-4 mb-4">
    <h6 class="fw-bold text-navy mb-3">Đăng bài viết mới</h6>
    <form method="POST" action="{{ route('admin.posts.store') }}" enctype="multipart/form-data" class="row g-3">
        @csrf
        <div class="col-md-6"><input type="text" name="title" class="form-control form-control-sm" placeholder="Tiêu đề bài viết *" required></div>
        <div class="col-md-3">
            <select name="post_category_id" class="form-select form-select-sm">
                @foreach($categories as $pc)<option value="{{ $pc->id }}">{{ $pc->name }}</option>@endforeach
            </select>
        </div>
        <div class="col-md-3"><input type="file" name="thumbnail" class="form-control form-control-sm" accept="image/*"></div>
        <div class="col-12"><input type="text" name="excerpt" class="form-control form-control-sm" placeholder="Tóm tắt ngắn"></div>
        <div class="col-12"><textarea name="content" rows="4" class="form-control form-control-sm" placeholder="Nội dung bài viết *" required></textarea></div>
        <div class="col-12"><button class="btn btn-primary btn-sm">Xuất bản bài viết</button></div>
    </form>
</div>
<div class="card border-0 shadow-sm rounded-3 overflow-hidden">
    <table class="table align-middle small mb-0">
        <thead class="table-light"><tr><th>Tiêu đề</th><th>Danh mục</th><th>Lượt xem</th><th class="text-end"></th></tr></thead>
        <tbody>
            @foreach($posts as $p)
            <tr>
                <td class="fw-bold">{{ $p->title }}</td>
                <td>{{ $p->category?->name }}</td>
                <td>{{ $p->views_count }}</td>
                <td class="text-end"><form method="POST" action="{{ route('admin.posts.destroy', $p) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Xóa</button></form></td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
