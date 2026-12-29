@extends('layouts.app')
@section('title', 'Danh sách yêu thích - ADMARKET')

@section('content')
<div class="container py-5">
    <div class="row g-4">
        <div class="col-lg-3">@include('client.account._nav')</div>
        <div class="col-lg-9">
            <h5 class="fw-bold text-navy mb-3">Vị trí quảng cáo yêu thích</h5>
            @if($items->isEmpty())
                <div class="card border-0 shadow-sm rounded-4 p-4 text-center text-muted small">Bạn chưa lưu vị trí quảng cáo nào.</div>
            @else
                <div class="row g-4">
                    @foreach($items as $wItem)
                        <div class="col-md-6 col-xl-4">
                            <x-board-card :board="$wItem->board" />
                        </div>
                    @endforeach
                </div>
                <div class="mt-4">{{ $items->links() }}</div>
            @endif
        </div>
    </div>
</div>
@endsection
