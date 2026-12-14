<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Smart Blood Donor & Emergency Management System')</title>
    <meta name="description" content="Bangladesh's blood donation and emergency request network. Request blood, become a donor, and verify donation certificates.">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/advanced.css') }}">
    @stack('head')
</head>
<body class="public-body">

<nav class="public-nav">
    <div class="container d-flex align-items-center justify-content-between py-3">
        <a href="{{ route('home') }}" class="brand-inline">
            <span class="brand-mark"><i class="fas fa-droplet"></i></span>
            <span>
                <span class="brand-title">Smart Blood Donor</span>
                <small class="brand-sub d-block">Emergency Management System · Bangladesh</small>
            </span>
        </a>

        <div class="d-none d-lg-flex align-items-center gap-4 public-links">
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('hospitals.index') }}">Hospitals</a>
            <a href="{{ route('how') }}">How it works</a>
            <a href="{{ route('verify.form') }}">Verify certificate</a>
        </div>

        <div class="d-flex gap-2">
            @auth
                <a href="{{ route(auth()->user()->homeRoute()) }}" class="btn btn-brand btn-sm">
                    <i class="fas fa-gauge-high me-1"></i> Dashboard
                </a>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline-brand btn-sm">Sign in</a>
                <a href="{{ route('register') }}" class="btn btn-brand btn-sm">Register</a>
            @endauth
        </div>
    </div>
</nav>

@yield('content')

<footer class="public-footer">
    <div class="container py-5">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="brand-inline mb-3">
                    <span class="brand-mark"><i class="fas fa-droplet"></i></span>
                    <span class="brand-title text-white">Smart Blood Donor</span>
                </div>
                <p class="text-white-50 small mb-2">
                    A complete blood donation workflow for Bangladesh — from emergency request
                    to verified donation certificate, with hospitals in all 8 divisions.
                </p>
                <small class="text-white-50">Built with Laravel · 56-day eligibility rule · WHO-aligned safety</small>
            </div>
            <div class="col-6 col-lg-2">
                <h6 class="text-white mb-3">Platform</h6>
                <ul class="list-unstyled small footer-links">
                    <li><a href="{{ route('hospitals.index') }}">Hospital network</a></li>
                    <li><a href="{{ route('how') }}">How it works</a></li>
                    <li><a href="{{ route('verify.form') }}">Verify a certificate</a></li>
                    <li><a href="{{ route('register') }}">Become a donor</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-3">
                <h6 class="text-white mb-3">Emergency</h6>
                <ul class="list-unstyled small footer-links">
                    <li><a href="{{ route('login') }}">Request blood</a></li>
                    <li><a href="{{ route('login') }}">Donor sign in</a></li>
                    <li><a href="{{ route('login') }}">Hospital portal</a></li>
                </ul>
            </div>
            <div class="col-lg-3">
                <h6 class="text-white mb-3">National helpline</h6>
                <div class="text-white-50 small">
                    <div class="mb-1"><i class="fas fa-phone me-2"></i> 16263 (Health Batayon)</div>
                    <div class="mb-1"><i class="fas fa-truck-medical me-2"></i> 999 (Emergency)</div>
                    <div><i class="fas fa-envelope me-2"></i> support@smartblood.gov.bd</div>
                </div>
            </div>
        </div>
        <hr class="border-secondary my-4">
        <div class="d-flex flex-wrap justify-content-between text-white-50 small">
            <span>&copy; {{ date('Y') }} Smart Blood Donor &amp; Emergency Management System</span>
            <span>Saving lives through technology</span>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
