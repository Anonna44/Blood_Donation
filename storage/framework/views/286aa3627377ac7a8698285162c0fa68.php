<?php echo $__env->make('shared.header', ['title' => 'Manage Donors | Admin | Smart Blood Donor'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<div class="card shadow-sm border-0 rounded-3 mb-4">
    <div class="card-body px-4 py-3 d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div>
            <h4 class="fw-bold mb-1">
                <i class="fas fa-user-md text-danger me-2"></i> Manage Donors
            </h4>
            <p class="text-muted mb-0 small"><?php echo e($donors->total()); ?> total donors | <?php echo e($bloodGroupStats->sum('count')); ?> blood group registrations</p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?php echo e(route('admin.dashboard')); ?>" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-home"></i> Dashboard
            </a>
        </div>
    </div>
</div>

<!-- Blood Group Stats -->
<div class="row g-3 mb-4">
    <?php $__currentLoopData = $bloodGroupStats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="col-6 col-md-4 col-lg-2">
        <div class="card shadow-sm border-0 rounded-3 text-center p-2 hover-card">
            <div class="badge badge-blood-<?php echo e($stat->blood_group); ?> fs-4 px-3"><?php echo e($stat->blood_group); ?></div>
            <div class="fw-bold fs-3 mt-1"><?php echo e($stat->count); ?></div>
            <div class="small text-muted">donors</div>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
                    <?php $__empty_1 = true; $__currentLoopData = $donors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $donor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="rounded-2 border-0">
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="circle-icon bg-light rounded-circle d-flex align-items-center justify-content-center text-primary" style="width:36px;height:36px;">
                                    <i class="fas fa-user fa-md"></i>
                                </div>
                                <div>
                                    <div class="fw-semibold"><?php echo e($donor->user->name); ?></div>
                                    <small class="text-muted"><?php echo e($donor->user->email); ?></small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge badge-blood-<?php echo e($donor->blood_group); ?> px-3"><?php echo e($donor->blood_group); ?></span>
                        </td>
                        <td>
                            <div class="fw-semibold"><?php echo e($donor->city ?? 'No city'); ?></div>
                            <?php if($donor->state): ?>
                                <small class="text-muted"><?php echo e($donor->state); ?></small>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($donor->is_available): ?>
                                <span class="badge bg-success px-2 py-1 d-flex align-items-center gap-1">
                                    <span class="badge-dot bg-success"></span> Available
                                </span>
                            <?php else: ?>
                                <span class="badge bg-secondary px-2 py-1 d-flex align-items-center gap-1">
                                    <span class="badge-dot bg-secondary"></span> Unavailable
                                </span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($donor->last_donation_date): ?>
                                <?php echo e(\Carbon\Carbon::parse($donor->last_donation_date)->format('M d, Y')); ?>

                            <?php else: ?>
                                <span class="text-muted">—</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm w-100">
                                <a href="<?php echo e(route('donors.show', $donor->id)); ?>" class="btn btn-outline-primary w-25">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <form method="POST" action="<?php echo e(route('admin.donor.delete', $donor->id)); ?>" class="d-inline w-25">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="btn btn-outline-danger w-100" onclick="return confirm('Delete this donor record?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="fas fa-users fa-3x mb-2 opacity-25"></i>
                            <p class="mb-0">No donors registered yet.</p>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php if($donors->hasPages()): ?>
    <div class="card-footer bg-white d-flex justify-content-center py-3">
        <?php echo e($donors->links()); ?>

    </div>
    <?php endif; ?>
</div>

<?php echo $__env->make('shared.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php /**PATH F:\My KIndom Project\SMD\resources\views/admin/donors.blade.php ENDPATH**/ ?>