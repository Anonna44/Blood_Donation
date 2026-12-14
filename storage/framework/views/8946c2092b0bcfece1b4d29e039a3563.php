<?php echo $__env->make('shared.header', ['title' => 'Hospital Network | Admin'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<div class="portal-head mb-4">
    <div>
        <span class="section-eyebrow text-danger">Admin</span>
        <h3 class="fw-bold mb-1">Hospital network</h3>
        <p class="text-muted small mb-0"><?php echo e($hospitals->total()); ?> hospitals across <?php echo e($byDivision->count()); ?> divisions. Inactive hospitals cannot receive new requests.</p>
    </div>
    <a href="<?php echo e(route('admin.dashboard')); ?>" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left me-1"></i> Control room</a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="bg-light">
                        <tr><th>Hospital</th><th>Division</th><th>Type</th><th>Requests</th><th>Status</th><th></th></tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $hospitals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $h): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td>
                                <div class="fw-semibold small"><?php echo e($h->name); ?></div>
                                <small class="text-muted"><?php echo e($h->district); ?> · <?php echo e($h->phone ?? 'no phone'); ?></small>
                            </td>
                            <td class="small"><?php echo e($h->division); ?></td>
                            <td><span class="badge bg-<?php echo e($h->typeColor()); ?>"><?php echo e($h->typeLabel()); ?></span></td>
                            <td class="small"><?php echo e($h->requests_count); ?></td>
                            <td>
                                <span class="badge bg-<?php echo e($h->is_active ? 'success' : 'secondary'); ?>"><?php echo e($h->is_active ? 'Active' : 'Inactive'); ?></span>
                            </td>
                            <td class="text-end">
                                <form method="POST" action="<?php echo e(route('admin.hospitals.toggle', $h->id)); ?>">
                                    <?php echo csrf_field(); ?>
                                    <button class="btn btn-sm btn-outline-secondary"><?php echo e($h->is_active ? 'Disable' : 'Enable'); ?></button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-3"><?php echo e($hospitals->links()); ?></div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0"><i class="fas fa-plus text-danger me-2"></i> Add hospital</h5>
            </div>
            <div class="card-body px-4 pb-4">
                <form method="POST" action="<?php echo e(route('admin.hospitals.store')); ?>">
                    <?php echo csrf_field(); ?>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Name</label>
                        <input type="text" name="name" class="form-control form-control-sm" required>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Division</label>
                            <select name="division" class="form-select form-select-sm" required>
                                <?php $__currentLoopData = \App\Models\Hospital::DIVISIONS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($d); ?>"><?php echo e($d); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">District</label>
                            <input type="text" name="district" class="form-control form-control-sm" required>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Address</label>
                        <input type="text" name="address" class="form-control form-control-sm">
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-7">
                            <label class="form-label small fw-semibold">Phone</label>
                            <input type="text" name="phone" class="form-control form-control-sm">
                        </div>
                        <div class="col-5">
                            <label class="form-label small fw-semibold">Type</label>
                            <select name="type" class="form-select form-select-sm">
                                <option value="government">Government</option>
                                <option value="private">Private</option>
                                <option value="trust">Trust / NGO</option>
                            </select>
                        </div>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Latitude</label>
                            <input type="text" name="latitude" class="form-control form-control-sm" placeholder="23.8103">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Longitude</label>
                            <input type="text" name="longitude" class="form-control form-control-sm" placeholder="90.4125">
                        </div>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Beds</label>
                            <input type="number" name="beds" class="form-control form-control-sm" min="0">
                        </div>
                        <div class="col-6 d-flex align-items-end">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="has_blood_bank" value="1" checked id="hbb">
                                <label class="form-check-label small" for="hbb">Blood bank</label>
                            </div>
                        </div>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="is_24_7" value="1" checked id="h247">
                        <label class="form-check-label small" for="h247">Open 24/7</label>
                    </div>
                    <button class="btn btn-brand w-100 btn-sm"><i class="fas fa-plus me-1"></i> Add to network</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php echo $__env->make('shared.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php /**PATH F:\My KIndom Project\SMD\resources\views/admin/hospitals.blade.php ENDPATH**/ ?>