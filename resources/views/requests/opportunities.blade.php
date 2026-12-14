@include('shared.header', ['title' => 'Donation Opportunities | Smart Blood Donor'])
@php($u = auth()->user())

<div class="portal-head mb-4">
    <div>
        <span class="section-eyebrow text-danger">Donor board</span>
        <h3 class="fw-bold mb-1">Requests that match you</h3>
        <p class="text-muted mb-0 small">
            Blood group <span class="blood-chip small">{{ $donor->blood_group }}</span>
            · {{ $donor->city ?? 'location not set' }}
            @if($donor->isEligible())
                <span class="badge bg-success ms-1">Eligible to donate</span>
            @else
                <span class="badge bg-secondary ms-1">Not eligible yet</span>
            @endif
        </p>
    </div>
    <a href="{{ route('donors.create') }}" class="btn btn-outline-secondary btn-sm"><i class="fas fa-user-edit me-1"></i> Edit profile</a>
</div>

@unless($donor->isEligible())
    <div class="alert alert-warning d-flex gap-2 align-items-start">
        <i class="fas fa-circle-info mt-1"></i>
        <div>
            <strong>56-day safety rule.</strong>
            @if($donor->eligibleAfter())
                আপনি আবার রক্ত দিতে পারবেন <strong>{{ $donor->eligibleAfter()->format('d M Y') }}</strong> থেকে।
            @else
                আপনার availability বন্ধ আছে — প্রোফাইল থেকে চালু করুন।
            @endif
        </div>
    </div>
@endunless

@if($myActive->isNotEmpty())
<div class="mb-4">
    <h5 class="fw-bold mb-3"><i class="fas fa-hand-holding-droplet text-danger me-2"></i> Your active commitment</h5>
    @foreach($myActive as $req)
    <div class="commit-card mb-3 {{ $req->status === 'donated' ? 'commit-done' : '' }}">
        <div class="d-flex flex-wrap align-items-center gap-3">
            <span class="blood-chip">{{ $req->blood_group }}</span>
            <div class="flex-grow-1">
                <div class="fw-bold">{{ $req->hospital?->name ?? $req->hospital_name ?? 'Hospital' }}</div>
                <small class="text-muted">
                    {{ $req->code }} · {{ $req->units_needed }} unit(s) ·
                    Appointment: {{ $req->appointment_at?->format('d M Y, g:i A') ?? 'TBA' }}
                </small>
            </div>
            <div class="text-end">
                <div class="small text-muted">Donation code</div>
                <div class="donation-code">{{ $req->donation_code ?? '—' }}</div>
            </div>
        </div>
        <div class="d-flex flex-wrap gap-2 mt-3">
            <a href="{{ route('requests.show', $req->id) }}" class="btn btn-brand btn-sm">
                <i class="fas fa-eye me-1"></i> Open request
            </a>
            @if($req->hospital?->phone)
                <a href="tel:{{ $req->hospital->phone }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-phone me-1"></i> Call hospital
                </a>
            @endif
            @if($req->status === 'donor_accepted')
                <form method="POST" action="{{ route('requests.decline', $req->id) }}" onsubmit="return confirm('Are you sure you cannot donate this time?')">
                    @csrf
                    <button class="btn btn-outline-danger btn-sm"><i class="fas fa-user-slash me-1"></i> I cannot make it</button>
                </form>
            @endif
        </div>
    </div>
    @endforeach
</div>
@endif

<h5 class="fw-bold mb-3 mt-4"><i class="fas fa-bolt text-danger me-2"></i> Open requests ({{ $requests->total() }})</h5>

<div class="row g-3">
    @forelse($requests as $req)
    <div class="col-lg-6">
        <div class="opportunity-card h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <span class="blood-chip">{{ $req->blood_group }}</span>
                    <span class="badge bg-{{ $req->urgencyColor() }} ms-1">{{ $req->urgencyLabel() }}</span>
                    @if($req->status === 'pending')<span class="badge bg-secondary ms-1">Open — no approval needed</span>@endif
                </div>
                <small class="text-muted text-end d-block">{{ $req->code }}<br>{{ $req->created_at->diffForHumans() }}</small>
            </div>
            <h5 class="fw-bold mt-3 mb-1">{{ $req->hospital?->name ?? $req->hospital_name ?? 'Hospital not set' }}</h5>
            <p class="text-muted small mb-3">
                <i class="fas fa-location-dot me-1"></i> {{ $req->hospital?->district ?? $req->hospital_address ?? 'Location not set' }}
                · {{ $req->units_needed }} unit(s)
                @if($req->required_by) · needed by {{ $req->required_by->format('d M') }} @endif
            </p>

            @if($donor->isEligible() && $req->status === 'approved')
                <form method="POST" action="{{ route('requests.claim', $req->id) }}" class="row g-2 align-items-end">
                    @csrf
                    <div class="col-sm-7">
                        <label class="form-label small fw-semibold mb-1">Preferred appointment</label>
                        <input type="datetime-local" name="appointment_at" class="form-control form-control-sm"
                               value="{{ now()->addDay()->setTime(10,0)->format('Y-m-d\TH:i') }}">
                    </div>
                    <div class="col-sm-5">
                        <button class="btn btn-brand btn-sm w-100"><i class="fas fa-hand-holding-heart me-1"></i> Accept</button>
                    </div>
                </form>
            @elseif(!$donor->isEligible())
                <button class="btn btn-secondary btn-sm" disabled><i class="fas fa-lock me-1"></i> Not eligible yet</button>
            @else
                <a href="{{ route('requests.show', $req->id) }}" class="btn btn-outline-brand btn-sm">View details</a>
            @endif
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-3 text-center py-5 text-muted">
            <i class="fas fa-inbox fa-3x mb-2 opacity-25"></i>
            <p class="mb-0">No matching open requests right now. We will notify you.</p>
        </div>
    </div>
    @endforelse
</div>

<div class="mt-4">{{ $requests->links() }}</div>

@include('shared.footer')
