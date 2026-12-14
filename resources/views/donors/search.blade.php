@include('shared.header', ['title' => 'Search Donors | Smart Blood Donor'])

<div class="card shadow-sm border-0 rounded-3 mb-4">
    <div class="card-body px-4 py-3">
        <h4 class="fw-bold mb-3">
            <i class="fas fa-search text-danger me-2"></i> Search Blood Donors
        </h4>
        <form method="GET" action="{{ route('donors.search') }}" class="row g-3">
            <div class="col-md-3 col-sm-6">
                <label for="blood_group" class="form-label fw-semibold">Blood Group *</label>
                <select name="blood_group" id="blood_group" class="form-select" required>
                    <option value="A+" {{ $bloodGroup === 'A+' ? 'selected' : '' }}>A+ (Positive)</option>
                    <option value="A-" {{ $bloodGroup === 'A-' ? 'selected' : '' }}>A- (Negative)</option>
                    <option value="B+" {{ $bloodGroup === 'B+' ? 'selected' : '' }}>B+ (Positive)</option>
                    <option value="B-" {{ $bloodGroup === 'B-' ? 'selected' : '' }}>B- (Negative)</option>
                    <option value="AB+" {{ $bloodGroup === 'AB+' ? 'selected' : '' }}>AB+ (Positive)</option>
                    <option value="AB-" {{ $bloodGroup === 'AB-' ? 'selected' : '' }}>AB- (Negative)</option>
                    <option value="O+" {{ $bloodGroup === 'O+' ? 'selected' : '' }}>O+ (Positive)</option>
                    <option value="O-" {{ $bloodGroup === 'O-' ? 'selected' : '' }}>O- (Negative)</option>
                </select>
            </div>
            <div class="col-md-3 col-sm-6">
                <label for="city" class="form-label fw-semibold">City (Optional)</label>
                <input type="text" name="city" id="city" class="form-control" value="{{ $city ?? '' }}" placeholder="e.g. New York">
            </div>
            <div class="col-md-2 col-sm-6">
                <label for="radius" class="form-label fw-semibold">Radius (km)</label>
                <input type="number" name="radius" id="radius" class="form-control" value="{{ $radius ?? 50 }}" min="1" max="200" placeholder="50">
            </div>
            <div class="col-md-2 col-sm-6">
                <label for="lat" class="form-label fw-semibold">Your Latitude</label>
                <input type="number" step="any" name="lat" id="lat" class="form-control" value="{{ $lat ?? '' }}" placeholder="Auto-detect">
            </div>
            <div class="col-md-2 col-sm-6">
                <label for="lng" class="form-label fw-semibold">Your Longitude</label>
                <input type="number" step="any" name="lng" id="lng" class="form-control" value="{{ $lng ?? '' }}" placeholder="Auto-detect">
            </div>
            <div class="col-md-12 col-sm-12 d-flex justify-content-end gap-2 pt-3">
                <button type="submit" class="btn btn-danger px-4">
                    <i class="fas fa-search me-2"></i> Search Donors
                </button>
                <button type="reset" class="btn btn-outline-secondary" onclick="useGeolocation()">
                    <i class="fas fa-crosshairs"></i> Use My Location
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Geolocation script -->
@push('scripts')
<script>
function useGeolocation() {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(function(position) {
            document.getElementById('lat').value = position.coords.latitude;
            document.getElementById('lng').value = position.coords.longitude;
            document.querySelector('form').submit();
        }, function() {
            alert('Unable to get your location. Please enter coordinates manually.');
        });
    } else {
        alert('Geolocation is not supported by your browser.');
    }
}

@if(!empty($lat) && !empty($lng))
document.getElementById('lat').value = '{{ $lat }}';
document.getElementById('lng').value = '{{ $lng }}';
@endif
</script>
@endpush

<!-- Results -->
@if(isset($donors) && $donors->isNotEmpty())
<div class="card shadow-sm border-0 rounded-3">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="bg-light">
                    <tr>
                        <th>#</th>
                        <th>Donor</th>
                        <th>Blood Group</th>
                        <th>Location</th>
                        <th>@if(!empty($lat) && !empty($lng)) Distance @else Status @endif</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($donors as $index => $donor)
                    <tr class="rounded-2 border-0">
                        <td class="text-muted">{{ $index + 1 }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="circle-icon bg-light rounded-circle d-flex align-items-center justify-content-center text-danger" style="width:36px;height:36px;">
                                    <i class="fas fa-user fa-md"></i>
                                </div>
                                <div>
                                    <div class="fw-semibold">{{ $donor->user->name }}</div>
                                    <small class="text-muted">{{ $donor->user->phone ?? $donor->user->email }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge badge-blood-{{ $donor->blood_group }} px-3">{{ $donor->blood_group }}</span>
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $donor->city ?? 'Unknown' }}</div>
                            @if($donor->address)
                                <small class="text-muted d-block">{{ Str::limit($donor->address, 50) }}</small>
                            @endif
                            @if($donor->hospital_affiliation)
                                <small class="text-info d-block"><i class="fas fa-hospital me-1"></i> {{ $donor->hospital_affiliation }}</small>
                            @endif
                        </td>
                        <td>
                            @if(!empty($lat) && !empty($lng) && ($donor->latitude ?? '') !== '' && ($donor->longitude ?? '') !== '')
                                <span class="badge bg-primary px-3 py-1 d-flex align-items-center gap-2">
                                    <i class="fas fa-map-marker-alt"></i> {{ $donor->getDistanceAttribute() ?? '?' }} km
                                </span>
                            @else
                                <span class="badge bg-success px-2 py-1 d-flex align-items-center gap-1">
                                    <span class="badge-dot bg-success"></span> Available
                                </span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('donors.show', $donor->id) }}" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-user-circle"></i> View
                            </a>
                            <a href="{{ route('requests.create') }}?donor_id={{ $donor->id }}&blood_group={{ $donor->blood_group }}" class="btn btn-sm btn-outline-danger">
                                <i class="fas fa-tint"></i> Request
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white text-center py-3">
        <p class="mb-0">
            <strong>{{ $donors->count() }} donor(s)</strong> found with blood group <span class="badge badge-blood-{{ $bloodGroup }} px-3">{{ $bloodGroup }}</span>
            @if(!empty($city)) in {{ $city }} @endif
            @if(!empty($lat) && !empty($lng)) within {{ $radius }} km @endif
        </p>
    </div>
</div>
@else
<div class="card shadow-sm border-0 rounded-3">
    <div class="card-body text-center py-5">
        <i class="fas fa-tint fa-4x text-muted mb-3 opacity-50"></i>
        <h5 class="fw-semibold text-muted">No donors found matching your search</h5>
        <p class="text-muted mb-3">
            @if($bloodGroup)
                No available <strong>{{ $bloodGroup }}</strong> donors in the selected area.
            @endif
        </p>
        <div class="alert alert-warning py-2 px-3 mb-0 small">
            <i class="fas fa-info-circle me-2"></i>
            <strong>Tip:</strong> Broaden your search by increasing the radius or removing the city filter. You can also request emergency help from any available donor.
        </div>
        <div class="mt-3">
            <a href="{{ route('requests.create') }}" class="btn btn-danger px-4">
                <i class="fas fa-exclamation-triangle me-2"></i> Raise Emergency Request
            </a>
        </div>
    </div>
</div>
@endif

@push('scripts')
<script>
$(document).ready(function() {
    // Auto-detect location on page load if lat/lng not provided
    @if(empty($lat) || empty($lng))
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(function(position) {
            const latField = document.getElementById('lat');
            const lngField = document.getElementById('lng');
            if (latField && lngField) {
                latField.value = position.coords.latitude.toFixed(6);
                lngField.value = position.coords.longitude.toFixed(6);
            }
        }, function() {});
    }
    @endif
});
</script>
@endpush

@include('shared.footer')
