<?php echo $__env->make('shared.header', ['title' => 'Hospital Requests | ' . $hospital->name], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <span class="section-eyebrow text-danger">Hospital portal</span>
        <h4 class="fw-bold mb-0">Requests at <?php echo e($hospital->name); ?></h4>
    </div>
    <a href="<?php echo e(route('hospital.dashboard')); ?>" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left me-1"></i> Back to portal</a>
</div>

<div class="card border-0 shadow-sm rounded-3">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="bg-light">
                <tr>
                    <th>Code</th><th>Blood</th><th>Patient</th><th>Donor</th>
                    <th>Appointment</th><th>Status</th><th></th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $requests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $req): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td class="fw-semibold small"><?php echo e($req->code); ?></td>
                    <td><span class="blood-chip small"><?php echo e($req->blood_group); ?></span></td>
                    <td class="small"><?php echo e($req->patient_name ?? '—'); ?><div class="text-muted"><?php echo e($req->units_needed); ?> unit(s)</div></td>
                    <td class="small">
                        <?php echo e($req->assignedDonor?->user?->name ?? '—'); ?>

                        <?php if($req->donorUser()?->phone): ?><div class="text-muted"><?php echo e($req->donorUser()->phone); ?></div><?php endif; ?>
                    </td>
                    <td class="small"><?php echo e($req->appointment_at?->format('d M Y, g:i A') ?? '—'); ?></td>
                    <td><span class="badge bg-<?php echo e($req->statusColor()); ?>"><?php echo e($req->statusLabel()); ?></span></td>
                    <td class="text-end">
                        <a href="<?php echo e(route('requests.show', $req->id)); ?>" class="btn btn-sm btn-outline-secondary"><i class="fas fa-eye"></i></a>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="7" class="text-center text-muted py-4">No requests for this hospital yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3"><?php echo e($requests->links()); ?></div>

<?php echo $__env->make('shared.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php /**PATH C:\Users\jhhar\Downloads\Smart_Blood_Donor_Handover\resources\views/hospital/requests.blade.php ENDPATH**/ ?>