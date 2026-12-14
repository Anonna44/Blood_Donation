@include('shared.header', ['title' => $donor->user->name . ' | Smart Blood Donor'])

<div class="row g-4">

    <!-- Main Profile Card -->
    <div class="col-lg-8">
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="circle-icon bg-danger bg-op-10 rounded-circle d-flex align-items-center justify-content-center" style="width:70px;height:70px;">
                        <i class="fas fa-user fa-2x text-danger"></i>
                    </div>
                    <div>
                        <h3 class="fw-bold mb-1">{{ $donor->user->name }}</h3>
                        <span class="badge badge-blood-{{ $donor->blood_group }} fs-6 px-3 mb-1">{{ $donor->blood_group }}</span>
                        <p class="text-muted mb-0 small">
                            <i class="fas fa-envelope me-1"></i> {{ $donor->user->email }}
                            @if($donor->user->phone)
                                | <i class="fas fa-phone me-1"></i> {{ $donor->user->phone }}
                            @endif
                        </p>
                    </div>
                    @auth
                        @if(request()->user()->isAdmin() || $donor->user_id === request()->user()->id)
                        <div class="ms-auto">
                            @if($donor->is_available)
                                <form method="POST" action="{{ route('donors.toggle', $donor->id) }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-warning btn-sm" title="Mark as unavailable">
                                        <i class="fas fa-pause-circle"></i> Pause
                                    </button>
                                </form>
                            @else
                                <form method="POST" action="{{ route('donors.toggle', $donor->id) }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-success btn-sm" title="Mark as available">
                                        <i class="fas fa-play-circle"></i> Resume
                                    </button>
                                </form>
                            @endif
                        </div>
                        @endif
                    @endauth
                </div>

                <hr class="my-4">

                <h5 class="fw-bold text-danger mb-3">
                    <i class="fas fa-map-marked-alt me-2"></i> Location
                </h5>
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="bg-light rounded p-2 mb-2">
                            <small class="text-muted fw-semibold">Address</small>
                            <p class="mb-0 fw-semibold">{{ $donor->address ?? 'Not provided' }}</p>
                            <small class="text-muted">{{ collect([$donor->city, $donor->state])->filter()->unique()->implode(', ') }}</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="bg-light rounded p-2">
                            <small class="text-muted fw-semibold">Coordinates</small>
                            <p class="mb-0 small">
                                @if($donor->latitude && $donor->longitude)
                                    <a href="https://maps.google.com/?q={{ $donor->latitude }},{{ $donor->longitude }}" target="_blank" class="text-danger text-decoration-none">
                                        <i class="fas fa-external-link-alt me-1"></i> {{ $donor->latitude }}, {{ $donor->longitude }}
                                    </a>
                                @else
                                    <span class="text-muted">Not available</span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>

                @if($donor->hospital_affiliation)
                <div class="mt-3 bg-info bg-op-10 rounded p-3 d-flex align-items-center gap-2">
                    <i class="fas fa-hospital text-info fa-lg"></i>
                    <div>
                        <small class="fw-semibold">Hospital Affiliation</small>
                        <p class="mb-0">{{ $donor->hospital_affiliation }}</p>
                    </div>
                </div>
                @endif

                @if($donor->medical_notes)
                <div class="mt-3">
                    <h5 class="fw-bold text-danger mb-2">
                        <i class="fas fa-stethoscope me-2"></i> Medical Notes
                    </h5>
                    <p class="bg-light rounded p-2 border">{{ $donor->medical_notes }}</p>
                </div>
                @endif

                @if($donor->last_donation_date)
                <div class="mt-3 alert alert-light py-2 rounded-3 border">
                    <small class="fw-semibold">Last donation:</small>
                    {{ \Carbon\Carbon::parse($donor->last_donation_date)->format('l, F d, Y') }}
                </div>
                @endif
            </div>
        </div>

        <!-- Donation History -->
        @if($donor->donations->isNotEmpty())
        <div class="card shadow-sm border-0 rounded-3 mt-4">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0">
                    <i class="fas fa-history text-danger me-2"></i> Donation History
                </h5>
            </div>
            <div class="card-body px-4 pb-4">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Blood Group</th>
                            <th>Units</th>
                            <th>Type</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($donor->donations as $donation)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($donation->donation_date)->format('M d, Y') }}</td>
                            <td><span class="badge badge-blood-{{ $donation->blood_group }} px-3">{{ $donation->blood_group }}</span></td>
                            <td>{{ $donation->units_donated }}</td>
                            <td>
                                @if($donation->request_id)
                                    <span class="badge bg-success">Emergency</span>
                                @else
                                    <span class="badge bg-secondary">Voluntary</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif
    </div>

    <!-- Sidebar -->
    <div class="col-lg-4">

        <!-- Availability Badge -->
        <div class="card shadow-sm border-0 rounded-3 mb-4">
            <div class="card-body p-4 text-center">
                <div class="mb-3">
                    @if($donor->is_available)
                        <span class="badge-dot bg-success mx-auto mb-2" style="width:16px;height:16px;display:block;"></span>
                        <h4 class="text-success fw-bold mt-2">Available</h4>
                        <p class="text-muted small">Ready to donate</p>
                        @if($donor->isEligible())
                            <span class="badge bg-success">Eligible to donate</span>
                        @else
                            <span class="badge bg-warning text-dark">Eligible after {{ $donor->eligibleAfter()?->format('M d, Y') }}</span>
                        @endif
                        <div class="mt-2 small text-muted">Total donations: <strong>{{ $donor->total_donations }}</strong></div>
                    @else
                        <span class="badge-dot bg-secondary mx-auto mb-2" style="width:16px;height:16px;display:block;"></span>
                        <h4 class="text-secondary fw-bold mt-2">Unavailable</h4>
                        <p class="text-muted small">Currently not accepting requests</p>
                        <div class="mt-2 small text-muted">Total donations: <strong>{{ $donor->total_donations }}</strong></div>
                    @endif
                </div>
                <div class="d-grid gap-2">
                    <a href="{{ route('requests.create', ['blood_group' => $donor->blood_group, 'donor_id' => $donor->id]) }}" class="btn btn-danger btn-lg">
                        <i class="fas fa-tint me-2"></i> Request Blood
                    </a>
                </div>
            </div>
        </div>

        <!-- Nearby Donors -->
        @if(isset($nearbyDonors) && $nearbyDonors->isNotEmpty())
        <div class="card shadow-sm border-0 rounded-3 mb-4">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0">
                    <i class="fas fa-users text-danger me-2"></i> Other {{ $donor->blood_group }} Donors
                </h5>
            </div>
            <div class="card-body px-4 pb-4">
                <ul class="list-group list-group-flush">
                    @foreach($nearbyDonors as $nearby)
                    <li class="list-group-item border-0 d-flex justify-content-between align-items-center">
                        <div>
                            <span class="fw-semibold">{{ $nearby->user->name }}</span>
                            <span class="badge badge-blood-{{ $nearby->blood_group }} ms-2">{{ $nearby->blood_group }}</span>
                            <small class="text-muted d-block">{{ $nearby->city ?? '' }}</small>
                        </div>
                        @if($nearby->is_available)
                            <span class="badge bg-success px-2 py-1 d-flex align-items-center gap-1">
                                <span class="badge-dot bg-success"></span> Avail.
                            </span>
                        @endif
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>
        @endif

        <!-- Contact CTA -->
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-body p-4">
                <div class="text-center">
                    <i class="fas fa-phone-alt fa-2x text-danger mb-2"></i>
                    <h5 class="fw-bold">Contact Donor</h5>
                    <p class="text-muted small mb-3">Reach out for emergency donation</p>
                    <div class="d-grid gap-2">
                        @if($donor->user->phone)
                            <a href="tel:{{ $donor->user->phone }}" class="btn btn-outline-danger btn-sm">
                                <i class="fas fa-phone"></i> {{ $donor->user->phone }}
                            </a>
                        @endif
                        <a href="mailto:{{ $donor->user->email }}" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-envelope"></i> Email
                        </a>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

@include('shared.footer')
