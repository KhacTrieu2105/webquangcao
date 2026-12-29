@extends('layouts.app')
@section('title', 'Bản đồ vị trí biển quảng cáo - ADMARKET')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.css" />
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.Default.css" />
<style>
    .marker-dot {
        width: 24px; height: 24px; border-radius: 50% 50% 50% 0;
        transform: rotate(-45deg); border: 2px solid #fff;
        box-shadow: 0 2px 6px rgba(0,0,0,0.35);
    }
    .dot-available { background: #16A34A; }
    .dot-booked { background: #DC2626; }
    .dot-pending { background: #F59E0B; }
    .dot-inactive { background: #6B7280; }
</style>
@endpush

@section('content')
<div class="map-workspace">
    <!-- Left Filter & Live Results -->
    <aside class="map-sidebar">
        <div class="p-3 border-bottom bg-light">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="fw-bold text-navy mb-0">Tìm kiếm trên bản đồ</h6>
                <span class="badge bg-primary" id="mapCountBadge">0 vị trí</span>
            </div>

            <div class="input-group input-group-sm mb-2">
                <input type="text" id="addressSearchInput" class="form-control" placeholder="Nhập địa điểm (VD: Quận 1, Hồ Gươm)...">
                <button class="btn btn-primary" type="button" id="btnGeocode">Tìm</button>
            </div>

            <div class="row g-2 mb-2">
                <div class="col-6">
                    <select id="filterProvince" class="form-select form-select-sm">
                        <option value="">Tất cả tỉnh/thành</option>
                        @foreach($provinces as $prov)
                            <option value="{{ $prov }}" {{ ($filters['province'] ?? '') === $prov ? 'selected' : '' }}>{{ $prov }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6">
                    <select id="filterRadius" class="form-select form-select-sm">
                        <option value="">Bán kính (tất cả)</option>
                        <option value="1">Trong 1 km</option>
                        <option value="5">Trong 5 km</option>
                        <option value="10">Trong 10 km</option>
                        <option value="20">Trong 20 km</option>
                    </select>
                </div>
                <div class="col-6">
                    <select id="filterCategory" class="form-select form-select-sm">
                        <option value="">Loại biển</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6">
                    <select id="filterStatus" class="form-select form-select-sm">
                        <option value="">Tất cả trạng thái</option>
                        <option value="available">Còn trống (Xanh lá)</option>
                        <option value="booked">Đã đặt (Đỏ)</option>
                        <option value="pending">Chờ xác nhận (Vàng)</option>
                    </select>
                </div>
                <div class="col-12">
                    <select id="filterMaxPrice" class="form-select form-select-sm">
                        <option value="">Mức giá tối đa</option>
                        <option value="30000000">Dưới 30 triệu/tháng</option>
                        <option value="70000000">Dưới 70 triệu/tháng</option>
                        <option value="100000000">Dưới 100 triệu/tháng</option>
                        <option value="150000000">Dưới 150 triệu/tháng</option>
                    </select>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center small">
                <div class="d-flex gap-2">
                    <span><span class="badge rounded-pill bg-success">&nbsp;</span> Trống</span>
                    <span><span class="badge rounded-pill bg-danger">&nbsp;</span> Đã đặt</span>
                    <span><span class="badge rounded-pill bg-warning">&nbsp;</span> Chờ</span>
                </div>
                <a href="{{ route('boards.index') }}" class="text-decoration-none fw-semibold">Xem dạng lưới</a>
            </div>
        </div>

        <div class="flex-grow-1 overflow-auto p-2" id="mapBoardList">
            <div class="text-center text-muted py-5 small">Đang tải dữ liệu bản đồ...</div>
        </div>
    </aside>

    <!-- Map Canvas -->
    <div class="map-container">
        <div id="admarket-map"></div>
        <button id="btnFullscreen" class="btn btn-light btn-sm shadow position-absolute top-0 end-0 m-3" style="z-index:1000;" title="Toàn màn hình">
            <i data-lucide="maximize" style="width:18px;height:18px;"></i>
        </button>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js"></script>
<script>
const map = L.map('admarket-map').setView([16.047079, 108.206230], 6);

const googleStreets = L.tileLayer('https://mt{s}.google.com/vt/lyrs=m&hl=vi&x={x}&y={y}&z={z}', {
    maxZoom: 20,
    subdomains: ['0', '1', '2', '3'],
    attribution: '&copy; Google Maps'
});
const googleHybrid = L.tileLayer('https://mt{s}.google.com/vt/lyrs=y&hl=vi&x={x}&y={y}&z={z}', {
    maxZoom: 20,
    subdomains: ['0', '1', '2', '3'],
    attribution: '&copy; Google Maps'
});
const osmLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '&copy; OpenStreetMap contributors'
});

googleStreets.addTo(map);
L.control.layers({
    'Google Maps (Đường phố)': googleStreets,
    'Google Maps (Vệ tinh)': googleHybrid,
    'OpenStreetMap': osmLayer
}, null, { position: 'topleft' }).addTo(map);

setTimeout(() => map.invalidateSize(), 250);

const clusterGroup = L.markerClusterGroup();
map.addLayer(clusterGroup);

let searchCenter = null;
let radiusCircle = null;

function createMarkerIcon(status) {
    return L.divIcon({
        className: 'custom-pin',
        html: `<div class="marker-dot dot-${status || 'available'}"></div>`,
        iconSize: [24, 24],
        iconAnchor: [12, 24],
        popupAnchor: [0, -24]
    });
}

function loadMapBoards(useBounds = true) {
    const params = new URLSearchParams();
    const prov = document.getElementById('filterProvince').value;
    const cat = document.getElementById('filterCategory').value;
    const status = document.getElementById('filterStatus').value;
    const maxPrice = document.getElementById('filterMaxPrice').value;
    const radius = document.getElementById('filterRadius').value;

    if (prov) params.set('province', prov);
    if (cat) params.set('category_id', cat);
    if (status) params.set('status', status);
    if (maxPrice) params.set('max_price', maxPrice);

    if (searchCenter && radius) {
        params.set('lat', searchCenter.lat);
        params.set('lng', searchCenter.lng);
        params.set('radius', radius);
    } else if (useBounds) {
        const b = map.getBounds();
        params.set('north', b.getNorth());
        params.set('south', b.getSouth());
        params.set('east', b.getEast());
        params.set('west', b.getWest());
    }

    fetch(`/api/map/boards?${params.toString()}`)
        .then(r => r.json())
        .then(res => {
            clusterGroup.clearLayers();
            const listEl = document.getElementById('mapBoardList');
            document.getElementById('mapCountBadge').innerText = `${res.count} vị trí`;

            if (!res.data.length) {
                listEl.innerHTML = `<div class="text-center text-muted py-5 small">Không có vị trí nào trong khu vực bản đồ hiện tại. Hãy thu nhỏ bản đồ hoặc đổi bộ lọc.</div>`;
                return;
            }

            let listHtml = '';
            res.data.forEach(b => {
                const marker = L.marker([b.latitude, b.longitude], { icon: createMarkerIcon(b.status) });
                const distHtml = b.distance_km !== null ? `<div class="small text-primary mb-1">Cách điểm tìm: <strong>${b.distance_km} km</strong></div>` : '';
                marker.bindPopup(`
                    <div style="width:240px;">
                        <img src="${b.image_url}" style="width:100%;height:110px;object-fit:cover;border-radius:6px;" class="mb-2">
                        <div class="fw-bold text-navy small mb-1">${b.name}</div>
                        <div class="text-muted" style="font-size:0.75rem;">${b.address}, ${b.district}</div>
                        ${distHtml}
                        <div class="d-flex justify-content-between align-items-center my-2 small">
                            <span class="fw-bold text-primary">${b.price_formatted}</span>
                            <span class="badge bg-light text-dark border">${b.width}x${b.height}m</span>
                        </div>
                        <div class="d-flex gap-1">
                            <a href="${b.detail_url}" class="btn btn-primary btn-sm flex-grow-1 text-white">Xem chi tiết</a>
                            <a href="${b.detail_url}#bookingForm" class="btn btn-warning btn-sm">Đặt vị trí</a>
                        </div>
                    </div>
                `);
                clusterGroup.addLayer(marker);

                listHtml += `
                    <div class="card border mb-2 p-2 shadow-sm" style="cursor:pointer;" onclick="map.setView([${b.latitude}, ${b.longitude}], 15)">
                        <div class="d-flex gap-2">
                            <img src="${b.image_url}" style="width:76px;height:64px;object-fit:cover;border-radius:6px;">
                            <div class="flex-grow-1 min-w-0">
                                <div class="fw-bold text-navy small text-truncate">${b.name}</div>
                                <div class="text-muted text-truncate" style="font-size:0.75rem;">${b.district}, ${b.province}</div>
                                <div class="d-flex justify-content-between align-items-center mt-1">
                                    <span class="text-primary fw-bold small">${b.price_formatted}</span>
                                    <a href="${b.detail_url}" class="small text-decoration-none">Chi tiết &rarr;</a>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            });
            listEl.innerHTML = listHtml;
        });
}

function geocodeAddress() {
    const q = document.getElementById('addressSearchInput').value.trim();
    if (!q) return;
    fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(q + ', Vietnam')}&limit=1`)
        .then(r => r.json())
        .then(data => {
            if (!data.length) {
                Swal.fire({ icon: 'info', title: 'Không tìm thấy địa điểm', text: 'Vui lòng thử từ khóa khác.' });
                return;
            }
            const lat = parseFloat(data[0].lat);
            const lng = parseFloat(data[0].lon);
            searchCenter = { lat, lng };
            const radiusKm = parseFloat(document.getElementById('filterRadius').value || 5);
            if (!document.getElementById('filterRadius').value) {
                document.getElementById('filterRadius').value = '5';
            }
            if (radiusCircle) map.removeLayer(radiusCircle);
            radiusCircle = L.circle([lat, lng], { radius: radiusKm * 1000, color: '#2563EB', fillOpacity: 0.1 }).addTo(map);
            map.setView([lat, lng], 13);
            loadMapBoards(false);
        });
}

document.getElementById('btnGeocode').addEventListener('click', geocodeAddress);
document.getElementById('addressSearchInput').addEventListener('keypress', e => { if (e.key === 'Enter') geocodeAddress(); });
['filterProvince', 'filterCategory', 'filterStatus', 'filterMaxPrice', 'filterRadius'].forEach(id => {
    document.getElementById(id).addEventListener('change', () => {
        if (id === 'filterRadius' && searchCenter && document.getElementById('filterRadius').value) {
            if (radiusCircle) map.removeLayer(radiusCircle);
            radiusCircle = L.circle([searchCenter.lat, searchCenter.lng], {
                radius: parseFloat(document.getElementById('filterRadius').value) * 1000,
                color: '#2563EB', fillOpacity: 0.1
            }).addTo(map);
        }
        loadMapBoards(false);
    });
});
map.on('moveend', () => loadMapBoards(true));
document.getElementById('btnFullscreen').addEventListener('click', () => {
    const el = document.querySelector('.map-workspace');
    if (!document.fullscreenElement) el.requestFullscreen();
    else document.exitFullscreen();
});

loadMapBoards(false);
</script>
@endpush
