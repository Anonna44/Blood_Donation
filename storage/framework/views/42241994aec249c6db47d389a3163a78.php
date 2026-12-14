<?php $__env->startSection('title', 'Verify a donation certificate — Smart Blood Donor'); ?>

<?php $__env->startSection('content'); ?>
<section class="page-hero">
    <div class="container">
        <span class="section-eyebrow text-danger">Public verification</span>
        <h1 class="page-hero-title">Verify a donation certificate</h1>
        <p class="page-hero-sub">সার্টিফিকেট নম্বর দিন — ডোনার, হাসপাতাল ও তারিখ যাচাই করুন। লগইন লাগবে না।</p>
    </div>
</section>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="doc-card">
                <form method="POST" action="<?php echo e(route('verify.lookup')); ?>" class="mb-2">
                    <?php echo csrf_field(); ?>
                    <label class="form-label fw-semibold">Certificate number</label>
                    <div class="d-flex gap-2">
                        <input type="text" name="code" value="<?php echo e(old('code')); ?>"
                               class="form-control form-control-lg text-uppercase"
                               placeholder="SMD-2026-A1B2C3" required>
                        <button class="btn btn-brand px-4"><i class="fas fa-magnifying-glass"></i></button>
                    </div>
                    <?php $__errorArgs = ['code'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-danger small mt-1"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </form>

                <?php if(session('error')): ?>
                    <div class="alert alert-danger py-2 mt-3 mb-0"><i class="fas fa-circle-xmark me-2"></i><?php echo e(session('error')); ?></div>
                <?php endif; ?>

                <?php if($certificate): ?>
                    <div class="certificate-card mt-4">
                        <div class="certificate-verified"><i class="fas fa-circle-check"></i> Verified donation</div>
                        <h4 class="mb-1"><?php echo e($certificate->verification_code); ?></h4>
                        <p class="text-muted small mb-3">Issued <?php echo e($certificate->fulfilled_at?->format('d M Y')); ?></p>

                        <dl class="row mb-0 small">
                            <dt class="col-5">Donor</dt>
                            <dd class="col-7 fw-semibold"><?php echo e($certificate->assignedDonor?->user?->name ?? '—'); ?></dd>
                            <dt class="col-5">Blood group</dt>
                            <dd class="col-7"><span class="blood-chip small"><?php echo e($certificate->blood_group); ?></span></dd>
                            <dt class="col-5">Units donated</dt>
                            <dd class="col-7 fw-semibold"><?php echo e($certificate->units_collected ?: $certificate->units_needed); ?></dd>
                            <dt class="col-5">Hospital</dt>
                            <dd class="col-7"><?php echo e($certificate->hospital?->name ?? $certificate->hospital_name); ?></dd>
                            <dt class="col-5">Request code</dt>
                            <dd class="col-7"><?php echo e($certificate->code); ?></dd>
                            <dt class="col-5">Status</dt>
                            <dd class="col-7"><span class="badge bg-success">Completed</span></dd>
                        </dl>
                    </div>
                <?php endif; ?>

                <hr class="my-4">
                <h6 class="fw-bold">How verification works</h6>
                <p class="text-muted small mb-0">
                    A certificate number is generated only when a request is fully completed: the hospital
                    verified the donation, the donor confirmed, and the patient family confirmed receipt.
                    If a code is not found, the certificate does not exist in this system.
                </p>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\jhhar\Downloads\Smart_Blood_Donor_Handover\resources\views/verify/index.blade.php ENDPATH**/ ?>