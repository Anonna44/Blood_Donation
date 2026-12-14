<?php echo $__env->make('shared.header', ['title' => 'Blood Bank Stock | Smart Blood Donor'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<h3 class="fw-bold mb-4"><i class="fas fa-warehouse text-danger me-2"></i> Blood Bank Inventory</h3>

<div class="card shadow-sm border-0 rounded-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Blood Group</th>
                    <th>Units Available</th>
                    <th>Low-Stock Threshold</th>
                    <th>Status</th>
                    <th>Update</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $stocks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stock): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><span class="badge badge-blood-<?php echo e($stock->blood_group); ?> fs-6"><?php echo e($stock->blood_group); ?></span></td>
                    <td>
                        <form method="POST" action="<?php echo e(route('admin.stock.update', $stock->id)); ?>" class="d-flex gap-2 align-items-center">
                            <?php echo csrf_field(); ?>
                            <input type="number" name="units_available" value="<?php echo e($stock->units_available); ?>" class="form-control form-control-sm" style="width:90px" min="0">
                            <input type="number" name="min_threshold" value="<?php echo e($stock->min_threshold); ?>" class="form-control form-control-sm" style="width:90px" min="0">
                            <button class="btn btn-sm btn-primary">Save</button>
                        </form>
                    </td>
                    <td class="text-muted small"><?php echo e($stock->min_threshold); ?> units</td>
                    <td>
                        <?php if($stock->isLow()): ?>
                            <span class="badge bg-danger">Low Stock</span>
                        <?php else: ?>
                            <span class="badge bg-success">OK</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-muted small"><?php echo e($stock->updated_at?->diffForHumans()); ?></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
</div>

<?php echo $__env->make('shared.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\My KIndom Project\SMD\resources\views/admin/stocks.blade.php ENDPATH**/ ?>