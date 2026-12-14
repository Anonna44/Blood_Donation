@include('shared.header', ['title' => 'Admin Dashboard | Smart Blood Donor'])

<div class="alert alert-info py-2 px-3 mb-4 rounded-3 d-flex align-items-center gap-2">
    <i class="fas fa-shield-alt"></i>
    <div>
        <strong>Admin Panel</strong> — You have full access to manage donors, requests, and broadcast alerts.
        <span class="badge bg-danger ms-2">{{ auth()->user()->name }}</span>
    </div>
</div>

<div class="mb-4 d-flex gap-2 flex-wrap">
    <a href="{{ route('admin.stocks') }}" class="btn btn-outline-primary btn-sm"><i class="fas fa-warehouse me-1"></i> Blood Bank Stock</a>
    <a href="{{ route('admin.export.donors') }}" class="btn btn-outline-success btn-sm"><i class="fas fa-file-csv me-1"></i> Export Donors CSV</a>
    <a href="{{ route('admin.export.requests') }}" class="btn btn-outline-success btn-sm"><i class="fas fa-file-csv me-1"></i> Export Requests CSV</a>
    <a href="{{ route('admin.stats') }}" class="btn btn-outline-info btn-sm"><i class="fas fa-chart-line me-1"></i> Analytics</a>
    <a href="{{ route('admin.hospitals') }}" class="btn btn-outline-danger btn-sm"><i class="fas fa-hospital me-1"></i> Hospitals ({{ $stats['active_hospitals'] ?? 0 }})</a>
    <a href="{{ route('admin.requests', ['status' => 'pending']) }}" class="btn btn-outline-warning btn-sm"><i class="fas fa-inbox me-1"></i> Approvals ({{ $stats['pending_requests'] ?? 0 }})</a>
    <a href="{{ route('map') }}" class="btn btn-outline-secondary btn-sm"><i class="fas fa-map-location-dot me-1"></i> Network map</a>
</div>

<!-- Statistics Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-6 col-xl-3">
        <div class="card shadow-sm border-0 rounded-3 hover-card">
            <div class="card-body d-flex align-items-center gap-3 p-3">
                <div class="circle-icon bg-primary bg-op-10 rounded-3 d-flex align-items-center justify-content-center">
                    <i class="fas fa-users fa-lg text-primary"></i>
                </div>
                <div>
                    <div class="fw-bold fs-4">{{ $stats['total_users'] ?? 0 }}</div>
                    <div class="small text-muted">Total Users</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card shadow-sm border-0 rounded-3 hover-card">
            <div class="card-body d-flex align-items-center gap-3 p-3">
                <div class="circle-icon bg-info bg-op-10 rounded-3 d-flex align-items-center justify-content-center">
                    <i class="fas fa-user-md fa-lg text-info"></i>
                </div>
                <div>
                    <div class="fw-bold fs-4">{{ $stats['total_donors'] ?? 0 }}</div>
                    <div class="small text-muted">Total Donors</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card shadow-sm border-0 rounded-3 hover-card">
            <div class="card-body d-flex align-items-center gap-3 p-3">
                <div class="circle-icon bg-success bg-op-10 rounded-3 d-flex align-items-center justify-content-center">
                    <i class="fas fa-check-circle fa-lg text-success"></i>
                </div>
                <div>
                    <div class="fw-bold fs-4">{{ $stats['available_donors'] ?? 0 }}</div>
                    <div class="small text-muted">Available Now</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card shadow-sm border-0 rounded-3 hover-card">
            <div class="card-body d-flex align-items-center gap-3 p-3">
                <div class="circle-icon bg-warning bg-op-10 rounded-3 d-flex align-items-center justify-content-center">
                    <i class="fas fa-tint fa-lg text-warning"></i>
                </div>
                <div>
                    <div class="fw-bold fs-4">{{ $stats['pending_requests'] ?? 0 }}</div>
                    <div class="small text-muted">Pending Requests</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6 col-xl-3">
        <div class="card shadow-sm border-0 rounded-3 hover-card">
            <div class="card-body d-flex align-items-center gap-3 p-3">
                <div class="circle-icon bg-success bg-op-10 rounded-3 d-flex align-items-center justify-content-center">
                    <i class="fas fa-heart fa-lg text-success"></i>
                </div>
                <div>
                    <div class="fw-bold fs-4">{{ $stats['approved_requests'] ?? 0 }}</div>
                    <div class="small text-muted">Approved</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card shadow-sm border-0 rounded-3 hover-card">
            <div class="card-body d-flex align-items-center gap-3 p-3">
                <div class="circle-icon bg-danger bg-op-10 rounded-3 d-flex align-items-center justify-content-center">
                    <i class="fas fa-times fa-lg text-danger"></i>
                </div>
                <div>
                    <div class="fw-bold fs-4">{{ $stats['rejected_requests'] ?? 0 }}</div>
                    <div class="small text-muted">Rejected</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card shadow-sm border-0 rounded-3 hover-card">
            <div class="card-body d-flex align-items-center gap-3 p-3">
                <div class="circle-icon bg-primary bg-op-10 rounded-3 d-flex align-items-center justify-content-center">
                    <i class="fas fa-redo fa-lg text-primary"></i>
                </div>
                <div>
                    <div class="fw-bold fs-4">{{ $stats['fulfilled_requests'] ?? 0 }}</div>
                    <div class="small text-muted">Fulfilled</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card shadow-sm border-0 rounded-3 hover-card">
            <div class="card-body d-flex align-items-center gap-3 p-3">
                <div class="circle-icon bg-danger bg-op-10 rounded-3 d-flex align-items-center justify-content-center">
                    <i class="fas fa-tint fa-lg text-danger"></i>
                </div>
                <div>
                    <div class="fw-bold fs-4">{{ $stats['total_blood_collected'] ?? 0 }}</div>
                    <div class="small text-muted">Units Collected</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Recent Requests -->
    <div class="col-lg-8">
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-header bg-white border-0 pt-4 px-4 d-flex align-items-center justify-content-between">
                <h5 class="fw-bold mb-0">
                    <i class="fas fa-tint text-danger me-2"></i> Recent Blood Requests
                </h5>
                <a href="{{ route('admin.requests') }}" class="btn btn-outline-danger btn-sm">
                    View All <i class="fas fa-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="card-body px-4 pb-4">
                @if(isset($recentActivity['requests']) && $recentActivity['requests']->isNotEmpty())
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="bg-light">
                            <tr>
                                <th>Status</th>
                                <th>Blood</th>
                                <th>Patient</th>
                                <th>Hospital</th>
                                <th>Requester</th>
                                <th>Assigned</th>
                                <th>Submitted</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentActivity['requests'] as $req)
                            <tr>
                                <td>
                                    @php $sc = match($req->status) { 'pending' => 'warning', 'approved' => 'info', 'fulfilled' => 'success', 'rejected' => 'danger', default => 'secondary' }; @endphp
                                    <span class="badge bg-{{ $sc }} px-2 py-1">{{ \App\Models\BloodRequest::getStatusLabel($req->status) }}</span>
                                </td>
                                <td>
                                    <span class="badge badge-blood-{{ $req->blood_group }} px-2">{{ $req->blood_group }}</span>
                                    <small class="text-muted">{{ $req->units_needed }}u</small>
                                </td>
                                <td class="fw-semibold">{{ $req->patient_name ?? 'N/A' }}</td>
                                <td class="small">{{ $req->hospital_name ?? '—' }}</td>
                                <td class="small">{{ $req->requester->name }}</td>
                                <td>
                                    @if($req->assigned_donor_id)
                                        <span class="badge bg-success px-2 py-1">
                                            <i class="fas fa-user-md"></i>
                                            {{ $req->assignedDonor->user->name ?? 'N/A' }}
                                        </span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td class="small text-muted">{{ \Carbon\Carbon::parse($req->created_at)->format('M d, g:i A') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-4 text-muted">
                    <i class="fas fa-inbox fa-2x mb-2 opacity-25"></i>
                    <p class="mb-0">No requests yet.</p>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="col-lg-4">
        <div class="card shadow-sm border-0 rounded-3 h-100">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0">
                    <i class="fas fa-chart-pie text-danger me-2"></i> Blood Group Distribution
                </h5>
            </div>
            <div class="card-body px-4 pb-4">
                <div class="d-flex flex-column gap-2">
                    @foreach(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $bg)
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="badge badge-blood-{{ $bg }} px-2">{{ $bg }}</span>
                            <span class="fw-semibold small">{{ $stats['blood_by_group'][$bg] ?? 0 }}</span>
                        </div>
                        <div class="progress rounded-0 height-6">
                            <div class="progress-bar badge-blood-{{ $bg }} text-white" style="width: {{ $stats['total_donors'] ? (($stats['blood_by_group'][$bg] ?? 0) / $stats['total_donors'] * 100) : 0 }}%"></div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Alerts -->
        <div class="card shadow-sm border-0 rounded-3 mt-4">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0">
                    <i class="fas fa-bell text-danger me-2"></i> Active Alerts
                </h5>
            </div>
            <div class="card-body px-4 pb-4">
                @if(isset($recentActivity['alerts']) && $recentActivity['alerts']->isNotEmpty())
                @foreach($recentActivity['alerts'] as $alert)
                <div class="alert alert-{{ $alert->type === 'emergency' ? 'danger' : ($alert->type === 'broadcast' ? 'warning' : 'info') }} py-2 px-3 rounded-2 mb-2 border-0 small">
                    <div class="d-flex justify-content-between">
                        <strong>{{ $alert->title }}</strong>
                        <span class="badge bg-{{ $alert->type === 'emergency' ? 'danger' : ($alert->type === 'broadcast' ? 'warning' : 'info') }} px-2 py-0">{{ $alert->type }}</span>
                    </div>
                    <div class="text-muted">{{ Str::limit($alert->message, 80) }}</div>
                </div>
                @endforeach
                @else
                <div class="text-center py-3 text-muted small">
                    <i class="fas fa-bell-slash fa-2x mb-1 opacity-25"></i>
                    <p>No active alerts</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

@include('shared.footer')
