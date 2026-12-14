<?php echo $__env->make('shared.header', ['title' => 'My Donation History | Smart Blood Donor'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<div class="card shadow-sm border-0 rounded-3 mb-4">
    <div class="card-body px-4 py-3 d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div>
            <h4 class="fw-bold mb-1">
                <i class="fas fa-heart text-danger me-2"></i> My Donation History
            </h4>
            <p class="text-muted mb-0 small">Track your life-saving contributions</p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?php echo e(route('donors.create')); ?>" class="btn btn-outline-danger btn-sm">
                <i class="fas fa-user-edit"></i> Edit Profile
            </a>
            <a href="<?php echo e(route('dashboard')); ?>" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-home"></i> Back
            </a>
        </div>
    </div>
</div>

<?php if(isset($donations) && $donations->isNotEmpty()): ?>
<div class="row g-3 mb-4">
    <?php
        $totalUnits = $donations->sum('units_donated');
        $emergencyDonations = $donations->where('request_id', '!=', null)->count();
        $voluntaryDonations = $donations->where('request_id', null)->count();
    ?>
    <div class="col-md-4">
        <div class="card shadow-sm border-0 rounded-3 text-center p-3">
            <div class="fs-3 fw-bold text-danger"><?php echo e($totalUnits); ?></div>
            <div class="text-muted small">Total Units Donated</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm border-0 rounded-3 text-center p-3">
            <div class="fs-3 fw-bold text-success"><?php echo e($emergencyDonations); ?></div>
            <div class="text-muted small">Emergency Donations</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm border-0 rounded-3 text-center p-3">
            <div class="fs-3 fw-bold text-info"><?php echo e($voluntaryDonations); ?></div>
            <div class="text-muted small">Voluntary Donations</div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0 rounded-3">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="bg-light">
                    <tr>
                        <th>Date</th>
                        <th>Blood Group</th>
                        <th>Units</th>
                        <th>Type</th>
                        <th>Request</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $donations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $donation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td>
                            <strong><?php echo e(\Carbon\Carbon::parse($donation->donation_date)->format('M d, Y')); ?></strong>
                        </td>
                        <td>
                            <span class="badge badge-blood-<?php echo e($donation->blood_group); ?> px-3"><?php echo e($donation->blood_group); ?></span>
                        </td>
                        <td><span class="fw-semibold"><?php echo e($donation->units_donated); ?></span> unit(s)</td>
                        <td>
                            <?php if($donation->request_id): ?>
                                <span class="badge bg-danger px-2 py-1"><i class="fas fa-tint"></i> Emergency</span>
                            <?php else: ?>
                                <span class="badge bg-secondary px-2 py-1"><i class="fas fa-hand-holding-heart"></i> Voluntary</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($donation->request): ?>
                                <a href="<?php echo e(route('requests.show', $donation->request->id)); ?>" class="text-danger text-decoration-none">
                                    <?php echo e($donation->request->patient_name ?? 'Unnamed patient'); ?>

                                </a>
                            <?php else: ?>
                                <span class="text-muted">—</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($donation->request): ?>
                                <span class="badge bg-success">Fulfilled</span>
                            <?php else: ?>
                                <span class="badge bg-info">Recorded</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php if($donations->hasPages()): ?>
    <div class="card-footer bg-white d-flex justify-content-center py-3">
        <?php echo e($donations->links()); ?>

    </div>
    <?php endif; ?>
</div>
<?php else: ?>
<div class="card shadow-sm border-0 rounded-3">
    <div class="card-body text-center py-5">
        <i class="fas fa-hand-holding-heart fa-4x text-muted mb-3 opacity-50"></i>
        <h5 class="fw-semibold text-muted">No donations recorded yet</h5>
        <p class="text-muted mb-4">Start your journey as a life-saver today!</p>
        <a href="<?php echo e(route('donors.create')); ?>" class="btn btn-danger px-4">
            <i class="fas fa-user-plus me-2"></i> Create Donor Profile
        </a>
    </div>
</div>
<?php endif; ?>

<?php echo $__env->make('shared.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php /**PATH F:\My KIndom Project\SMD\resources\views/donors/mydonations.blade.php ENDPATH**/ ?>