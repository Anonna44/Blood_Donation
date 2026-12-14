<?php echo $__env->make('shared.header', ['title' => 'My Blood Requests | Smart Blood Donor'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <span class="section-eyebrow text-danger">Tracking</span>
        <h3 class="fw-bold mb-0">My blood requests</h3>
        <p class="text-muted small mb-0">Share your tracking code with family — anyone with the code can follow the status.</p>
    </div>
    <a href="<?php echo e(route('requests.create')); ?>" class="btn btn-brand btn-sm"><i class="fas fa-plus me-1"></i> New request</a>
</div>

<?php $__empty_1 = true; $__currentLoopData = $requests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $req): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
<div class="track-card mb-3">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="request-code"><?php echo e($req->code); ?></span>
                <span class="badge bg-<?php echo e($req->statusColor()); ?>"><?php echo e($req->statusLabel()); ?></span>
            </div>
            <h6 class="fw-bold mb-1">
                <span class="blood-chip small"><?php echo e($req->blood_group); ?></span>
                <?php echo e($req->units_needed); ?> unit(s) · <?php echo e($req->hospital?->name ?? $req->hospital_name ?? 'Hospital not set'); ?>

            </h6>
            <small class="text-muted">
                <?php echo e($req->patient_name ?? 'Patient'); ?> · submitted <?php echo e($req->created_at->format('d M Y')); ?>

                <?php if($req->appointment_at): ?> · appointment <?php echo e($req->appointment_at->format('d M, g:i A')); ?> <?php endif; ?>
            </small>
        </div>
        <div class="d-flex gap-2">
            <?php if($req->status === 'fulfilled'): ?>
                <a href="<?php echo e(route('requests.certificate', $req->id)); ?>" class="btn btn-outline-success btn-sm"><i class="fas fa-award me-1"></i> Certificate</a>
            <?php endif; ?>
            <a href="<?php echo e(route('requests.show', $req->id)); ?>" class="btn btn-brand btn-sm"><i class="fas fa-eye me-1"></i> Track</a>
        </div>
    </div>

    <div class="mini-progress mt-3">
        <?php $__currentLoopData = $req->progressSteps(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="mini-progress-step <?php echo e($step['state']); ?>">
                <span class="dot"></span>
                <span class="label"><?php echo e($step['label']); ?></span>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
<div class="card border-0 shadow-sm rounded-3 text-center py-5 text-muted">
    <i class="fas fa-file-medical fa-3x mb-2 opacity-25"></i>
    <p class="mb-2">You have not created any request yet.</p>
    <a href="<?php echo e(route('requests.create')); ?>" class="btn btn-brand btn-sm mx-auto" style="width:max-content">Request blood</a>
</div>
<?php endif; ?>

<div class="mt-3"><?php echo e($requests->links()); ?></div>

<?php echo $__env->make('shared.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php /**PATH C:\Users\jhhar\Downloads\Smart_Blood_Donor_Handover\resources\views/requests/mine.blade.php ENDPATH**/ ?>