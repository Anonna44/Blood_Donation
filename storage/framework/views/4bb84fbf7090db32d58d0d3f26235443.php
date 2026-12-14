<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($title ?? 'Smart Blood Donor'); ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?php echo e(asset('css/style.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/advanced.css')); ?>">
    <?php echo $__env->yieldPushContent('head'); ?>
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark app-navbar sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="<?php echo e(auth()->check() ? route('dashboard') : route('login')); ?>">
                <span class="brand-mark"><i class="fas fa-droplet"></i></span>
                <span class="brand-text">
                    <span class="brand-title">Smart Blood Donor</span>
                    <small class="brand-sub d-none d-sm-block">Emergency Management System</small>
                </span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                    aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <?php if(auth()->guard()->check()): ?>
                    <ul class="navbar-nav ms-auto align-items-lg-center">
                        <li class="nav-item">
                            <a href="<?php echo e(route('dashboard')); ?>" class="nav-link <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>">
                                <i class="fas fa-house me-1"></i> <?php echo e(request()->user()->role === 'admin' ? 'Admin Home' : 'Dashboard'); ?>

                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?php echo e(route('hospitals.index')); ?>" class="nav-link <?php echo e(request()->routeIs('hospitals.*') ? 'active' : ''); ?>">
                                <i class="fas fa-hospital me-1"></i> Hospitals
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?php echo e(route('map')); ?>" class="nav-link <?php echo e(request()->routeIs('map') ? 'active' : ''); ?>">
                                <i class="fas fa-map-location-dot me-1"></i> Map
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?php echo e(route('donors.index')); ?>" class="nav-link <?php echo e(request()->routeIs('donors.*') ? 'active' : ''); ?>">
                                <i class="fas fa-user-doctor me-1"></i> Donors
                            </a>
                        </li>
                        <li class="nav-item">
                            <?php if(request()->user()->isAdmin()): ?>
                                <a href="<?php echo e(route('requests.index')); ?>" class="nav-link <?php echo e(request()->routeIs('requests.index') ? 'active' : ''); ?>">
                                    <i class="fas fa-droplet me-1"></i> All Requests
                                </a>
                            <?php else: ?>
                                <a href="<?php echo e(route('requests.mine')); ?>" class="nav-link <?php echo e(request()->routeIs('requests.mine') ? 'active' : ''); ?>">
                                    <i class="fas fa-droplet me-1"></i> My Requests
                                </a>
                            <?php endif; ?>
                        </li>
                        <?php if(request()->user()->isAdmin()): ?>
                            <li class="nav-item">
                                <a href="<?php echo e(route('admin.dashboard')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.*') ? 'active' : ''); ?>">
                                    <i class="fas fa-shield-halved me-1"></i> Admin
                                </a>
                            </li>
                        <?php endif; ?>
                        <li class="nav-item dropdown ms-lg-2 mt-2 mt-lg-0">
                            <a class="nav-link position-relative" href="<?php echo e(route('notifications.index')); ?>" title="Notifications">
                                <i class="fas fa-bell"></i>
                                <?php $unread = auth()->user()->unreadNotifications->count(); ?>
                                <?php if($unread > 0): ?>
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:10px;"><?php echo e($unread); ?></span>
                                <?php endif; ?>
                            </a>
                        </li>
                        <li class="nav-item dropdown ms-lg-2 mt-2 mt-lg-0">
                            <button class="btn btn-user dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-circle-user me-1"></i>
                                <span class="d-none d-sm-inline"><?php echo e(request()->user()->name); ?></span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow">
                                <li><span class="dropdown-item-text small text-muted"><?php echo e(ucfirst(request()->user()->role)); ?></span></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="<?php echo e(route('dashboard')); ?>"><i class="fas fa-house me-2"></i> Dashboard</a></li>
                                <li><a class="dropdown-item" href="<?php echo e(route('requests.mine')); ?>"><i class="fas fa-file-medical me-2"></i> My Requests</a></li>
                                <?php if(request()->user()->isDonor()): ?>
                                    <li><a class="dropdown-item" href="<?php echo e(route('requests.opportunities')); ?>"><i class="fas fa-bolt me-2"></i> Donation Opportunities</a></li>
                                    <?php if(request()->user()->donorProfile): ?>
                                        <li><a class="dropdown-item" href="<?php echo e(route('donors.show', request()->user()->donorProfile->id)); ?>"><i class="fas fa-id-card me-2"></i> My Donor Profile</a></li>
                                    <?php endif; ?>
                                    <li><a class="dropdown-item" href="<?php echo e(route('donors.create')); ?>"><i class="fas fa-user-edit me-2"></i> Edit Donor Profile</a></li>
                                    <li><a class="dropdown-item" href="<?php echo e(route('donors.mydonations')); ?>"><i class="fas fa-clock-rotate-left me-2"></i> My Donations</a></li>
                                <?php else: ?>
                                    <li><a class="dropdown-item" href="<?php echo e(route('donors.create')); ?>"><i class="fas fa-hand-holding-heart me-2"></i> Become a Donor</a></li>
                                <?php endif; ?>
                                <?php if(request()->user()->isAdmin()): ?>
                                    <li><a class="dropdown-item" href="<?php echo e(route('admin.dashboard')); ?>"><i class="fas fa-shield-halved me-2"></i> Admin Panel</a></li>
                                    <li><a class="dropdown-item" href="<?php echo e(route('admin.hospitals')); ?>"><i class="fas fa-hospital me-2"></i> Hospital Network</a></li>
                                <?php endif; ?>
                                <?php if(request()->user()->isHospital()): ?>
                                    <li><a class="dropdown-item" href="<?php echo e(route('hospital.dashboard')); ?>"><i class="fas fa-hospital-user me-2"></i> Hospital Portal</a></li>
                                <?php endif; ?>
                                <li><a class="dropdown-item" href="<?php echo e(route('how')); ?>"><i class="fas fa-circle-question me-2"></i> How it works</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="<?php echo e(route('logout')); ?>" class="px-1">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="fas fa-right-from-bracket me-2"></i> Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    </ul>
                <?php else: ?>
                    <div class="d-flex flex-column flex-lg-row gap-2 ms-lg-auto mt-3 mt-lg-0">
                        <a href="<?php echo e(route('login')); ?>" class="btn btn-light btn-sm"><i class="fas fa-right-to-bracket me-1"></i> Login</a>
                        <a href="<?php echo e(route('register')); ?>" class="btn btn-outline-light btn-sm"><i class="fas fa-user-plus me-1"></i> Register</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </nav>
    <main class="container py-4">
        <?php if(session('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-circle-check me-2"></i> <?php echo e(session('success')); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if(session('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-triangle-exclamation me-2"></i> <?php echo e(session('error')); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if($errors->any()): ?>
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <i class="fas fa-circle-exclamation me-2"></i> Please fix the following errors:
                <ul class="mb-0 mt-2">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
<?php /**PATH C:\Users\jhhar\Downloads\Smart_Blood_Donor_Handover\resources\views/shared/header.blade.php ENDPATH**/ ?>