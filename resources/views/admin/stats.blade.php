@include('shared.header', ['title' => 'Statistics | Admin | Smart Blood Donor'])

<div class="card shadow-sm border-0 rounded-3 mb-4">
    <div class="card-body px-4 py-3 d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div>
            <h4 class="fw-bold mb-1">
                <i class="fas fa-chart-bar text-danger me-2"></i> System Statistics
            </h4>
            <p class="text-muted mb-0 small">Comprehensive analytics and insights</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-home"></i> Dashboard
            </a>
        </div>
    </div>
</div>

<div class="row g-4 mb-2">
    <div class="col-lg-6">
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Donors by Blood Group (Chart)</h6>
                <canvas id="bgChart" height="180"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-body">
                <h6 class="fw-bold mb-3">30-Day Donations (Chart)</h6>
                <canvas id="dailyChart" height="180"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">

    <!-- Blood Group Donor Stats -->
    <div class="col-lg-6">
        <div class="card shadow-sm border-0 rounded-3 h-100">
            <div class="card-header bg-white border-0 pt-4 px-4 d-flex align-items-center justify-content-between">
                <h5 class="fw-bold mb-0">
                    <i class="fas fa-tint text-danger me-2"></i> Donors by Blood Group
                </h5>
            </div>
            <div class="card-body px-4 pb-4">
                <div class="d-flex flex-column gap-3">
                    @foreach($bloodGroupStats as $stat)
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="badge badge-blood-{{ $stat->blood_group }} px-2">{{ $stat->blood_group }}</span>
                            <div class="d-flex align-items-center gap-2">
                                <span class="fw-semibold">{{ $stat->donor_count }}</span>
                                <span class="text-muted small">donor(s)</span>
                            </div>
                        </div>
                        <div class="progress rounded-0 height-8">
                            <div class="progress-bar badge-blood-{{ $stat->blood_group }} text-white" style="width: {{ $bloodGroupStats->sum('donor_count') ? ($stat->donor_count / $bloodGroupStats->sum('donor_count') * 100) : 0 }}%"></div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Blood Request Stats by Group -->
    <div class="col-lg-6">
        <div class="card shadow-sm border-0 rounded-3 h-100">
            <div class="card-header bg-white border-0 pt-4 px-4 d-flex align-items-center justify-content-between">
                <h5 class="fw-bold mb-0">
                    <i class="fas fa-droplet text-danger me-2"></i> Requests by Blood Group
                </h5>
            </div>
            <div class="card-body px-4 pb-4">
                <div class="d-flex flex-column gap-2">
                    @foreach($requestStats as $stat)
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="badge badge-blood-{{ $stat->blood_group }} px-2">{{ $stat->blood_group }}</span>
                        <div class="d-flex align-items-center gap-3">
                            <span class="fw-semibold">{{ $stat->request_count }}</span>
                            <span class="text-muted small">requests</span>
                            <span class="text-info small">({{ $stat->total_units ?? 0 }} units)</span>
                        </div>
                    </div>
                    @endforeach
                    @if($requestStats->isEmpty())
                    <div class="text-muted text-center py-3">No request data available.</div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Top Donors -->
    <div class="col-lg-6">
        <div class="card shadow-sm border-0 rounded-3 h-100">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0">
                    <i class="fas fa-crown text-danger me-2"></i> Top Donors
                </h5>
            </div>
            <div class="card-body px-4 pb-4">
                @if($topDonors->isNotEmpty())
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Donor</th>
                            <th>Blood</th>
                            <th>Donations</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($topDonors as $index => $donor)
                        <tr class="rounded-2 border-0">
                            <td class="text-muted text-center">{{ $loop->iteration }}</td>
                            <td class="fw-semibold">{{ $donor->user->name }}</td>
                            <td><span class="badge badge-blood-{{ $donor->blood_group }} px-2">{{ $donor->blood_group }}</span></td>
                            <td>
                                <span class="badge {{ $donor->donations_count >= 5 ? 'bg-danger' : ($donor->donations_count >= 3 ? 'bg-warning text-dark' : 'bg-success') }} px-2 py-1">
                                    {{ $donor->donations_count }} donation(s)
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="text-muted text-center py-4">
                    <i class="fas fa-trophy fa-2x mb-2 opacity-25"></i>
                    <p class="mb-0">No donation records yet.</p>
                </div>
            @endif
            </div>
        </div>
    </div>

    <!-- Daily Donation Activity -->
    <div class="col-lg-6">
        <div class="card shadow-sm border-0 rounded-3 h-100">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0">
                    <i class="fas fa-chart-line text-danger me-2"></i> 30-Day Donation Activity
                </h5>
            </div>
            <div class="card-body px-4 pb-4">
                @if($dailyDonations->isNotEmpty())
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Donations</th>
                                <th>Units</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($dailyDonations as $activity)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($activity->date)->format('M d, Y') }}</td>
                                <td class="fw-semibold">{{ $activity->donations }}</td>
                                <td class="text-info">{{ $activity->units }} units</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-muted text-center py-4">
                    <i class="fas fa-calendar fa-2x mb-2 opacity-25"></i>
                    <p class="mb-0">No donation activity in the last 30 days.</p>
                </div>
                @endif
            </div>
        </div>
    </div>

</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(function(){
    const bgLabels = {!! json_encode($bloodGroupStats->pluck('blood_group')) !!};
    const bgData = {!! json_encode($bloodGroupStats->pluck('donor_count')) !!};
    const bgColors = ['#dc3545','#e74c3c','#fd7e14','#f39c12','#6f42c1','#8e44ad','#198754','#27ae60'];
    new Chart(document.getElementById('bgChart'), {
        type: 'bar',
        data: { labels: bgLabels, datasets: [{ label: 'Donors', data: bgData, backgroundColor: bgColors }] },
        options: { responsive: true, plugins: { legend: { display: false } } }
    });

    const dailyLabels = {!! json_encode($dailyDonations->pluck('date')) !!};
    const dailyData = {!! json_encode($dailyDonations->pluck('donations')) !!};
    new Chart(document.getElementById('dailyChart'), {
        type: 'line',
        data: { labels: dailyLabels, datasets: [{ label: 'Donations', data: dailyData, borderColor: '#dc3545', backgroundColor: 'rgba(220,53,69,0.1)', fill: true, tension: 0.3 }] },
        options: { responsive: true, plugins: { legend: { display: false } } }
    });
})();
</script>
@endpush

@include('shared.footer')
