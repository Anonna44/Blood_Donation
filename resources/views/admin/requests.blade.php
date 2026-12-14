@include('shared.header', ['title' => 'Manage Requests | Admin | Smart Blood Donor'])

<div class="card shadow-sm border-0 rounded-3 mb-4">
    <div class="card-body px-4 py-3 d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div>
            <h4 class="fw-bold mb-1">
                <i class="fas fa-tint text-danger me-2"></i> Manage Blood Requests
            </h4>
            <p class="text-muted mb-0 small">Review, approve, reject, and monitor all blood requests</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-home"></i> Dashboard
            </a>
            <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#broadcastModal">
                <i class="fas fa-broadcast-tower"></i> Broadcast Alert
            </button>
        </div>
    </div>
</div>

<!-- Status overview badges -->
<div class="row g-2 mb-4">
    @php
        $colors = ['pending' => 'warning', 'approved' => 'info', 'fulfilled' => 'success', 'rejected' => 'danger'];
    @endphp
    @foreach($statusStats as $stat)
    <div class="col-6 col-md-3">
        <div class="card shadow-sm border-0 rounded-3 text-center p-2">
            <span class="badge bg-{{ $colors[$stat->status] }} px-3 py-1 d-inline-block mb-2">{{ strtoupper($stat->status) }}</span>
            <div class="fw-bold fs-3">{{ $stat->count }}</div>
            <div class="text-muted small">requests</div>
        </div>
    </div>
    @endforeach
</div>

<div class="card shadow-sm border-0 rounded-3">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="bg-light">
                    <tr>
                        <th>Status</th>
                        <th>Blood</th>
                        <th>Patient</th>
                        <th>Reason</th>
                        <th>Hospital</th>
                        <th>Requester</th>
                        <th>Assigned Donor</th>
                        <th>Approved</th>
                        <th>Submitted</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($requests as $req)
                    <tr class="rounded-2 border-0">
                        <td>
                            @php $sc = match($req->status) { 'pending' => 'warning', 'approved' => 'info', 'fulfilled' => 'success', 'rejected' => 'danger', default => 'secondary' }; @endphp
                            <span class="badge bg-{{ $sc }} px-2 py-1">{{ \App\Models\BloodRequest::getStatusLabel($req->status) }}</span>
                        </td>
                        <td>
                            <span class="badge badge-blood-{{ $req->blood_group }} px-2">{{ $req->blood_group }}</span>
                            <small class="text-muted">{{ $req->units_needed }}u</small>
                        </td>
                        <td class="fw-semibold">{{ $req->patient_name ?? 'N/A' }}</td>
                        <td class="small text-muted text-truncate" style="max-width:150px;" title="{{ $req->reason }}">{{ $req->reason ?? '—' }}</td>
                        <td class="small text-truncate" style="max-width:150px;" title="{{ $req->hospital_name }}">{{ $req->hospital_name ?? '—' }}</td>
                        <td class="small">
                            {{ $req->requester->name }}
                            <small class="text-muted d-block">{{ $req->requester->email }}</small>
                        </td>
                        <td>
                            @if($req->assigned_donor_id)
                                <span class="badge badge-blood-{{ $req->assignedDonor->blood_group ?? 'O+' }} px-2 py-1 text-truncate" style="max-width:140px;">
                                    {{ $req->assignedDonor->user->name }}
                                </span>
                            @else
                                <span class="text-muted">Unassigned</span>
                            @endif
                        </td>
                        <td class="text-nowrap">
                            @if($req->approved_by)
                                {{ $req->approvedBy->name }}
                                <small class="text-muted d-block">
                                    {{ $req->responded_at ? \Carbon\Carbon::parse($req->responded_at)->format('M d, g:i A') : '' }}
                                </small>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td class="small text-muted text-nowrap">{{ \Carbon\Carbon::parse($req->created_at)->format('M d, Y g:i A') }}</td>
                        <td>
                            <div class="btn-group btn-group-sm w-100">
                                <a href="{{ route('requests.show', $req->id) }}" class="btn btn-outline-primary w-25">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @if($req->status === 'pending')
                                    <form method="POST" action="{{ route('requests.approve', $req->id) }}" class="d-inline w-25">
                                        @csrf
                                        <button type="submit" class="btn btn-success w-100"><i class="fas fa-check"></i></button>
                                    </form>
                                    <form method="POST" action="{{ route('requests.reject', $req->id) }}" class="d-inline w-25">
                                        @csrf
                                        <button type="submit" class="btn btn-danger w-100"><i class="fas fa-times"></i></button>
                                    </form>
                                @endif
                                <form method="POST" action="{{ route('admin.request.delete', $req->id) }}" class="d-inline w-25">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-dark w-100" onclick="return confirm('Delete this request?')"><i class="fas fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="text-center py-5 text-muted">
                            <i class="fas fa-inbox fa-3x mb-2 opacity-25"></i>
                            <p class="mb-0">No blood requests to manage.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($requests->hasPages())
    <div class="card-footer bg-white d-flex justify-content-center py-3">
        {{ $requests->links() }}
    </div>
    @endif
</div>

<!-- Broadcast Modal -->
<div class="modal fade" id="broadcastModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h5 class="modal-title text-white">
                    <i class="fas fa-broadcast-tower"></i> Broadcast Alert
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('admin.broadcast') }}">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="title" class="form-label fw-semibold">Alert Title *</label>
                        <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" placeholder="e.g. Emergency Blood Need - O+ Donors Required" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="message" class="form-label fw-semibold">Alert Message *</label>
                        <textarea name="message" id="message" class="form-control @error('message') is-invalid @enderror" rows="3" placeholder="Details about the emergency or broadcast message" required></textarea>
                        @error('message')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="type" class="form-label fw-semibold">Alert Type *</label>
                        <select name="type" id="type" class="form-select" required>
                            <option value="emergency">Emergency — Critical blood need</option>
                            <option value="broadcast">Broadcast — General announcement</option>
                            <option value="info">Info — Informational</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="expires_at" class="form-label fw-semibold">Expires At (Optional)</label>
                        <input type="datetime-local" name="expires_at" id="expires_at" class="form-control">
                        <small class="text-muted">Alert will automatically deactivate after this time</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-broadcast-tower me-2"></i> Broadcast
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@include('shared.footer')
