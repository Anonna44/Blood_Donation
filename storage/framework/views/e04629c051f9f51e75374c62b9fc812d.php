<?php $__env->startSection('title', $hospital->name . ' — Smart Blood Donor'); ?>

<?php $__env->startSection('content'); ?>
<section class="hospital-hero" style="background-image:url('<?php echo e(asset($hospital->image ?: 'images/bloodbank.jpg')); ?>')">
    <div class="container">
        <div class="hospital-hero-inner">
            <span class="badge bg-<?php echo e($hospital->typeColor()); ?> mb-2"><?php echo e($hospital->typeLabel()); ?></span>
            <h1><?php echo e($hospital->name); ?></h1>
            <p class="mb-0"><i class="fas fa-location-dot me-2"></i><?php echo e($hospital->fullAddress()); ?></p>
        </div>
    </div>
</section>

<div class="container py-5">
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="doc-card mb-4">
                <h5 class="mb-3"><i class="fas fa-circle-info text-danger me-2"></i>About this hospital</h5>
                <p class="text-muted"><?php echo e($hospital->description ?: 'A partner hospital in the Smart Blood Donor network. Contact the hospital directly for admission, blood availability and donation appointments.'); ?></p>
                <div class="row g-3 mt-2">
                    <div class="col-sm-6">
                        <div class="info-tile">
                            <small>Phone</small>
                            <strong><?php echo e($hospital->phone ?? 'Not listed'); ?></strong>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="info-tile">
                            <small>Email</small>
                            <strong><?php echo e($hospital->email ?? 'Not listed'); ?></strong>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="info-tile">
                            <small>Division</small>
                            <strong><?php echo e($hospital->division); ?></strong>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="info-tile">
                            <small>Beds</small>
                            <strong><?php echo e($hospital->beds ?: '—'); ?></strong>
                        </div>
                    </div>
                </div>
                <div class="d-flex flex-wrap gap-2 mt-4">
                    <a href="<?php echo e($hospital->directionsUrl()); ?>" target="_blank" rel="noopener" class="btn btn-brand">
                        <i class="fas fa-diamond-turn-right me-2"></i> Get directions
                    </a>
                    <?php if($hospital->phone): ?>
                        <a href="tel:<?php echo e($hospital->phone); ?>" class="btn btn-outline-brand"><i class="fas fa-phone me-2"></i> Call hospital</a>
                    <?php endif; ?>
                    <a href="<?php echo e(route('hospitals.index')); ?>" class="btn btn-outline-secondary">All hospitals</a>
                </div>
            </div>

            <div class="doc-card">
                <h5 class="mb-3"><i class="fas fa-clock-rotate-left text-danger me-2"></i>Recent blood requests here</h5>
                <?php $__empty_1 = true; $__currentLoopData = $hospital->requests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $req): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="d-flex flex-wrap align-items-center gap-3 border-bottom py-2">
                        <span class="blood-chip small"><?php echo e($req->blood_group); ?></span>
                        <div class="flex-grow-1">
                            <div class="fw-semibold small"><?php echo e($req->code); ?> · <?php echo e($req->units_needed); ?> unit(s)</div>
                            <small class="text-muted"><?php echo e($req->patient_name ?? 'Patient'); ?> · <?php echo e($req->created_at->diffForHumans()); ?></small>
                        </div>
                        <span class="badge bg-<?php echo e($req->statusColor()); ?>"><?php echo e($req->statusLabel()); ?></span>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="text-muted mb-0 small">No requests recorded at this hospital yet.</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="doc-card mb-4">
                <h6 class="text-uppercase text-muted small fw-bold mb-3">Available donors (network-wide)</h6>
                <?php $__currentLoopData = ['A+','A-','B+','B-','AB+','AB-','O+','O-']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="d-flex justify-content-between align-items-center py-1">
                        <span class="blood-chip small"><?php echo e($g); ?></span>
                        <span class="fw-semibold"><?php echo e($donorCounts[$g] ?? 0); ?></span>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <div class="doc-card">
                <h6 class="fw-bold mb-2"><i class="fas fa-shield-heart text-danger me-2"></i>Need blood here?</h6>
                <p class="text-muted small">Submit a request and mention this hospital — the admin will route it to this blood bank and nearby donors.</p>
                <a href="<?php echo e(auth()->check() ? route('requests.create', ['hospital_id' => $hospital->id]) : route('login')); ?>" class="btn btn-brand w-100">
                    <i class="fas fa-droplet me-2"></i> Request blood
                </a>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\jhhar\Downloads\Smart_Blood_Donor_Handover\resources\views/hospitals/show.blade.php ENDPATH**/ ?>