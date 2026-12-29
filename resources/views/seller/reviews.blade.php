@extends('layouts.dashboard')
@section('title', 'Quản lý đánh giá - ADMARKET')
@section('panel_badge', 'SELLER')
@section('page_title', 'Đánh giá từ khách hàng')
@section('sidebar') @include('seller._sidebar') @endsection

@section('content')
<div class="card border-0 shadow-sm rounded-3 p-4">
    @forelse($reviews as $rev)
        <div class="border-bottom pb-3 mb-3">
            <div class="d-flex justify-content-between">
                <div><strong>{{ $rev->user->name }}</strong> &bull; <span class="text-primary">{{ $rev->board->name }}</span></div>
                <span class="text-warning">{!! str_repeat('★', $rev->rating) !!}</span>
            </div>
            <p class="small my-2">{{ $rev->comment }}</p>
            @if($rev->seller_reply)
                <div class="bg-light p-2 rounded small"><strong>Đã phản hồi:</strong> {{ $rev->seller_reply }}</div>
            @else
                <form method="POST" action="{{ route('seller.reviews.reply', $rev) }}" class="d-flex gap-2 mt-2">
                    @csrf
                    <input type="text" name="seller_reply" class="form-control form-control-sm" placeholder="Nhập phản hồi cho khách hàng..." required>
                    <button type="submit" class="btn btn-sm btn-primary text-nowrap">Gửi phản hồi</button>
                </form>
            @endif
        </div>
    @empty
        <p class="text-muted small mb-0">Chưa có đánh giá nào.</p>
    @endforelse
</div>
<div class="mt-3">{{ $reviews->links() }}</div>
@endsection
