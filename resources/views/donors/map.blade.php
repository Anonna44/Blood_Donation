@push('head')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
@endpush

@include('shared.header', ['title' => 'Donor Map | Smart Blood Donor'])

<div class="alert alert-info py-2 px-3 mb-4">
    <i class="fas fa-map-marked-alt me-2"></i>
    <strong>Interactive Map:</strong> Use the map to find available donors near you. Click on a marker to view donor details.
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-body p-0">
                <div id="map" style="height:500px; width:100%; border-radius:12px;"></div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0">
                    <i class="fas fa-list text-danger me-2"></i> Available Donors
                    <span class="badge bg-danger ms-2 fs-7">{{ $donors->count() }}</span>
                </h5>
            </div>
            <div class="card-body px-4 pb-4" style="max-height:500px; overflow-y:auto;">
                @forelse($donors as $donor)
                <div class="d-flex justify-content-between align-items-center p-2 border-bottom">
                    <div class="d-flex align-items-center gap-2">
                        <div class="circle-icon bg-danger bg-op-10 rounded-circle" style="width:32px;height:32px;">
                            <i class="fas fa-user fa-sm text-danger"></i>
                        </div>
                        <div>
                            <div class="fw-semibold small">{{ $donor->user->name }}</div>
                            <span class="badge badge-blood-{{ $donor->blood_group }} fs-7 px-2">{{ $donor->blood_group }}</span>
                            <small class="text-muted">{{ $donor->city ?? '' }}</small>
                        </div>
                    </div>
                    <a href="{{ route('donors.show', $donor->id) }}" class="btn btn-sm btn-outline-primary" title="View Profile">
                        <i class="fas fa-eye"></i>
                    </a>
                </div>
                @empty
                <div class="text-center py-4 text-muted">
                    <i class="fas fa-map-pin fa-2x mb-2 opacity-25"></i>
                    <p class="mb-0">No donors found on the map.</p>
                </div>
                @endforelse
            </div>
        </div>

        <!-- Quick search -->
        <div class="card shadow-sm border-0 rounded-3 mt-4">
            <div class="card-body px-4 py-3">
                <form method="GET" action="{{ route('donors.search') }}">
                    <div class="d-flex gap-2">
                        <select name="blood_group" class="form-select form-select-sm w-auto" required>
                            <option value="A+">A+</option>
                            <option value="A-">A-</option>
                            <option value="B+">B+</option>
                            <option value="B-">B-</option>
                            <option value="AB+">AB+</option>
                            <option value="AB-">AB-</option>
                            <option value="O+">O+</option>
                            <option value="O-">O-</option>
                        </select>
                        <button type="submit" class="btn btn-danger btn-sm">
                            <i class="fas fa-search me-1"></i> Search
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var map = L.map('map').setView([23.6850, 90.3563], 7);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    var donors = [
        @foreach($donors as $donor)
            @if($donor->latitude && $donor->longitude)
            {
                lat: {{ $donor->latitude }},
                lng: {{ $donor->longitude }},
                name: @json($donor->user->name),
                group: @json($donor->blood_group),
                city: @json($donor->city ?? ''),
                url: @json(route('donors.show', $donor->id))
            },
            @endif
        @endforeach
    ];

    var points = [];

    donors.forEach(function (d) {
        var icon = L.divIcon({
            className: 'donor-pin',
            html: '<span>' + d.group + '</span>',
            iconSize: [36, 36],
            iconAnchor: [18, 36],
            popupAnchor: [0, -34]
        });

        L.marker([d.lat, d.lng], { icon: icon })
            .addTo(map)
            .bindPopup(
                '<strong>' + d.name + '</strong><br>' +
                '<span class="donor-popup-badge">' + d.group + '</span> ' + d.city + '<br>' +
                '<a href="' + d.url + '">View profile &rarr;</a>'
            );

        points.push([d.lat, d.lng]);
    });

    if (points.length === 1) {
        map.setView(points[0], 11);
    } else if (points.length > 1) {
        map.fitBounds(points, { padding: [40, 40], maxZoom: 11 });
    }
});
</script>
@endpush

@include('shared.footer')
