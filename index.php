<?php include 'includes/header.php'; ?>
<link rel="stylesheet" href="assets/css/index.css">

<!-- page-specific styles are moved to assets/css/index.css -->



<!-- HERO -->
<section class="hero-section">
  <div class="hero-inner">
    <div class="fade-up">
      <div class="hero-tag"><div class="hero-tag-dot"></div> Medicine Reminder System</div>
      <h1 class="hero-heading">
        Never Miss a<br>
        <span class="green">Dose</span> Again.
      </h1>
      <p class="hero-desc">
        AriCare keeps your medications organised, reminds you at the right time, and helps you track your health history — all in one clean, easy-to-use app.
      </p>
      <div class="hero-cta">
        <a href="register.php" class="btn btn-primary btn-lg">Create Free Account</a>
        <a href="about.php"    class="btn btn-outline btn-lg">Learn More</a>
      </div>
      <div class="hero-trust">
        <div class="trust-item">
          <div class="trust-tick">
            <svg viewBox="0 0 10 10" fill="none"><path d="M2 5l2.5 2.5L8 3" stroke="#2D9E6A" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </div>
          Free to use
        </div>
        <div class="trust-item">
          <div class="trust-tick">
            <svg viewBox="0 0 10 10" fill="none"><path d="M2 5l2.5 2.5L8 3" stroke="#2D9E6A" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </div>
          Private &amp; secure
        </div>
        <div class="trust-item">
          <div class="trust-tick">
            <svg viewBox="0 0 10 10" fill="none"><path d="M2 5l2.5 2.5L8 3" stroke="#2D9E6A" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </div>
          Easy for everyone
        </div>
      </div>
    </div>
    <div class="hero-image fade-up-2">
      <img src="assets/images/1.jpeg" alt="AriCare app preview;">
      <div class="hero-float-badge hfb-1">
        <div class="badge-dot" style="background:var(--green)"></div>
        89% adherence rate
      </div>
      <div class="hero-float-badge hfb-2">
        <div class="badge-dot" style="background:var(--orange)"></div>
        Next dose in 25 min
      </div>
    </div>
  </div>
</section>

<!-- FEATURES -->
<section class="features-section">
  <div class="container">
    <div class="section-label">Everything you need</div>
    <h2 class="section-heading">Built around your<br>daily routine.</h2>
    <p class="section-sub">Simple, powerful features designed for real people managing real medications.</p>
    <div class="feat-grid">
      <div class="feat-card fade-up">
        <div class="feat-img-wrap" style="background:var(--green-light)">
          <svg width="26" height="26" viewBox="0 0 26 26" fill="none">
            <rect x="3" y="11" width="20" height="9" rx="4.5" fill="#2D9E6A" opacity="0.9"/>
            <rect x="3" y="11" width="10" height="9" rx="4.5 0 0 4.5" fill="#2D9E6A" opacity="0.4"/>
            <rect x="12" y="7" width="2.5" height="17" rx="1.25" fill="#2D9E6A" opacity="0.8"/>
          </svg>
        </div>
        <div class="feat-title">Medicine Management</div>
        <div class="feat-desc">Add all your medications with dosage, frequency, and personal instructions. Colour-coded for easy recognition.</div>
      </div>
      <div class="feat-card fade-up-2">
        <div class="feat-img-wrap" style="background:var(--blue-light)">
          <svg width="26" height="26" viewBox="0 0 26 26" fill="none">
            <rect x="2" y="5" width="22" height="19" rx="4" stroke="#3A85C8" stroke-width="2" fill="none"/>
            <rect x="2" y="5" width="22" height="7" rx="4" fill="#3A85C8" opacity="0.15"/>
            <rect x="8" y="2" width="2.5" height="6" rx="1.25" fill="#3A85C8"/>
            <rect x="15.5" y="2" width="2.5" height="6" rx="1.25" fill="#3A85C8"/>
            <rect x="6" y="17" width="14" height="2" rx="1" fill="#3A85C8" opacity="0.4"/>
            <rect x="6" y="13" width="8" height="2" rx="1" fill="#3A85C8" opacity="0.6"/>
          </svg>
        </div>
        <div class="feat-title">Smart Scheduling</div>
        <div class="feat-desc">Set precise times for each dose. View your complete daily and weekly schedule at a glance.</div>
      </div>
      <div class="feat-card fade-up-3">
        <div class="feat-img-wrap" style="background:var(--orange-light)">
          <svg width="26" height="26" viewBox="0 0 26 26" fill="none">
            <path d="M13 3C13 3 7 6 7 13v3H4v2h18v-2h-3v-3c0-7-6-10-6-10z" fill="#F07A3A" opacity="0.85"/>
            <rect x="10" y="20" width="6" height="3" rx="1.5" fill="#F07A3A" opacity="0.6"/>
            <circle cx="19" cy="6" r="3.5" fill="#E05050"/>
          </svg>
        </div>
        <div class="feat-title">Timely Alerts</div>
        <div class="feat-desc">Get notified before every dose. Mark medicines as taken directly from the alerts screen.</div>
      </div>
      <div class="feat-card fade-up">
        <div class="feat-img-wrap" style="background:var(--purple-light)">
          <svg width="26" height="26" viewBox="0 0 26 26" fill="none">
            <rect x="3" y="18" width="4" height="5" rx="1.5" fill="#6B4FAF"/>
            <rect x="9" y="14" width="4" height="9" rx="1.5" fill="#6B4FAF" opacity="0.7"/>
            <rect x="15" y="10" width="4" height="13" rx="1.5" fill="#6B4FAF" opacity="0.5"/>
            <path d="M4 13 L8 9 L14 12 L22 4" stroke="#6B4FAF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
        </div>
        <div class="feat-title">History &amp; Analytics</div>
        <div class="feat-desc">Track your adherence over time with detailed history logs and a clear progress rate.</div>
      </div>
      <div class="feat-card fade-up-2">
        <div class="feat-img-wrap" style="background:#FEF0F0">
          <svg width="26" height="26" viewBox="0 0 26 26" fill="none">
            <rect x="3" y="3" width="20" height="20" rx="5" stroke="#D94F4F" stroke-width="2" fill="none"/>
            <rect x="8" y="12" width="10" height="2" rx="1" fill="#D94F4F"/>
            <rect x="12" y="8" width="2" height="10" rx="1" fill="#D94F4F"/>
          </svg>
        </div>
        <div class="feat-title">Easy Registration</div>
        <div class="feat-desc">Create your account in seconds. Your data is protected with secure password encryption.</div>
      </div>
      <div class="feat-card fade-up-3">
        <div class="feat-img-wrap" style="background:var(--yellow-light)">
          <svg width="26" height="26" viewBox="0 0 26 26" fill="none">
            <circle cx="13" cy="13" r="4" fill="#E09B10"/>
            <path d="M13 2v3M13 21v3M2 13h3M21 13h3M5.1 5.1l2.1 2.1M18.8 18.8l2.1 2.1M5.1 20.9l2.1-2.1M18.8 7.2l2.1-2.1" stroke="#E09B10" stroke-width="1.8" stroke-linecap="round" opacity="0.6"/>
          </svg>
        </div>
        <div class="feat-title">Profile Settings</div>
        <div class="feat-desc">Update your name, email, password and manage your account preferences anytime.</div>
      </div>
    </div>
  </div>
</section>

<!-- HOW IT WORKS -->
<section class="how-section">
  <div class="how-inner">
    <div class="section-label">How it works</div>
    <h2 class="section-heading" style="color:white">Three steps to better<br>medication habits.</h2>
    <p class="section-sub">Getting started with AriCare takes less than two minutes.</p>
    <div class="steps-grid">
      <div class="step-card">
        <div class="step-num">01</div>
        <div class="step-title">Create Your Account</div>
        <div class="step-desc">Sign up with your name and email. Your information is encrypted and stored securely.</div>
      </div>
      <div class="step-card">
        <div class="step-num">02</div>
        <div class="step-title">Add Your Medicines</div>
        <div class="step-desc">Add all your medications with dosage, frequency, and set the exact times you need to take them.</div>
      </div>
      <div class="step-card">
        <div class="step-num">03</div>
        <div class="step-title">Stay on Track</div>
        <div class="step-desc">AriCare shows your daily schedule, alerts you before each dose, and logs your full intake history.</div>
      </div>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="cta-section">
  <div class="container">
    <div class="section-label" style="text-align:center">Get started today</div>
    <h2 class="section-heading">Ready to take control<br>of your health?</h2>
    <p class="section-sub">AriCare is completely free. No credit card, no complications.</p>
    <div class="cta-btns">
      <a href="register.php" class="btn btn-primary btn-lg">Create Free Account</a>
      <a href="login.php"    class="btn btn-outline btn-lg">I already have an account</a>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>


