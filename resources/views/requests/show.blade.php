@include('shared.header', ['title' => $request->code . ' | Smart Blood Donor'])

@php
    $viewerDonorId = $myDonor?->id;
    $isAssignedDonor = $viewerDonorId && $request->assigned_donor_id === $viewerDonorId;
    $isRequester = $request->requester_id === $viewer->id;
    $steps = $request->progressSteps();
    $donorUser = $request->donorUser();
@endphp

{{-- ============================================================ header --}}
<div class="request-head mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="request-code">{{ $request->code }}</span>
                <span class="badge bg-{{ $request->statusColor() }}">{{ $request->statusLabel() }}</span>
                <span class="badge bg-{{ $request->urgencyColor() }}">{{ $request->urgencyLabel() }}</span>
            </div>
            <h4 class="fw-bold mb-1">
                <span class="blood-chip">{{ $request->blood_group }}</span>
                {{ $request->units_needed }} unit(s) needed
                @if($request->hospital)
                    at {{ $request->hospital->name }}
                @elseif($request->hospital_name)
                    at {{ $request->hospital_name }}
                @endif
            </h4>
            <p class="text-muted small mb-0">
                Submitted {{ $request->created_at->format('d M Y, g:i A') }}
                @if($request->required_by) · Required by {{ $request->required_by->format('d M Y') }} @endif
                · Patient: {{ $request->patient_name ?? 'not specified' }}
            </p>
        </div>
        <div class="d-flex gap-2">
            @if($request->status === 'fulfilled')
                <a href="{{ route('requests.certificate', $request->id) }}" class="btn btn-brand btn-sm">
                    <i class="fas fa-award me-1"></i> Certificate
                </a>
            @endif
            @if($request->status === 'donor_accepted' && ($viewer->isHospital() || $viewer->isAdmin()))
                <a href="#verify" class="btn btn-outline-danger btn-sm"><i class="fas fa-syringe me-1"></i> Verify</a>
            @endif
            <a href="{{ route('requests.index') }}" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left"></i></a>
        </div>
    </div>

    {{-- progress --}}
    <div class="flow-timeline mt-4">
        @foreach($steps as $step)
            <div class="flow-step flow-{{ $step['state'] }}">
                <div class="flow-dot"><i class="fas {{ $step['icon'] }}"></i></div>
                <div class="flow-label">{{ $step['label'] }}</div>
                <div class="flow-time">
                    {{ $step['at'] ? $step['at']->format('d M, g:i A') : ($step['state'] === 'current' ? 'In progress' : '—') }}
                </div>
            </div>
        @endforeach
    </div>

    @if($request->status === 'rejected' && $request->rejection_reason)
        <div class="alert alert-danger py-2 px-3 mb-0 mt-3">
            <i class="fas fa-circle-xmark me-2"></i> <strong>Rejected:</strong> {{ $request->rejection_reason }}
        </div>
    @endif
</div>

<div class="row g-4">
    {{-- ========================================================= main --}}
    <div class="col-lg-8">

        {{-- ---------------------------------------------- action panel --}}
        @if($viewer->isAdmin() && $request->status === 'pending')
        <div class="action-card action-admin mb-4">
            <h5 class="fw-bold mb-1"><i class="fas fa-shield-halved me-2"></i> Admin decision</h5>
            <p class="small text-muted mb-3">Verify the case, choose the hospital, then approve. Donors of {{ $request->blood_group }} will be notified instantly.</p>
            <form method="POST" action="{{ route('requests.approve', $request->id) }}" class="row g-2 align-items-end mb-3">
                @csrf
                <div class="col-md-5">
                    <label class="form-label small fw-semibold">Hospital</label>
                    <select name="hospital_id" class="form-select form-select-sm">
                        <option value="">Keep current / not set</option>
                        @foreach($hospitals as $h)
                            <option value="{{ $h->id }}" @selected($request->hospital_id === $h->id)>{{ $h->name }} — {{ $h->district }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Assign donor (optional)</label>
                    <select name="donor_id" class="form-select form-select-sm">
                        <option value="">Let donors accept</option>
                        @foreach($smartCandidates as $c)
                            <option value="{{ $c->id }}">{{ $c->user->name }} (score {{ $c->score }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <button class="btn btn-success w-100 btn-sm"><i class="fas fa-circle-check me-1"></i> Approve</button>
                </div>
            </form>

            <form method="POST" action="{{ route('requests.reject', $request->id) }}" class="row g-2 align-items-end">
                @csrf
                <div class="col-md-9">
                    <label class="form-label small fw-semibold">Reject reason (sent to family)</label>
                    <input type="text" name="rejection_reason" class="form-control form-control-sm" placeholder="e.g. duplicate request / invalid information" required>
                </div>
                <div class="col-md-3">
                    <button class="btn btn-outline-danger w-100 btn-sm"><i class="fas fa-circle-xmark me-1"></i> Reject</button>
                </div>
            </form>
        </div>
        @endif

        {{-- donor accept --}}
        @if($myDonor && !$isAssignedDonor && $request->status === 'approved'
             && $myDonor->blood_group === $request->blood_group && !$request->assigned_donor_id)
            <div class="action-card action-donor mb-4">
                <h5 class="fw-bold mb-1"><i class="fas fa-hand-holding-droplet me-2"></i> You can donate for this patient</h5>
                <p class="small text-muted mb-3">
                    Accepting commits you to this request and locks your donor profile for other requests until it is completed.
                </p>
                @if($myDonor->isEligible())
                    <form method="POST" action="{{ route('requests.claim', $request->id) }}" class="row g-2 align-items-end">
                        @csrf
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Appointment date &amp; time</label>
                            <input type="datetime-local" name="appointment_at" class="form-control form-control-sm"
                                   value="{{ now()->addDay()->setTime(10,0)->format('Y-m-d\TH:i') }}">
                        </div>
                        <div class="col-md-6">
                            <button class="btn btn-brand w-100"><i class="fas fa-check me-1"></i> Accept &amp; get donation code</button>
                        </div>
                    </form>
                @else
                    <div class="alert alert-warning py-2 mb-0 small">
                        You are not eligible yet{{ $myDonor->eligibleAfter() ? ' — eligible from ' . $myDonor->eligibleAfter()->format('d M Y') : '' }}.
                    </div>
                @endif
            </div>
        @endif

        {{-- assigned donor: code --}}
        @if($isAssignedDonor && $request->status === 'donor_accepted')
            <div class="action-card action-donor mb-4">
                <div class="d-flex flex-wrap justify-content-between gap-3">
                    <div>
                        <h5 class="fw-bold mb-1"><i class="fas fa-ticket me-2"></i> Your donation code</h5>
                        <p class="small text-muted mb-3">হাসপাতালে গিয়ে রিসেপশনে এই কোডটি দিন। কোড ভেরিফাই হলে ডোনেশন রেকর্ড হবে।</p>
                        <div class="donation-code big">{{ $request->donation_code }}</div>
                    </div>
                    <div class="text-md-end">
                        <div class="small text-muted">Appointment</div>
                        <div class="fw-bold">{{ $request->appointment_at?->format('d M Y, g:i A') ?? 'TBA' }}</div>
                        <div class="small text-muted mt-2">{{ $request->hospital?->name ?? $request->hospital_name }}</div>
                        @if($request->hospital)
                            <a href="{{ $request->hospital->directionsUrl() }}" target="_blank" rel="noopener" class="btn btn-outline-secondary btn-sm mt-2">
                                <i class="fas fa-diamond-turn-right me-1"></i> Directions
                            </a>
                        @endif
                    </div>
                </div>
                <hr>
                <div class="d-flex flex-wrap gap-2">
                    <form method="POST" action="{{ route('requests.decline', $request->id) }}" onsubmit="return confirm('Step back from this request?')">
                        @csrf
                        <button class="btn btn-outline-danger btn-sm"><i class="fas fa-user-slash me-1"></i> I cannot make it</button>
                    </form>
                    <span class="small text-muted align-self-center">If you cannot attend, step back early so another donor can help.</span>
                </div>
            </div>
        @endif

        {{-- hospital verify --}}
        @if($request->status === 'donor_accepted' && ($viewer->isHospital() || $viewer->isAdmin()))
            <div class="action-card action-hospital mb-4" id="verify">
                <h5 class="fw-bold mb-1"><i class="fas fa-syringe me-2"></i> Verify donation at the desk</h5>
                <p class="small text-muted mb-3">Ask the donor for their 6-digit code. Verification records the donation, updates stock and notifies the family.</p>
                <form method="POST" action="{{ route('requests.verify', $request->id) }}" class="row g-2 align-items-end">
                    @csrf
                    <div class="col-md-6">
                        <input type="text" name="donation_code" inputmode="numeric" pattern="\d{6}" maxlength="6"
                               class="form-control form-control-lg text-center code-input" placeholder="000000" required>
                    </div>
                    <div class="col-md-6">
                        <button class="btn btn-brand w-100"><i class="fas fa-circle-check me-1"></i> Verify &amp; record donation</button>
                    </div>
                </form>
            </div>
        @endif

        {{-- confirmations --}}
        @if($request->status === 'donated')
            <div class="action-card mb-4">
                <h5 class="fw-bold mb-1"><i class="fas fa-signature me-2"></i> Three-way confirmation</h5>
                <p class="small text-muted mb-3">
                    ডোনেশন ভেরিফাই হয়েছে। এখন ডোনার, রোগীর পরিবার — দুজনেই কনফার্ম করলে রিকোয়েস্ট কমপ্লিট হবে।
                </p>

                <div class="confirm-list mb-3">
                    <div class="confirm-item {{ $request->hospital_verified_at ? 'done' : '' }}">
                        <i class="fas {{ $request->hospital_verified_at ? 'fa-circle-check' : 'fa-circle' }}"></i>
                        <span>Hospital verification</span>
                        <small>{{ $request->hospital_verified_at?->format('d M, g:i A') ?? 'pending' }}</small>
                    </div>
                    <div class="confirm-item {{ $request->donor_confirmed_at ? 'done' : '' }}">
                        <i class="fas {{ $request->donor_confirmed_at ? 'fa-circle-check' : 'fa-circle' }}"></i>
                        <span>Donor confirmation</span>
                        <small>{{ $request->donor_confirmed_at?->format('d M, g:i A') ?? 'pending' }}</small>
                    </div>
                    <div class="confirm-item {{ $request->recipient_confirmed_at ? 'done' : '' }}">
                        <i class="fas {{ $request->recipient_confirmed_at ? 'fa-circle-check' : 'fa-circle' }}"></i>
                        <span>Patient family confirmation</span>
                        <small>{{ $request->recipient_confirmed_at?->format('d M, g:i A') ?? 'pending' }}</small>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    @if($isAssignedDonor && !$request->donor_confirmed_at)
                        <form method="POST" action="{{ route('requests.confirmDonor', $request->id) }}">
                            @csrf
                            <button class="btn btn-brand"><i class="fas fa-hand-holding-heart me-1"></i> I donated</button>
                        </form>
                    @endif

                    @if($isRequester && !$request->recipient_confirmed_at)
                        <form method="POST" action="{{ route('requests.confirmRecipient', $request->id) }}">
                            @csrf
                            <button class="btn btn-success"><i class="fas fa-check-double me-1"></i> I received the blood</button>
                        </form>
                    @endif

                    @if($viewer->isAdmin())
                        <form method="POST" action="{{ route('requests.complete', $request->id) }}" onsubmit="return confirm('Close this request and issue the certificate?')">
                            @csrf
                            <button class="btn btn-outline-success"><i class="fas fa-flag-checkered me-1"></i> Force complete</button>
                        </form>
                    @endif
                </div>
            </div>
        @endif

        {{-- fulfilled --}}
        @if($request->status === 'fulfilled')
            <div class="action-card action-done mb-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div>
                        <h5 class="fw-bold mb-1"><i class="fas fa-award me-2"></i> Request completed</h5>
                        <p class="small mb-0">
                            Certificate <strong>{{ $request->verification_code }}</strong> ·
                            {{ $request->units_collected ?: $request->units_needed }} unit(s) verified at
                            {{ $request->hospital?->name ?? $request->hospital_name }}
                            on {{ $request->fulfilled_at?->format('d M Y') }}.
                        </p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('requests.certificate', $request->id) }}" class="btn btn-brand btn-sm"><i class="fas fa-award me-1"></i> Certificate</a>
                        <a href="{{ route('verify.show', $request->verification_code) }}" class="btn btn-outline-secondary btn-sm" target="_blank">
                            <i class="fas fa-arrow-up-right-from-square me-1"></i> Public check
                        </a>
                    </div>
                </div>
            </div>
        @endif

        {{-- cancel --}}
        @if($isRequester && in_array($request->status, ['pending', 'approved']))
            <div class="mb-4 text-end">
                <form method="POST" action="{{ route('requests.cancel', $request->id) }}" onsubmit="return confirm('Cancel this request?')">
                    @csrf
                    <button class="btn btn-outline-dark btn-sm"><i class="fas fa-ban me-1"></i> Cancel request</button>
                </form>
            </div>
        @endif

        {{-- ------------------------------------------------ details --}}
        <div class="card border-0 shadow-sm rounded-3 mb-4">
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="info-tile">
                            <small>Blood group</small>
                            <strong><span class="blood-chip">{{ $request->blood_group }}</span></strong>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-tile">
                            <small>Units needed</small>
                            <strong>{{ $request->units_needed }}</strong>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-tile">
                            <small>Urgency</small>
                            <strong class="text-{{ $request->urgencyColor() === 'secondary' ? 'muted' : $request->urgencyColor() }}">{{ $request->urgencyLabel() }}</strong>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-tile">
                            <small>Patient</small>
                            <strong>{{ $request->patient_name ?? 'Not specified' }}</strong>
                            @if($request->patient_age || $request->patient_gender)
                                <div class="small text-muted">{{ $request->patient_age }} yrs · {{ ucfirst($request->patient_gender ?? '') }}</div>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-tile">
                            <small>Requested by</small>
                            <strong>{{ $request->relation ?: 'Patient family' }}</strong>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-tile">
                            <small>Reason</small>
                            <strong>{{ $request->reason ?? '—' }}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- hospital --}}
        @if($request->hospital || $request->hospital_name)
        <div class="card border-0 shadow-sm rounded-3 mb-4">
            <div class="card-body p-4 d-flex flex-wrap justify-content-between gap-3">
                <div>
                    <h6 class="fw-bold mb-1"><i class="fas fa-hospital text-danger me-2"></i>{{ $request->hospital?->name ?? $request->hospital_name }}</h6>
                    <p class="text-muted small mb-1">{{ $request->hospital?->fullAddress() ?? $request->hospital_address }}</p>
                    @if($request->hospital?->phone)
                        <a href="tel:{{ $request->hospital->phone }}" class="small"><i class="fas fa-phone me-1"></i> {{ $request->hospital->phone }}</a>
                    @endif
                </div>
                <div class="d-flex gap-2 align-items-center">
                    @if($request->hospital)
                        <a href="{{ route('hospitals.show', $request->hospital->id) }}" class="btn btn-outline-secondary btn-sm">Hospital page</a>
                        <a href="{{ $request->hospital->directionsUrl() }}" target="_blank" rel="noopener" class="btn btn-outline-danger btn-sm">
                            <i class="fas fa-diamond-turn-right me-1"></i> Directions
                        </a>
                    @endif
                </div>
            </div>
        </div>
        @endif

        {{-- contacts --}}
        @if($request->canSeeContacts($viewer))
        <div class="card border-0 shadow-sm rounded-3 mb-4 contact-card">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3"><i class="fas fa-address-book text-danger me-2"></i> Contact details (unlocked)</h6>
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="info-tile">
                            <small>Patient family</small>
                            <strong>{{ $request->requester->name }}</strong>
                            <div class="small"><a href="tel:{{ $request->contact_phone ?? $request->requester->phone }}">{{ $request->contact_phone ?? $request->requester->phone ?? '—' }}</a></div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-tile">
                            <small>Donor</small>
                            <strong>{{ $donorUser?->name ?? 'Not assigned' }}</strong>
                            <div class="small">
                                @if($donorUser?->phone)<a href="tel:{{ $donorUser->phone }}">{{ $donorUser->phone }}</a>@else — @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-tile">
                            <small>Appointment</small>
                            <strong>{{ $request->appointment_at?->format('d M Y') ?? 'TBA' }}</strong>
                            <div class="small text-muted">{{ $request->appointment_at?->format('g:i A') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        {{-- thread --}}
        <div class="card border-0 shadow-sm rounded-3 mb-4">
            <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0"><i class="fas fa-comments text-danger me-2"></i> Request conversation</h6>
                @unless($isParticipant)
                    <span class="badge bg-secondary">Members only</span>
                @endunless
            </div>
            <div class="card-body px-4 pb-4">
                @if($isParticipant)
                    <div class="chat-thread mb-3">
                        @forelse($request->messages as $m)
                            @if($m->is_system)
                                <div class="chat-system"><i class="fas fa-circle-info me-1"></i> {{ $m->body }}</div>
                            @else
                                <div class="chat-bubble {{ $m->user_id === $viewer->id ? 'mine' : '' }}">
                                    <div class="chat-meta">{{ $m->user?->name ?? 'User' }} · {{ $m->roleLabel() }} · {{ $m->created_at->format('d M, g:i A') }}</div>
                                    <div>{{ $m->body }}</div>
                                </div>
                            @endif
                        @empty
                            <p class="text-muted small mb-0">No messages yet. Use this thread to coordinate the appointment.</p>
                        @endforelse
                    </div>
                    <form method="POST" action="{{ route('requests.message', $request->id) }}" class="d-flex gap-2">
                        @csrf
                        <input type="text" name="body" class="form-control" placeholder="Write a message…" maxlength="1000" required>
                        <button class="btn btn-brand"><i class="fas fa-paper-plane"></i></button>
                    </form>
                @else
                    <p class="text-muted small mb-0">Only the patient family, assigned donor, hospital staff and admins can read this thread.</p>
                @endif
            </div>
        </div>

        {{-- activity --}}
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h6 class="fw-bold mb-0"><i class="fas fa-clock-rotate-left text-danger me-2"></i> Audit trail</h6>
            </div>
            <div class="card-body px-4 pb-4">
                <ul class="activity-list mb-0">
                    @foreach($request->activities as $activity)
                        <li>
                            <span class="activity-icon"><i class="fas {{ $activity->icon() }}"></i></span>
                            <div class="flex-grow-1">
                                <div class="small">{{ $activity->description }}</div>
                                <div class="text-muted" style="font-size:.75rem">
                                    {{ $activity->user?->name ?? 'System' }} · {{ $activity->created_at->format('d M Y, g:i A') }}
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>

    {{-- ======================================================= sidebar --}}
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-3 mb-4">
            <div class="card-body p-4">
                <h6 class="text-uppercase text-muted small fw-bold mb-3">People on this request</h6>

                <div class="person-row">
                    <div class="person-avatar bg-danger-subtle text-danger"><i class="fas fa-people-roof"></i></div>
                    <div>
                        <div class="fw-semibold">{{ $request->requester->name }}</div>
                        <small class="text-muted">{{ $request->relation ?: 'Patient family' }}</small>
                    </div>
                </div>

                <div class="person-row">
                    <div class="person-avatar bg-primary-subtle text-primary"><i class="fas fa-hand-holding-droplet"></i></div>
                    <div>
                        <div class="fw-semibold">{{ $donorUser?->name ?? 'Searching for a donor' }}</div>
                        <small class="text-muted">
                            @if($donorUser)
                                <span class="blood-chip small">{{ $request->blood_group }}</span>
                                {{ $donorUser->phone && $request->canSeeContacts($viewer) ? '· ' . $donorUser->phone : '' }}
                            @else
                                Matching donors are being notified
                            @endif
                        </small>
                    </div>
                </div>

                <div class="person-row">
                    <div class="person-avatar bg-success-subtle text-success"><i class="fas fa-hospital"></i></div>
                    <div>
                        <div class="fw-semibold">{{ $request->hospital?->name ?? $request->hospital_name ?? 'Hospital not set' }}</div>
                        <small class="text-muted">{{ $request->hospital?->district ?? '' }}</small>
                    </div>
                </div>

                @if($request->approvedBy)
                <div class="person-row border-0">
                    <div class="person-avatar bg-warning-subtle text-warning"><i class="fas fa-shield-halved"></i></div>
                    <div>
                        <div class="fw-semibold">{{ $request->approvedBy->name }}</div>
                        <small class="text-muted">Approved {{ $request->responded_at?->format('d M Y') }}</small>
                    </div>
                </div>
                @endif
            </div>
        </div>

        @if($request->status === 'donor_accepted' && $isAssignedDonor)
        <div class="card border-0 shadow-sm rounded-3 mb-4 bg-danger-subtle">
            <div class="card-body p-4 text-center">
                <div class="small text-uppercase fw-bold text-danger mb-1">Show at hospital desk</div>
                <div class="donation-code big mx-auto">{{ $request->donation_code }}</div>
            </div>
        </div>
        @endif

        @if($viewer->isAdmin() && $request->isActive())
            <div class="card border-0 shadow-sm rounded-3 mb-4">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h6 class="fw-bold mb-0"><i class="fas fa-brain text-primary me-2"></i> Smart match ranking</h6>
                </div>
                <div class="card-body px-4 pb-4">
                    <p class="text-muted small">Distance 40 · experience 20 · eligibility 25 · recency 15</p>
                    @forelse($smartCandidates as $i => $c)
                        <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                            <div>
                                <span class="badge bg-secondary me-1">#{{ $i + 1 }}</span>
                                <span class="fw-semibold small">{{ $c->user->name }}</span>
                                @if(!$c->isEligible())<span class="badge bg-danger ms-1">ineligible</span>@endif
                                <div class="text-muted" style="font-size:.75rem">
                                    score {{ $c->score }}@if($c->distance_km !== null) · {{ $c->distance_km }} km @endif
                                </div>
                            </div>
                            @if($request->status === 'pending')
                                <form method="POST" action="{{ route('requests.approve', $request->id) }}">
                                    @csrf
                                    <input type="hidden" name="donor_id" value="{{ $c->id }}">
                                    <button class="btn btn-sm btn-outline-success" title="Approve & assign"><i class="fas fa-check"></i></button>
                                </form>
                            @endif
                        </div>
                    @empty
                        <p class="text-muted small mb-0">No eligible donor of this group right now.</p>
                    @endforelse
                </div>
            </div>
        @endif

        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-2"><i class="fas fa-circle-question text-danger me-2"></i> What happens now?</h6>
                <p class="small text-muted mb-0">
                    @switch($request->status)
                        @case('pending')
                            The blood bank admin is reviewing this request. Usually within a few minutes.
                            @break
                        @case('approved')
                            Matching donors have been notified. As soon as one accepts, contact details unlock here.
                            @break
                        @case('donor_accepted')
                            The donor is confirmed. They will attend the hospital at the scheduled time with their donation code.
                            @break
                        @case('donated')
                            The hospital verified the donation. Donor and family confirmations complete the request.
                            @break
                        @case('fulfilled')
                            Completed. The certificate is publicly verifiable and the donation is in the donor's history.
                            @break
                        @default
                            This request is closed. You can raise a new request at any time.
                    @endswitch
                </p>
            </div>
        </div>
    </div>
</div>

@include('shared.footer')
