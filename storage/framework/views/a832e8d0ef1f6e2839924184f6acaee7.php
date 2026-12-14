<?php $__env->startSection('title', 'Hospital network — Smart Blood Donor'); ?>

<?php $__env->startSection('content'); ?>
<section class="page-hero">
    <div class="container">
        <span class="section-eyebrow text-danger">Bangladesh hospital network</span>
        <h1 class="page-hero-title">Hospitals with blood banking</h1>
        <p class="page-hero-sub">৮টি বিভাগের সরকারি, বেসরকারি ও ট্রাস্ট হাসপাতাল — ব্লাড ব্যাংক সুবিধা, ২৪/৭ স্ট্যাটাস ও যোগাযোগ নম্বরসহ।</p>
    </div>
</section>

<div class="container py-5">
    <div class="row g-4">
        <div class="col-lg-3">
            <div class="doc-card sticky-lg-top" style="top:90px;">
                <h6 class="text-uppercase text-muted small fw-bold mb-3">Filter</h6>
                <form method="GET" action="<?php echo e(route('hospitals.index')); ?>">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Search</label>
                        <input type="text" name="q" value="<?php echo e($q); ?>" class="form-control form-control-sm" placeholder="Hospital or district">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Division</label>
                        <select name="division" class="form-select form-select-sm">
                            <option value="">All divisions</option>
                            <?php $__currentLoopData = \App\Models\Hospital::DIVISIONS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($d); ?>" <?php if($division === $d): echo 'selected'; endif; ?>><?php echo e($d); ?> (<?php echo e($byDivision[$d] ?? 0); ?>)</option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Type</label>
                        <select name="type" class="form-select form-select-sm">
                            <option value="">All types</option>
                            <option value="government" <?php if($type === 'government'): echo 'selected'; endif; ?>>Government</option>
                            <option value="private" <?php if($type === 'private'): echo 'selected'; endif; ?>>Private</option>
                            <option value="trust" <?php if($type === 'trust'): echo 'selected'; endif; ?>>Trust / NGO</option>
                        </select>
                    </div>
                    <button class="btn btn-brand btn-sm w-100">Apply filter</button>
                    <a href="<?php echo e(route('hospitals.index')); ?>" class="btn btn-link btn-sm w-100 text-muted">Reset</a>
                </form>
                <hr>
                <h6 class="text-uppercase text-muted small fw-bold mb-2">By division</h6>
                <?php $__currentLoopData = \App\Models\Hospital::DIVISIONS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="d-flex justify-content-between small py-1">
                        <a href="<?php echo e(route('hospitals.index', ['division' => $d])); ?>" class="text-decoration-none"><?php echo e($d); ?></a>
                        <span class="text-muted"><?php echo e($byDivision[$d] ?? 0); ?></span>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('map')); ?>" class="btn btn-outline-brand btn-sm w-100 mt-3">
                    <i class="fas fa-map-location-dot me-1"></i> Open network map
                </a>
            </div>
        </div>

        <div class="col-lg-9">
            <div class="row g-4">
                <?php $__empty_1 = true; $__currentLoopData = $hospitals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hospital): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="col-md-6">
                        <a href="<?php echo e(route('hospitals.show', $hospital->id)); ?>" class="hospital-card h-100">
                            <div class="hospital-media" style="background-image:url('<?php echo e(asset($hospital->image ?: 'images/bloodbank.jpg')); ?>')">
                                <span class="badge bg-<?php echo e($hospital->typeColor()); ?> hospital-badge"><?php echo e($hospital->typeLabel()); ?></span>
                            </div>
                            <div class="hospital-body">
                                <h5 class="mb-1"><?php echo e($hospital->name); ?></h5>
                                <p class="text-muted small mb-2">
                                    <i class="fas fa-location-dot me-1"></i> <?php echo e($hospital->district); ?>, <?php echo e($hospital->division); ?>

                                </p>
                                <div class="d-flex flex-wrap gap-2 small">
                                    <?php if($hospital->has_blood_bank): ?><span class="pill pill-green"><i class="fas fa-droplet me-1"></i> Blood bank</span><?php endif; ?>
                                    <?php if($hospital->is_24_7): ?><span class="pill pill-blue"><i class="fas fa-clock me-1"></i> 24/7</span><?php endif; ?>
                                    <?php if($hospital->beds): ?><span class="pill pill-grey"><?php echo e($hospital->beds); ?> beds</span><?php endif; ?>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="col-12">
                        <div class="doc-card text-center text-muted py-5">
                            <i class="fas fa-hospital fa-3x mb-3 opacity-25"></i>
                            <p class="mb-0">No hospital matched this filter.</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            <div class="mt-4"><?php echo e($hospitals->links()); ?></div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\jhhar\Downloads\Smart_Blood_Donor_Handover\resources\views/hospitals/index.blade.php ENDPATH**/ ?>