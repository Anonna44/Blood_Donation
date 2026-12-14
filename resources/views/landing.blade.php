@extends('layouts.public')

@section('title', 'Smart Blood Donor — Blood donation network of Bangladesh')

@section('content')
<section class="hero-section">
    <div class="hero-bg" style="background-image:url('{{ asset('images/hero.jpg') }}')"></div>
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
                    <a href="{{ auth()->check() ? route('requests.create') : route('login') }}" class="btn btn-hero-primary btn-lg">
                        <i class="fas fa-droplet me-2"></i> Request blood now
                    </a>
                    <a href="{{ auth()->check() ? route('requests.opportunities') : route('register') }}" class="btn btn-hero-ghost btn-lg">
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
                            <div class="hero-stat">{{ number_format($stats['donors']) }}</div>
                            <div class="hero-stat-label">Registered donors</div>
                        </div>
                        <div class="col-6">
                            <div class="hero-stat">{{ number_format($stats['available']) }}</div>
                            <div class="hero-stat-label">Available now</div>
                        </div>
                        <div class="col-6">
                            <div class="hero-stat">{{ number_format($stats['hospitals']) }}</div>
                            <div class="hero-stat-label">Partner hospitals</div>
                        </div>
                        <div class="col-6">
                            <div class="hero-stat">{{ number_format($stats['lives']) }}</div>
                            <div class="hero-stat-label">Units delivered</div>
                        </div>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="small text-white-50">Open requests right now</div>
                            <div class="fw-bold fs-4 text-white">{{ $stats['active'] }}</div>
                        </div>
                        <a href="{{ route('hospitals.index') }}" class="btn btn-sm btn-outline-light">
                            Hospital network <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ---------------------------------------------------------------- process --}}
<section class="section-pad bg-white">
    <div class="container">
        <div class="section-head text-center">
            <span class="section-eyebrow">The full process</span>
            <h2 class="section-title">From emergency call to verified donation</h2>
            <p class="section-sub">Five clear steps. Every actor knows exactly what to do and who confirms what.</p>
        </div>

        <div class="row g-4">
            @foreach([
                ['fa-paper-plane', '1', 'Family requests blood', 'Patient family submits the request and gets a tracking code. The blood bank admin is notified instantly.'],
                ['fa-shield-heart', '2', 'Admin verifies & approves', 'Admin reviews the case, assigns the hospital and publishes it to matching donors in the same blood group.'],
                ['fa-hand-holding-droplet', '3', 'Donor accepts', 'An eligible donor accepts, picks an appointment slot, and contact details unlock for both sides.'],
                ['fa-syringe', '4', 'Hospital verifies at desk', 'The donor shows a 6-digit donation code. Hospital staff verify it — the donation is recorded automatically.'],
                ['fa-award', '5', 'Three-way confirmation', 'Donor, family and hospital each confirm. The request completes and a public certificate is issued.'],
            ] as [$icon, $n, $title, $text])
            <div class="col-md-6 col-xl-4">
                <div class="step-card h-100">
                    <span class="step-number">{{ $n }}</span>
                    <div class="step-icon"><i class="fas {{ $icon }}"></i></div>
                    <h5>{{ $title }}</h5>
                    <p class="mb-0">{{ $text }}</p>
                </div>
            </div>
            @endforeach

            <div class="col-md-6 col-xl-4">
                <div class="step-card step-card-accent h-100">
                    <span class="step-number">✓</span>
                    <div class="step-icon"><i class="fas fa-magnifying-glass-chart"></i></div>
                    <h5>Anyone can verify</h5>
                    <p class="mb-0">Every completed donation gets a certificate number that anyone — employer, hospital or family — can check on the public verification page.</p>
                    <a href="{{ route('verify.form') }}" class="fw-semibold small d-inline-block mt-3">Verify a certificate <i class="fas fa-arrow-right ms-1"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ------------------------------------------------------------- live stock --}}
<section class="section-pad bg-soft">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <span class="section-eyebrow">Blood bank inventory</span>
                <h2 class="section-title mb-1">Live stock across the network</h2>
                <p class="section-sub mb-0">Updated by the blood bank control room after every verified donation.</p>
            </div>
            <a href="{{ route('hospitals.index') }}" class="btn btn-outline-brand">
                <i class="fas fa-hospital me-2"></i> Browse hospitals
            </a>
        </div>

        <div class="row g-3">
            @foreach($stock as $item)
                <div class="col-6 col-md-3 col-xl-3">
                    <div class="stock-card {{ $item->isLow() ? 'stock-low' : '' }}">
                        <div class="d-flex justify-content-between align-items-start">
                            <span class="blood-chip">{{ $item->blood_group }}</span>
                            @if($item->isLow())
                                <span class="badge bg-danger">Low</span>
                            @else
                                <span class="badge bg-success-subtle text-success">Healthy</span>
                            @endif
                        </div>
                        <div class="stock-units">{{ $item->units_available }}<small> units</small></div>
                        <div class="stock-meter">
                            <span style="width: {{ min(100, ($item->units_available / max(1, $item->min_threshold * 4)) * 100) }}%"></span>
                        </div>
                        <div class="small text-muted mt-2">Minimum required: {{ $item->min_threshold }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- -------------------------------------------------------------- hospitals --}}
<section class="section-pad bg-white">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <span class="section-eyebrow">Where donations happen</span>
                <h2 class="section-title mb-1">Partner hospitals in all 8 divisions</h2>
                <p class="section-sub mb-0">Government, private and trust hospitals — each with a blood bank status and contact number.</p>
            </div>
            <a href="{{ route('hospitals.index') }}" class="btn btn-outline-brand">All {{ $stats['hospitals'] }} hospitals <i class="fas fa-arrow-right ms-1"></i></a>
        </div>

        <div class="row g-4">
            @foreach($featured as $hospital)
                <div class="col-md-6 col-xl-4">
                    <a href="{{ route('hospitals.show', $hospital->id) }}" class="hospital-card">
                        <div class="hospital-media" style="background-image:url('{{ asset($hospital->image ?: 'images/bloodbank.jpg') }}')">
                            <span class="badge bg-{{ $hospital->typeColor() }} hospital-badge">{{ $hospital->typeLabel() }}</span>
                        </div>
                        <div class="hospital-body">
                            <div class="d-flex justify-content-between align-items-start gap-2">
                                <h5 class="mb-1">{{ $hospital->name }}</h5>
                                <span class="blood-chip small">{{ $hospital->division }}</span>
                            </div>
                            <p class="text-muted small mb-2"><i class="fas fa-location-dot me-1"></i> {{ $hospital->district }}</p>
                            <div class="d-flex flex-wrap gap-2 small">
                                @if($hospital->has_blood_bank)
                                    <span class="pill pill-green"><i class="fas fa-droplet me-1"></i> Blood bank</span>
                                @endif
                                @if($hospital->is_24_7)
                                    <span class="pill pill-blue"><i class="fas fa-clock me-1"></i> 24/7</span>
                                @endif
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ------------------------------------------------------------- who does --}}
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

{{-- -------------------------------------------------------------- verify --}}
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
                    <form method="POST" action="{{ route('verify.lookup') }}" class="d-flex gap-2">
                        @csrf
                        <input type="text" name="code" class="form-control form-control-lg" placeholder="SMD-2026-A1B2C3" required>
                        <button class="btn btn-brand btn-lg px-4"><i class="fas fa-magnifying-glass"></i></button>
                    </form>
                    @if(session('error'))
                        <div class="text-danger small mt-2">{{ session('error') }}</div>
                    @endif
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
            <a href="{{ route('register') }}" class="btn btn-light btn-lg text-danger fw-semibold">
                <i class="fas fa-user-plus me-2"></i> Create free account
            </a>
            <a href="{{ route('how') }}" class="btn btn-outline-light btn-lg">See how it works</a>
        </div>
    </div>
</section>
@endsection
