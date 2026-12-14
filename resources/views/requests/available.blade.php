@include('shared.header', ['title' => 'Available Donors for Request #' . $request->id . ' | Smart Blood Donor'])

<div class="card shadow-sm border-0 rounded-3 mb-4">
    <div class="card-body px-4 py-3 d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div>
            <h4 class="fw-bold mb-1">
                <i class="fas fa-users text-danger me-2"></i> Available Donors
            </h4>
            <p class="text-muted mb-0 small">
                Blood group: <span class="badge badge-blood-{{ $request->blood_group }} px-3">{{ $request->blood_group }}</span>
                | {{ $availableDonors->count() }} potential donors
            </p>
        </div>
        <a href="{{ route('requests.show', $request->id) }}" class="btn btn-outline-primary">
            <i class="fas fa-arrow-left me-2"></i> Back to Request
        </a>
    </div>
</div>

<div class="row g-3 mb-4">
    @foreach($availableDonors as $donor)
    <div class="col-md-6 col-lg-4">
        <div class="card shadow-sm border-0 rounded-3 h-100 hover-card">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="d-flex align-items-center gap-2">
                        <div class="circle-icon bg-danger bg-op-10 rounded-circle d-flex align-items-center justify-content-center" style="width:44px;height:44px;">
                            <i class="fas fa-user-md fa-lg text-danger"></i>
                        </div>
                        <div>
                            <div class="fw-semibold">{{ $donor->user->name }}</div>
                            <small class="text-muted">{{ $donor->user->email }}</small>
                        </div>
                    </div>
                    <span class="badge badge-blood-{{ $donor->blood_group }} px-3">{{ $donor->blood_group }}</span>
                </div>

                <div class="bg-light rounded p-2 mb-2">
                    <small class="text-muted fw-semibold">Location</small>
                    <p class="mb-0 fw-semibold">{{ $donor->city ?? 'Unknown' }}</p>
                    @if($donor->address)
                        <small class="text-muted d-block">{{ Str::limit($donor->address, 50) }}</small>
                    @endif
                </div>

                <div class="d-flex justify-content-between items-center mb-2">
                    <span class="badge bg-success px-3 py-1 d-flex align-items-center gap-1">
                        <span class="badge-dot bg-success"></span> Available
                    </span>
                    @if($donor->last_donation_date)
                        <small class="text-muted">
                            Last: {{ \Carbon\Carbon::parse($donor->last_donation_date)->format('M d, Y') }}
                        </small>
                    @endif
                </div>

                <div class="d-grid gap-1">
                    <a href="{{ route('donors.show', $donor->id) }}" class="btn btn-outline-danger btn-sm">
                        <i class="fas fa-user-circle me-2"></i> View Profile
                    </a>
                    <a href="mailto:{{ $donor->user->email }}" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-envelope me-2"></i> Contact
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="alert alert-info py-2 px-3 rounded-3">
    <i class="fas fa-info-circle me-2"></i>
    <strong>Note:</strong> These donors match the required blood group and are currently available. You can contact them directly or request admin to assign a donor to this request.
</div>

@include('shared.footer')
