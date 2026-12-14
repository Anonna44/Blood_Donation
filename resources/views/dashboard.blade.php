@include('shared.header', ['title' => 'Dashboard | Smart Blood Donor'])
@php($u = auth()->user())

@if($alerts->isNotEmpty())
    <div class="alert banner-emergency mb-4 d-flex align-items-start gap-3">
        <i class="fas fa-triangle-exclamation fa-2x text-danger"></i>
        <div class="flex-grow-1">
            <strong class="text-danger d-block mb-1">Emergency alerts</strong>
            @foreach($alerts as $alert)
                <div class="small text-muted {{ $loop->last ? '' : 'mb-1' }}">
                    <span class="badge bg-{{ $alert->type === 'emergency' ? 'danger' : ($alert->type === 'broadcast' ? 'warning' : 'info') }}">{{ $alert->type }}</span>
                    {{ $alert->title }} — {{ Str::limit($alert->message, 90) }}
                </div>
            @endforeach
        </div>
    </div>
@endif

<div class="portal-head mb-4">
    <div>
        <span class="section-eyebrow text-danger">{{ $u->roleLabel() }}</span>
        <h3 class="fw-bold mb-1">Welcome, {{ $u->name }}</h3>
        <p class="text-muted small mb-0">
            @if($u->isAdmin())
                Approve incoming requests, monitor the pipeline and keep the inventory healthy.
            @elseif($u->isDonor())
                Your blood group is <span class="blood-chip small">{{ $u->donorProfile?->blood_group ?? 'not set' }}</span>
                @if($eligibleFrom) · next eligible {{ $eligibleFrom->format('d M Y') }} @else · eligible to donate @endif
            @else
                Track your requests and stay in contact with the assigned donor.
            @endif
        </p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('requests.create') }}" class="btn btn-brand btn-sm"><i class="fas fa-droplet me-1"></i> Request blood</a>
        @if($u->isDonor())
            <a href="{{ route('requests.opportunities') }}" class="btn btn-outline-brand btn-sm"><i class="fas fa-bolt me-1"></i> Opportunities</a>
        @endif
    </div>
</div>

<div class="row g-3 mb-4">
    @foreach([
        ['fa-users', 'Registered donors', $stats['total_donors'], 'danger'],
        ['fa-hand-holding-droplet', 'Available now', $stats['available_donors'], 'success'],
        ['fa-hospital', 'Partner hospitals', $stats['hospitals'], 'primary'],
        ['fa-award', 'Lives saved', $stats['fulfilled'], 'info'],
    ] as [$icon, $label, $value, $color])
    <div class="col-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-3 hover-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="circle-icon bg-{{ $color }} bg-op-10 rounded-3 d-flex align-items-center justify-content-center">
                    <i class="fas {{ $icon }} text-{{ $color }}"></i>
                </div>
                <div>
                    <div class="fw-bold fs-4">{{ $value }}</div>
                    <div class="small text-muted">{{ $label }}</div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- ================================================== admin queue --}}
@if($u->isAdmin() && ($pendingApprovals->isNotEmpty() || $awaitingConfirm->isNotEmpty()))
<div class="row g-4 mb-4">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-3 h-100">
            <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0"><i class="fas fa-inbox text-warning me-2"></i> Approval queue</h5>
                <span class="badge bg-warning text-dark">{{ $pipeline['pending'] ?? 0 }} waiting</span>
            </div>
            <div class="card-body px-4 pb-4">
                @forelse($pendingApprovals as $req)
                    <div class="d-flex flex-wrap align-items-center gap-3 border-bottom py-2">
                        <span class="blood-chip small">{{ $req->blood_group }}</span>
                        <div class="flex-grow-1">
                            <div class="fw-semibold small">{{ $req->code }} · {{ $req->patient_name ?? 'Patient' }}</div>
                            <small class="text-muted">{{ $req->hospital?->name ?? $req->hospital_name ?? 'Hospital not set' }} · {{ $req->created_at->diffForHumans() }}</small>
                        </div>
                        <span class="badge bg-{{ $req->urgencyColor() }}">{{ $req->urgencyLabel() }}</span>
                        <a href="{{ route('requests.show', $req->id) }}" class="btn btn-sm btn-brand">Review</a>
                    </div>
                @empty
                    <p class="text-muted small mb-0">Queue is clear. 🎉</p>
                @endforelse
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-3 h-100">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0"><i class="fas fa-signature text-primary me-2"></i> Awaiting confirmations</h5>
            </div>
            <div class="card-body px-4 pb-4">
                @forelse($awaitingConfirm as $req)
                    <div class="border-bottom py-2">
                        <div class="d-flex justify-content-between">
                            <span class="fw-semibold small">{{ $req->code }}</span>
                            <span class="badge bg-primary">{{ $req->donor_confirmed_at ? 'donor ✓' : 'donor pending' }}</span>
                        </div>
                        <small class="text-muted">{{ $req->assignedDonor?->user?->name ?? 'Donor' }} · {{ implode(', ', $req->pendingConfirmations()) }}</small>
                    </div>
                @empty
                    <p class="text-muted small mb-0">Nothing waiting.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endif

{{-- ================================================== donor active --}}
@if($u->isDonor() && $assignedRequests->isNotEmpty())
<div class="card border-0 shadow-sm rounded-3 mb-4">
    <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
        <h5 class="fw-bold mb-0"><i class="fas fa-hand-holding-droplet text-danger me-2"></i> Your active commitment</h5>
        <a href="{{ route('requests.opportunities') }}" class="btn btn-outline-secondary btn-sm">Donor board</a>
    </div>
    <div class="card-body px-4 pb-4">
        @foreach($assignedRequests as $req)
            <div class="commit-card mb-3">
                <div class="d-flex flex-wrap align-items-center gap-3">
                    <span class="blood-chip">{{ $req->blood_group }}</span>
                    <div class="flex-grow-1">
                        <div class="fw-bold">{{ $req->hospital?->name ?? $req->hospital_name }}</div>
                        <small class="text-muted">{{ $req->code }} · appointment {{ $req->appointment_at?->format('d M Y, g:i A') ?? 'TBA' }}</small>
                    </div>
                    <div class="text-end">
                        <div class="small text-muted">Code</div>
                        <div class="donation-code">{{ $req->donation_code }}</div>
                    </div>
                    <a href="{{ route('requests.show', $req->id) }}" class="btn btn-brand btn-sm">Open</a>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endif

{{-- ================================================== donor opps --}}
@if($u->isDonor() && $opportunities->isNotEmpty())
<div class="card border-0 shadow-sm rounded-3 mb-4">
    <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
        <h5 class="fw-bold mb-0"><i class="fas fa-bolt text-danger me-2"></i> Requests matching your blood group</h5>
        <a href="{{ route('requests.opportunities') }}" class="btn btn-outline-secondary btn-sm">View all</a>
    </div>
    <div class="card-body px-4 pb-4">
        <div class="row g-3">
            @foreach($opportunities as $req)
                <div class="col-md-6">
                    <div class="opportunity-card h-100">
                        <div class="d-flex justify-content-between">
                            <span class="blood-chip small">{{ $req->blood_group }}</span>
                            <span class="badge bg-{{ $req->urgencyColor() }}">{{ $req->urgencyLabel() }}</span>
                        </div>
                        <div class="fw-semibold mt-2">{{ $req->hospital?->name ?? $req->hospital_name ?? 'Hospital' }}</div>
                        <small class="text-muted d-block mb-2">{{ $req->code }} · {{ $req->units_needed }} unit(s)</small>
                        <a href="{{ route('requests.show', $req->id) }}" class="btn btn-outline-brand btn-sm w-100">View &amp; accept</a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endif

{{-- ================================================== my requests --}}
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-3 h-100">
            <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0"><i class="fas fa-file-medical text-danger me-2"></i> My requests</h5>
                <a href="{{ route('requests.mine') }}" class="btn btn-outline-secondary btn-sm">All</a>
            </div>
            <div class="card-body px-4 pb-4">
                @forelse($myRequests as $req)
                    <div class="d-flex flex-wrap align-items-center gap-2 border-bottom py-2">
                        <span class="blood-chip small">{{ $req->blood_group }}</span>
                        <div class="flex-grow-1">
                            <div class="fw-semibold small">{{ $req->code }} · {{ $req->patient_name ?? 'Patient' }}</div>
                            <small class="text-muted">{{ $req->hospital?->name ?? $req->hospital_name ?? 'Hospital not set' }}</small>
                        </div>
                        <span class="badge bg-{{ $req->statusColor() }}">{{ $req->statusLabel() }}</span>
                        <a href="{{ route('requests.show', $req->id) }}" class="btn btn-sm btn-outline-secondary"><i class="fas fa-eye"></i></a>
                    </div>
                @empty
                    <div class="text-center py-4 text-muted">
                        <i class="fas fa-inbox fa-2x mb-2 opacity-25"></i>
                        <p class="mb-1 small">No requests yet.</p>
                        <a href="{{ route('requests.create') }}" class="small fw-semibold text-danger">Raise a request</a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        @if($u->isDonor())
        <div class="card border-0 shadow-sm rounded-3 mb-4">
            <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0"><i class="fas fa-clock-rotate-left text-danger me-2"></i> My donations</h5>
                <a href="{{ route('donors.mydonations') }}" class="btn btn-outline-secondary btn-sm">All</a>
            </div>
            <div class="card-body px-4 pb-4">
                @forelse($myDonations as $d)
                    <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                        <div>
                            <span class="blood-chip small">{{ $d->blood_group }}</span>
                            <span class="small ms-1">{{ $d->units_donated }} unit(s)</span>
                        </div>
                        <small class="text-muted">{{ \Carbon\Carbon::parse($d->donation_date)->format('d M Y') }}</small>
                    </div>
                @empty
                    <p class="text-muted small mb-0">No donations yet — your first one will appear here.</p>
                @endforelse
            </div>
        </div>
        @endif

        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0"><i class="fas fa-bolt text-danger me-2"></i> Quick actions</h5>
            </div>
            <div class="card-body px-4 pb-4 d-grid gap-2">
                <a href="{{ route('requests.create') }}" class="btn btn-brand btn-sm"><i class="fas fa-droplet me-2"></i> Emergency blood request</a>
                <a href="{{ route('requests.index') }}" class="btn btn-outline-brand btn-sm"><i class="fas fa-list me-2"></i> All requests</a>
                <a href="{{ route('hospitals.index') }}" class="btn btn-outline-secondary btn-sm"><i class="fas fa-hospital me-2"></i> Hospital network</a>
                <a href="{{ route('map') }}" class="btn btn-outline-secondary btn-sm"><i class="fas fa-map-location-dot me-2"></i> Bangladesh map</a>
                @if($u->isDonor())
                    <a href="{{ route('donors.create') }}" class="btn btn-outline-secondary btn-sm"><i class="fas fa-user-edit me-2"></i> Update donor profile</a>
                @elseif(!$u->isAdmin())
                    <a href="{{ route('donors.create') }}" class="btn btn-outline-danger btn-sm"><i class="fas fa-hand-holding-heart me-2"></i> Become a donor</a>
                @endif
                @if($u->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-dark btn-sm"><i class="fas fa-shield-halved me-2"></i> Admin control room</a>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="mt-4">
    <h5 class="fw-bold mb-3"><i class="fas fa-tint text-danger me-2"></i> Recent requests on the network</h5>
    <div class="row g-3">
        @foreach($recentRequests as $req)
            <div class="col-md-6 col-xl-4">
                <a href="{{ route('requests.show', $req->id) }}" class="opportunity-card d-block h-100 text-decoration-none">
                    <div class="d-flex justify-content-between align-items-start">
                        <span class="blood-chip small">{{ $req->blood_group }}</span>
                        <span class="badge bg-{{ $req->statusColor() }}">{{ $req->statusLabel() }}</span>
                    </div>
                    <div class="fw-semibold mt-2 text-dark">{{ $req->hospital?->name ?? $req->hospital_name ?? 'Hospital not set' }}</div>
                    <small class="text-muted">{{ $req->code }} · {{ $req->units_needed }} unit(s) · {{ $req->created_at->diffForHumans() }}</small>
                </a>
            </div>
        @endforeach
    </div>
</div>

@include('shared.footer')
