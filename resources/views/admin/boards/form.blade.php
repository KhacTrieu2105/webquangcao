@extends('layouts.dashboard')
@section('title', ($board->exists ? 'Sửa' : 'Thêm') . ' biển quảng cáo - Admin')
@section('panel_badge', 'ADMIN')
@section('page_title', $board->exists ? 'Chỉnh sửa biển quảng cáo' : 'Thêm biển quảng cáo mới')
@section('sidebar') @include('admin._sidebar') @endsection

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
@endpush

@section('content')
<form method="POST" action="{{ $board->exists ? route('admin.boards.update', $board) : route('admin.boards.store') }}" enctype="multipart/form-data">
    @csrf
    @if($board->exists) @method('PUT') @endif

    <div class="card border-0 shadow-sm rounded-3 p-4">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Tên biển quảng cáo *</label>
                <input type="text" name="name" value="{{ old('name', $board->name) }}" class="form-control" required>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Danh mục *</label>
                <select name="category_id" class="form-select" required>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ (int)old('category_id', $board->category_id) === $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Người bán / Đối tác *</label>
                <select name="seller_id" class="form-select" required>
                    @foreach($sellers as $s)
                        <option value="{{ $s->id }}" {{ (int)old('seller_id', $board->seller_id) === $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4"><label class="form-label small fw-semibold">Tỉnh / Thành *</label><input type="text" name="province" value="{{ old('province', $board->province) }}" class="form-control" required></div>
            <div class="col-md-4"><label class="form-label small fw-semibold">Quận / Huyện *</label><input type="text" name="district" value="{{ old('district', $board->district) }}" class="form-control" required></div>
            <div class="col-md-4"><label class="form-label small fw-semibold">Địa chỉ *</label><input type="text" name="address" value="{{ old('address', $board->address) }}" class="form-control" required></div>
            <div class="col-md-3"><label class="form-label small fw-semibold">Rộng (m) *</label><input type="number" step="0.1" name="width" value="{{ old('width', $board->width ?? 10) }}" class="form-control" required></div>
            <div class="col-md-3"><label class="form-label small fw-semibold">Cao (m) *</label><input type="number" step="0.1" name="height" value="{{ old('height', $board->height ?? 5) }}" class="form-control" required></div>
            <div class="col-md-3"><label class="form-label small fw-semibold">Giá thuê (VNĐ) *</label><input type="number" name="base_price" value="{{ old('base_price', $board->base_price ?? 30000000) }}" class="form-control" required></div>
            <div class="col-md-3"><label class="form-label small fw-semibold">Đơn vị *</label><select name="price_unit" class="form-select"><option value="month">Tháng</option><option value="day">Ngày</option><option value="week">Tuần</option><option value="year">Năm</option></select></div>
            <div class="col-md-3"><label class="form-label small fw-semibold">Thuê tối thiểu (ngày)</label><input type="number" name="minimum_rental_days" value="{{ old('minimum_rental_days', $board->minimum_rental_days ?? 15) }}" class="form-control" required></div>
            <div class="col-md-3"><label class="form-label small fw-semibold">Trạng thái</label><select name="status" class="form-select"><option value="available" {{ old('status', $board->status) === 'available' ? 'selected' : '' }}>Còn trống</option><option value="booked" {{ old('status', $board->status) === 'booked' ? 'selected' : '' }}>Đã đặt</option><option value="pending" {{ old('status', $board->status) === 'pending' ? 'selected' : '' }}>Chờ xác nhận</option><option value="inactive" {{ old('status', $board->status) === 'inactive' ? 'selected' : '' }}>Ngừng KD</option></select></div>
            <div class="col-md-3"><label class="form-label small fw-semibold">Trạng thái duyệt</label><select name="approval_status" class="form-select"><option value="approved" {{ old('approval_status', $board->approval_status) === 'approved' ? 'selected' : '' }}>Đã duyệt</option><option value="pending" {{ old('approval_status', $board->approval_status) === 'pending' ? 'selected' : '' }}>Chờ duyệt</option><option value="rejected" {{ old('approval_status', $board->approval_status) === 'rejected' ? 'selected' : '' }}>Từ chối</option></select></div>
            <div class="col-md-3 d-flex align-items-end"><div class="form-check"><input type="checkbox" name="is_featured" value="1" class="form-check-input" id="isFeat" {{ old('is_featured', $board->is_featured) ? 'checked' : '' }}><label class="form-check-label small fw-semibold" for="isFeat">Nổi bật</label></div></div>
            <div class="col-md-6"><label class="form-label small fw-semibold">Latitude *</label><input type="text" id="latInput" name="latitude" value="{{ old('latitude', $board->latitude ?? 10.776889) }}" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label small fw-semibold">Longitude *</label><input type="text" id="lngInput" name="longitude" value="{{ old('longitude', $board->longitude ?? 106.700806) }}" class="form-control" required></div>
            <div class="col-12"><div id="adminPickerMap" class="rounded border" style="height:280px;"></div></div>
            <div class="col-12"><label class="form-label small fw-semibold">Mô tả</label><textarea name="description" rows="3" class="form-control">{{ old('description', $board->description) }}</textarea></div>
            <div class="col-12"><label class="form-label small fw-semibold">Hình ảnh</label><input type="file" name="images[]" multiple accept="image/*" class="form-control"></div>
        </div>
        <button type="submit" class="btn btn-primary mt-4">Lưu biển quảng cáo</button>
    </div>
</form>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
const lat = parseFloat(document.getElementById('latInput').value) || 10.776889;
const lng = parseFloat(document.getElementById('lngInput').value) || 106.700806;
const m = L.map('adminPickerMap').setView([lat, lng], 14);
L.tileLayer('https://mt{s}.google.com/vt/lyrs=m&hl=vi&x={x}&y={y}&z={z}', {
    maxZoom: 20, subdomains: ['0', '1', '2', '3'], attribution: '&copy; Google Maps'
}).addTo(m);
const mk = L.marker([lat, lng], { draggable: true }).addTo(m);
mk.on('dragend', e => { document.getElementById('latInput').value = e.target.getLatLng().lat.toFixed(6); document.getElementById('lngInput').value = e.target.getLatLng().lng.toFixed(6); });
m.on('click', e => { mk.setLatLng(e.latlng); document.getElementById('latInput').value = e.latlng.lat.toFixed(6); document.getElementById('lngInput').value = e.latlng.lng.toFixed(6); });
</script>
@endpush
