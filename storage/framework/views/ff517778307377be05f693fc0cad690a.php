<?php echo $__env->make('shared.header', ['title' => 'Statistics | Admin | Smart Blood Donor'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<div class="card shadow-sm border-0 rounded-3 mb-4">
    <div class="card-body px-4 py-3 d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div>
            <h4 class="fw-bold mb-1">
                <i class="fas fa-chart-bar text-danger me-2"></i> System Statistics
            </h4>
            <p class="text-muted mb-0 small">Comprehensive analytics and insights</p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?php echo e(route('admin.dashboard')); ?>" class="btn btn-outline-secondary btn-sm">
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
                    <?php $__currentLoopData = $bloodGroupStats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="badge badge-blood-<?php echo e($stat->blood_group); ?> px-2"><?php echo e($stat->blood_group); ?></span>
                            <div class="d-flex align-items-center gap-2">
                                <span class="fw-semibold"><?php echo e($stat->donor_count); ?></span>
                                <span class="text-muted small">donor(s)</span>
                            </div>
                        </div>
                        <div class="progress rounded-0 height-8">
                            <div class="progress-bar badge-blood-<?php echo e($stat->blood_group); ?> text-white" style="width: <?php echo e($bloodGroupStats->sum('donor_count') ? ($stat->donor_count / $bloodGroupStats->sum('donor_count') * 100) : 0); ?>%"></div>
                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
                    <?php $__currentLoopData = $requestStats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="badge badge-blood-<?php echo e($stat->blood_group); ?> px-2"><?php echo e($stat->blood_group); ?></span>
                        <div class="d-flex align-items-center gap-3">
                            <span class="fw-semibold"><?php echo e($stat->request_count); ?></span>
                            <span class="text-muted small">requests</span>
                            <span class="text-info small">(<?php echo e($stat->total_units ?? 0); ?> units)</span>
                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php if($requestStats->isEmpty()): ?>
                    <div class="text-muted text-center py-3">No request data available.</div>
                    <?php endif; ?>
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
                <?php if($topDonors->isNotEmpty()): ?>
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
                        <?php $__currentLoopData = $topDonors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $donor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr class="rounded-2 border-0">
                            <td class="text-muted text-center"><?php echo e($loop->iteration); ?></td>
                            <td class="fw-semibold"><?php echo e($donor->user->name); ?></td>
                            <td><span class="badge badge-blood-<?php echo e($donor->blood_group); ?> px-2"><?php echo e($donor->blood_group); ?></span></td>
                            <td>
                                <span class="badge <?php echo e($donor->donations_count >= 5 ? 'bg-danger' : ($donor->donations_count >= 3 ? 'bg-warning text-dark' : 'bg-success')); ?> px-2 py-1">
                                    <?php echo e($donor->donations_count); ?> donation(s)
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="text-muted text-center py-4">
                    <i class="fas fa-trophy fa-2x mb-2 opacity-25"></i>
                    <p class="mb-0">No donation records yet.</p>
                </div>
            <?php endif; ?>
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
                <?php if($dailyDonations->isNotEmpty()): ?>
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
                            <?php $__currentLoopData = $dailyDonations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $activity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td><?php echo e(\Carbon\Carbon::parse($activity->date)->format('M d, Y')); ?></td>
                                <td class="fw-semibold"><?php echo e($activity->donations); ?></td>
                                <td class="text-info"><?php echo e($activity->units); ?> units</td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="text-muted text-center py-4">
                    <i class="fas fa-calendar fa-2x mb-2 opacity-25"></i>
                    <p class="mb-0">No donation activity in the last 30 days.</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

</div>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(function(){
    const bgLabels = <?php echo json_encode($bloodGroupStats->pluck('blood_group')); ?>;
    const bgData = <?php echo json_encode($bloodGroupStats->pluck('donor_count')); ?>;
    const bgColors = ['#dc3545','#e74c3c','#fd7e14','#f39c12','#6f42c1','#8e44ad','#198754','#27ae60'];
    new Chart(document.getElementById('bgChart'), {
        type: 'bar',
        data: { labels: bgLabels, datasets: [{ label: 'Donors', data: bgData, backgroundColor: bgColors }] },
        options: { responsive: true, plugins: { legend: { display: false } } }
    });

    const dailyLabels = <?php echo json_encode($dailyDonations->pluck('date')); ?>;
    const dailyData = <?php echo json_encode($dailyDonations->pluck('donations')); ?>;
    new Chart(document.getElementById('dailyChart'), {
        type: 'line',
        data: { labels: dailyLabels, datasets: [{ label: 'Donations', data: dailyData, borderColor: '#dc3545', backgroundColor: 'rgba(220,53,69,0.1)', fill: true, tension: 0.3 }] },
        options: { responsive: true, plugins: { legend: { display: false } } }
    });
})();
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('shared.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php /**PATH F:\My KIndom Project\SMD\resources\views/admin/stats.blade.php ENDPATH**/ ?>