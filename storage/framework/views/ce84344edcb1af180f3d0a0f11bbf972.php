<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#8b0000">
    <title>Sign in · Smart Blood Donor</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root{
            --red:#c2142b;
            --red-dark:#8b0000;
            --ink:#16181d;
            --ink-2:#4b5563;
            --muted:#6b7280;
            --line:#e4e7ec;
            --bg:#f7f8fa;
        }
        *,*::before,*::after{box-sizing:border-box}
        html,body{height:100%}
        body{
            margin:0;
            font-family:"Segoe UI",system-ui,-apple-system,"Helvetica Neue",Arial,sans-serif;
            color:var(--ink);
            background:var(--bg);
            -webkit-font-smoothing:antialiased;
            text-rendering:optimizeLegibility;
        }
        a{color:inherit}

        /* ---------- Layout ---------- */
        .auth-shell{
            display:grid;
            grid-template-columns:minmax(0,1.05fr) minmax(0,1fr);
            min-height:100dvh;
        }

        /* ---------- Brand panel ---------- */
        .auth-brand{
            position:relative;
            overflow:hidden;
            display:flex;
            flex-direction:column;
            justify-content:space-between;
            gap:40px;
            padding:clamp(28px,4vw,56px);
            color:#fff;
            background:
                radial-gradient(circle at 84% 10%, rgba(255,255,255,.18), transparent 46%),
                radial-gradient(circle at 8% 92%, rgba(255,255,255,.12), transparent 44%),
                linear-gradient(155deg,#c2142b 0%,#9d0f22 46%,#6c000f 100%);
        }
        .auth-brand::after{
            content:"";
            position:absolute;
            inset:0;
            pointer-events:none;
            background-image:radial-gradient(circle, rgba(255,255,255,.16) 1.4px, transparent 1.5px);
            background-size:24px 24px;
            opacity:.35;
            -webkit-mask-image:linear-gradient(118deg,#000,transparent 72%);
            mask-image:linear-gradient(118deg,#000,transparent 72%);
        }
        .brand-top{position:relative;z-index:1;display:flex;align-items:center;gap:12px}
        .brand-mark{
            display:grid;
            place-items:center;
            width:44px;height:44px;
            border-radius:13px;
            background:rgba(255,255,255,.16);
            border:1px solid rgba(255,255,255,.28);
            font-size:1.15rem;
        }
        .brand-name{font-size:1.05rem;font-weight:700;letter-spacing:-.01em;line-height:1.2}
        .brand-name small{display:block;font-size:.75rem;font-weight:500;opacity:.78;letter-spacing:.02em}

        .brand-copy{position:relative;z-index:1;max-width:30ch}
        .brand-copy h2{
            margin:0 0 14px;
            font-size:clamp(1.9rem,3.1vw,2.75rem);
            line-height:1.12;
            letter-spacing:-.025em;
            font-weight:700;
        }
        .brand-copy p{margin:0;font-size:1rem;line-height:1.6;color:rgba(255,255,255,.86)}
        .brand-list{list-style:none;margin:34px 0 0;padding:0;display:grid;gap:16px}
        .brand-list li{display:flex;align-items:center;gap:12px;font-size:.9375rem;color:rgba(255,255,255,.92)}
        .brand-list i{
            display:grid;place-items:center;
            width:34px;height:34px;
            flex:0 0 34px;
            border-radius:10px;
            background:rgba(255,255,255,.14);
            border:1px solid rgba(255,255,255,.2);
            font-size:.85rem;
        }
        .brand-foot{position:relative;z-index:1;font-size:.8125rem;color:rgba(255,255,255,.7)}

        /* ---------- Form panel ---------- */
        .auth-panel{
            display:flex;
            flex-direction:column;
            justify-content:center;
            align-items:center;
            padding:clamp(26px,4vw,52px);
        }
        .auth-card{width:100%;max-width:408px}
        .brand-mobile{display:none;align-items:center;gap:11px;margin-bottom:28px}
        .brand-mobile .brand-mark{
            background:linear-gradient(135deg,var(--red),var(--red-dark));
            border:0;color:#fff;width:40px;height:40px;border-radius:12px;
        }
        .brand-mobile strong{font-size:.95rem;font-weight:700;color:var(--ink)}
        .brand-mobile small{display:block;font-size:.75rem;color:var(--muted);font-weight:500}

        .auth-card h1{
            margin:0 0 8px;
            font-size:1.75rem;
            letter-spacing:-.025em;
            font-weight:700;
        }
        .auth-sub{margin:0 0 28px;font-size:.9375rem;color:var(--muted);line-height:1.5}

        /* ---------- Alerts ---------- */
        .alert{
            display:flex;
            gap:10px;
            align-items:flex-start;
            margin:0 0 22px;
            padding:12px 14px;
            border:1px solid transparent;
            border-radius:12px;
            font-size:.875rem;
            line-height:1.45;
        }
        .alert i{margin-top:2px}
        .alert-error{background:#fef3f2;border-color:#fecdc8;color:#b42318}
        .alert-info{background:#eff8ff;border-color:#d1e9ff;color:#175cd3}

        /* ---------- Fields ---------- */
        .field{margin-bottom:18px}
        .field label{
            display:block;
            margin-bottom:8px;
            font-size:.875rem;
            font-weight:600;
            color:var(--ink-2);
        }
        .control{position:relative;display:flex;align-items:center}
        .control > .icon{
            position:absolute;
            left:14px;
            font-size:.9rem;
            color:#9aa3af;
            pointer-events:none;
            transition:color .18s;
        }
        .control input{
            width:100%;
            padding:13px 14px 13px 41px;
            font-family:inherit;
            font-size:.9375rem;
            color:var(--ink);
            background:#fff;
            border:1px solid var(--line);
            border-radius:12px;
            outline:none;
            transition:border-color .18s,box-shadow .18s;
        }
        .control input::placeholder{color:#a3abb6}
        .control input:hover{border-color:#cbd2db}
        .control input:focus{border-color:var(--red);box-shadow:0 0 0 4px rgba(194,20,43,.12)}
        .control:focus-within > .icon{color:var(--red)}
        .control input:-webkit-autofill{-webkit-text-fill-color:var(--ink);-webkit-box-shadow:0 0 0 1000px #fff inset}

        .control.has-toggle input{padding-right:48px}
        .toggle{
            position:absolute;
            right:6px;
            display:grid;
            place-items:center;
            width:36px;height:36px;
            border:0;
            border-radius:9px;
            background:transparent;
            color:#9aa3af;
            cursor:pointer;
            transition:background .18s,color .18s;
        }
        .toggle:hover{background:#f1f3f6;color:var(--ink-2)}
        .toggle:focus-visible{outline:2px solid rgba(194,20,43,.5);outline-offset:1px}

        .control.is-invalid input{border-color:#d92d20;box-shadow:0 0 0 4px rgba(217,45,32,.1)}
        .control.is-invalid > .icon{color:#d92d20}

        .field-error{
            display:flex;
            align-items:center;
            gap:6px;
            margin-top:8px;
            font-size:.8125rem;
            font-weight:500;
            color:#b42318;
        }

        .caps-hint{
            display:none;
            align-items:center;
            gap:6px;
            margin-top:8px;
            font-size:.8125rem;
            color:#b54708;
        }
        .caps-hint.show{display:flex}

        /* ---------- Row ---------- */
        .form-row{
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:14px;
            margin:2px 0 24px;
            flex-wrap:wrap;
        }
        .check{
            display:inline-flex;
            align-items:center;
            gap:9px;
            font-size:.875rem;
            color:var(--ink-2);
            cursor:pointer;
            user-select:none;
        }
        .check input{
            width:17px;height:17px;
            margin:0;
            accent-color:var(--red);
            cursor:pointer;
        }
        .link{font-size:.875rem;font-weight:600;color:var(--red);text-decoration:none;border-radius:4px}
        .link:hover{text-decoration:underline}
        .link:focus-visible{outline:2px solid rgba(194,20,43,.5);outline-offset:2px}

        /* ---------- Button ---------- */
        .btn-submit{
            width:100%;
            display:inline-flex;
            align-items:center;
            justify-content:center;
            gap:10px;
            padding:14px 18px;
            font-family:inherit;
            font-size:.9375rem;
            font-weight:600;
            color:#fff;
            border:0;
            border-radius:12px;
            background:linear-gradient(135deg,#c2142b,#8b0000);
            cursor:pointer;
            box-shadow:0 12px 26px -14px rgba(139,0,0,.85);
            transition:filter .2s,transform .12s,box-shadow .2s;
        }
        .btn-submit:hover{filter:brightness(1.07);box-shadow:0 14px 28px -12px rgba(139,0,0,.9)}
        .btn-submit:active{transform:translateY(1px)}
        .btn-submit:focus-visible{outline:3px solid rgba(194,20,43,.4);outline-offset:2px}
        .btn-submit[disabled]{opacity:.8;cursor:progress}
        .spinner{
            width:16px;height:16px;
            border:2px solid rgba(255,255,255,.45);
            border-top-color:#fff;
            border-radius:50%;
            animation:spin .7s linear infinite;
        }
        @keyframes spin{to{transform:rotate(360deg)}}

        /* ---------- Divider + links ---------- */
        .divider{
            display:flex;
            align-items:center;
            gap:14px;
            margin:26px 0 18px;
            font-size:.8125rem;
            color:var(--muted);
        }
        .divider::before,
        .divider::after{content:"";height:1px;flex:1;background:var(--line)}

        .signup{text-align:center;margin:0;font-size:.9rem;color:var(--ink-2)}

        /* ---------- Demo hint ---------- */
        .demo{
            margin-top:26px;
            padding:14px 16px;
            border:1px dashed #d8dde5;
            border-radius:12px;
            background:#fbfcfd;
        }
        .demo h2{
            margin:0 0 9px;
            font-size:.6875rem;
            font-weight:700;
            letter-spacing:.09em;
            text-transform:uppercase;
            color:var(--muted);
        }
        .demo-row{
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:12px;
            font-size:.8125rem;
            color:var(--ink-2);
            padding:3px 0;
        }
        .demo-row code{
            font-family:ui-monospace,SFMono-Regular,Menlo,Consolas,monospace;
            font-size:.8125rem;
            color:var(--ink);
        }
        .demo-use{
            flex:0 0 auto;
            padding:4px 10px;
            font-family:inherit;
            font-size:.75rem;
            font-weight:600;
            color:var(--red);
            background:#fff;
            border:1px solid #e6c9cd;
            border-radius:7px;
            cursor:pointer;
            transition:background .18s,border-color .18s;
        }
        .demo-use:hover{background:#fdf2f3;border-color:#d9a5ab}
        .demo-use:focus-visible{outline:2px solid rgba(194,20,43,.45);outline-offset:1px}
        .demo-note{margin:9px 0 0;font-size:.75rem;color:var(--muted)}
        .demo-note code{font-family:ui-monospace,SFMono-Regular,Menlo,Consolas,monospace;color:var(--ink-2)}

        .auth-legal{margin:30px 0 0;font-size:.75rem;color:#98a2b3;text-align:center}

        /* ---------- Responsive ---------- */
        @media (max-width:940px){
            .auth-shell{grid-template-columns:1fr}
            .auth-brand{display:none}
            .brand-mobile{display:flex}
            .auth-panel{justify-content:flex-start;padding-top:clamp(34px,9vw,64px)}
        }
        @media (max-width:420px){
            .auth-card h1{font-size:1.55rem}
            .form-row{gap:10px}
        }
        @media (prefers-reduced-motion:reduce){
            *{animation-duration:.01ms!important;transition-duration:.01ms!important}
        }
    </style>
</head>
<body>
<main class="auth-shell">
    <section class="auth-brand">
        <div class="brand-top">
            <span class="brand-mark"><i class="fas fa-droplet" aria-hidden="true"></i></span>
            <span class="brand-name">
                Smart Blood Donor
                <small>Emergency Management System</small>
            </span>
        </div>

        <div class="brand-copy">
            <h2>Every drop counts.<br>Every second matters.</h2>
            <p>Connecting patients with nearby, verified blood donors when it matters most.</p>

            <ul class="brand-list">
                <li><i class="fas fa-shield-halved" aria-hidden="true"></i> Verified donor profiles</li>
                <li><i class="fas fa-location-dot" aria-hidden="true"></i> Location-based matching</li>
                <li><i class="fas fa-bolt" aria-hidden="true"></i> Instant emergency requests</li>
            </ul>
        </div>

        <p class="brand-foot">&copy; <?php echo e(date('Y')); ?> Smart Blood Donor &amp; Emergency Management System</p>
    </section>

    <section class="auth-panel">
        <div class="auth-card">
            <div class="brand-mobile">
                <span class="brand-mark"><i class="fas fa-droplet" aria-hidden="true"></i></span>
                <span>
                    <strong>Smart Blood Donor</strong>
                    <small>Emergency Management</small>
                </span>
            </div>

            <h1>Welcome back</h1>
            <p class="auth-sub">Sign in to your account to continue.</p>

            <?php if(session('status')): ?>
                <div class="alert alert-info" role="status">
                    <i class="fas fa-circle-info" aria-hidden="true"></i>
                    <span><?php echo e(session('status')); ?></span>
                </div>
            <?php endif; ?>

            <?php if($errors->has('login')): ?>
                <div class="alert alert-error" role="alert">
                    <i class="fas fa-circle-exclamation" aria-hidden="true"></i>
                    <span><?php echo e($errors->first('login')); ?></span>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?php echo e(route('login')); ?>" id="loginForm" novalidate>
                <?php echo csrf_field(); ?>

                <div class="field">
                    <label for="email">Email address</label>
                    <div class="control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                        <i class="fas fa-envelope icon" aria-hidden="true"></i>
                        <input
                            type="email"
                            name="email"
                            id="email"
                            value="<?php echo e(old('email')); ?>"
                            placeholder="you@example.com"
                            autocomplete="email"
                            inputmode="email"
                            autocapitalize="none"
                            spellcheck="false"
                            aria-required="true"
                            <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> aria-invalid="true" aria-describedby="email-error" <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            autofocus
                            required>
                    </div>
                    <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="field-error" id="email-error">
                            <i class="fas fa-circle-exclamation" aria-hidden="true"></i> <?php echo e($message); ?>

                        </p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <div class="control has-toggle <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                        <i class="fas fa-lock icon" aria-hidden="true"></i>
                        <input
                            type="password"
                            name="password"
                            id="password"
                            placeholder="Enter your password"
                            autocomplete="current-password"
                            aria-required="true"
                            <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> aria-invalid="true" aria-describedby="password-error" <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            required>
                        <button type="button" class="toggle" id="togglePassword"
                                aria-label="Show password" aria-pressed="false" aria-controls="password">
                            <i class="fas fa-eye" aria-hidden="true"></i>
                        </button>
                    </div>
                    <p class="caps-hint" id="capsHint">
                        <i class="fas fa-triangle-exclamation" aria-hidden="true"></i> Caps Lock is on
                    </p>
                    <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="field-error" id="password-error">
                            <i class="fas fa-circle-exclamation" aria-hidden="true"></i> <?php echo e($message); ?>

                        </p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="form-row">
                    <label class="check" for="remember">
                        <input type="checkbox" name="remember" id="remember" value="1" <?php echo e(old('remember') ? 'checked' : ''); ?>>
                        <span>Remember me</span>
                    </label>

                    <?php if(Route::has('password.request')): ?>
                        <a class="link" href="<?php echo e(route('password.request')); ?>">Forgot password?</a>
                    <?php endif; ?>
                </div>

                <button type="submit" class="btn-submit" id="submitBtn">
                    <i class="fas fa-arrow-right-to-bracket" id="submitIcon" aria-hidden="true"></i>
                    <span id="submitLabel">Sign in</span>
                </button>
            </form>

            <div class="divider">New here?</div>
            <p class="signup">
                <a class="link" href="<?php echo e(route('register')); ?>">Create an account</a>
            </p>

            <div class="demo">
                <h2>Demo access</h2>
                <div class="demo-row">
                    <code>admin@blood.test</code>
                    <button type="button" class="demo-use" data-email="admin@blood.test" data-password="password123">Use admin</button>
                </div>
                <div class="demo-row">
                    <code>donor@blood.test</code>
                    <button type="button" class="demo-use" data-email="donor@blood.test" data-password="password123">Use donor</button>
                </div>
                <div class="demo-row">
                    <code>recipient@blood.test</code>
                    <button type="button" class="demo-use" data-email="recipient@blood.test" data-password="password123">Use recipient</button>
                </div>
                <div class="demo-row">
                    <code>hospital@blood.test</code>
                    <button type="button" class="demo-use" data-email="hospital@blood.test" data-password="password123">Use hospital</button>
                </div>
                <div class="demo-row">
                    <code>rahim@blood.test</code>
                    <button type="button" class="demo-use" data-email="rahim@blood.test" data-password="password123">Use rahim</button>
                </div>
                <p class="demo-note">All demo accounts use the password <code>password123</code>.</p>
            </div>

            <p class="auth-legal">Saving lives through technology.</p>
        </div>
    </section>
</main>

<script>
(function () {
    var form      = document.getElementById('loginForm');
    var email     = document.getElementById('email');
    var password  = document.getElementById('password');
    var toggle    = document.getElementById('togglePassword');
    var capsHint  = document.getElementById('capsHint');
    var submitBtn = document.getElementById('submitBtn');
    var submitLbl = document.getElementById('submitLabel');
    var submitIco = document.getElementById('submitIcon');

    // Show / hide password
    if (toggle && password) {
        toggle.addEventListener('click', function () {
            var show = password.type === 'password';
            password.type = show ? 'text' : 'password';
            toggle.setAttribute('aria-pressed', show ? 'true' : 'false');
            toggle.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
            toggle.querySelector('i').className = show ? 'fas fa-eye-slash' : 'fas fa-eye';
            password.focus();
        });
    }

    // Caps Lock warning
    if (password && capsHint) {
        var checkCaps = function (e) {
            if (typeof e.getModifierState !== 'function') return;
            capsHint.classList.toggle('show', e.getModifierState('CapsLock'));
        };
        password.addEventListener('keydown', checkCaps);
        password.addEventListener('keyup', checkCaps);
        password.addEventListener('blur', function () { capsHint.classList.remove('show'); });
    }

    // Prevent double submits and show progress
    if (form) {
        form.addEventListener('submit', function (e) {
            if (form.checkValidity() === false) {
                e.preventDefault();
                form.reportValidity();
                return;
            }
            submitBtn.disabled = true;
            submitLbl.textContent = 'Signing in…';
            submitIco.className = 'spinner';
            submitIco.removeAttribute('aria-hidden');
        });
    }

    // Demo autofill
    document.querySelectorAll('.demo-use').forEach(function (btn) {
        btn.addEventListener('click', function () {
            email.value = btn.dataset.email;
            password.value = btn.dataset.password;
            password.focus();
        });
    });
})();
</script>
</body>
</html>
<?php /**PATH C:\Users\jhhar\Downloads\Smart_Blood_Donor_Handover\resources\views/auth/login.blade.php ENDPATH**/ ?>