@include('shared.header', ['title' => 'Register | Smart Blood Donor'])

<div class="row justify-content-center">
    <div class="col-12 col-lg-8 col-xl-7">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body p-4 p-md-5">
                <div class="text-center mb-4">
                    <span class="circle-icon bg-danger bg-op-10 mx-auto mb-3" style="width: 56px; height: 56px;">
                        <i class="fas fa-user-plus fa-lg text-danger"></i>
                    </span>
                    <h2 class="h3 mb-2">Join the Network</h2>
                    <p class="text-muted mb-0">Register as a donor or recipient to help save lives</p>
                </div>

                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-12">
                            <label for="name" class="form-label">Full Name</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fas fa-user text-muted"></i></span>
                                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Your full name" autocomplete="name" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-12">
                            <label for="email" class="form-label">Email Address</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fas fa-envelope text-muted"></i></span>
                                <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="you@example.com" autocomplete="email" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label for="password" class="form-label">Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fas fa-lock text-muted"></i></span>
                                <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" placeholder="Min 6 characters" autocomplete="new-password" required>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label for="password_confirmation" class="form-label">Confirm Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fas fa-check text-muted"></i></span>
                                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" placeholder="Re-enter password" autocomplete="new-password" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label for="phone" class="form-label">Phone <span class="text-muted fw-normal">(optional)</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fas fa-phone text-muted"></i></span>
                                <input type="tel" name="phone" id="phone" class="form-control" value="{{ old('phone') }}" placeholder="+880 1XXX XXXXXX" autocomplete="tel">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label for="role" class="form-label">I am a</label>
                            <select name="role" id="role" class="form-select @error('role') is-invalid @enderror" required onchange="toggleDonorFields()">
                                <option value="">-- Select --</option>
                                <option value="donor" {{ old('role') === 'donor' ? 'selected' : '' }}>Blood Donor</option>
                                <option value="recipient" {{ old('role') === 'recipient' ? 'selected' : '' }}>Blood Recipient</option>
                            </select>
                            @error('role')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 donor-fields d-none" id="donorFields">
                            <label for="blood_group" class="form-label">Your Blood Group</label>
                            <select name="blood_group" id="blood_group" class="form-select">
                                <option value="O+">O+ (Most Common)</option>
                                <option value="O-">O- (Universal Donor)</option>
                                <option value="A+">A+</option>
                                <option value="A-">A-</option>
                                <option value="B+">B+</option>
                                <option value="B-">B-</option>
                                <option value="AB+">AB+ (Universal Recipient)</option>
                                <option value="AB-">AB-</option>
                            </select>
                        </div>

                        <div class="col-12 pt-2">
                            <button type="submit" class="btn btn-danger w-100 py-2 fw-semibold">
                                <i class="fas fa-user-plus me-2"></i> Create Account
                            </button>
                        </div>
                    </div>
                </form>

                <hr class="my-4">

                <p class="text-muted text-center mb-0">
                    Already have an account?
                    <a href="{{ route('login') }}" class="fw-semibold text-danger">Sign in</a>
                </p>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function toggleDonorFields() {
    const role = document.getElementById('role').value;
    const donorFields = document.getElementById('donorFields');
    donorFields.classList.toggle('d-none', role !== 'donor');
}
</script>
@endpush

@include('shared.footer')
