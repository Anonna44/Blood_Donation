<?php echo $__env->make('shared.header', ['title' => 'New Blood Request | Smart Blood Donor'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<div class="row justify-content-center">
    <div class="col-lg-8">

        <!-- Emergency Alert Banner -->
        <div class="alert alert-danger py-3 px-4 mb-4 rounded-3 d-flex align-items-center gap-3">
            <i class="fas fa-exclamation-triangle fa-2x"></i>
            <div>
                <strong class="text-danger">EMERGENCY BLOOD REQUEST</strong>
                <p class="mb-0 text-muted small">Submit a request and matching donors will be notified. Admins can approve or reject requests.</p>
            </div>
        </div>

        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h4 class="fw-bold mb-0">
                    <i class="fas fa-plus-circle text-danger me-2"></i> Submit Blood Request
                </h4>
            </div>
            <div class="card-body px-4 pb-4">
                <?php if($targetDonor): ?>
                <div class="alert alert-info py-2 px-3 mb-3">
                    <i class="fas fa-user-check me-2"></i>
                    This request is for <strong><?php echo e($targetDonor->user->name); ?></strong>
                    (<?php echo e($targetDonor->blood_group); ?>) — blood group is fixed and this donor will be assigned automatically.
                </div>
                <?php endif; ?>

                <form method="POST" action="<?php echo e(route('requests.store')); ?>" autocomplete="off">
                    <?php echo csrf_field(); ?>
                    <?php if($targetDonor): ?>
                        <input type="hidden" name="donor_id" value="<?php echo e($targetDonor->id); ?>">
                    <?php endif; ?>

                    <h6 class="fw-bold text-danger border-bottom pb-2 mb-3">
                        <i class="fas fa-tint me-2"></i> Blood Requirements
                    </h6>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="blood_group" class="form-label fw-semibold">Blood Group *</label>
                            <?php if($targetDonor): ?>
                                <input type="hidden" name="blood_group" value="<?php echo e($targetDonor->blood_group); ?>">
                            <?php endif; ?>
                            <select name="blood_group" id="blood_group" class="form-select <?php $__errorArgs = ['blood_group'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required onchange="updateInfo()" <?php echo e($targetDonor ? 'disabled' : ''); ?>>
                                <?php
                                    $selectedBg = old('blood_group', $targetDonor->blood_group ?? $prefillBloodGroup ?? '');
                                    $bgLabels = ['O-' => ' (Universal Donor)', 'O+' => ' (Most Common)', 'AB+' => ' (Universal Recipient)'];
                                ?>
                                <option value="">-- Select Blood Group --</option>
                                <?php $__currentLoopData = $bloodGroups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($bg); ?>" <?php echo e($selectedBg === $bg ? 'selected' : ''); ?>><?php echo e($bg); ?><?php echo e($bgLabels[$bg] ?? ''); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <?php $__errorArgs = ['blood_group'];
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
                        <div class="col-md-6">
                            <label for="units_needed" class="form-label fw-semibold">Units Needed *</label>
                            <input type="number" name="units_needed" id="units_needed" class="form-control <?php $__errorArgs = ['units_needed'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('units_needed', 1)); ?>" min="1" max="20" required>
                            <small class="text-muted">1 unit = ~500ml of blood</small>
                            <?php $__errorArgs = ['units_needed'];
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
                    </div>

                    <div id="bloodInfo" class="alert alert-light py-2 px-3 mb-3 d-none rounded-3 border">
                        <small class="fw-semibold text-muted">Blood Group Information:</small>
                        <span id="bloodInfoText" class="text-muted"></span>
                    </div>

                    <h6 class="fw-bold text-danger border-bottom pb-2 mb-3">
                        <i class="fas fa-bolt me-2"></i> Urgency & Timing
                    </h6>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="urgency" class="form-label fw-semibold">Urgency Level</label>
                            <select name="urgency" id="urgency" class="form-select">
                                <option value="normal" <?php echo e(old('urgency','normal') === 'normal' ? 'selected' : ''); ?>>Normal</option>
                                <option value="urgent" <?php echo e(old('urgency') === 'urgent' ? 'selected' : ''); ?>>Urgent</option>
                                <option value="critical" <?php echo e(old('urgency') === 'critical' ? 'selected' : ''); ?>>Critical (Emergency)</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="required_by" class="form-label fw-semibold">Required By (date)</label>
                            <input type="date" name="required_by" id="required_by" class="form-control" value="<?php echo e(old('required_by')); ?>" min="<?php echo e(now()->toDateString()); ?>">
                        </div>
                    </div>

                    <h6 class="fw-bold text-danger border-bottom pb-2 mb-3">
                        <i class="fas fa-user-injured me-2"></i> Patient Information
                    </h6>
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label for="patient_name" class="form-label fw-semibold">Patient Name</label>
                            <input type="text" name="patient_name" id="patient_name" autocomplete="off" class="form-control <?php $__errorArgs = ['patient_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('patient_name')); ?>" placeholder="Patient's full name">
                        </div>
                        <div class="col-md-2">
                            <label for="patient_age" class="form-label fw-semibold">Age</label>
                            <input type="number" name="patient_age" id="patient_age" autocomplete="off" class="form-control" value="<?php echo e(old('patient_age')); ?>" min="0" max="130" placeholder="45">
                        </div>
                        <div class="col-md-2">
                            <label for="patient_gender" class="form-label fw-semibold">Gender</label>
                            <select name="patient_gender" id="patient_gender" class="form-select">
                                <option value="">—</option>
                                <option value="male" <?php if(old('patient_gender') === 'male'): echo 'selected'; endif; ?>>Male</option>
                                <option value="female" <?php if(old('patient_gender') === 'female'): echo 'selected'; endif; ?>>Female</option>
                                <option value="other" <?php if(old('patient_gender') === 'other'): echo 'selected'; endif; ?>>Other</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="relation" class="form-label fw-semibold">Your relation to patient</label>
                            <input type="text" name="relation" id="relation" autocomplete="off" class="form-control" value="<?php echo e(old('relation')); ?>" placeholder="Father, Mother, Brother…">
                        </div>
                        <div class="col-md-6">
                            <label for="contact_phone" class="form-label fw-semibold">Contact phone (for donor/hospital)</label>
                            <input type="text" name="contact_phone" id="contact_phone" autocomplete="off" class="form-control" value="<?php echo e(old('contact_phone', auth()->user()->phone)); ?>" placeholder="+8801XXXXXXXXX">
                            <small class="text-muted">Shown only after a donor accepts — never public.</small>
                        </div>
                        <div class="col-md-6">
                            <label for="reason" class="form-label fw-semibold">Reason for Blood Need</label>
                            <textarea name="reason" id="reason" class="form-control <?php $__errorArgs = ['reason'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" rows="2" placeholder="e.g. Surgery, Accident, Anemia, Cancer treatment"><?php echo e(old('reason')); ?></textarea>
                        </div>
                    </div>

                    <h6 class="fw-bold text-danger border-bottom pb-2 mb-3">
                        <i class="fas fa-hospital me-2"></i> Hospital Information
                    </h6>
                    <div class="row g-3">
                        <div class="col-md-7">
                            <label for="hospital_id" class="form-label fw-semibold">Partner hospital</label>
                            <select name="hospital_id" id="hospital_id" class="form-select <?php $__errorArgs = ['hospital_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                                <option value="">Select a hospital (optional)</option>
                                <?php $__currentLoopData = $hospitals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $h): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($h->id); ?>" <?php if((string) old('hospital_id', request('hospital_id')) === (string) $h->id): echo 'selected'; endif; ?>>
                                        <?php echo e($h->name); ?> — <?php echo e($h->district); ?>, <?php echo e($h->division); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <?php $__errorArgs = ['hospital_id'];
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
                        <div class="col-md-5">
                            <label for="hospital_name" class="form-label fw-semibold">Hospital not in list? Type it</label>
                            <input type="text" name="hospital_name" id="hospital_name" autocomplete="off" class="form-control" value="<?php echo e(old('hospital_name')); ?>" placeholder="Hospital name">
                        </div>
                        <div class="col-12">
                            <label for="hospital_address" class="form-label fw-semibold">Hospital address</label>
                            <input type="text" name="hospital_address" id="hospital_address" autocomplete="off" class="form-control" value="<?php echo e(old('hospital_address')); ?>" placeholder="Ward, road, area">
                        </div>
                    </div>

                    <div class="d-flex gap-2 pt-3">
                        <button type="submit" class="btn btn-danger px-4">
                            <i class="fas fa-paper-plane me-2"></i> Submit Request
                        </button>
                        <a href="<?php echo e(route('dashboard')); ?>" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
function updateInfo() {
    const bg = document.getElementById('blood_group').value;
    const infoDiv = document.getElementById('bloodInfo');
    const infoText = document.getElementById('bloodInfoText');

    if (!bg) {
        infoDiv.classList.add('d-none');
        return;
    }

    const info = {
        'O-': 'Universal Donor — can donate to anyone. Highest demand.',
        'O+': 'Most common blood type. High demand for red blood cells.',
        'A-': 'Can donate to A-, A+, AB-, AB+. Moderate demand.',
        'A+': 'Common blood type. Can donate to A+, AB+.',
        'B-': 'Rare group. Can donate to B-, B+, AB-, AB+.',
        'B+': 'Can donate to B+, AB+. Moderate demand.',
        'AB-': 'Universal Plasma donor. Very rare.',
        'AB+': 'Universal Recipient — can receive from any blood type.',
    };

    infoText.textContent = info[bg] || 'Blood type information loaded.';
    infoDiv.classList.remove('d-none');
}

// Show blood info if a value is pre-selected
document.addEventListener('DOMContentLoaded', function() {
    if (document.getElementById('blood_group').value) {
        updateInfo();
    }
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('shared.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php /**PATH C:\Users\jhhar\Downloads\Smart_Blood_Donor_Handover\resources\views/requests/create.blade.php ENDPATH**/ ?>