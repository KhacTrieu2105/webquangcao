@extends('layouts.dashboard')
@section('title', 'Quản lý Banner - Admin')
@section('panel_badge', 'ADMIN')
@section('page_title', 'Quản lý Banner')
@section('sidebar') @include('admin._sidebar') @endsection

@section('content')
<div class="card border-0 shadow-sm rounded-3 p-4 mb-4">
    <form method="POST" action="{{ route('admin.banners.store') }}" enctype="multipart/form-data" class="row g-2 align-items-end">
        @csrf
        <div class="col-md-3"><label class="form-label small">Tiêu đề *</label><input type="text" name="title" class="form-control form-control-sm" required></div>
        <div class="col-md-3"><label class="form-label small">Link</label><input type="text" name="link_url" class="form-control form-control-sm"></div>
        <div class="col-md-2"><label class="form-label small">Vị trí</label><select name="position" class="form-select form-select-sm"><option value="hero">Hero</option><option value="promo">Promo</option></select></div>
        <div class="col-md-3"><label class="form-label small">Hình ảnh *</label><input type="file" name="image" class="form-control form-control-sm" accept="image/*" required></div>
        <div class="col-md-1"><button class="btn btn-primary btn-sm w-100">Thêm</button></div>
    </form>
</div>
<div class="row g-3">
    @foreach($banners as $b)
    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-2">
            <img src="{{ $b->image_url }}" class="rounded mb-2" style="height:140px;object-fit:cover;">
            <div class="d-flex justify-content-between align-items-center small">
                <strong>{{ $b->title }}</strong>
                <form method="POST" action="{{ route('admin.banners.destroy', $b) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Xóa</button></form>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection
