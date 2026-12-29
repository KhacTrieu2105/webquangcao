@extends('layouts.dashboard')
@section('title', 'Quản lý đánh giá - Admin')
@section('panel_badge', 'ADMIN')
@section('page_title', 'Đánh giá khách hàng')
@section('sidebar') @include('admin._sidebar') @endsection

@section('content')
<div class="card border-0 shadow-sm rounded-3 overflow-hidden">
    <table class="table align-middle small mb-0">
        <thead class="table-light"><tr><th>Khách hàng</th><th>Biển</th><th>Sao</th><th>Nội dung</th><th>Hiển thị</th><th class="text-end"></th></tr></thead>
        <tbody>
            @foreach($reviews as $r)
            <tr>
                <td>{{ $r->user->name }}</td>
                <td>{{ $r->board->name }}</td>
                <td class="text-warning">{{ $r->rating }}★</td>
                <td>{{ $r->comment }}</td>
                <td><span class="badge bg-{{ $r->is_approved ? 'success' : 'secondary' }}">{{ $r->is_approved ? 'Hiện' : 'Ẩn' }}</span></td>
                <td class="text-end">
                    <form method="POST" action="{{ route('admin.reviews.toggle', $r) }}">@csrf<button class="btn btn-sm btn-outline-primary">Ẩn/Hiện</button></form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $reviews->links() }}</div>
@endsection
