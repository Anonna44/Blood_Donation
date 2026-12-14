@include('shared.header', ['title' => 'Manage Donors | Admin | Smart Blood Donor'])

<div class="card shadow-sm border-0 rounded-3 mb-4">
    <div class="card-body px-4 py-3 d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div>
            <h4 class="fw-bold mb-1">
                <i class="fas fa-user-md text-danger me-2"></i> Manage Donors
            </h4>
            <p class="text-muted mb-0 small">{{ $donors->total() }} total donors | {{ $bloodGroupStats->sum('count') }} blood group registrations</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-home"></i> Dashboard
            </a>
        </div>
    </div>
</div>

<!-- Blood Group Stats -->
<div class="row g-3 mb-4">
    @foreach($bloodGroupStats as $stat)
    <div class="col-6 col-md-4 col-lg-2">
        <div class="card shadow-sm border-0 rounded-3 text-center p-2 hover-card">
            <div class="badge badge-blood-{{ $stat->blood_group }} fs-4 px-3">{{ $stat->blood_group }}</div>
            <div class="fw-bold fs-3 mt-1">{{ $stat->count }}</div>
            <div class="small text-muted">donors</div>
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
                        <th>Donor</th>
                        <th>Blood</th>
                        <th>Location</th>
                        <th>Status</th>
                        <th>Last Donation</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($donors as $donor)
                    <tr class="rounded-2 border-0">
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="circle-icon bg-light rounded-circle d-flex align-items-center justify-content-center text-primary" style="width:36px;height:36px;">
                                    <i class="fas fa-user fa-md"></i>
                                </div>
                                <div>
                                    <div class="fw-semibold">{{ $donor->user->name }}</div>
                                    <small class="text-muted">{{ $donor->user->email }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge badge-blood-{{ $donor->blood_group }} px-3">{{ $donor->blood_group }}</span>
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $donor->city ?? 'No city' }}</div>
                            @if($donor->state)
                                <small class="text-muted">{{ $donor->state }}</small>
                            @endif
                        </td>
                        <td>
                            @if($donor->is_available)
                                <span class="badge bg-success px-2 py-1 d-flex align-items-center gap-1">
                                    <span class="badge-dot bg-success"></span> Available
                                </span>
                            @else
                                <span class="badge bg-secondary px-2 py-1 d-flex align-items-center gap-1">
                                    <span class="badge-dot bg-secondary"></span> Unavailable
                                </span>
                            @endif
                        </td>
                        <td>
                            @if($donor->last_donation_date)
                                {{ \Carbon\Carbon::parse($donor->last_donation_date)->format('M d, Y') }}
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm w-100">
                                <a href="{{ route('donors.show', $donor->id) }}" class="btn btn-outline-primary w-25">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.donor.delete', $donor->id) }}" class="d-inline w-25">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-danger w-100" onclick="return confirm('Delete this donor record?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="fas fa-users fa-3x mb-2 opacity-25"></i>
                            <p class="mb-0">No donors registered yet.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($donors->hasPages())
    <div class="card-footer bg-white d-flex justify-content-center py-3">
        {{ $donors->links() }}
    </div>
    @endif
</div>

@include('shared.footer')
