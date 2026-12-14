<?php echo $__env->make('shared.header', ['title' => 'Dashboard | Smart Blood Donor'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php ($u = auth()->user()); ?>

<?php if($alerts->isNotEmpty()): ?>
    <div class="alert banner-emergency mb-4 d-flex align-items-start gap-3">
        <i class="fas fa-triangle-exclamation fa-2x text-danger"></i>
        <div class="flex-grow-1">
            <strong class="text-danger d-block mb-1">Emergency alerts</strong>
            <?php $__currentLoopData = $alerts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $alert): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="small text-muted <?php echo e($loop->last ? '' : 'mb-1'); ?>">
                    <span class="badge bg-<?php echo e($alert->type === 'emergency' ? 'danger' : ($alert->type === 'broadcast' ? 'warning' : 'info')); ?>"><?php echo e($alert->type); ?></span>
                    <?php echo e($alert->title); ?> — <?php echo e(Str::limit($alert->message, 90)); ?>

                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
<?php endif; ?>

<div class="portal-head mb-4">
    <div>
        <span class="section-eyebrow text-danger"><?php echo e($u->roleLabel()); ?></span>
        <h3 class="fw-bold mb-1">Welcome, <?php echo e($u->name); ?></h3>
        <p class="text-muted small mb-0">
            <?php if($u->isAdmin()): ?>
                Approve incoming requests, monitor the pipeline and keep the inventory healthy.
            <?php elseif($u->isDonor()): ?>
                Your blood group is <span class="blood-chip small"><?php echo e($u->donorProfile?->blood_group ?? 'not set'); ?></span>
                <?php if($eligibleFrom): ?> · next eligible <?php echo e($eligibleFrom->format('d M Y')); ?> <?php else: ?> · eligible to donate <?php endif; ?>
            <?php else: ?>
                Track your requests and stay in contact with the assigned donor.
            <?php endif; ?>
        </p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?php echo e(route('requests.create')); ?>" class="btn btn-brand btn-sm"><i class="fas fa-droplet me-1"></i> Request blood</a>
        <?php if($u->isDonor()): ?>
            <a href="<?php echo e(route('requests.opportunities')); ?>" class="btn btn-outline-brand btn-sm"><i class="fas fa-bolt me-1"></i> Opportunities</a>
        <?php endif; ?>
    </div>
</div>

<div class="row g-3 mb-4">
    <?php $__currentLoopData = [
        ['fa-users', 'Registered donors', $stats['total_donors'], 'danger'],
        ['fa-hand-holding-droplet', 'Available now', $stats['available_donors'], 'success'],
        ['fa-hospital', 'Partner hospitals', $stats['hospitals'], 'primary'],
        ['fa-award', 'Lives saved', $stats['fulfilled'], 'info'],
    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$icon, $label, $value, $color]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="col-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-3 hover-card h-100">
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


<?php if($u->isAdmin() && ($pendingApprovals->isNotEmpty() || $awaitingConfirm->isNotEmpty())): ?>
<div class="row g-4 mb-4">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-3 h-100">
            <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0"><i class="fas fa-inbox text-warning me-2"></i> Approval queue</h5>
                <span class="badge bg-warning text-dark"><?php echo e($pipeline['pending'] ?? 0); ?> waiting</span>
            </div>
            <div class="card-body px-4 pb-4">
                <?php $__empty_1 = true; $__currentLoopData = $pendingApprovals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $req): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="d-flex flex-wrap align-items-center gap-3 border-bottom py-2">
                        <span class="blood-chip small"><?php echo e($req->blood_group); ?></span>
                        <div class="flex-grow-1">
                            <div class="fw-semibold small"><?php echo e($req->code); ?> · <?php echo e($req->patient_name ?? 'Patient'); ?></div>
                            <small class="text-muted"><?php echo e($req->hospital?->name ?? $req->hospital_name ?? 'Hospital not set'); ?> · <?php echo e($req->created_at->diffForHumans()); ?></small>
                        </div>
                        <span class="badge bg-<?php echo e($req->urgencyColor()); ?>"><?php echo e($req->urgencyLabel()); ?></span>
                        <a href="<?php echo e(route('requests.show', $req->id)); ?>" class="btn btn-sm btn-brand">Review</a>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="text-muted small mb-0">Queue is clear. 🎉</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-3 h-100">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0"><i class="fas fa-signature text-primary me-2"></i> Awaiting confirmations</h5>
            </div>
            <div class="card-body px-4 pb-4">
                <?php $__empty_1 = true; $__currentLoopData = $awaitingConfirm; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $req): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="border-bottom py-2">
                        <div class="d-flex justify-content-between">
                            <span class="fw-semibold small"><?php echo e($req->code); ?></span>
                            <span class="badge bg-primary"><?php echo e($req->donor_confirmed_at ? 'donor ✓' : 'donor pending'); ?></span>
                        </div>
                        <small class="text-muted"><?php echo e($req->assignedDonor?->user?->name ?? 'Donor'); ?> · <?php echo e(implode(', ', $req->pendingConfirmations())); ?></small>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="text-muted small mb-0">Nothing waiting.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>


<?php if($u->isDonor() && $assignedRequests->isNotEmpty()): ?>
<div class="card border-0 shadow-sm rounded-3 mb-4">
    <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
        <h5 class="fw-bold mb-0"><i class="fas fa-hand-holding-droplet text-danger me-2"></i> Your active commitment</h5>
        <a href="<?php echo e(route('requests.opportunities')); ?>" class="btn btn-outline-secondary btn-sm">Donor board</a>
    </div>
    <div class="card-body px-4 pb-4">
        <?php $__currentLoopData = $assignedRequests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $req): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="commit-card mb-3">
                <div class="d-flex flex-wrap align-items-center gap-3">
                    <span class="blood-chip"><?php echo e($req->blood_group); ?></span>
                    <div class="flex-grow-1">
                        <div class="fw-bold"><?php echo e($req->hospital?->name ?? $req->hospital_name); ?></div>
                        <small class="text-muted"><?php echo e($req->code); ?> · appointment <?php echo e($req->appointment_at?->format('d M Y, g:i A') ?? 'TBA'); ?></small>
                    </div>
                    <div class="text-end">
                        <div class="small text-muted">Code</div>
                        <div class="donation-code"><?php echo e($req->donation_code); ?></div>
                    </div>
                    <a href="<?php echo e(route('requests.show', $req->id)); ?>" class="btn btn-brand btn-sm">Open</a>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>
<?php endif; ?>


<?php if($u->isDonor() && $opportunities->isNotEmpty()): ?>
<div class="card border-0 shadow-sm rounded-3 mb-4">
    <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
        <h5 class="fw-bold mb-0"><i class="fas fa-bolt text-danger me-2"></i> Requests matching your blood group</h5>
        <a href="<?php echo e(route('requests.opportunities')); ?>" class="btn btn-outline-secondary btn-sm">View all</a>
    </div>
    <div class="card-body px-4 pb-4">
        <div class="row g-3">
            <?php $__currentLoopData = $opportunities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $req): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-md-6">
                    <div class="opportunity-card h-100">
                        <div class="d-flex justify-content-between">
                            <span class="blood-chip small"><?php echo e($req->blood_group); ?></span>
                            <span class="badge bg-<?php echo e($req->urgencyColor()); ?>"><?php echo e($req->urgencyLabel()); ?></span>
                        </div>
                        <div class="fw-semibold mt-2"><?php echo e($req->hospital?->name ?? $req->hospital_name ?? 'Hospital'); ?></div>
                        <small class="text-muted d-block mb-2"><?php echo e($req->code); ?> · <?php echo e($req->units_needed); ?> unit(s)</small>
                        <a href="<?php echo e(route('requests.show', $req->id)); ?>" class="btn btn-outline-brand btn-sm w-100">View &amp; accept</a>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</div>
<?php endif; ?>


<div class="row g-4">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-3 h-100">
            <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0"><i class="fas fa-file-medical text-danger me-2"></i> My requests</h5>
                <a href="<?php echo e(route('requests.mine')); ?>" class="btn btn-outline-secondary btn-sm">All</a>
            </div>
            <div class="card-body px-4 pb-4">
                <?php $__empty_1 = true; $__currentLoopData = $myRequests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $req): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="d-flex flex-wrap align-items-center gap-2 border-bottom py-2">
                        <span class="blood-chip small"><?php echo e($req->blood_group); ?></span>
                        <div class="flex-grow-1">
                            <div class="fw-semibold small"><?php echo e($req->code); ?> · <?php echo e($req->patient_name ?? 'Patient'); ?></div>
                            <small class="text-muted"><?php echo e($req->hospital?->name ?? $req->hospital_name ?? 'Hospital not set'); ?></small>
                        </div>
                        <span class="badge bg-<?php echo e($req->statusColor()); ?>"><?php echo e($req->statusLabel()); ?></span>
                        <a href="<?php echo e(route('requests.show', $req->id)); ?>" class="btn btn-sm btn-outline-secondary"><i class="fas fa-eye"></i></a>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="text-center py-4 text-muted">
                        <i class="fas fa-inbox fa-2x mb-2 opacity-25"></i>
                        <p class="mb-1 small">No requests yet.</p>
                        <a href="<?php echo e(route('requests.create')); ?>" class="small fw-semibold text-danger">Raise a request</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <?php if($u->isDonor()): ?>
        <div class="card border-0 shadow-sm rounded-3 mb-4">
            <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0"><i class="fas fa-clock-rotate-left text-danger me-2"></i> My donations</h5>
                <a href="<?php echo e(route('donors.mydonations')); ?>" class="btn btn-outline-secondary btn-sm">All</a>
            </div>
            <div class="card-body px-4 pb-4">
                <?php $__empty_1 = true; $__currentLoopData = $myDonations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                        <div>
                            <span class="blood-chip small"><?php echo e($d->blood_group); ?></span>
                            <span class="small ms-1"><?php echo e($d->units_donated); ?> unit(s)</span>
                        </div>
                        <small class="text-muted"><?php echo e(\Carbon\Carbon::parse($d->donation_date)->format('d M Y')); ?></small>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="text-muted small mb-0">No donations yet — your first one will appear here.</p>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>

        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0"><i class="fas fa-bolt text-danger me-2"></i> Quick actions</h5>
            </div>
            <div class="card-body px-4 pb-4 d-grid gap-2">
                <a href="<?php echo e(route('requests.create')); ?>" class="btn btn-brand btn-sm"><i class="fas fa-droplet me-2"></i> Emergency blood request</a>
                <a href="<?php echo e(route('requests.index')); ?>" class="btn btn-outline-brand btn-sm"><i class="fas fa-list me-2"></i> All requests</a>
                <a href="<?php echo e(route('hospitals.index')); ?>" class="btn btn-outline-secondary btn-sm"><i class="fas fa-hospital me-2"></i> Hospital network</a>
                <a href="<?php echo e(route('map')); ?>" class="btn btn-outline-secondary btn-sm"><i class="fas fa-map-location-dot me-2"></i> Bangladesh map</a>
                <?php if($u->isDonor()): ?>
                    <a href="<?php echo e(route('donors.create')); ?>" class="btn btn-outline-secondary btn-sm"><i class="fas fa-user-edit me-2"></i> Update donor profile</a>
                <?php elseif(!$u->isAdmin()): ?>
                    <a href="<?php echo e(route('donors.create')); ?>" class="btn btn-outline-danger btn-sm"><i class="fas fa-hand-holding-heart me-2"></i> Become a donor</a>
                <?php endif; ?>
                <?php if($u->isAdmin()): ?>
                    <a href="<?php echo e(route('admin.dashboard')); ?>" class="btn btn-outline-dark btn-sm"><i class="fas fa-shield-halved me-2"></i> Admin control room</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="mt-4">
    <h5 class="fw-bold mb-3"><i class="fas fa-tint text-danger me-2"></i> Recent requests on the network</h5>
    <div class="row g-3">
        <?php $__currentLoopData = $recentRequests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $req): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-md-6 col-xl-4">
                <a href="<?php echo e(route('requests.show', $req->id)); ?>" class="opportunity-card d-block h-100 text-decoration-none">
                    <div class="d-flex justify-content-between align-items-start">
                        <span class="blood-chip small"><?php echo e($req->blood_group); ?></span>
                        <span class="badge bg-<?php echo e($req->statusColor()); ?>"><?php echo e($req->statusLabel()); ?></span>
                    </div>
                    <div class="fw-semibold mt-2 text-dark"><?php echo e($req->hospital?->name ?? $req->hospital_name ?? 'Hospital not set'); ?></div>
                    <small class="text-muted"><?php echo e($req->code); ?> · <?php echo e($req->units_needed); ?> unit(s) · <?php echo e($req->created_at->diffForHumans()); ?></small>
                </a>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>

<?php echo $__env->make('shared.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php /**PATH C:\Users\jhhar\Downloads\Smart_Blood_Donor_Handover\resources\views/dashboard.blade.php ENDPATH**/ ?>