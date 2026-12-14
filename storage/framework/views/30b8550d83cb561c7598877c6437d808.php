<?php echo $__env->make('shared.header', ['title' => $request->code . ' | Smart Blood Donor'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<?php
    $viewerDonorId = $myDonor?->id;
    $isAssignedDonor = $viewerDonorId && $request->assigned_donor_id === $viewerDonorId;
    $isRequester = $request->requester_id === $viewer->id;
    $steps = $request->progressSteps();
    $donorUser = $request->donorUser();
?>


<div class="request-head mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="request-code"><?php echo e($request->code); ?></span>
                <span class="badge bg-<?php echo e($request->statusColor()); ?>"><?php echo e($request->statusLabel()); ?></span>
                <span class="badge bg-<?php echo e($request->urgencyColor()); ?>"><?php echo e($request->urgencyLabel()); ?></span>
            </div>
            <h4 class="fw-bold mb-1">
                <span class="blood-chip"><?php echo e($request->blood_group); ?></span>
                <?php echo e($request->units_needed); ?> unit(s) needed
                <?php if($request->hospital): ?>
                    at <?php echo e($request->hospital->name); ?>

                <?php elseif($request->hospital_name): ?>
                    at <?php echo e($request->hospital_name); ?>

                <?php endif; ?>
            </h4>
            <p class="text-muted small mb-0">
                Submitted <?php echo e($request->created_at->format('d M Y, g:i A')); ?>

                <?php if($request->required_by): ?> · Required by <?php echo e($request->required_by->format('d M Y')); ?> <?php endif; ?>
                · Patient: <?php echo e($request->patient_name ?? 'not specified'); ?>

            </p>
        </div>
        <div class="d-flex gap-2">
            <?php if($request->status === 'fulfilled'): ?>
                <a href="<?php echo e(route('requests.certificate', $request->id)); ?>" class="btn btn-brand btn-sm">
                    <i class="fas fa-award me-1"></i> Certificate
                </a>
            <?php endif; ?>
            <?php if($request->status === 'donor_accepted' && ($viewer->isHospital() || $viewer->isAdmin())): ?>
                <a href="#verify" class="btn btn-outline-danger btn-sm"><i class="fas fa-syringe me-1"></i> Verify</a>
            <?php endif; ?>
            <a href="<?php echo e(route('requests.index')); ?>" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left"></i></a>
        </div>
    </div>

    
    <div class="flow-timeline mt-4">
        <?php $__currentLoopData = $steps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="flow-step flow-<?php echo e($step['state']); ?>">
                <div class="flow-dot"><i class="fas <?php echo e($step['icon']); ?>"></i></div>
                <div class="flow-label"><?php echo e($step['label']); ?></div>
                <div class="flow-time">
                    <?php echo e($step['at'] ? $step['at']->format('d M, g:i A') : ($step['state'] === 'current' ? 'In progress' : '—')); ?>

                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <?php if($request->status === 'rejected' && $request->rejection_reason): ?>
        <div class="alert alert-danger py-2 px-3 mb-0 mt-3">
            <i class="fas fa-circle-xmark me-2"></i> <strong>Rejected:</strong> <?php echo e($request->rejection_reason); ?>

        </div>
    <?php endif; ?>
</div>

<div class="row g-4">
    
    <div class="col-lg-8">

        
        <?php if($viewer->isAdmin() && $request->status === 'pending'): ?>
        <div class="action-card action-admin mb-4">
            <h5 class="fw-bold mb-1"><i class="fas fa-shield-halved me-2"></i> Admin decision</h5>
            <p class="small text-muted mb-3">Verify the case, choose the hospital, then approve. Donors of <?php echo e($request->blood_group); ?> will be notified instantly.</p>
            <form method="POST" action="<?php echo e(route('requests.approve', $request->id)); ?>" class="row g-2 align-items-end mb-3">
                <?php echo csrf_field(); ?>
                <div class="col-md-5">
                    <label class="form-label small fw-semibold">Hospital</label>
                    <select name="hospital_id" class="form-select form-select-sm">
                        <option value="">Keep current / not set</option>
                        <?php $__currentLoopData = $hospitals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $h): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($h->id); ?>" <?php if($request->hospital_id === $h->id): echo 'selected'; endif; ?>><?php echo e($h->name); ?> — <?php echo e($h->district); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Assign donor (optional)</label>
                    <select name="donor_id" class="form-select form-select-sm">
                        <option value="">Let donors accept</option>
                        <?php $__currentLoopData = $smartCandidates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($c->id); ?>"><?php echo e($c->user->name); ?> (score <?php echo e($c->score); ?>)</option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <button class="btn btn-success w-100 btn-sm"><i class="fas fa-circle-check me-1"></i> Approve</button>
                </div>
            </form>

            <form method="POST" action="<?php echo e(route('requests.reject', $request->id)); ?>" class="row g-2 align-items-end">
                <?php echo csrf_field(); ?>
                <div class="col-md-9">
                    <label class="form-label small fw-semibold">Reject reason (sent to family)</label>
                    <input type="text" name="rejection_reason" class="form-control form-control-sm" placeholder="e.g. duplicate request / invalid information" required>
                </div>
                <div class="col-md-3">
                    <button class="btn btn-outline-danger w-100 btn-sm"><i class="fas fa-circle-xmark me-1"></i> Reject</button>
                </div>
            </form>
        </div>
        <?php endif; ?>

        
        <?php if($myDonor && !$isAssignedDonor && $request->status === 'approved'
             && $myDonor->blood_group === $request->blood_group && !$request->assigned_donor_id): ?>
            <div class="action-card action-donor mb-4">
                <h5 class="fw-bold mb-1"><i class="fas fa-hand-holding-droplet me-2"></i> You can donate for this patient</h5>
                <p class="small text-muted mb-3">
                    Accepting commits you to this request and locks your donor profile for other requests until it is completed.
                </p>
                <?php if($myDonor->isEligible()): ?>
                    <form method="POST" action="<?php echo e(route('requests.claim', $request->id)); ?>" class="row g-2 align-items-end">
                        <?php echo csrf_field(); ?>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Appointment date &amp; time</label>
                            <input type="datetime-local" name="appointment_at" class="form-control form-control-sm"
                                   value="<?php echo e(now()->addDay()->setTime(10,0)->format('Y-m-d\TH:i')); ?>">
                        </div>
                        <div class="col-md-6">
                            <button class="btn btn-brand w-100"><i class="fas fa-check me-1"></i> Accept &amp; get donation code</button>
                        </div>
                    </form>
                <?php else: ?>
                    <div class="alert alert-warning py-2 mb-0 small">
                        You are not eligible yet<?php echo e($myDonor->eligibleAfter() ? ' — eligible from ' . $myDonor->eligibleAfter()->format('d M Y') : ''); ?>.
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        
        <?php if($isAssignedDonor && $request->status === 'donor_accepted'): ?>
            <div class="action-card action-donor mb-4">
                <div class="d-flex flex-wrap justify-content-between gap-3">
                    <div>
                        <h5 class="fw-bold mb-1"><i class="fas fa-ticket me-2"></i> Your donation code</h5>
                        <p class="small text-muted mb-3">হাসপাতালে গিয়ে রিসেপশনে এই কোডটি দিন। কোড ভেরিফাই হলে ডোনেশন রেকর্ড হবে।</p>
                        <div class="donation-code big"><?php echo e($request->donation_code); ?></div>
                    </div>
                    <div class="text-md-end">
                        <div class="small text-muted">Appointment</div>
                        <div class="fw-bold"><?php echo e($request->appointment_at?->format('d M Y, g:i A') ?? 'TBA'); ?></div>
                        <div class="small text-muted mt-2"><?php echo e($request->hospital?->name ?? $request->hospital_name); ?></div>
                        <?php if($request->hospital): ?>
                            <a href="<?php echo e($request->hospital->directionsUrl()); ?>" target="_blank" rel="noopener" class="btn btn-outline-secondary btn-sm mt-2">
                                <i class="fas fa-diamond-turn-right me-1"></i> Directions
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
                <hr>
                <div class="d-flex flex-wrap gap-2">
                    <form method="POST" action="<?php echo e(route('requests.decline', $request->id)); ?>" onsubmit="return confirm('Step back from this request?')">
                        <?php echo csrf_field(); ?>
                        <button class="btn btn-outline-danger btn-sm"><i class="fas fa-user-slash me-1"></i> I cannot make it</button>
                    </form>
                    <span class="small text-muted align-self-center">If you cannot attend, step back early so another donor can help.</span>
                </div>
            </div>
        <?php endif; ?>

        
        <?php if($request->status === 'donor_accepted' && ($viewer->isHospital() || $viewer->isAdmin())): ?>
            <div class="action-card action-hospital mb-4" id="verify">
                <h5 class="fw-bold mb-1"><i class="fas fa-syringe me-2"></i> Verify donation at the desk</h5>
                <p class="small text-muted mb-3">Ask the donor for their 6-digit code. Verification records the donation, updates stock and notifies the family.</p>
                <form method="POST" action="<?php echo e(route('requests.verify', $request->id)); ?>" class="row g-2 align-items-end">
                    <?php echo csrf_field(); ?>
                    <div class="col-md-6">
                        <input type="text" name="donation_code" inputmode="numeric" pattern="\d{6}" maxlength="6"
                               class="form-control form-control-lg text-center code-input" placeholder="000000" required>
                    </div>
                    <div class="col-md-6">
                        <button class="btn btn-brand w-100"><i class="fas fa-circle-check me-1"></i> Verify &amp; record donation</button>
                    </div>
                </form>
            </div>
        <?php endif; ?>

        
        <?php if($request->status === 'donated'): ?>
            <div class="action-card mb-4">
                <h5 class="fw-bold mb-1"><i class="fas fa-signature me-2"></i> Three-way confirmation</h5>
                <p class="small text-muted mb-3">
                    ডোনেশন ভেরিফাই হয়েছে। এখন ডোনার, রোগীর পরিবার — দুজনেই কনফার্ম করলে রিকোয়েস্ট কমপ্লিট হবে।
                </p>

                <div class="confirm-list mb-3">
                    <div class="confirm-item <?php echo e($request->hospital_verified_at ? 'done' : ''); ?>">
                        <i class="fas <?php echo e($request->hospital_verified_at ? 'fa-circle-check' : 'fa-circle'); ?>"></i>
                        <span>Hospital verification</span>
                        <small><?php echo e($request->hospital_verified_at?->format('d M, g:i A') ?? 'pending'); ?></small>
                    </div>
                    <div class="confirm-item <?php echo e($request->donor_confirmed_at ? 'done' : ''); ?>">
                        <i class="fas <?php echo e($request->donor_confirmed_at ? 'fa-circle-check' : 'fa-circle'); ?>"></i>
                        <span>Donor confirmation</span>
                        <small><?php echo e($request->donor_confirmed_at?->format('d M, g:i A') ?? 'pending'); ?></small>
                    </div>
                    <div class="confirm-item <?php echo e($request->recipient_confirmed_at ? 'done' : ''); ?>">
                        <i class="fas <?php echo e($request->recipient_confirmed_at ? 'fa-circle-check' : 'fa-circle'); ?>"></i>
                        <span>Patient family confirmation</span>
                        <small><?php echo e($request->recipient_confirmed_at?->format('d M, g:i A') ?? 'pending'); ?></small>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <?php if($isAssignedDonor && !$request->donor_confirmed_at): ?>
                        <form method="POST" action="<?php echo e(route('requests.confirmDonor', $request->id)); ?>">
                            <?php echo csrf_field(); ?>
                            <button class="btn btn-brand"><i class="fas fa-hand-holding-heart me-1"></i> I donated</button>
                        </form>
                    <?php endif; ?>

                    <?php if($isRequester && !$request->recipient_confirmed_at): ?>
                        <form method="POST" action="<?php echo e(route('requests.confirmRecipient', $request->id)); ?>">
                            <?php echo csrf_field(); ?>
                            <button class="btn btn-success"><i class="fas fa-check-double me-1"></i> I received the blood</button>
                        </form>
                    <?php endif; ?>

                    <?php if($viewer->isAdmin()): ?>
                        <form method="POST" action="<?php echo e(route('requests.complete', $request->id)); ?>" onsubmit="return confirm('Close this request and issue the certificate?')">
                            <?php echo csrf_field(); ?>
                            <button class="btn btn-outline-success"><i class="fas fa-flag-checkered me-1"></i> Force complete</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>

        
        <?php if($request->status === 'fulfilled'): ?>
            <div class="action-card action-done mb-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div>
                        <h5 class="fw-bold mb-1"><i class="fas fa-award me-2"></i> Request completed</h5>
                        <p class="small mb-0">
                            Certificate <strong><?php echo e($request->verification_code); ?></strong> ·
                            <?php echo e($request->units_collected ?: $request->units_needed); ?> unit(s) verified at
                            <?php echo e($request->hospital?->name ?? $request->hospital_name); ?>

                            on <?php echo e($request->fulfilled_at?->format('d M Y')); ?>.
                        </p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="<?php echo e(route('requests.certificate', $request->id)); ?>" class="btn btn-brand btn-sm"><i class="fas fa-award me-1"></i> Certificate</a>
                        <a href="<?php echo e(route('verify.show', $request->verification_code)); ?>" class="btn btn-outline-secondary btn-sm" target="_blank">
                            <i class="fas fa-arrow-up-right-from-square me-1"></i> Public check
                        </a>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        
        <?php if($isRequester && in_array($request->status, ['pending', 'approved'])): ?>
            <div class="mb-4 text-end">
                <form method="POST" action="<?php echo e(route('requests.cancel', $request->id)); ?>" onsubmit="return confirm('Cancel this request?')">
                    <?php echo csrf_field(); ?>
                    <button class="btn btn-outline-dark btn-sm"><i class="fas fa-ban me-1"></i> Cancel request</button>
                </form>
            </div>
        <?php endif; ?>

        
        <div class="card border-0 shadow-sm rounded-3 mb-4">
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="info-tile">
                            <small>Blood group</small>
                            <strong><span class="blood-chip"><?php echo e($request->blood_group); ?></span></strong>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-tile">
                            <small>Units needed</small>
                            <strong><?php echo e($request->units_needed); ?></strong>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-tile">
                            <small>Urgency</small>
                            <strong class="text-<?php echo e($request->urgencyColor() === 'secondary' ? 'muted' : $request->urgencyColor()); ?>"><?php echo e($request->urgencyLabel()); ?></strong>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-tile">
                            <small>Patient</small>
                            <strong><?php echo e($request->patient_name ?? 'Not specified'); ?></strong>
                            <?php if($request->patient_age || $request->patient_gender): ?>
                                <div class="small text-muted"><?php echo e($request->patient_age); ?> yrs · <?php echo e(ucfirst($request->patient_gender ?? '')); ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-tile">
                            <small>Requested by</small>
                            <strong><?php echo e($request->relation ?: 'Patient family'); ?></strong>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-tile">
                            <small>Reason</small>
                            <strong><?php echo e($request->reason ?? '—'); ?></strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        
        <?php if($request->hospital || $request->hospital_name): ?>
        <div class="card border-0 shadow-sm rounded-3 mb-4">
            <div class="card-body p-4 d-flex flex-wrap justify-content-between gap-3">
                <div>
                    <h6 class="fw-bold mb-1"><i class="fas fa-hospital text-danger me-2"></i><?php echo e($request->hospital?->name ?? $request->hospital_name); ?></h6>
                    <p class="text-muted small mb-1"><?php echo e($request->hospital?->fullAddress() ?? $request->hospital_address); ?></p>
                    <?php if($request->hospital?->phone): ?>
                        <a href="tel:<?php echo e($request->hospital->phone); ?>" class="small"><i class="fas fa-phone me-1"></i> <?php echo e($request->hospital->phone); ?></a>
                    <?php endif; ?>
                </div>
                <div class="d-flex gap-2 align-items-center">
                    <?php if($request->hospital): ?>
                        <a href="<?php echo e(route('hospitals.show', $request->hospital->id)); ?>" class="btn btn-outline-secondary btn-sm">Hospital page</a>
                        <a href="<?php echo e($request->hospital->directionsUrl()); ?>" target="_blank" rel="noopener" class="btn btn-outline-danger btn-sm">
                            <i class="fas fa-diamond-turn-right me-1"></i> Directions
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>

        
        <?php if($request->canSeeContacts($viewer)): ?>
        <div class="card border-0 shadow-sm rounded-3 mb-4 contact-card">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3"><i class="fas fa-address-book text-danger me-2"></i> Contact details (unlocked)</h6>
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="info-tile">
                            <small>Patient family</small>
                            <strong><?php echo e($request->requester->name); ?></strong>
                            <div class="small"><a href="tel:<?php echo e($request->contact_phone ?? $request->requester->phone); ?>"><?php echo e($request->contact_phone ?? $request->requester->phone ?? '—'); ?></a></div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-tile">
                            <small>Donor</small>
                            <strong><?php echo e($donorUser?->name ?? 'Not assigned'); ?></strong>
                            <div class="small">
                                <?php if($donorUser?->phone): ?><a href="tel:<?php echo e($donorUser->phone); ?>"><?php echo e($donorUser->phone); ?></a><?php else: ?> — <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-tile">
                            <small>Appointment</small>
                            <strong><?php echo e($request->appointment_at?->format('d M Y') ?? 'TBA'); ?></strong>
                            <div class="small text-muted"><?php echo e($request->appointment_at?->format('g:i A')); ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        
        <div class="card border-0 shadow-sm rounded-3 mb-4">
            <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0"><i class="fas fa-comments text-danger me-2"></i> Request conversation</h6>
                <?php if (! ($isParticipant)): ?>
                    <span class="badge bg-secondary">Members only</span>
                <?php endif; ?>
            </div>
            <div class="card-body px-4 pb-4">
                <?php if($isParticipant): ?>
                    <div class="chat-thread mb-3">
                        <?php $__empty_1 = true; $__currentLoopData = $request->messages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <?php if($m->is_system): ?>
                                <div class="chat-system"><i class="fas fa-circle-info me-1"></i> <?php echo e($m->body); ?></div>
                            <?php else: ?>
                                <div class="chat-bubble <?php echo e($m->user_id === $viewer->id ? 'mine' : ''); ?>">
                                    <div class="chat-meta"><?php echo e($m->user?->name ?? 'User'); ?> · <?php echo e($m->roleLabel()); ?> · <?php echo e($m->created_at->format('d M, g:i A')); ?></div>
                                    <div><?php echo e($m->body); ?></div>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <p class="text-muted small mb-0">No messages yet. Use this thread to coordinate the appointment.</p>
                        <?php endif; ?>
                    </div>
                    <form method="POST" action="<?php echo e(route('requests.message', $request->id)); ?>" class="d-flex gap-2">
                        <?php echo csrf_field(); ?>
                        <input type="text" name="body" class="form-control" placeholder="Write a message…" maxlength="1000" required>
                        <button class="btn btn-brand"><i class="fas fa-paper-plane"></i></button>
                    </form>
                <?php else: ?>
                    <p class="text-muted small mb-0">Only the patient family, assigned donor, hospital staff and admins can read this thread.</p>
                <?php endif; ?>
            </div>
        </div>

        
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h6 class="fw-bold mb-0"><i class="fas fa-clock-rotate-left text-danger me-2"></i> Audit trail</h6>
            </div>
            <div class="card-body px-4 pb-4">
                <ul class="activity-list mb-0">
                    <?php $__currentLoopData = $request->activities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $activity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li>
                            <span class="activity-icon"><i class="fas <?php echo e($activity->icon()); ?>"></i></span>
                            <div class="flex-grow-1">
                                <div class="small"><?php echo e($activity->description); ?></div>
                                <div class="text-muted" style="font-size:.75rem">
                                    <?php echo e($activity->user?->name ?? 'System'); ?> · <?php echo e($activity->created_at->format('d M Y, g:i A')); ?>

                                </div>
                            </div>
                        </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        </div>
    </div>

    
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-3 mb-4">
            <div class="card-body p-4">
                <h6 class="text-uppercase text-muted small fw-bold mb-3">People on this request</h6>

                <div class="person-row">
                    <div class="person-avatar bg-danger-subtle text-danger"><i class="fas fa-people-roof"></i></div>
                    <div>
                        <div class="fw-semibold"><?php echo e($request->requester->name); ?></div>
                        <small class="text-muted"><?php echo e($request->relation ?: 'Patient family'); ?></small>
                    </div>
                </div>

                <div class="person-row">
                    <div class="person-avatar bg-primary-subtle text-primary"><i class="fas fa-hand-holding-droplet"></i></div>
                    <div>
                        <div class="fw-semibold"><?php echo e($donorUser?->name ?? 'Searching for a donor'); ?></div>
                        <small class="text-muted">
                            <?php if($donorUser): ?>
                                <span class="blood-chip small"><?php echo e($request->blood_group); ?></span>
                                <?php echo e($donorUser->phone && $request->canSeeContacts($viewer) ? '· ' . $donorUser->phone : ''); ?>

                            <?php else: ?>
                                Matching donors are being notified
                            <?php endif; ?>
                        </small>
                    </div>
                </div>

                <div class="person-row">
                    <div class="person-avatar bg-success-subtle text-success"><i class="fas fa-hospital"></i></div>
                    <div>
                        <div class="fw-semibold"><?php echo e($request->hospital?->name ?? $request->hospital_name ?? 'Hospital not set'); ?></div>
                        <small class="text-muted"><?php echo e($request->hospital?->district ?? ''); ?></small>
                    </div>
                </div>

                <?php if($request->approvedBy): ?>
                <div class="person-row border-0">
                    <div class="person-avatar bg-warning-subtle text-warning"><i class="fas fa-shield-halved"></i></div>
                    <div>
                        <div class="fw-semibold"><?php echo e($request->approvedBy->name); ?></div>
                        <small class="text-muted">Approved <?php echo e($request->responded_at?->format('d M Y')); ?></small>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <?php if($request->status === 'donor_accepted' && $isAssignedDonor): ?>
        <div class="card border-0 shadow-sm rounded-3 mb-4 bg-danger-subtle">
            <div class="card-body p-4 text-center">
                <div class="small text-uppercase fw-bold text-danger mb-1">Show at hospital desk</div>
                <div class="donation-code big mx-auto"><?php echo e($request->donation_code); ?></div>
            </div>
        </div>
        <?php endif; ?>

        <?php if($viewer->isAdmin() && $request->isActive()): ?>
            <div class="card border-0 shadow-sm rounded-3 mb-4">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h6 class="fw-bold mb-0"><i class="fas fa-brain text-primary me-2"></i> Smart match ranking</h6>
                </div>
                <div class="card-body px-4 pb-4">
                    <p class="text-muted small">Distance 40 · experience 20 · eligibility 25 · recency 15</p>
                    <?php $__empty_1 = true; $__currentLoopData = $smartCandidates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                            <div>
                                <span class="badge bg-secondary me-1">#<?php echo e($i + 1); ?></span>
                                <span class="fw-semibold small"><?php echo e($c->user->name); ?></span>
                                <?php if(!$c->isEligible()): ?><span class="badge bg-danger ms-1">ineligible</span><?php endif; ?>
                                <div class="text-muted" style="font-size:.75rem">
                                    score <?php echo e($c->score); ?><?php if($c->distance_km !== null): ?> · <?php echo e($c->distance_km); ?> km <?php endif; ?>
                                </div>
                            </div>
                            <?php if($request->status === 'pending'): ?>
                                <form method="POST" action="<?php echo e(route('requests.approve', $request->id)); ?>">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="donor_id" value="<?php echo e($c->id); ?>">
                                    <button class="btn btn-sm btn-outline-success" title="Approve & assign"><i class="fas fa-check"></i></button>
                                </form>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p class="text-muted small mb-0">No eligible donor of this group right now.</p>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>

        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-2"><i class="fas fa-circle-question text-danger me-2"></i> What happens now?</h6>
                <p class="small text-muted mb-0">
                    <?php switch($request->status):
                        case ('pending'): ?>
                            The blood bank admin is reviewing this request. Usually within a few minutes.
                            <?php break; ?>
                        <?php case ('approved'): ?>
                            Matching donors have been notified. As soon as one accepts, contact details unlock here.
                            <?php break; ?>
                        <?php case ('donor_accepted'): ?>
                            The donor is confirmed. They will attend the hospital at the scheduled time with their donation code.
                            <?php break; ?>
                        <?php case ('donated'): ?>
                            The hospital verified the donation. Donor and family confirmations complete the request.
                            <?php break; ?>
                        <?php case ('fulfilled'): ?>
                            Completed. The certificate is publicly verifiable and the donation is in the donor's history.
                            <?php break; ?>
                        <?php default: ?>
                            This request is closed. You can raise a new request at any time.
                    <?php endswitch; ?>
                </p>
            </div>
        </div>
    </div>
</div>

<?php echo $__env->make('shared.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php /**PATH C:\Users\jhhar\Downloads\Smart_Blood_Donor_Handover\resources\views/requests/show.blade.php ENDPATH**/ ?>