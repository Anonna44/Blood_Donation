<?php echo $__env->make('shared.header', ['title' => 'Donation Opportunities | Smart Blood Donor'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php ($u = auth()->user()); ?>

<div class="portal-head mb-4">
    <div>
        <span class="section-eyebrow text-danger">Donor board</span>
        <h3 class="fw-bold mb-1">Requests that match you</h3>
        <p class="text-muted mb-0 small">
            Blood group <span class="blood-chip small"><?php echo e($donor->blood_group); ?></span>
            · <?php echo e($donor->city ?? 'location not set'); ?>

            <?php if($donor->isEligible()): ?>
                <span class="badge bg-success ms-1">Eligible to donate</span>
            <?php else: ?>
                <span class="badge bg-secondary ms-1">Not eligible yet</span>
            <?php endif; ?>
        </p>
    </div>
    <a href="<?php echo e(route('donors.create')); ?>" class="btn btn-outline-secondary btn-sm"><i class="fas fa-user-edit me-1"></i> Edit profile</a>
</div>

<?php if (! ($donor->isEligible())): ?>
    <div class="alert alert-warning d-flex gap-2 align-items-start">
        <i class="fas fa-circle-info mt-1"></i>
        <div>
            <strong>56-day safety rule.</strong>
            <?php if($donor->eligibleAfter()): ?>
                আপনি আবার রক্ত দিতে পারবেন <strong><?php echo e($donor->eligibleAfter()->format('d M Y')); ?></strong> থেকে।
            <?php else: ?>
                আপনার availability বন্ধ আছে — প্রোফাইল থেকে চালু করুন।
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>

<?php if($myActive->isNotEmpty()): ?>
<div class="mb-4">
    <h5 class="fw-bold mb-3"><i class="fas fa-hand-holding-droplet text-danger me-2"></i> Your active commitment</h5>
    <?php $__currentLoopData = $myActive; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $req): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="commit-card mb-3 <?php echo e($req->status === 'donated' ? 'commit-done' : ''); ?>">
        <div class="d-flex flex-wrap align-items-center gap-3">
            <span class="blood-chip"><?php echo e($req->blood_group); ?></span>
            <div class="flex-grow-1">
                <div class="fw-bold"><?php echo e($req->hospital?->name ?? $req->hospital_name ?? 'Hospital'); ?></div>
                <small class="text-muted">
                    <?php echo e($req->code); ?> · <?php echo e($req->units_needed); ?> unit(s) ·
                    Appointment: <?php echo e($req->appointment_at?->format('d M Y, g:i A') ?? 'TBA'); ?>

                </small>
            </div>
            <div class="text-end">
                <div class="small text-muted">Donation code</div>
                <div class="donation-code"><?php echo e($req->donation_code ?? '—'); ?></div>
            </div>
        </div>
        <div class="d-flex flex-wrap gap-2 mt-3">
            <a href="<?php echo e(route('requests.show', $req->id)); ?>" class="btn btn-brand btn-sm">
                <i class="fas fa-eye me-1"></i> Open request
            </a>
            <?php if($req->hospital?->phone): ?>
                <a href="tel:<?php echo e($req->hospital->phone); ?>" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-phone me-1"></i> Call hospital
                </a>
            <?php endif; ?>
            <?php if($req->status === 'donor_accepted'): ?>
                <form method="POST" action="<?php echo e(route('requests.decline', $req->id)); ?>" onsubmit="return confirm('Are you sure you cannot donate this time?')">
                    <?php echo csrf_field(); ?>
                    <button class="btn btn-outline-danger btn-sm"><i class="fas fa-user-slash me-1"></i> I cannot make it</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php endif; ?>

<h5 class="fw-bold mb-3 mt-4"><i class="fas fa-bolt text-danger me-2"></i> Open requests (<?php echo e($requests->total()); ?>)</h5>

<div class="row g-3">
    <?php $__empty_1 = true; $__currentLoopData = $requests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $req): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <div class="col-lg-6">
        <div class="opportunity-card h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <span class="blood-chip"><?php echo e($req->blood_group); ?></span>
                    <span class="badge bg-<?php echo e($req->urgencyColor()); ?> ms-1"><?php echo e($req->urgencyLabel()); ?></span>
                    <?php if($req->status === 'pending'): ?><span class="badge bg-secondary ms-1">Open — no approval needed</span><?php endif; ?>
                </div>
                <small class="text-muted text-end d-block"><?php echo e($req->code); ?><br><?php echo e($req->created_at->diffForHumans()); ?></small>
            </div>
            <h5 class="fw-bold mt-3 mb-1"><?php echo e($req->hospital?->name ?? $req->hospital_name ?? 'Hospital not set'); ?></h5>
            <p class="text-muted small mb-3">
                <i class="fas fa-location-dot me-1"></i> <?php echo e($req->hospital?->district ?? $req->hospital_address ?? 'Location not set'); ?>

                · <?php echo e($req->units_needed); ?> unit(s)
                <?php if($req->required_by): ?> · needed by <?php echo e($req->required_by->format('d M')); ?> <?php endif; ?>
            </p>

            <?php if($donor->isEligible() && $req->status === 'approved'): ?>
                <form method="POST" action="<?php echo e(route('requests.claim', $req->id)); ?>" class="row g-2 align-items-end">
                    <?php echo csrf_field(); ?>
                    <div class="col-sm-7">
                        <label class="form-label small fw-semibold mb-1">Preferred appointment</label>
                        <input type="datetime-local" name="appointment_at" class="form-control form-control-sm"
                               value="<?php echo e(now()->addDay()->setTime(10,0)->format('Y-m-d\TH:i')); ?>">
                    </div>
                    <div class="col-sm-5">
                        <button class="btn btn-brand btn-sm w-100"><i class="fas fa-hand-holding-heart me-1"></i> Accept</button>
                    </div>
                </form>
            <?php elseif(!$donor->isEligible()): ?>
                <button class="btn btn-secondary btn-sm" disabled><i class="fas fa-lock me-1"></i> Not eligible yet</button>
            <?php else: ?>
                <a href="<?php echo e(route('requests.show', $req->id)); ?>" class="btn btn-outline-brand btn-sm">View details</a>
            <?php endif; ?>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-3 text-center py-5 text-muted">
            <i class="fas fa-inbox fa-3x mb-2 opacity-25"></i>
            <p class="mb-0">No matching open requests right now. We will notify you.</p>
        </div>
    </div>
    <?php endif; ?>
</div>

<div class="mt-4"><?php echo e($requests->links()); ?></div>

<?php echo $__env->make('shared.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php /**PATH C:\Users\jhhar\Downloads\Smart_Blood_Donor_Handover\resources\views/requests/opportunities.blade.php ENDPATH**/ ?>