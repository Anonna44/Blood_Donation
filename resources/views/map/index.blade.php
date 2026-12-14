@extends('layouts.public')

@push('head')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
@endpush

@section('title', 'Bangladesh blood network map — Smart Blood Donor')

@section('content')
<section class="page-hero py-4">
    <div class="container">
        <span class="section-eyebrow text-danger">Geographic view</span>
        <h1 class="page-hero-title h2 mb-1">Bangladesh blood network map</h1>
        <p class="page-hero-sub mb-0">হাসপাতাল, ডোনার ও চলমান রিকোয়েস্ট — বিভাগ ও ব্লাড গ্রুপ অনুযায়ী ফিল্টার করুন।</p>
    </div>
</section>

<div class="container py-4">
    <div class="row g-3">
        <div class="col-lg-9">
            <div class="map-shell">
                <div id="bd-map"></div>
                <div class="map-legend">
                    <span><i class="legend-dot legend-hospital"></i> Hospital</span>
                    <span><i class="legend-dot legend-donor"></i> Donor</span>
                    <span><i class="legend-dot legend-request"></i> Live request</span>
                </div>
            </div>
        </div>

        <div class="col-lg-3">
            <div class="doc-card mb-3">
                <h6 class="fw-bold mb-3"><i class="fas fa-filter text-danger me-2"></i>Filter map</h6>
                <label class="form-label small fw-semibold">Division</label>
                <select id="divisionFilter" class="form-select form-select-sm mb-3">
                    <option value="">All Bangladesh</option>
                    @foreach(\App\Models\Hospital::DIVISIONS as $d)
                        <option value="{{ $d }}">{{ $d }}</option>
                    @endforeach
                </select>

                <label class="form-label small fw-semibold">Blood group</label>
                <select id="groupFilter" class="form-select form-select-sm mb-3">
                    <option value="">All groups</option>
                    @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $g)
                        <option value="{{ $g }}">{{ $g }}</option>
                    @endforeach
                </select>

                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="toggleHospitals" checked>
                    <label class="form-check-label small" for="toggleHospitals">Hospitals</label>
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="toggleDonors" checked>
                    <label class="form-check-label small" for="toggleDonors">Available donors</label>
                </div>
                <div class="form-check form-switch mb-0">
                    <input class="form-check-input" type="checkbox" id="toggleRequests" checked>
                    <label class="form-check-label small" for="toggleRequests">Live requests</label>
                </div>
            </div>

            <div class="doc-card">
                <h6 class="text-uppercase text-muted small fw-bold mb-3">Network summary</h6>
                @php
                    $divisionStats = $hospitals->groupBy('division')->map->count();
                @endphp
                <div class="d-flex justify-content-between small py-1">
                    <span>Hospitals</span><span class="fw-semibold">{{ $hospitals->count() }}</span>
                </div>
                <div class="d-flex justify-content-between small py-1">
                    <span>Mapped donors</span><span class="fw-semibold">{{ $donors->count() }}</span>
                </div>
                <div class="d-flex justify-content-between small py-1 border-bottom pb-2 mb-2">
                    <span>Live requests</span><span class="fw-semibold">{{ $requests->count() }}</span>
                </div>
                @foreach(\App\Models\Hospital::DIVISIONS as $d)
                    <div class="d-flex justify-content-between small py-1">
                        <span class="text-muted">{{ $d }}</span>
                        <span>{{ $divisionStats[$d] ?? 0 }} hospitals</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const map = L.map('bd-map', { scrollWheelZoom: true }).setView([23.6850, 90.3563], 7);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    const hospitals = @json($hospitalMarkers);
    const donors = @json($donorMarkers);
    const requests = @json($requestMarkers);

    const hospitalLayer = L.layerGroup().addTo(map);
    const donorLayer = L.layerGroup().addTo(map);
    const requestLayer = L.layerGroup().addTo(map);

    function hospitalIcon() {
        return L.divIcon({
            className: 'map-icon',
            html: '<span class="map-pin map-pin-hospital"><i class="fas fa-hospital"></i></span>',
            iconSize: [30, 30], iconAnchor: [15, 15]
        });
    }

    function donorIcon(group) {
        return L.divIcon({
            className: 'map-icon',
            html: '<span class="map-pin map-pin-donor">' + group + '</span>',
            iconSize: [30, 30], iconAnchor: [15, 15]
        });
    }

    function requestIcon(group) {
        return L.divIcon({
            className: 'map-icon',
            html: '<span class="map-pin map-pin-request"><i class="fas fa-droplet"></i></span>',
            iconSize: [30, 30], iconAnchor: [15, 15]
        });
    }

    function readFilters() {
        return {
            division: document.getElementById('divisionFilter').value,
            group: document.getElementById('groupFilter').value,
            hospitals: document.getElementById('toggleHospitals').checked,
            donors: document.getElementById('toggleDonors').checked,
            requests: document.getElementById('toggleRequests').checked,
        };
    }

    function render() {
        const f = readFilters();
        hospitalLayer.clearLayers();
        donorLayer.clearLayers();
        requestLayer.clearLayers();

        if (f.hospitals) {
            hospitals.forEach(function (h) {
                if (f.division && h.division !== f.division) return;
                L.marker([h.latitude, h.longitude], { icon: hospitalIcon() })
                    .addTo(hospitalLayer)
                    .bindPopup('<strong>' + h.name + '</strong><br>' + h.district + ', ' + h.division +
                        '<br><a href="/hospitals/' + h.id + '">View hospital &rarr;</a>');
            });
        }

        if (f.donors) {
            donors.forEach(function (d) {
                if (f.division && d.division && d.division !== f.division) return;
                if (f.group && d.group !== f.group) return;
                if (!d.available) return;
                L.marker([d.lat, d.lng], { icon: donorIcon(d.group) })
                    .addTo(donorLayer)
                    .bindPopup('<strong>' + d.name + '</strong><br><span class="blood-chip small">' + d.group +
                        '</span> ' + (d.city || '') + '<br><a href="' + d.url + '">View profile &rarr;</a>');
            });
        }

        if (f.requests) {
            requests.forEach(function (r) {
                if (f.division && r.division && r.division !== f.division) return;
                if (f.group && r.group !== f.group) return;
                L.marker([r.lat, r.lng], { icon: requestIcon(r.group) })
                    .addTo(requestLayer)
                    .bindPopup('<strong>' + r.code + '</strong> · ' + r.group + '<br>' + r.hospital +
                        '<br>' + r.units + ' unit(s) needed<br><a href="' + r.url + '">View request &rarr;</a>');
            });
        }
    }

    ['divisionFilter', 'groupFilter'].forEach(function (id) {
        document.getElementById(id).addEventListener('change', render);
    });
    ['toggleHospitals', 'toggleDonors', 'toggleRequests'].forEach(function (id) {
        document.getElementById(id).addEventListener('change', render);
    });

    render();
});
</script>
@endpush
