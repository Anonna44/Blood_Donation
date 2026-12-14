@include('shared.header', ['title' => 'Blood Requests | Smart Blood Donor'])
@php($u = auth()->user())

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <span class="section-eyebrow text-danger">{{ $u->isAdmin() ? 'Control room' : ($u->isHospital() ? 'Hospital' : 'My activity') }}</span>
        <h3 class="fw-bold mb-0">Blood requests</h3>
    </div>
    <div class="d-flex gap-2">
        @if($u->isDonor())
            <a href="{{ route('requests.opportunities') }}" class="btn btn-outline-brand btn-sm"><i class="fas fa-bolt me-1"></i> Opportunities</a>
        @endif
        <a href="{{ route('requests.create') }}" class="btn btn-brand btn-sm"><i class="fas fa-plus me-1"></i> New request</a>
    </div>
</div>

<div class="row g-2 mb-4">
    @foreach(['pending' => 'Received', 'approved' => 'Approved', 'donor_accepted' => 'Donor confirmed', 'donated' => 'Awaiting confirm', 'fulfilled' => 'Completed'] as $key => $label)
        <div class="col-6 col-md-4 col-xl">
            <div class="mini-stat">
                <div class="mini-stat-value">{{ $counts[$key] ?? 0 }}</div>
                <div class="mini-stat-label">{{ $label }}</div>
            </div>
        </div>
    @endforeach
</div>

<div class="card border-0 shadow-sm rounded-3">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="bg-light">
                <tr>
                    <th>Code</th><th>Blood</th><th>Patient</th><th>Hospital</th>
                    <th>Donor</th><th>Status</th><th>Updated</th><th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($requests as $req)
                <tr>
                    <td class="fw-semibold small">{{ $req->code }}</td>
                    <td><span class="blood-chip small">{{ $req->blood_group }}</span><div class="text-muted" style="font-size:.7rem">{{ $req->units_needed }} unit(s)</div></td>
                    <td class="small">{{ $req->patient_name ?? '—' }}</td>
                    <td class="small">{{ $req->hospital?->name ?? $req->hospital_name ?? '—' }}</td>
                    <td class="small">{{ $req->assignedDonor?->user?->name ?? '—' }}</td>
                    <td><span class="badge bg-{{ $req->statusColor() }}">{{ $req->statusLabel() }}</span></td>
                    <td class="small text-muted">{{ $req->updated_at->diffForHumans() }}</td>
                    <td class="text-end">
                        <a href="{{ route('requests.show', $req->id) }}" class="btn btn-sm btn-outline-secondary"><i class="fas fa-eye"></i></a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted py-4">No requests yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $requests->links() }}</div>

@include('shared.footer')
