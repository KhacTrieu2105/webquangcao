@extends('layouts.dashboard')
@section('title', 'Quản lý liên hệ - Admin')
@section('panel_badge', 'ADMIN')
@section('page_title', 'Yêu cầu hỗ trợ & Liên hệ')
@section('sidebar') @include('admin._sidebar') @endsection

@section('content')
<div class="card border-0 shadow-sm rounded-3 p-4">
    @forelse($contacts as $c)
        <div class="border-bottom pb-3 mb-3 small">
            <div class="d-flex justify-content-between">
                <strong>{{ $c->subject }} — {{ $c->name }} ({{ $c->email }})</strong>
                <span class="badge bg-{{ $c->status === 'resolved' ? 'success' : 'warning' }}">{{ $c->status }}</span>
            </div>
            <p class="my-2 text-muted">{{ $c->message }}</p>
            @if($c->admin_reply)
                <div class="bg-light p-2 rounded"><strong>Đã trả lời:</strong> {{ $c->admin_reply }}</div>
            @else
                <form method="POST" action="{{ route('admin.contacts.reply', $c) }}" class="d-flex gap-2">
                    @csrf
                    <input type="text" name="admin_reply" class="form-control form-control-sm" placeholder="Nhập nội dung phản hồi..." required>
                    <button class="btn btn-sm btn-primary text-nowrap">Phản hồi</button>
                </form>
            @endif
        </div>
    @empty
        <p class="text-muted small mb-0">Chưa có liên hệ nào.</p>
    @endforelse
</div>
@endsection
