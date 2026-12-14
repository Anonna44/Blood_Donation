@extends('layouts.public')

@section('title', 'Hospital network — Smart Blood Donor')

@section('content')
<section class="page-hero">
    <div class="container">
        <span class="section-eyebrow text-danger">Bangladesh hospital network</span>
        <h1 class="page-hero-title">Hospitals with blood banking</h1>
        <p class="page-hero-sub">৮টি বিভাগের সরকারি, বেসরকারি ও ট্রাস্ট হাসপাতাল — ব্লাড ব্যাংক সুবিধা, ২৪/৭ স্ট্যাটাস ও যোগাযোগ নম্বরসহ।</p>
    </div>
</section>

<div class="container py-5">
    <div class="row g-4">
        <div class="col-lg-3">
            <div class="doc-card sticky-lg-top" style="top:90px;">
                <h6 class="text-uppercase text-muted small fw-bold mb-3">Filter</h6>
                <form method="GET" action="{{ route('hospitals.index') }}">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Search</label>
                        <input type="text" name="q" value="{{ $q }}" class="form-control form-control-sm" placeholder="Hospital or district">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Division</label>
                        <select name="division" class="form-select form-select-sm">
                            <option value="">All divisions</option>
                            @foreach(\App\Models\Hospital::DIVISIONS as $d)
                                <option value="{{ $d }}" @selected($division === $d)>{{ $d }} ({{ $byDivision[$d] ?? 0 }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Type</label>
                        <select name="type" class="form-select form-select-sm">
                            <option value="">All types</option>
                            <option value="government" @selected($type === 'government')>Government</option>
                            <option value="private" @selected($type === 'private')>Private</option>
                            <option value="trust" @selected($type === 'trust')>Trust / NGO</option>
                        </select>
                    </div>
                    <button class="btn btn-brand btn-sm w-100">Apply filter</button>
                    <a href="{{ route('hospitals.index') }}" class="btn btn-link btn-sm w-100 text-muted">Reset</a>
                </form>
                <hr>
                <h6 class="text-uppercase text-muted small fw-bold mb-2">By division</h6>
                @foreach(\App\Models\Hospital::DIVISIONS as $d)
                    <div class="d-flex justify-content-between small py-1">
                        <a href="{{ route('hospitals.index', ['division' => $d]) }}" class="text-decoration-none">{{ $d }}</a>
                        <span class="text-muted">{{ $byDivision[$d] ?? 0 }}</span>
                    </div>
                @endforeach
                <a href="{{ route('map') }}" class="btn btn-outline-brand btn-sm w-100 mt-3">
                    <i class="fas fa-map-location-dot me-1"></i> Open network map
                </a>
            </div>
        </div>

        <div class="col-lg-9">
            <div class="row g-4">
                @forelse($hospitals as $hospital)
                    <div class="col-md-6">
                        <a href="{{ route('hospitals.show', $hospital->id) }}" class="hospital-card h-100">
                            <div class="hospital-media" style="background-image:url('{{ asset($hospital->image ?: 'images/bloodbank.jpg') }}')">
                                <span class="badge bg-{{ $hospital->typeColor() }} hospital-badge">{{ $hospital->typeLabel() }}</span>
                            </div>
                            <div class="hospital-body">
                                <h5 class="mb-1">{{ $hospital->name }}</h5>
                                <p class="text-muted small mb-2">
                                    <i class="fas fa-location-dot me-1"></i> {{ $hospital->district }}, {{ $hospital->division }}
                                </p>
                                <div class="d-flex flex-wrap gap-2 small">
                                    @if($hospital->has_blood_bank)<span class="pill pill-green"><i class="fas fa-droplet me-1"></i> Blood bank</span>@endif
                                    @if($hospital->is_24_7)<span class="pill pill-blue"><i class="fas fa-clock me-1"></i> 24/7</span>@endif
                                    @if($hospital->beds)<span class="pill pill-grey">{{ $hospital->beds }} beds</span>@endif
                                </div>
                            </div>
                        </a>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="doc-card text-center text-muted py-5">
                            <i class="fas fa-hospital fa-3x mb-3 opacity-25"></i>
                            <p class="mb-0">No hospital matched this filter.</p>
                        </div>
                    </div>
                @endforelse
            </div>
            <div class="mt-4">{{ $hospitals->links() }}</div>
        </div>
    </div>
</div>
@endsection
