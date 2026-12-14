<?php echo $__env->make('shared.header', ['title' => 'Notifications | Smart Blood Donor'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0"><i class="fas fa-bell text-danger me-2"></i> Notifications</h3>
    <form method="POST" action="<?php echo e(route('notifications.readAll')); ?>">
        <?php echo csrf_field(); ?>
        <button class="btn btn-outline-secondary btn-sm">Mark all as read</button>
    </form>
</div>

<div class="card shadow-sm border-0 rounded-3">
    <div class="list-group list-group-flush">
        <?php $__empty_1 = true; $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <a href="<?php echo e(route('notifications.open', $n->id)); ?>" class="list-group-item list-group-item-action <?php echo e($n->read_at ? '' : 'notification-unread'); ?>">
                <div class="d-flex justify-content-between gap-3">
                    <div class="d-flex gap-2">
                        <span class="activity-icon"><i class="fas <?php echo e($n->data['icon'] ?? 'fa-bell'); ?>"></i></span>
                        <div>
                            <strong><?php echo e($n->data['title'] ?? 'Notification'); ?></strong>
                            <p class="mb-1 text-muted small"><?php echo e($n->data['message'] ?? ''); ?></p>
                        </div>
                    </div>
                    <small class="text-muted"><?php echo e($n->created_at->diffForHumans()); ?></small>
                </div>
            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="p-4 text-center text-muted">No notifications yet.</div>
        <?php endif; ?>
    </div>
</div>

<div class="mt-3"><?php echo e($notifications->links()); ?></div>

<?php echo $__env->make('shared.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\jhhar\Downloads\Smart_Blood_Donor_Handover\resources\views/notifications/index.blade.php ENDPATH**/ ?>