<?php $__env->startSection('title', 'How it works — Smart Blood Donor'); ?>

<?php $__env->startSection('content'); ?>
<section class="page-hero">
    <div class="container">
        <span class="section-eyebrow text-danger">Step by step</span>
        <h1 class="page-hero-title">How the system works</h1>
        <p class="page-hero-sub">পুরো প্রসেসটা এখানে পরিষ্কারভাবে লেখা আছে — কে কী করবে, কখন করবে, আর কে কনফার্ম করবে।</p>
    </div>
</section>

<div class="container py-5">
    <div class="row g-4">
        <div class="col-lg-8">

            
            <div class="doc-card mb-4">
                <div class="doc-card-head">
                    <span class="doc-icon bg-danger-subtle text-danger"><i class="fas fa-people-roof"></i></span>
                    <div>
                        <h4 class="mb-1">১. রোগীর পরিবার — রিকোয়েস্ট দেওয়া</h4>
                        <p class="text-muted mb-0 small">Patient family / recipient</p>
                    </div>
                </div>
                <ol class="doc-steps">
                    <li><strong>রেজিস্ট্রেশন / লগইন</strong> করুন (Recipient হিসাবে)।</li>
                    <li><strong>“Request blood now”</strong> এ ক্লিক করে ফর্ম পূরণ করুন — ব্লাড গ্রুপ, কত ইউনিট, কত জরুরি, হাসপাতাল, রোগীর নাম/বয়স, নিজের ফোন নম্বর।</li>
                    <li>সাবমিট করার সাথে সাথে একটি <strong>ট্র্যাকিং কোড</strong> পাবেন (যেমন <code>SMD-26-0007</code>)। এই কোড দিয়ে পরিবারের অন্য সদস্যরাও স্ট্যাটাস দেখতে পারবে।</li>
                    <li>ড্যাশবোর্ডে <strong>৫টি ধাপের প্রোগ্রেস বার</strong> দেখবেন: Received → Approved → Donor confirmed → Donation verified → Completed।</li>
                    <li>ডোনার কনফার্ম করলে <strong>ডোনারের নাম ও ফোন নম্বর</strong> আপনার রিকোয়েস্ট পেজে দেখা যাবে, সাথে হাসপাতালের নাম, ঠিকানা, অ্যাপয়েন্টমেন্টের সময়।</li>
                    <li>হাসপাতাল ডোনেশন ভেরিফাই করার পর আপনি <strong>“I received the blood”</strong> বাটনে কনফার্ম করবেন — তখনই রিকোয়েস্ট কমপ্লিট।</li>
                </ol>
                <div class="doc-note">
                    <i class="fas fa-lock me-2"></i>
                    আপনার ফোন নম্বর পাবলিক নয়। ডোনার কনফার্ম করার আগে কেউ আপনার নম্বর দেখতে পাবে না।
                </div>
            </div>

            
            <div class="doc-card mb-4">
                <div class="doc-card-head">
                    <span class="doc-icon bg-primary-subtle text-primary"><i class="fas fa-hand-holding-droplet"></i></span>
                    <div>
                        <h4 class="mb-1">২. ডোনার — রিকোয়েস্ট নেওয়া ও রক্ত দেওয়া</h4>
                        <p class="text-muted mb-0 small">Donor</p>
                    </div>
                </div>
                <ol class="doc-steps">
                    <li>ডোনার প্রোফাইল তৈরি করুন — ব্লাড গ্রুপ, এলাকা, ওজন/মেডিকেল নোট, availability।</li>
                    <li>আপনার গ্রুপের রিকোয়েস্ট অ্যাপ্রুভ হলে <strong>Opportunities</strong> পেজে ও নোটিফিকেশনে দেখাবে।</li>
                    <li><strong>Accept</strong> চাপলে আপনি অ্যাপয়েন্টমেন্টের তারিখ-সময় বেছে নেবেন। তখনই আপনার <strong>৬ ডিজিটের ডোনেশন কোড</strong> তৈরি হবে।</li>
                    <li>হাসপাতালে গিয়ে রিসেপশনে কোডটি বলুন — স্টাফ ভেরিফাই করলে ডোনেশন রেকর্ড হবে।</li>
                    <li>এরপর আপনি <strong>“I donated”</strong> কনফার্ম করবেন।</li>
                    <li>কমপ্লিট হলে <strong>সার্টিফিকেট</strong> (যেকোনো জায়গা থেকে ভেরিফাই করা যায়) এবং হিরো ব্যাজ পাবেন।</li>
                </ol>
                <div class="doc-note">
                    <i class="fas fa-shield-heart me-2"></i>
                    শেষ ডোনেশনের <strong>৫৬ দিন</strong> পার না হলে সিস্টেম আপনাকে রিকোয়েস্ট নিতে দেবে না — এটি WHO-অনুযায়ী নিরাপত্তা নিয়ম।
                </div>
            </div>

            
            <div class="doc-card mb-4">
                <div class="doc-card-head">
                    <span class="doc-icon bg-success-subtle text-success"><i class="fas fa-hospital"></i></span>
                    <div>
                        <h4 class="mb-1">৩. হাসপাতাল — ভেরিফিকেশন</h4>
                        <p class="text-muted mb-0 small">Hospital staff</p>
                    </div>
                </div>
                <ol class="doc-steps">
                    <li>হাসপাতাল অ্যাকাউন্টে লগইন করলে <strong>Hospital portal</strong> খুলবে।</li>
                    <li>সেখানে আজকের <strong>expected donations</strong> — ডোনারের নাম, ব্লাড গ্রুপ, সময়।</li>
                    <li>ডোনার এলে তার <strong>৬ ডিজিটের কোড</strong> বক্সে দিয়ে Verify চাপুন।</li>
                    <li>সিস্টেম সাথে সাথে ডোনেশন রেকর্ড করে, ব্লাড স্টক বাড়ায়, ডোনারের হিস্ট্রি আপডেট করে এবং পরিবারকে নোটিফাই করে।</li>
                    <li>এরপর হাসপাতালের ভেরিফিকেশনটি স্বয়ংক্রিয়ভাবে কনফার্মেশন হিসেবে গণ্য হয়।</li>
                </ol>
            </div>

            
            <div class="doc-card mb-4">
                <div class="doc-card-head">
                    <span class="doc-icon bg-warning-subtle text-warning"><i class="fas fa-shield-halved"></i></span>
                    <div>
                        <h4 class="mb-1">৪. অ্যাডমিন — অনুমোদন ও নিয়ন্ত্রণ</h4>
                        <p class="text-muted mb-0 small">Blood bank admin</p>
                    </div>
                </div>
                <ol class="doc-steps">
                    <li>নতুন রিকোয়েস্ট এলে নোটিফিকেশন পাবেন। ড্যাশবোর্ডে <strong>Approval queue</strong> দেখাবে।</li>
                    <li>হাসপাতাল বেছে দিয়ে <strong>Approve</strong> করুন — অথবা কারণ লিখে Reject করুন।</li>
                    <li>সিস্টেম <strong>Smart Matching</strong> দিয়ে সবচেয়ে উপযুক্ত ডোনার র‍্যাংক করে: দূরত্ব (৪০), অভিজ্ঞতা (২০), eligibility (২৫), সাম্প্রতিকতা (১৫)।</li>
                    <li>একজন ডোনার সরাসরি অ্যাসাইনও করতে পারেন, অথবা ডোনারদের Accept করার জন্য ছেড়ে দিতে পারেন।</li>
                    <li>স্টক, CSV এক্সপোর্ট, অ্যানালিটিক্স আর হাসপাতাল নেটওয়ার্ক ম্যানেজ করুন।</li>
                </ol>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="doc-card sticky-lg-top" style="top:90px;">
                <h5 class="mb-3"><i class="fas fa-circle-check text-success me-2"></i> কে কখন কনফার্ম করে</h5>
                <div class="confirm-row">
                    <span class="confirm-role">Admin</span>
                    <span>রিকোয়েস্ট অনুমোদন</span>
                </div>
                <div class="confirm-row">
                    <span class="confirm-role">Donor</span>
                    <span>রক্ত দিতে রাজি + ডোনেশন কনফার্ম</span>
                </div>
                <div class="confirm-row">
                    <span class="confirm-role">Hospital</span>
                    <span>কোড দিয়ে ডোনেশন ভেরিফাই</span>
                </div>
                <div class="confirm-row">
                    <span class="confirm-role">Family</span>
                    <span>রক্ত পেয়েছেন — কনফার্ম</span>
                </div>
                <div class="confirm-row border-0">
                    <span class="confirm-role">System</span>
                    <span>সার্টিফিকেট ইস্যু + স্টক আপডেট</span>
                </div>

                <hr>
                <h6 class="text-muted text-uppercase small fw-bold">মাঝপথে কী হতে পারে</h6>
                <ul class="small text-muted ps-3 mb-0">
                    <li>ডোনার না পেলে রিকোয়েস্ট আবার ডোনারদের কাছে যায়।</li>
                    <li>ডোনার পিছিয়ে গেলে (Decline) অ্যাডমিন নোটিফিকেশন পায় এবং নতুন ডোনার অ্যাসাইন করে।</li>
                    <li>জরুরি অবস্থায় অ্যাডমিন সরাসরি রিকোয়েস্ট ক্লোজ করতে পারে (override)।</li>
                    <li>পরিবার নিজে রিকোয়েস্ট বাতিল করতে পারে ডোনেশন শুরু হওয়ার আগে।</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="text-center mt-4">
        <a href="<?php echo e(route('register')); ?>" class="btn btn-brand btn-lg"><i class="fas fa-user-plus me-2"></i> Get started</a>
        <a href="<?php echo e(route('hospitals.index')); ?>" class="btn btn-outline-brand btn-lg ms-2">Hospital network</a>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\My KIndom Project\SMD\resources\views/how-it-works.blade.php ENDPATH**/ ?>