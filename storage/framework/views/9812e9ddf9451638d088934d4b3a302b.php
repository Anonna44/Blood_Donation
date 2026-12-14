<?php ($editing = (bool) $myDonorProfile); ?>
<?php echo $__env->make('shared.header', ['title' => ($editing ? 'Update Donor Profile' : 'Create Donor Profile') . ' | Smart Blood Donor'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0 rounded-3 mb-4">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h4 class="fw-bold mb-0">
                    <i class="fas fa-user-md text-danger me-2"></i>
                    <?php echo e($editing ? 'Update Donor Profile' : 'Donor Registration'); ?>

                </h4>
                <p class="text-muted mb-0 small">
                    <?php echo e($editing ? 'Keep your blood group, availability and location up to date' : 'Become a life-saver by registering your blood profile'); ?>

                </p>
            </div>
            <div class="card-body px-4 pb-4">
                <?php if($editing): ?>
                <div class="alert alert-info py-2 px-3 mb-3">
                    <i class="fas fa-check-circle me-2"></i>
                    You already have a donor profile. Changes made here update it.
                    <a href="<?php echo e(route('donors.show', $myDonorProfile->id)); ?>" class="fw-semibold">View public profile</a>
                </div>
                <?php endif; ?>

                <form method="POST" action="<?php echo e($editing ? route('donors.update', $myDonorProfile->id) : route('donors.store')); ?>" id="donorForm">
                    <?php echo csrf_field(); ?>
                    <?php if($editing): ?>
                        <?php echo method_field('PUT'); ?>
                    <?php endif; ?>

                    <h6 class="fw-bold text-danger border-bottom pb-2 mb-3">
                        <i class="fas fa-tint me-2"></i> Blood Information
                    </h6>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="blood_group" class="form-label fw-semibold">Blood Group *</label>
                            <select name="blood_group" id="blood_group" class="form-select <?php $__errorArgs = ['blood_group'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                                <option value="">-- Select --</option>
                                <?php $__currentLoopData = $bloodGroups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($bg); ?>" <?php echo e(old('blood_group', $myDonorProfile->blood_group ?? '') === $bg ? 'selected' : ''); ?>><?php echo e($bg); ?></option>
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
                            <label class="form-label fw-semibold">Availability Status</label>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_available" id="is_available" value="1"
                                    <?php echo e(old('is_available', $editing ? $myDonorProfile->is_available : true) ? 'checked' : ''); ?>>
                                <label class="form-check-label" for="is_available">
                                    <i class="fas fa-check-circle text-success me-1"></i> Mark me as available for donation
                                </label>
                                <small class="text-muted d-block mt-1">Make sure you're healthy and ready to donate before enabling this.</small>
                            </div>
                        </div>
                    </div>

                    <h6 class="fw-bold text-danger border-bottom pb-2 mb-3">
                        <i class="fas fa-map-marker-alt me-2"></i> Location Details
                    </h6>
                    <div class="row g-3 mb-3">
                        <div class="col-md-8">
                            <label for="address" class="form-label fw-semibold">Full Address</label>
                            <textarea name="address" id="address" class="form-control" rows="2" placeholder="Your complete address (optional but recommended for nearby donors)"><?php echo e(old('address', $myDonorProfile->address ?? '')); ?></textarea>
                        </div>
                        <div class="col-md-4">
                            <label for="city" class="form-label fw-semibold">City</label>
                            <input type="text" name="city" id="city" class="form-control <?php $__errorArgs = ['city'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('city', $myDonorProfile->city ?? '')); ?>" placeholder="City name">
                            <?php $__errorArgs = ['city'];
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
                        <div class="col-md-4">
                            <label for="state" class="form-label fw-semibold">State</label>
                            <input type="text" name="state" id="state" class="form-control" value="<?php echo e(old('state', $myDonorProfile->state ?? '')); ?>" placeholder="State name">
                        </div>
                        <div class="col-md-4">
                            <label for="latitude" class="form-label fw-semibold">Latitude</label>
                            <input type="number" step="any" name="latitude" id="latitude" class="form-control" value="<?php echo e(old('latitude', $myDonorProfile->latitude ?? '')); ?>" placeholder="Auto-detect">
                            <small class="text-muted">Use "Find Location" button</small>
                        </div>
                        <div class="col-md-4">
                            <label for="longitude" class="form-label fw-semibold">Longitude</label>
                            <input type="number" step="any" name="longitude" id="longitude" class="form-control" value="<?php echo e(old('longitude', $myDonorProfile->longitude ?? '')); ?>" placeholder="Auto-detect">
                        </div>
                    </div>
                    <div class="mb-3">
                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="findLocation()">
                            <i class="fas fa-crosshairs me-2"></i> Find My Location
                        </button>
                    </div>

                    <h6 class="fw-bold text-danger border-bottom pb-2 mb-3">
                        <i class="fas fa-hospital me-2"></i> Medical Information
                    </h6>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="hospital_affiliation" class="form-label fw-semibold">Hospital Affiliation</label>
                            <input type="text" name="hospital_affiliation" id="hospital_affiliation" class="form-control" value="<?php echo e(old('hospital_affiliation', $myDonorProfile->hospital_affiliation ?? '')); ?>" placeholder="Name of hospital you work at or are affiliated with">
                            <small class="text-muted">Donors affiliated with hospitals are highly sought after</small>
                        </div>
                        <div class="col-md-6">
                            <label for="medical_notes" class="form-label fw-semibold">Medical Notes</label>
                            <textarea name="medical_notes" id="medical_notes" class="form-control" rows="3" placeholder="Any special medical information (e.g. fit for platelet donation, rare blood type notes, allergies)"><?php echo e(old('medical_notes', $myDonorProfile->medical_notes ?? '')); ?></textarea>
                        </div>
                    </div>

                    <div class="d-flex gap-2 pt-2">
                        <button type="submit" class="btn btn-danger px-4">
                            <?php if($editing): ?>
                                <i class="fas fa-floppy-disk me-2"></i> Save Changes
                            <?php else: ?>
                                <i class="fas fa-user-plus me-2"></i> Register as Donor
                            <?php endif; ?>
                        </button>
                        <a href="<?php echo e($editing ? route('donors.show', $myDonorProfile->id) : route('dashboard')); ?>" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Blood Group Info Cards -->
        <div class="row g-3">
            <?php $__currentLoopData = $bloodGroups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-6 col-md-3 col-lg-2">
                <div class="card border-0 rounded-3 p-2 text-center hover-card">
                    <span class="badge badge-blood-<?php echo e($bg); ?> fs-5 px-3"><?php echo e($bg); ?></span>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
function findLocation() {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            function(position) {
                document.getElementById('latitude').value = position.coords.latitude.toFixed(6);
                document.getElementById('longitude').value = position.coords.longitude.toFixed(6);
                alert('Location detected! Your coordinates have been filled in.');
            },
            function(error) {
                let msg = 'Unable to retrieve your location.';
                if (error.code === 1) msg = 'Location access denied. Please enable location permissions.';
                if (error.code === 2) msg = 'Location unavailable. Try again later.';
                alert(msg);
            }, {
                enableHighAccuracy: true,
                timeout: 10000,
                maximumAge: 0
            }
        );
    } else {
        alert('Geolocation is not supported by your browser. Please enter coordinates manually.');
    }
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('shared.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php /**PATH F:\My KIndom Project\SMD\resources\views/donors/create.blade.php ENDPATH**/ ?>