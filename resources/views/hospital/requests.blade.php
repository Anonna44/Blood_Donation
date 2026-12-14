@include('shared.header', ['title' => 'Hospital Requests | ' . $hospital->name])

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <span class="section-eyebrow text-danger">Hospital portal</span>
        <h4 class="fw-bold mb-0">Requests at {{ $hospital->name }}</h4>
    </div>
    <a href="{{ route('hospital.dashboard') }}" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left me-1"></i> Back to portal</a>
</div>

<div class="card border-0 shadow-sm rounded-3">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="bg-light">
                <tr>
                    <th>Code</th><th>Blood</th><th>Patient</th><th>Donor</th>
                    <th>Appointment</th><th>Status</th><th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($requests as $req)
                <tr>
                    <td class="fw-semibold small">{{ $req->code }}</td>
                    <td><span class="blood-chip small">{{ $req->blood_group }}</span></td>
                    <td class="small">{{ $req->patient_name ?? '—' }}<div class="text-muted">{{ $req->units_needed }} unit(s)</div></td>
                    <td class="small">
                        {{ $req->assignedDonor?->user?->name ?? '—' }}
                        @if($req->donorUser()?->phone)<div class="text-muted">{{ $req->donorUser()->phone }}</div>@endif
                    </td>
                    <td class="small">{{ $req->appointment_at?->format('d M Y, g:i A') ?? '—' }}</td>
                    <td><span class="badge bg-{{ $req->statusColor() }}">{{ $req->statusLabel() }}</span></td>
                    <td class="text-end">
                        <a href="{{ route('requests.show', $req->id) }}" class="btn btn-sm btn-outline-secondary"><i class="fas fa-eye"></i></a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No requests for this hospital yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $requests->links() }}</div>

@include('shared.footer')
