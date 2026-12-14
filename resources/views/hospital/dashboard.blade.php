@include('shared.header', ['title' => 'Hospital Portal | ' . $hospital->name])
@php($u = auth()->user())

<div class="portal-head mb-4">
    <div>
        <span class="section-eyebrow text-danger">Hospital portal</span>
        <h3 class="fw-bold mb-1">{{ $hospital->name }}</h3>
        <p class="text-muted mb-0 small">
            {{ $hospital->fullAddress() }} · <span class="badge bg-{{ $hospital->typeColor() }}">{{ $hospital->typeLabel() }}</span>
            @if($hospital->is_24_7)<span class="badge bg-primary">24/7</span>@endif
        </p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('hospital.requests') }}" class="btn btn-outline-brand btn-sm"><i class="fas fa-list me-1"></i> All requests</a>
        <a href="{{ route('hospitals.show', $hospital->id) }}" class="btn btn-outline-secondary btn-sm"><i class="fas fa-eye me-1"></i> Public page</a>
    </div>
</div>

<div class="row g-3 mb-4">
    @foreach([
        ['fa-calendar-day', 'Today\'s appointments', $stats['today'], 'primary'],
        ['fa-hourglass-half', 'Waiting for donor', $stats['waiting'], 'warning'],
        ['fa-syringe', 'Verified today', $stats['verified'], 'success'],
        ['fa-award', 'Completed total', $stats['completed'], 'danger'],
    ] as [$icon, $label, $value, $color])
    <div class="col-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-3 h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="circle-icon bg-{{ $color }} bg-op-10 rounded-3 d-flex align-items-center justify-content-center">
                    <i class="fas {{ $icon }} text-{{ $color }}"></i>
                </div>
                <div>
                    <div class="fw-bold fs-4">{{ $value }}</div>
                    <div class="small text-muted">{{ $label }}</div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-3 mb-4">
            <div class="card-header bg-white border-0 pt-4 px-4 d-flex align-items-center justify-content-between">
                <h5 class="fw-bold mb-0"><i class="fas fa-calendar-check text-danger me-2"></i> Expected donations</h5>
                <span class="badge bg-danger">{{ $appointments->count() }}</span>
            </div>
            <div class="card-body px-4 pb-4">
                @forelse($appointments as $req)
                    <div class="appointment-row">
                        <div class="appointment-time">
                            <span>{{ $req->appointment_at?->format('d M') ?? '—' }}</span>
                            <strong>{{ $req->appointment_at?->format('g:i A') ?? 'TBA' }}</strong>
                        </div>
                        <div class="flex-grow-1">
                            <div class="fw-semibold">
                                {{ $req->assignedDonor?->user?->name ?? 'Donor' }}
                                <span class="blood-chip small ms-1">{{ $req->blood_group }}</span>
                            </div>
                            <small class="text-muted">
                                {{ $req->code }} · {{ $req->units_needed }} unit(s) · {{ $req->patient_name ?? 'Patient' }}
                                @if($req->donorUser()?->phone) · <i class="fas fa-phone"></i> {{ $req->donorUser()->phone }} @endif
                            </small>
                        </div>
                        @if($req->status === 'donor_accepted')
                            <a href="{{ route('requests.show', $req->id) }}" class="btn btn-sm btn-brand">Verify</a>
                        @else
                            <span class="badge bg-primary">Donated</span>
                        @endif
                    </div>
                @empty
                    <div class="text-center text-muted py-4">
                        <i class="fas fa-calendar-xmark fa-2x mb-2 opacity-25"></i>
                        <p class="mb-0 small">No scheduled donations right now.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0"><i class="fas fa-clock-rotate-left text-danger me-2"></i> Recently verified</h5>
            </div>
            <div class="card-body px-4 pb-4">
                @forelse($recent as $req)
                    <div class="d-flex align-items-center gap-3 border-bottom py-2">
                        <span class="blood-chip small">{{ $req->blood_group }}</span>
                        <div class="flex-grow-1">
                            <div class="fw-semibold small">{{ $req->assignedDonor?->user?->name ?? 'Donor' }}</div>
                            <small class="text-muted">{{ $req->code }} · {{ $req->hospital_verified_at?->format('d M Y, g:i A') }}</small>
                        </div>
                        <a href="{{ route('requests.show', $req->id) }}" class="btn btn-sm btn-outline-secondary"><i class="fas fa-eye"></i></a>
                    </div>
                @empty
                    <p class="text-muted small mb-0">No verified donations yet.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-3 mb-4 verify-panel">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-1"><i class="fas fa-syringe text-danger me-2"></i> Desk verification</h5>
                <p class="text-muted small mb-3">
                    ডোনার এলে তার ৬ ডিজিটের ডোনেশন কোড দিন। সিস্টেম তখনই ডোনেশন রেকর্ড করবে —
                    ডোনারের হিস্ট্রি, ব্লাড স্টক আর পরিবারের নোটিফিকেশন একসাথে আপডেট হবে।
                </p>
                <form method="POST" action="{{ route('hospital.verify') }}">
                    @csrf
                    <label class="form-label small fw-semibold">Donation code</label>
                    <input type="text" name="donation_code" inputmode="numeric" pattern="\d{6}" maxlength="6"
                           class="form-control form-control-lg text-center code-input mb-2"
                           placeholder="000000" required>
                    @error('donation_code')<div class="text-danger small mb-2">{{ $message }}</div>@enderror
                    <button class="btn btn-brand w-100"><i class="fas fa-circle-check me-2"></i> Verify donation</button>
                </form>
                <div class="small text-muted mt-3">
                    <i class="fas fa-circle-info me-1"></i>
                    The code is on the donor's request page. If it does not match, do not collect the blood.
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0"><i class="fas fa-hospital-user text-danger me-2"></i> Hospital account</h5>
            </div>
            <div class="card-body px-4 pb-4">
                <div class="d-flex justify-content-between small py-1 border-bottom"><span class="text-muted">Staff</span><span class="fw-semibold">{{ $u->name }}</span></div>
                <div class="d-flex justify-content-between small py-1 border-bottom"><span class="text-muted">Phone</span><span class="fw-semibold">{{ $hospital->phone ?? '—' }}</span></div>
                <div class="d-flex justify-content-between small py-1 border-bottom"><span class="text-muted">Affiliated donors</span><span class="fw-semibold">{{ $donorsHere }}</span></div>
                <div class="d-flex justify-content-between small py-1"><span class="text-muted">Active requests</span><span class="fw-semibold">{{ $stats['active'] }}</span></div>
                <a href="{{ route('map') }}" class="btn btn-outline-brand btn-sm w-100 mt-3"><i class="fas fa-map-location-dot me-1"></i> Network map</a>
            </div>
        </div>
    </div>
</div>

@include('shared.footer')
