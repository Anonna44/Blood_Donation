<?php echo $__env->make('shared.header', ['title' => 'Hospital Portal | ' . $hospital->name], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php ($u = auth()->user()); ?>

<div class="portal-head mb-4">
    <div>
        <span class="section-eyebrow text-danger">Hospital portal</span>
        <h3 class="fw-bold mb-1"><?php echo e($hospital->name); ?></h3>
        <p class="text-muted mb-0 small">
            <?php echo e($hospital->fullAddress()); ?> · <span class="badge bg-<?php echo e($hospital->typeColor()); ?>"><?php echo e($hospital->typeLabel()); ?></span>
            <?php if($hospital->is_24_7): ?><span class="badge bg-primary">24/7</span><?php endif; ?>
        </p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?php echo e(route('hospital.requests')); ?>" class="btn btn-outline-brand btn-sm"><i class="fas fa-list me-1"></i> All requests</a>
        <a href="<?php echo e(route('hospitals.show', $hospital->id)); ?>" class="btn btn-outline-secondary btn-sm"><i class="fas fa-eye me-1"></i> Public page</a>
    </div>
</div>

<div class="row g-3 mb-4">
    <?php $__currentLoopData = [
        ['fa-calendar-day', 'Today\'s appointments', $stats['today'], 'primary'],
        ['fa-hourglass-half', 'Waiting for donor', $stats['waiting'], 'warning'],
        ['fa-syringe', 'Verified today', $stats['verified'], 'success'],
        ['fa-award', 'Completed total', $stats['completed'], 'danger'],
    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$icon, $label, $value, $color]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="col-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-3 h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="circle-icon bg-<?php echo e($color); ?> bg-op-10 rounded-3 d-flex align-items-center justify-content-center">
                    <i class="fas <?php echo e($icon); ?> text-<?php echo e($color); ?>"></i>
                </div>
                <div>
                    <div class="fw-bold fs-4"><?php echo e($value); ?></div>
                    <div class="small text-muted"><?php echo e($label); ?></div>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-3 mb-4">
            <div class="card-header bg-white border-0 pt-4 px-4 d-flex align-items-center justify-content-between">
                <h5 class="fw-bold mb-0"><i class="fas fa-calendar-check text-danger me-2"></i> Expected donations</h5>
                <span class="badge bg-danger"><?php echo e($appointments->count()); ?></span>
            </div>
            <div class="card-body px-4 pb-4">
                <?php $__empty_1 = true; $__currentLoopData = $appointments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $req): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="appointment-row">
                        <div class="appointment-time">
                            <span><?php echo e($req->appointment_at?->format('d M') ?? '—'); ?></span>
                            <strong><?php echo e($req->appointment_at?->format('g:i A') ?? 'TBA'); ?></strong>
                        </div>
                        <div class="flex-grow-1">
                            <div class="fw-semibold">
                                <?php echo e($req->assignedDonor?->user?->name ?? 'Donor'); ?>

                                <span class="blood-chip small ms-1"><?php echo e($req->blood_group); ?></span>
                            </div>
                            <small class="text-muted">
                                <?php echo e($req->code); ?> · <?php echo e($req->units_needed); ?> unit(s) · <?php echo e($req->patient_name ?? 'Patient'); ?>

                                <?php if($req->donorUser()?->phone): ?> · <i class="fas fa-phone"></i> <?php echo e($req->donorUser()->phone); ?> <?php endif; ?>
                            </small>
                        </div>
                        <?php if($req->status === 'donor_accepted'): ?>
                            <a href="<?php echo e(route('requests.show', $req->id)); ?>" class="btn btn-sm btn-brand">Verify</a>
                        <?php else: ?>
                            <span class="badge bg-primary">Donated</span>
                        <?php endif; ?>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="text-center text-muted py-4">
                        <i class="fas fa-calendar-xmark fa-2x mb-2 opacity-25"></i>
                        <p class="mb-0 small">No scheduled donations right now.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0"><i class="fas fa-clock-rotate-left text-danger me-2"></i> Recently verified</h5>
            </div>
            <div class="card-body px-4 pb-4">
                <?php $__empty_1 = true; $__currentLoopData = $recent; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $req): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="d-flex align-items-center gap-3 border-bottom py-2">
                        <span class="blood-chip small"><?php echo e($req->blood_group); ?></span>
                        <div class="flex-grow-1">
                            <div class="fw-semibold small"><?php echo e($req->assignedDonor?->user?->name ?? 'Donor'); ?></div>
                            <small class="text-muted"><?php echo e($req->code); ?> · <?php echo e($req->hospital_verified_at?->format('d M Y, g:i A')); ?></small>
                        </div>
                        <a href="<?php echo e(route('requests.show', $req->id)); ?>" class="btn btn-sm btn-outline-secondary"><i class="fas fa-eye"></i></a>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="text-muted small mb-0">No verified donations yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-3 mb-4 verify-panel">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-1"><i class="fas fa-syringe text-danger me-2"></i> Desk verification</h5>
                <p class="text-muted small mb-3">
                    ডোনার এলে তার ৬ ডিজিটের ডোনেশন কোড দিন। সিস্টেম তখনই ডোনেশন রেকর্ড করবে —
                    ডোনারের হিস্ট্রি, ব্লাড স্টক আর পরিবারের নোটিফিকেশন একসাথে আপডেট হবে।
                </p>
                <form method="POST" action="<?php echo e(route('hospital.verify')); ?>">
                    <?php echo csrf_field(); ?>
                    <label class="form-label small fw-semibold">Donation code</label>
                    <input type="text" name="donation_code" inputmode="numeric" pattern="\d{6}" maxlength="6"
                           class="form-control form-control-lg text-center code-input mb-2"
                           placeholder="000000" required>
                    <?php $__errorArgs = ['donation_code'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-danger small mb-2"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    <button class="btn btn-brand w-100"><i class="fas fa-circle-check me-2"></i> Verify donation</button>
                </form>
                <div class="small text-muted mt-3">
                    <i class="fas fa-circle-info me-1"></i>
                    The code is on the donor's request page. If it does not match, do not collect the blood.
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0"><i class="fas fa-hospital-user text-danger me-2"></i> Hospital account</h5>
            </div>
            <div class="card-body px-4 pb-4">
                <div class="d-flex justify-content-between small py-1 border-bottom"><span class="text-muted">Staff</span><span class="fw-semibold"><?php echo e($u->name); ?></span></div>
                <div class="d-flex justify-content-between small py-1 border-bottom"><span class="text-muted">Phone</span><span class="fw-semibold"><?php echo e($hospital->phone ?? '—'); ?></span></div>
                <div class="d-flex justify-content-between small py-1 border-bottom"><span class="text-muted">Affiliated donors</span><span class="fw-semibold"><?php echo e($donorsHere); ?></span></div>
                <div class="d-flex justify-content-between small py-1"><span class="text-muted">Active requests</span><span class="fw-semibold"><?php echo e($stats['active']); ?></span></div>
                <a href="<?php echo e(route('map')); ?>" class="btn btn-outline-brand btn-sm w-100 mt-3"><i class="fas fa-map-location-dot me-1"></i> Network map</a>
            </div>
        </div>
    </div>
</div>

<?php echo $__env->make('shared.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php /**PATH C:\Users\jhhar\Downloads\Smart_Blood_Donor_Handover\resources\views/hospital/dashboard.blade.php ENDPATH**/ ?>