<?php echo $__env->make('shared.header', ['title' => 'Manage Requests | Admin | Smart Blood Donor'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<div class="card shadow-sm border-0 rounded-3 mb-4">
    <div class="card-body px-4 py-3 d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div>
            <h4 class="fw-bold mb-1">
                <i class="fas fa-tint text-danger me-2"></i> Manage Blood Requests
            </h4>
            <p class="text-muted mb-0 small">Review, approve, reject, and monitor all blood requests</p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?php echo e(route('admin.dashboard')); ?>" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-home"></i> Dashboard
            </a>
            <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#broadcastModal">
                <i class="fas fa-broadcast-tower"></i> Broadcast Alert
            </button>
        </div>
    </div>
</div>

<!-- Status overview badges -->
<div class="row g-2 mb-4">
    <?php
        $colors = ['pending' => 'warning', 'approved' => 'info', 'fulfilled' => 'success', 'rejected' => 'danger'];
    ?>
    <?php $__currentLoopData = $statusStats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="col-6 col-md-3">
        <div class="card shadow-sm border-0 rounded-3 text-center p-2">
            <span class="badge bg-<?php echo e($colors[$stat->status]); ?> px-3 py-1 d-inline-block mb-2"><?php echo e(strtoupper($stat->status)); ?></span>
            <div class="fw-bold fs-3"><?php echo e($stat->count); ?></div>
            <div class="text-muted small">requests</div>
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
                        <th>Status</th>
                        <th>Blood</th>
                        <th>Patient</th>
                        <th>Reason</th>
                        <th>Hospital</th>
                        <th>Requester</th>
                        <th>Assigned Donor</th>
                        <th>Approved</th>
                        <th>Submitted</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $requests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $req): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="rounded-2 border-0">
                        <td>
                            <?php $sc = match($req->status) { 'pending' => 'warning', 'approved' => 'info', 'fulfilled' => 'success', 'rejected' => 'danger', default => 'secondary' }; ?>
                            <span class="badge bg-<?php echo e($sc); ?> px-2 py-1"><?php echo e(\App\Models\BloodRequest::getStatusLabel($req->status)); ?></span>
                        </td>
                        <td>
                            <span class="badge badge-blood-<?php echo e($req->blood_group); ?> px-2"><?php echo e($req->blood_group); ?></span>
                            <small class="text-muted"><?php echo e($req->units_needed); ?>u</small>
                        </td>
                        <td class="fw-semibold"><?php echo e($req->patient_name ?? 'N/A'); ?></td>
                        <td class="small text-muted text-truncate" style="max-width:150px;" title="<?php echo e($req->reason); ?>"><?php echo e($req->reason ?? '—'); ?></td>
                        <td class="small text-truncate" style="max-width:150px;" title="<?php echo e($req->hospital_name); ?>"><?php echo e($req->hospital_name ?? '—'); ?></td>
                        <td class="small">
                            <?php echo e($req->requester->name); ?>

                            <small class="text-muted d-block"><?php echo e($req->requester->email); ?></small>
                        </td>
                        <td>
                            <?php if($req->assigned_donor_id): ?>
                                <span class="badge badge-blood-<?php echo e($req->assignedDonor->blood_group ?? 'O+'); ?> px-2 py-1 text-truncate" style="max-width:140px;">
                                    <?php echo e($req->assignedDonor->user->name); ?>

                                </span>
                            <?php else: ?>
                                <span class="text-muted">Unassigned</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-nowrap">
                            <?php if($req->approved_by): ?>
                                <?php echo e($req->approvedBy->name); ?>

                                <small class="text-muted d-block">
                                    <?php echo e($req->responded_at ? \Carbon\Carbon::parse($req->responded_at)->format('M d, g:i A') : ''); ?>

                                </small>
                            <?php else: ?>
                                <span class="text-muted">—</span>
                            <?php endif; ?>
                        </td>
                        <td class="small text-muted text-nowrap"><?php echo e(\Carbon\Carbon::parse($req->created_at)->format('M d, Y g:i A')); ?></td>
                        <td>
                            <div class="btn-group btn-group-sm w-100">
                                <a href="<?php echo e(route('requests.show', $req->id)); ?>" class="btn btn-outline-primary w-25">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <?php if($req->status === 'pending'): ?>
                                    <form method="POST" action="<?php echo e(route('requests.approve', $req->id)); ?>" class="d-inline w-25">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="btn btn-success w-100"><i class="fas fa-check"></i></button>
                                    </form>
                                    <form method="POST" action="<?php echo e(route('requests.reject', $req->id)); ?>" class="d-inline w-25">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="btn btn-danger w-100"><i class="fas fa-times"></i></button>
                                    </form>
                                <?php endif; ?>
                                <form method="POST" action="<?php echo e(route('admin.request.delete', $req->id)); ?>" class="d-inline w-25">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="btn btn-outline-dark w-100" onclick="return confirm('Delete this request?')"><i class="fas fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="10" class="text-center py-5 text-muted">
                            <i class="fas fa-inbox fa-3x mb-2 opacity-25"></i>
                            <p class="mb-0">No blood requests to manage.</p>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php if($requests->hasPages()): ?>
    <div class="card-footer bg-white d-flex justify-content-center py-3">
        <?php echo e($requests->links()); ?>

    </div>
    <?php endif; ?>
</div>

<!-- Broadcast Modal -->
<div class="modal fade" id="broadcastModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h5 class="modal-title text-white">
                    <i class="fas fa-broadcast-tower"></i> Broadcast Alert
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="<?php echo e(route('admin.broadcast')); ?>">
                <?php echo csrf_field(); ?>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="title" class="form-label fw-semibold">Alert Title *</label>
                        <input type="text" name="title" id="title" class="form-control <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="e.g. Emergency Blood Need - O+ Donors Required" required>
                        <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="invalid-feedback"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="mb-3">
                        <label for="message" class="form-label fw-semibold">Alert Message *</label>
                        <textarea name="message" id="message" class="form-control <?php $__errorArgs = ['message'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" rows="3" placeholder="Details about the emergency or broadcast message" required></textarea>
                        <?php $__errorArgs = ['message'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="invalid-feedback"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="mb-3">
                        <label for="type" class="form-label fw-semibold">Alert Type *</label>
                        <select name="type" id="type" class="form-select" required>
                            <option value="emergency">Emergency — Critical blood need</option>
                            <option value="broadcast">Broadcast — General announcement</option>
                            <option value="info">Info — Informational</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="expires_at" class="form-label fw-semibold">Expires At (Optional)</label>
                        <input type="datetime-local" name="expires_at" id="expires_at" class="form-control">
                        <small class="text-muted">Alert will automatically deactivate after this time</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-broadcast-tower me-2"></i> Broadcast
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php echo $__env->make('shared.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php /**PATH F:\My KIndom Project\SMD\resources\views/admin/requests.blade.php ENDPATH**/ ?>