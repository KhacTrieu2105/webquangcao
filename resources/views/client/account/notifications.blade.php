@extends('layouts.app')
@section('title', 'Thông báo - ADMARKET')

@section('content')
<div class="container py-5">
    <div class="row g-4">
        <div class="col-lg-3">@include('client.account._nav')</div>
        <div class="col-lg-9">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h5 class="fw-bold text-navy mb-3">Thông báo của bạn</h5>
                @forelse($notifications as $n)
                    <div class="border-bottom py-2 small">
                        <div class="fw-semibold">{{ $n->data['title'] ?? 'Thông báo hệ thống' }}</div>
                        <div class="text-muted">{{ $n->data['message'] ?? '' }}</div>
                    </div>
                @empty
                    <p class="text-muted small mb-0">Chưa có thông báo mới.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
