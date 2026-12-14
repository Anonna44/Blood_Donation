<?php $__env->startSection('title', 'Smart Blood Donor — Blood donation network of Bangladesh'); ?>

<?php $__env->startSection('content'); ?>
<section class="hero-section">
    <div class="hero-bg" style="background-image:url('<?php echo e(asset('images/hero.jpg')); ?>')"></div>
    <div class="container hero-content">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <span class="hero-eyebrow"><i class="fas fa-shield-heart me-2"></i> Verified donors · 8 divisions · 24/7</span>
                <h1 class="hero-title">Every drop counts.<br>Find blood in <span>minutes</span>.</h1>
                <p class="hero-lead">
                    One connected network for patients, donors, hospitals and the blood bank.
                    Raise an emergency request, get matched with a nearby eligible donor, and track
                    every step until the donation is verified — with a certificate anyone can check.
                </p>
                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="<?php echo e(auth()->check() ? route('requests.create') : route('login')); ?>" class="btn btn-hero-primary btn-lg">
                        <i class="fas fa-droplet me-2"></i> Request blood now
                    </a>
                    <a href="<?php echo e(auth()->check() ? route('requests.opportunities') : route('register')); ?>" class="btn btn-hero-ghost btn-lg">
                        <i class="fas fa-hand-holding-heart me-2"></i> Become a donor
                    </a>
                </div>
                <div class="hero-trust mt-4">
                    <span><i class="fas fa-circle-check"></i> 56-day safety rule</span>
                    <span><i class="fas fa-circle-check"></i> Hospital-verified donations</span>
                    <span><i class="fas fa-circle-check"></i> Contact details stay private</span>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="hero-card">
                    <div class="hero-card-head">
                        <span class="live-dot"></span> Live network status
                    </div>
                    <div class="row g-3 text-center">
                        <div class="col-6">
                            <div class="hero-stat"><?php echo e(number_format($stats['donors'])); ?></div>
                            <div class="hero-stat-label">Registered donors</div>
                        </div>
                        <div class="col-6">
                            <div class="hero-stat"><?php echo e(number_format($stats['available'])); ?></div>
                            <div class="hero-stat-label">Available now</div>
                        </div>
                        <div class="col-6">
                            <div class="hero-stat"><?php echo e(number_format($stats['hospitals'])); ?></div>
                            <div class="hero-stat-label">Partner hospitals</div>
                        </div>
                        <div class="col-6">
                            <div class="hero-stat"><?php echo e(number_format($stats['lives'])); ?></div>
                            <div class="hero-stat-label">Units delivered</div>
                        </div>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="small text-white-50">Open requests right now</div>
                            <div class="fw-bold fs-4 text-white"><?php echo e($stats['active']); ?></div>
                        </div>
                        <a href="<?php echo e(route('hospitals.index')); ?>" class="btn btn-sm btn-outline-light">
                            Hospital network <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<section class="section-pad bg-white">
    <div class="container">
        <div class="section-head text-center">
            <span class="section-eyebrow">The full process</span>
            <h2 class="section-title">From emergency call to verified donation</h2>
            <p class="section-sub">Five clear steps. Every actor knows exactly what to do and who confirms what.</p>
        </div>

        <div class="row g-4">
            <?php $__currentLoopData = [
                ['fa-paper-plane', '1', 'Family requests blood', 'Patient family submits the request and gets a tracking code. The blood bank admin is notified instantly.'],
                ['fa-shield-heart', '2', 'Admin verifies & approves', 'Admin reviews the case, assigns the hospital and publishes it to matching donors in the same blood group.'],
                ['fa-hand-holding-droplet', '3', 'Donor accepts', 'An eligible donor accepts, picks an appointment slot, and contact details unlock for both sides.'],
                ['fa-syringe', '4', 'Hospital verifies at desk', 'The donor shows a 6-digit donation code. Hospital staff verify it — the donation is recorded automatically.'],
                ['fa-award', '5', 'Three-way confirmation', 'Donor, family and hospital each confirm. The request completes and a public certificate is issued.'],
            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$icon, $n, $title, $text]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-md-6 col-xl-4">
                <div class="step-card h-100">
                    <span class="step-number"><?php echo e($n); ?></span>
                    <div class="step-icon"><i class="fas <?php echo e($icon); ?>"></i></div>
                    <h5><?php echo e($title); ?></h5>
                    <p class="mb-0"><?php echo e($text); ?></p>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            <div class="col-md-6 col-xl-4">
                <div class="step-card step-card-accent h-100">
                    <span class="step-number">✓</span>
                    <div class="step-icon"><i class="fas fa-magnifying-glass-chart"></i></div>
                    <h5>Anyone can verify</h5>
                    <p class="mb-0">Every completed donation gets a certificate number that anyone — employer, hospital or family — can check on the public verification page.</p>
                    <a href="<?php echo e(route('verify.form')); ?>" class="fw-semibold small d-inline-block mt-3">Verify a certificate <i class="fas fa-arrow-right ms-1"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>


<section class="section-pad bg-soft">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <span class="section-eyebrow">Blood bank inventory</span>
                <h2 class="section-title mb-1">Live stock across the network</h2>
                <p class="section-sub mb-0">Updated by the blood bank control room after every verified donation.</p>
            </div>
            <a href="<?php echo e(route('hospitals.index')); ?>" class="btn btn-outline-brand">
                <i class="fas fa-hospital me-2"></i> Browse hospitals
            </a>
        </div>

        <div class="row g-3">
            <?php $__currentLoopData = $stock; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-6 col-md-3 col-xl-3">
                    <div class="stock-card <?php echo e($item->isLow() ? 'stock-low' : ''); ?>">
                        <div class="d-flex justify-content-between align-items-start">
                            <span class="blood-chip"><?php echo e($item->blood_group); ?></span>
                            <?php if($item->isLow()): ?>
                                <span class="badge bg-danger">Low</span>
                            <?php else: ?>
                                <span class="badge bg-success-subtle text-success">Healthy</span>
                            <?php endif; ?>
                        </div>
                        <div class="stock-units"><?php echo e($item->units_available); ?><small> units</small></div>
                        <div class="stock-meter">
                            <span style="width: <?php echo e(min(100, ($item->units_available / max(1, $item->min_threshold * 4)) * 100)); ?>%"></span>
                        </div>
                        <div class="small text-muted mt-2">Minimum required: <?php echo e($item->min_threshold); ?></div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>


<section class="section-pad bg-white">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <span class="section-eyebrow">Where donations happen</span>
                <h2 class="section-title mb-1">Partner hospitals in all 8 divisions</h2>
                <p class="section-sub mb-0">Government, private and trust hospitals — each with a blood bank status and contact number.</p>
            </div>
            <a href="<?php echo e(route('hospitals.index')); ?>" class="btn btn-outline-brand">All <?php echo e($stats['hospitals']); ?> hospitals <i class="fas fa-arrow-right ms-1"></i></a>
        </div>

        <div class="row g-4">
            <?php $__currentLoopData = $featured; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hospital): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-md-6 col-xl-4">
                    <a href="<?php echo e(route('hospitals.show', $hospital->id)); ?>" class="hospital-card">
                        <div class="hospital-media" style="background-image:url('<?php echo e(asset($hospital->image ?: 'images/bloodbank.jpg')); ?>')">
                            <span class="badge bg-<?php echo e($hospital->typeColor()); ?> hospital-badge"><?php echo e($hospital->typeLabel()); ?></span>
                        </div>
                        <div class="hospital-body">
                            <div class="d-flex justify-content-between align-items-start gap-2">
                                <h5 class="mb-1"><?php echo e($hospital->name); ?></h5>
                                <span class="blood-chip small"><?php echo e($hospital->division); ?></span>
                            </div>
                            <p class="text-muted small mb-2"><i class="fas fa-location-dot me-1"></i> <?php echo e($hospital->district); ?></p>
                            <div class="d-flex flex-wrap gap-2 small">
                                <?php if($hospital->has_blood_bank): ?>
                                    <span class="pill pill-green"><i class="fas fa-droplet me-1"></i> Blood bank</span>
                                <?php endif; ?>
                                <?php if($hospital->is_24_7): ?>
                                    <span class="pill pill-blue"><i class="fas fa-clock me-1"></i> 24/7</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>


<section class="section-pad bg-soft">
    <div class="container">
        <div class="section-head text-center">
            <span class="section-eyebrow">One system, four roles</span>
            <h2 class="section-title">Everybody sees exactly what they need</h2>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-xl-3">
                <div class="role-card h-100">
                    <i class="fas fa-people-roof"></i>
                    <h5>Patient family</h5>
                    <ul>
                        <li>Submit request in 2 minutes</li>
                        <li>Track live status &amp; ETA</li>
                        <li>Chat safely with donor</li>
                        <li>Confirm receipt</li>
                    </ul>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="role-card h-100">
                    <i class="fas fa-hand-holding-droplet"></i>
                    <h5>Donor</h5>
                    <ul>
                        <li>Get matched by group &amp; area</li>
                        <li>Accept with an appointment</li>
                        <li>6-digit donation code</li>
                        <li>Certificate &amp; hero badge</li>
                    </ul>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="role-card h-100">
                    <i class="fas fa-hospital"></i>
                    <h5>Hospital</h5>
                    <ul>
                        <li>See expected donations</li>
                        <li>Verify at the desk</li>
                        <li>Confirm blood collected</li>
                        <li>Own dashboard &amp; record</li>
                    </ul>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="role-card h-100">
                    <i class="fas fa-shield-halved"></i>
                    <h5>Blood bank admin</h5>
                    <ul>
                        <li>Approve &amp; prioritise</li>
                        <li>Smart donor ranking</li>
                        <li>Stock &amp; analytics</li>
                        <li>Certificate audit trail</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>


<section class="section-pad bg-white">
    <div class="container">
        <div class="verify-banner">
            <div class="row align-items-center g-4">
                <div class="col-lg-6">
                    <span class="section-eyebrow text-danger">Certificate verification</span>
                    <h2 class="section-title mb-2">Check a donation certificate</h2>
                    <p class="text-muted mb-0">
                        Every completed donation receives a certificate number like
                        <code>SMD-2026-A1B2C3</code>. Enter it to confirm the donor, hospital and date —
                        no login needed.
                    </p>
                </div>
                <div class="col-lg-6">
                    <form method="POST" action="<?php echo e(route('verify.lookup')); ?>" class="d-flex gap-2">
                        <?php echo csrf_field(); ?>
                        <input type="text" name="code" class="form-control form-control-lg" placeholder="SMD-2026-A1B2C3" required>
                        <button class="btn btn-brand btn-lg px-4"><i class="fas fa-magnifying-glass"></i></button>
                    </form>
                    <?php if(session('error')): ?>
                        <div class="text-danger small mt-2"><?php echo e(session('error')); ?></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="cta-section">
    <div class="container text-center">
        <h2 class="mb-3">Someone near you needs blood today.</h2>
        <p class="mb-4 mx-auto" style="max-width:620px;">
            Register once, keep your availability updated, and you will be matched only when you are
            eligible and nearby. No spam calls, no public phone numbers.
        </p>
        <div class="d-flex justify-content-center flex-wrap gap-3">
            <a href="<?php echo e(route('register')); ?>" class="btn btn-light btn-lg text-danger fw-semibold">
                <i class="fas fa-user-plus me-2"></i> Create free account
            </a>
            <a href="<?php echo e(route('how')); ?>" class="btn btn-outline-light btn-lg">See how it works</a>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\jhhar\Downloads\Smart_Blood_Donor_Handover\resources\views/landing.blade.php ENDPATH**/ ?>