<?php echo $__env->make('shared.header', ['title' => 'Certificate ' . $request->verification_code], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<div class="d-flex justify-content-between align-items-center mb-3 d-print-none">
    <a href="<?php echo e(route('requests.show', $request->id)); ?>" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left me-1"></i> Back to request</a>
    <button onclick="window.print()" class="btn btn-brand btn-sm"><i class="fas fa-print me-1"></i> Print / Save PDF</button>
</div>

<div class="certificate-sheet mx-auto">
    <div class="certificate-border">
        <div class="text-center">
            <div class="certificate-brand"><i class="fas fa-droplet"></i> Smart Blood Donor</div>
            <div class="certificate-sub">Emergency Management System · Bangladesh</div>
            <h1 class="certificate-title">Certificate of Blood Donation</h1>
            <p class="text-muted mb-1">This certifies that</p>
            <h2 class="certificate-name"><?php echo e($request->assignedDonor?->user?->name ?? 'Donor'); ?></h2>
            <p class="text-muted mb-1">has successfully donated</p>
            <div class="certificate-units"><?php echo e($request->units_collected ?: $request->units_needed); ?> unit(s) of <?php echo e($request->blood_group); ?> blood</div>
            <p class="mt-2 mb-1">at <strong><?php echo e($request->hospital?->name ?? $request->hospital_name); ?></strong></p>
            <p class="text-muted small"><?php echo e($request->hospital?->fullAddress() ?? $request->hospital_address); ?></p>
            <p class="mt-3 mb-4">on <strong><?php echo e($request->fulfilled_at?->format('d F Y')); ?></strong> for patient code <strong><?php echo e($request->code); ?></strong></p>
        </div>

        <div class="row g-4 align-items-end mt-4">
            <div class="col-4 text-center">
                <div class="cert-line"></div>
                <small class="text-muted">Donor</small>
            </div>
            <div class="col-4 text-center">
                <div class="cert-seal"><i class="fas fa-award"></i></div>
                <small class="text-muted d-block mt-1">Verified</small>
            </div>
            <div class="col-4 text-center">
                <div class="cert-line"></div>
                <small class="text-muted">Blood bank admin</small>
            </div>
        </div>

        <div class="certificate-footer">
            <div>
                <div class="small text-muted">Certificate no.</div>
                <div class="fw-bold"><?php echo e($request->verification_code); ?></div>
            </div>
            <div class="text-end">
                <div class="small text-muted">Verify at</div>
                <div class="fw-semibold" style="font-size:.8rem"><?php echo e(route('verify.show', $request->verification_code)); ?></div>
            </div>
        </div>
    </div>
</div>

<?php echo $__env->make('shared.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php /**PATH C:\Users\jhhar\Downloads\Smart_Blood_Donor_Handover\resources\views/requests/certificate.blade.php ENDPATH**/ ?>