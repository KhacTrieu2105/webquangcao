@extends('layouts.dashboard')
@section('title', ($board->exists ? 'Chỉnh sửa' : 'Đăng mới') . ' biển quảng cáo')
@section('panel_badge', 'SELLER')
@section('page_title', $board->exists ? 'Chỉnh sửa biển quảng cáo' : 'Đăng biển quảng cáo mới')
@section('sidebar') @include('seller._sidebar') @endsection

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
@endpush

@section('content')
<form method="POST" action="{{ $board->exists ? route('seller.boards.update', $board) : route('seller.boards.store') }}" enctype="multipart/form-data">
    @csrf
    @if($board->exists) @method('PUT') @endif

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-3 p-4 mb-4">
                <h6 class="fw-bold text-navy mb-3">Thông tin cơ bản</h6>
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label small fw-semibold">Tên vị trí biển quảng cáo *</label>
                        <input type="text" name="name" value="{{ old('name', $board->name) }}" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Danh mục *</label>
                        <select name="category_id" class="form-select" required>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ (int)old('category_id', $board->category_id) === $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Tỉnh / Thành phố *</label>
                        <input type="text" name="province" value="{{ old('province', $board->province) }}" class="form-control" placeholder="TP. Hồ Chí Minh" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Quận / Huyện *</label>
                        <input type="text" name="district" value="{{ old('district', $board->district) }}" class="form-control" placeholder="Quận 1" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Phường / Xã</label>
                        <input type="text" name="ward" value="{{ old('ward', $board->ward) }}" class="form-control">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Địa chỉ chi tiết *</label>
                        <input type="text" name="address" value="{{ old('address', $board->address) }}" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">Chiều rộng (m) *</label>
                        <input type="number" step="0.1" name="width" value="{{ old('width', $board->width ?? 10) }}" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">Chiều cao (m) *</label>
                        <input type="number" step="0.1" name="height" value="{{ old('height', $board->height ?? 5) }}" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">Hướng nhìn</label>
                        <input type="text" name="direction" value="{{ old('direction', $board->direction) }}" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">Lưu lượng / ngày</label>
                        <input type="number" name="traffic_volume" value="{{ old('traffic_volume', $board->traffic_volume ?? 50000) }}" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Giá thuê (VNĐ) *</label>
                        <input type="number" name="base_price" value="{{ old('base_price', $board->base_price ?? 30000000) }}" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Đơn vị tính *</label>
                        <select name="price_unit" class="form-select">
                            <option value="month" {{ old('price_unit', $board->price_unit) === 'month' ? 'selected' : '' }}>Tháng</option>
                            <option value="week" {{ old('price_unit', $board->price_unit) === 'week' ? 'selected' : '' }}>Tuần</option>
                            <option value="day" {{ old('price_unit', $board->price_unit) === 'day' ? 'selected' : '' }}>Ngày</option>
                            <option value="year" {{ old('price_unit', $board->price_unit) === 'year' ? 'selected' : '' }}>Năm</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Thuê tối thiểu (ngày) *</label>
                        <input type="number" name="minimum_rental_days" value="{{ old('minimum_rental_days', $board->minimum_rental_days ?? 15) }}" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Hệ thống chiếu sáng</label>
                        <input type="text" name="lighting" value="{{ old('lighting', $board->lighting) }}" class="form-control" placeholder="Đèn pha LED">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Trạng thái vị trí *</label>
                        <select name="status" class="form-select">
                            <option value="available" {{ old('status', $board->status) === 'available' ? 'selected' : '' }}>Đang còn vị trí</option>
                            <option value="booked" {{ old('status', $board->status) === 'booked' ? 'selected' : '' }}>Đã được đặt</option>
                            <option value="pending" {{ old('status', $board->status) === 'pending' ? 'selected' : '' }}>Đang chờ xác nhận</option>
                            <option value="inactive" {{ old('status', $board->status) === 'inactive' ? 'selected' : '' }}>Ngừng kinh doanh</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Mô tả chi tiết</label>
                        <textarea name="description" rows="4" class="form-control">{{ old('description', $board->description) }}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Hình ảnh thực tế (có thể chọn nhiều ảnh)</label>
                        <input type="file" name="images[]" multiple accept="image/*" class="form-control">
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-3 p-4 mb-4">
                <h6 class="fw-bold text-navy mb-2">Chọn vị trí thực tế trên bản đồ</h6>
                <p class="small text-muted mb-2">Nhấp chuột lên bản đồ hoặc kéo Marker để lấy tọa độ chính xác.</p>
                <div id="pickerMap" class="rounded-3 border mb-3" style="height:320px;"></div>
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Latitude *</label>
                        <input type="text" id="latInput" name="latitude" value="{{ old('latitude', $board->latitude ?? 10.776889) }}" class="form-control form-control-sm" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Longitude *</label>
                        <input type="text" id="lngInput" name="longitude" value="{{ old('longitude', $board->longitude ?? 106.700806) }}" class="form-control form-control-sm" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary w-100 mt-4 py-2 fw-semibold">
                    {{ $board->exists ? 'Cập nhật biển quảng cáo' : 'Gửi duyệt & Đăng biển' }}
                </button>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
const initLat = parseFloat(document.getElementById('latInput').value) || 10.776889;
const initLng = parseFloat(document.getElementById('lngInput').value) || 106.700806;
const pickerMap = L.map('pickerMap').setView([initLat, initLng], 14);
L.tileLayer('https://mt{s}.google.com/vt/lyrs=m&hl=vi&x={x}&y={y}&z={z}', {
    maxZoom: 20, subdomains: ['0', '1', '2', '3'], attribution: '&copy; Google Maps'
}).addTo(pickerMap);

const marker = L.marker([initLat, initLng], { draggable: true }).addTo(pickerMap);
function syncCoords(lat, lng) {
    document.getElementById('latInput').value = lat.toFixed(6);
    document.getElementById('lngInput').value = lng.toFixed(6);
}
marker.on('dragend', e => {
    const pos = e.target.getLatLng();
    syncCoords(pos.lat, pos.lng);
});
pickerMap.on('click', e => {
    marker.setLatLng(e.latlng);
    syncCoords(e.latlng.lat, e.latlng.lng);
});
</script>
@endpush
