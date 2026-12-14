<?php echo $__env->make('shared.header', ['title' => 'Blood Requests | Smart Blood Donor'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php ($u = auth()->user()); ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <span class="section-eyebrow text-danger"><?php echo e($u->isAdmin() ? 'Control room' : ($u->isHospital() ? 'Hospital' : 'My activity')); ?></span>
        <h3 class="fw-bold mb-0">Blood requests</h3>
    </div>
    <div class="d-flex gap-2">
        <?php if($u->isDonor()): ?>
            <a href="<?php echo e(route('requests.opportunities')); ?>" class="btn btn-outline-brand btn-sm"><i class="fas fa-bolt me-1"></i> Opportunities</a>
        <?php endif; ?>
        <a href="<?php echo e(route('requests.create')); ?>" class="btn btn-brand btn-sm"><i class="fas fa-plus me-1"></i> New request</a>
    </div>
</div>

<div class="row g-2 mb-4">
    <?php $__currentLoopData = ['pending' => 'Received', 'approved' => 'Approved', 'donor_accepted' => 'Donor confirmed', 'donated' => 'Awaiting confirm', 'fulfilled' => 'Completed']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="col-6 col-md-4 col-xl">
            <div class="mini-stat">
                <div class="mini-stat-value"><?php echo e($counts[$key] ?? 0); ?></div>
                <div class="mini-stat-label"><?php echo e($label); ?></div>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
                <?php $__empty_1 = true; $__currentLoopData = $requests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $req): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td class="fw-semibold small"><?php echo e($req->code); ?></td>
                    <td><span class="blood-chip small"><?php echo e($req->blood_group); ?></span><div class="text-muted" style="font-size:.7rem"><?php echo e($req->units_needed); ?> unit(s)</div></td>
                    <td class="small"><?php echo e($req->patient_name ?? '—'); ?></td>
                    <td class="small"><?php echo e($req->hospital?->name ?? $req->hospital_name ?? '—'); ?></td>
                    <td class="small"><?php echo e($req->assignedDonor?->user?->name ?? '—'); ?></td>
                    <td><span class="badge bg-<?php echo e($req->statusColor()); ?>"><?php echo e($req->statusLabel()); ?></span></td>
                    <td class="small text-muted"><?php echo e($req->updated_at->diffForHumans()); ?></td>
                    <td class="text-end">
                        <a href="<?php echo e(route('requests.show', $req->id)); ?>" class="btn btn-sm btn-outline-secondary"><i class="fas fa-eye"></i></a>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="8" class="text-center text-muted py-4">No requests yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3"><?php echo e($requests->links()); ?></div>

<?php echo $__env->make('shared.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php /**PATH C:\Users\jhhar\Downloads\Smart_Blood_Donor_Handover\resources\views/requests/index.blade.php ENDPATH**/ ?>