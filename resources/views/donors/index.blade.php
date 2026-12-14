@include('shared.header', ['title' => 'Blood Donors | Smart Blood Donor'])

<div class="card shadow-sm border-0 rounded-3 mb-4">
    <div class="card-body px-4 py-3 d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div>
            <h4 class="fw-bold mb-1">
                <i class="fas fa-user-md text-danger me-2"></i> Registered Blood Donors
            </h4>
            <p class="text-muted mb-0 small">{{ $totalDonors }} donors registered | {{ $availableDonors }} currently available</p>
        </div>
        <a href="{{ route('requests.create') }}" class="btn btn-danger">
            <i class="fas fa-tint me-2"></i> Emergency Request
        </a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-md-6 col-lg-3">
        <a href="{{ route('donors.search', ['blood_group' => 'A+']) }}" class="card border-0 rounded-3 text-decoration-none text-dark hover-card h-100">
            <div class="card-body">
                <div class="badge badge-blood-A+ fs-4 mb-2">A+</div>
                <div class="fw-semibold fs-5">A Positive</div>
                <small class="text-muted">2nd most common</small>
            </div>
        </a>
    </div>
    <div class="col-12 col-md-6 col-lg-3">
        <a href="{{ route('donors.search', ['blood_group' => 'A-']) }}" class="card border-0 rounded-3 text-decoration-none text-dark hover-card h-100">
            <div class="card-body">
                <div class="badge badge-blood-A- fs-4 mb-2">A-</div>
                <div class="fw-semibold fs-5">A Negative</div>
                <small class="text-muted">Rare group</small>
            </div>
        </a>
    </div>
    <div class="col-12 col-md-6 col-lg-3">
        <a href="{{ route('donors.search', ['blood_group' => 'B+']) }}" class="card border-0 rounded-3 text-decoration-none text-dark hover-card h-100">
            <div class="card-body">
                <div class="badge badge-blood-B+ fs-4 mb-2">B+</div>
                <div class="fw-semibold fs-5">B Positive</div>
                <small class="text-muted">Common in Asia</small>
            </div>
        </a>
    </div>
    <div class="col-12 col-md-6 col-lg-3">
        <a href="{{ route('donors.search', ['blood_group' => 'B-']) }}" class="card border-0 rounded-3 text-decoration-none text-dark hover-card h-100">
            <div class="card-body">
                <div class="badge badge-blood-B- fs-4 mb-2">B-</div>
                <div class="fw-semibold fs-5">B Negative</div>
                <small class="text-muted">Very rare</small>
            </div>
        </a>
    </div>
    <div class="col-12 col-md-6 col-lg-3">
        <a href="{{ route('donors.search', ['blood_group' => 'AB+']) }}" class="card border-0 rounded-3 text-decoration-none text-dark hover-card h-100">
            <div class="card-body">
                <div class="badge badge-blood-AB+ fs-4 mb-2">AB+</div>
                <div class="fw-semibold fs-5">AB Positive</div>
                <small class="text-muted">Universal recipient</small>
            </div>
        </a>
    </div>
    <div class="col-12 col-md-6 col-lg-3">
        <a href="{{ route('donors.search', ['blood_group' => 'AB-']) }}" class="card border-0 rounded-3 text-decoration-none text-dark hover-card h-100">
            <div class="card-body">
                <div class="badge badge-blood-AB- fs-4 mb-2">AB-</div>
                <div class="fw-semibold fs-5">AB Negative</div>
                <small class="text-muted">Universal plasma</small>
            </div>
        </a>
    </div>
    <div class="col-12 col-md-6 col-lg-3">
        <a href="{{ route('donors.search', ['blood_group' => 'O+']) }}" class="card border-0 rounded-3 text-decoration-none text-dark hover-card h-100">
            <div class="card-body">
                <div class="badge badge-blood-O+ fs-4 mb-2">O+</div>
                <div class="fw-semibold fs-5">O Positive</div>
                <small class="text-muted">Most common</small>
            </div>
        </a>
    </div>
    <div class="col-12 col-md-6 col-lg-3">
        <a href="{{ route('donors.search', ['blood_group' => 'O-']) }}" class="card border-0 rounded-3 text-decoration-none text-dark hover-card h-100">
            <div class="card-body">
                <div class="badge badge-blood-O- fs-4 mb-2">O-</div>
                <div class="fw-semibold fs-5">O Negative</div>
                <small class="text-muted">Universal donor</small>
            </div>
        </a>
    </div>
</div>

<div class="card shadow-sm border-0 rounded-3">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="bg-light">
                    <tr>
                        <th>Donor</th>
                        <th>Blood Group</th>
                        <th>Location</th>
                        <th>Availability</th>
                        <th>Last Donation</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($donors as $donor)
                    <tr class="rounded-2 border-0">
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="circle-icon bg-light rounded-circle d-flex align-items-center justify-content-center text-danger" style="width:40px;height:40px;">
                                    <i class="fas fa-user fa-lg"></i>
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
                            <div class="fw-semibold">{{ $donor->city ?? 'No city listed' }}</div>
                            <small class="text-muted">{{ $donor->state ?? '' }}</small>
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
                            <div class="btn-group btn-group-sm w-100" role="group">
                                <a href="{{ route('donors.show', $donor->id) }}" class="btn btn-outline-primary w-25">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @auth
                                    @if(request()->user()->isAdmin() || $donor->user_id === request()->user()->id)
                                        <button class="btn {{ $donor->is_available ? 'btn-success' : 'btn-outline-secondary' }} w-25 toggle-donor"
                                            data-donor-id="{{ $donor->id }}"
                                            data-available="{{ $donor->is_available ? 0 : 1 }}"
                                            title="{{ $donor->is_available ? 'Available for donation — click to mark unavailable' : 'Unavailable — click to mark available' }}">
                                            <i class="fas fa-{{ $donor->is_available ? 'toggle-on' : 'toggle-off' }}"></i>
                                        </button>
                                    @endif
                                @endauth
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="fas fa-users fa-3x mb-2 opacity-25"></i>
                            <p class="mb-0">No donors registered yet. Be the first!</p>
                            <a href="{{ route('register') }}" class="text-danger fw-semibold">Register as a donor</a>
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

@push('scripts')
<script>
$(document).ready(function() {
    $('.toggle-donor').on('click', function() {
        const donorId = $(this).data('donor-id');
        const available = $(this).data('available');

        $.post('{{ route('donors.toggle', ':id') }}'.replace(':id', donorId), {
            _token: '{{ csrf_token() }}',
            is_available: available
        }, function(response) {
            location.reload();
        }).fail(function() {
            alert('Error updating availability. Please try again.');
        });
    });
});
</script>
@endpush

@include('shared.footer')
