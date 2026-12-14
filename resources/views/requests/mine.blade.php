@include('shared.header', ['title' => 'My Blood Requests | Smart Blood Donor'])

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <span class="section-eyebrow text-danger">Tracking</span>
        <h3 class="fw-bold mb-0">My blood requests</h3>
        <p class="text-muted small mb-0">Share your tracking code with family — anyone with the code can follow the status.</p>
    </div>
    <a href="{{ route('requests.create') }}" class="btn btn-brand btn-sm"><i class="fas fa-plus me-1"></i> New request</a>
</div>

@forelse($requests as $req)
<div class="track-card mb-3">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="request-code">{{ $req->code }}</span>
                <span class="badge bg-{{ $req->statusColor() }}">{{ $req->statusLabel() }}</span>
            </div>
            <h6 class="fw-bold mb-1">
                <span class="blood-chip small">{{ $req->blood_group }}</span>
                {{ $req->units_needed }} unit(s) · {{ $req->hospital?->name ?? $req->hospital_name ?? 'Hospital not set' }}
            </h6>
            <small class="text-muted">
                {{ $req->patient_name ?? 'Patient' }} · submitted {{ $req->created_at->format('d M Y') }}
                @if($req->appointment_at) · appointment {{ $req->appointment_at->format('d M, g:i A') }} @endif
            </small>
        </div>
        <div class="d-flex gap-2">
            @if($req->status === 'fulfilled')
                <a href="{{ route('requests.certificate', $req->id) }}" class="btn btn-outline-success btn-sm"><i class="fas fa-award me-1"></i> Certificate</a>
            @endif
            <a href="{{ route('requests.show', $req->id) }}" class="btn btn-brand btn-sm"><i class="fas fa-eye me-1"></i> Track</a>
        </div>
    </div>

    <div class="mini-progress mt-3">
        @foreach($req->progressSteps() as $step)
            <div class="mini-progress-step {{ $step['state'] }}">
                <span class="dot"></span>
                <span class="label">{{ $step['label'] }}</span>
            </div>
        @endforeach
    </div>
</div>
@empty
<div class="card border-0 shadow-sm rounded-3 text-center py-5 text-muted">
    <i class="fas fa-file-medical fa-3x mb-2 opacity-25"></i>
    <p class="mb-2">You have not created any request yet.</p>
    <a href="{{ route('requests.create') }}" class="btn btn-brand btn-sm mx-auto" style="width:max-content">Request blood</a>
</div>
@endforelse

<div class="mt-3">{{ $requests->links() }}</div>

@include('shared.footer')
