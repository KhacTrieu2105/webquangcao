@extends('layouts.dashboard')
@section('title', 'Quản lý vị trí bản đồ - Admin')
@section('panel_badge', 'ADMIN')
@section('page_title', 'Xác thực & Quản lý tọa độ bản đồ')
@section('sidebar') @include('admin._sidebar') @endsection

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
@endpush

@section('content')
<div class="card border-0 shadow-sm rounded-3 p-3 mb-4">
    <div id="adminOverviewMap" style="height:400px;" class="rounded-3"></div>
</div>

<div class="card border-0 shadow-sm rounded-3 overflow-hidden">
    <div class="table-responsive">
        <table class="table align-middle small mb-0">
            <thead class="table-light"><tr><th>Biển quảng cáo</th><th>Địa chỉ</th><th>Latitude</th><th>Longitude</th><th></th></tr></thead>
            <tbody>
                @foreach($boards as $b)
                <tr>
                    <td class="fw-bold">{{ $b->name }} <span class="text-muted">({{ $b->code }})</span></td>
                    <td>{{ $b->address }}, {{ $b->province }}</td>
                    <form method="POST" action="{{ route('admin.boards.coordinates', $b) }}">
                        @csrf
                        <td><input type="text" name="latitude" value="{{ $b->latitude }}" class="form-control form-control-sm" style="width:120px;"></td>
                        <td><input type="text" name="longitude" value="{{ $b->longitude }}" class="form-control form-control-sm" style="width:120px;"></td>
                        <td class="text-end"><button type="submit" class="btn btn-sm btn-primary">Cập nhật</button></td>
                    </form>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
const amap = L.map('adminOverviewMap').setView([16.047, 108.206], 6);
L.tileLayer('https://mt{s}.google.com/vt/lyrs=m&hl=vi&x={x}&y={y}&z={z}', {
    maxZoom: 20, subdomains: ['0', '1', '2', '3'], attribution: '&copy; Google Maps'
}).addTo(amap);
@foreach($boards as $b)
    L.marker([{{ $b->latitude }}, {{ $b->longitude }}]).addTo(amap).bindPopup(`<b>{{ e($b->name) }}</b><br>{{ e($b->code) }}`);
@endforeach
</script>
@endpush
