<?php require_once("../resources/config.php"); ?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>StrucEx Program — Modern Structural Design Suite</title>
  <meta name="description" content="StrucEx Program assists engineers in designing and analyzing structural components — beams, slabs, columns, footings, and more." />

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link rel="stylesheet" href="css/homepage.css" />
</head>

<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg fixed-top" id="navbar">
    <div class="container">
      <a class="navbar-brand fw-bold" href="index.php" id="logo">
        Struc<span>Ex</span>
      </a>

      <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
        <ul class="navbar-nav mx-auto">
          <li class="nav-item"><a class="nav-link active" href="#home">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="#features">Features</a></li>
          <li class="nav-item"><a class="nav-link" href="#packages">Packages</a></li>
          <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
        </ul>

        <form method="post" class="d-flex align-items-center gap-2">
          <a href="Registration.php" class="btn custom-btn">
            <i class="fa-solid fa-right-to-bracket me-1"></i> Login
          </a>

          <select class="btn custom-btn" onchange="if(this.value)location=this.value;">
            <option selected disabled>Tools</option>
            <option value="tutorial/rebarCalculator.php">Rebar Calculator</option>
            <option value="tutorial/constructionGeoTagger.php">Photo GeoTagger</option>
          </select>
        </form>
      </div>
    </div>
  </nav>

  <!-- Hero -->
  <section class="home" id="home">
    <div class="content reveal">
      <h5>Welcome to StrucEx Program</h5>
      <h1>Design for <span class="changecontent"></span></h1>
      <p>
        StrucEx Program assists engineers in designing and analyzing
        structural components, optimizing performance, and ensuring safety
        and compliance — all in one modern toolkit.
      </p>
      <div class="hero-cta-row">
        <a class="download-btn"
          href="https://github.com/jaysonmelecio90/StructuralExcelProgramVersion/raw/refs/heads/main/Structural%20Excel%20Program.exe">
          <i class="fa-solid fa-download"></i> Download StrucEx
        </a>
        <a class="download-btn ghost" href="#packages">
          <i class="fa-regular fa-circle-play"></i> View Modules
        </a>
      </div>
    </div>
    <div class="hero-scroll-hint">
      <span></span>
      <small>Scroll to explore</small>
    </div>
  </section>

  <!-- Stats strip -->
  <section class="stats-strip" id="stats">
    <div class="container">
      <div class="stats-grid">
        <div class="stat-item reveal">
          <div class="stat-num" data-count="11">0</div>
          <div class="stat-label">Design Modules</div>
        </div>
        <div class="stat-item reveal" style="--reveal-delay: 0.05s">
          <div class="stat-num" data-count="44">0</div>
          <div class="stat-label">Tutorial Lessons</div>
        </div>
        <div class="stat-item reveal" style="--reveal-delay: 0.10s">
          <div class="stat-num" data-count="1200" data-suffix="+">0</div>
          <div class="stat-label">Engineers Onboard</div>
        </div>
        <div class="stat-item reveal" style="--reveal-delay: 0.15s">
          <div class="stat-num" data-count="3" data-suffix="+">0</div>
          <div class="stat-label">FEA Integrations</div>
        </div>
      </div>
    </div>
  </section>

  <!-- Features -->
  <section class="features-section" id="features">
    <div class="container">
      <div class="main-txt reveal">
        <h1><span>F</span>eatures</h1>
        <p class="section-sub">Everything a structural engineer needs — from sketch to schedule.</p>
      </div>

      <div class="features-grid">
        <div class="feature-card reveal">
          <div class="feature-icon" style="--icon-bg: rgba(3,114,68,0.10); --icon-color: var(--brand);">
            <i class="fa-solid fa-shield-halved"></i>
          </div>
          <h4>Code Compliant</h4>
          <p>Built around ACI 318 and NSCP — every check, every coefficient, traceable to source.</p>
        </div>

        <div class="feature-card reveal" style="--reveal-delay: 0.05s">
          <div class="feature-icon" style="--icon-bg: rgba(255,165,0,0.12); --icon-color: #b36b00;">
            <i class="fa-solid fa-bolt"></i>
          </div>
          <h4>Lightning Fast</h4>
          <p>Auto-design routines size beams, columns, and footings in seconds — not minutes.</p>
        </div>

        <div class="feature-card reveal" style="--reveal-delay: 0.10s">
          <div class="feature-icon" style="--icon-bg: rgba(54,185,204,0.12); --icon-color: #2196b8;">
            <i class="fa-solid fa-arrow-down-up-across-line"></i>
          </div>
          <h4>FEA Import</h4>
          <p>One-click import from FrameCe, STAAD, and ETABS. Member forces in, design out.</p>
        </div>

        <div class="feature-card reveal" style="--reveal-delay: 0.15s">
          <div class="feature-icon" style="--icon-bg: rgba(231,74,59,0.10); --icon-color: #c0392b;">
            <i class="fa-solid fa-file-pdf"></i>
          </div>
          <h4>Detailed Reports</h4>
          <p>Generate stamp-ready PDF calculations and detailing schedules with one button.</p>
        </div>

        <div class="feature-card reveal" style="--reveal-delay: 0.20s">
          <div class="feature-icon" style="--icon-bg: rgba(155,89,182,0.10); --icon-color: #8e44ad;">
            <i class="fa-solid fa-pencil-ruler"></i>
          </div>
          <h4>DXF Drafting</h4>
          <p>Auto-generate reinforcement drawings and bar bending schedules — straight to AutoCAD.</p>
        </div>

        <div class="feature-card reveal" style="--reveal-delay: 0.25s">
          <div class="feature-icon" style="--icon-bg: rgba(3,114,68,0.10); --icon-color: var(--brand);">
            <i class="fa-solid fa-graduation-cap"></i>
          </div>
          <h4>Course-Style Tutorials</h4>
          <p>Udemy-like curriculum for every module — sectioned lessons, search, and progress tracking.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Code Compliance trust strip -->
  <section class="compliance-strip">
    <div class="container">
      <div class="compliance-inner reveal">
        <span class="compliance-tag"><i class="fa-solid fa-circle-check"></i> Code Compliant</span>
        <div class="codes">
          <div class="code-badge"><strong>ACI 318</strong><small>American Concrete Institute</small></div>
          <div class="code-badge"><strong>NSCP</strong><small>Philippines Structural Code</small></div>
          <div class="code-badge"><strong>AISC</strong><small>Steel Construction</small></div>
          <div class="code-badge"><strong>Eurocode 2</strong><small>European Concrete Standard</small></div>
        </div>
      </div>
    </div>
  </section>

  <!-- Packages -->
  <section class="packages py-5" id="packages">
    <div class="container">
      <div class="main-txt reveal">
        <h1><span>P</span>ackages</h1>
        <p class="section-sub">21 modules covering every common structural design task.</p>
      </div>

      <div class="cardcontainer reveal" id="cardcontainer">
        <?php get_packages(); ?>
      </div>
    </div>
  </section>

  <!-- About -->
  <section class="about" id="about">
    <div class="container">
      <div class="main-txt reveal">
        <h1>About <span>Us</span></h1>
      </div>

      <div class="row g-5 align-items-center">
        <div class="col-lg-5 reveal">
          <div class="about-visual">
            <img src="https://cdn-icons-png.flaticon.com/512/11498/11498734.png" alt="Structural Icon" />
            <div class="about-pill"><i class="fa-solid fa-helmet-safety"></i> Built by Engineers</div>
          </div>
        </div>

        <div class="col-lg-7 reveal" style="--reveal-delay: 0.10s">
          <h2>How StrucEx Program Works</h2>
          <p>
            StrucEx is a unified suite of structural design tools built for
            practicing engineers. Import results from FEA software, run
            code-compliant checks, and generate reports and DXF schedules
            in minutes — not hours.
          </p>

          <div class="mini-stats">
            <div class="mini-stat">
              <i class="fa-solid fa-clock"></i>
              <div>
                <strong>10× Faster</strong>
                <small>vs. manual calculations</small>
              </div>
            </div>
            <div class="mini-stat">
              <i class="fa-solid fa-cube"></i>
              <div>
                <strong>11 Modules</strong>
                <small>and growing</small>
              </div>
            </div>
            <div class="mini-stat">
              <i class="fa-solid fa-globe"></i>
              <div>
                <strong>Global Codes</strong>
                <small>ACI · NSCP · AISC · EC</small>
              </div>
            </div>
          </div>

          <button id="about-btn" onclick="document.getElementById('packages').scrollIntoView({behavior:'smooth'})">
            Explore Packages
          </button>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA Banner -->
  <section class="cta-banner reveal">
    <div class="container">
      <div class="cta-inner">
        <div class="cta-text">
          <h2>Start designing today.</h2>
          <p>Download StrucEx free and skip the spreadsheets.</p>
        </div>
        <div class="cta-actions">
          <a class="btn cta-btn-primary"
             href="https://github.com/jaysonmelecio90/StructuralExcelProgramVersion/raw/refs/heads/main/Structural%20Excel%20Program.exe">
            <i class="fa-solid fa-download"></i> Download StrucEx
          </a>
          <a class="btn cta-btn-ghost" href="Registration.php">
            <i class="fa-solid fa-user-plus"></i> Create Account
          </a>
        </div>
      </div>
    </div>
  </section>

  <?php include(TEMPLATE_FRONT . DS . "footer.php"); ?>

  <script>
    // ---- Navbar scroll shadow ----
    const nav = document.getElementById('navbar');
    window.addEventListener('scroll', () => {
      nav.classList.toggle('scrolled', window.scrollY > 20);
    });

    // ---- Scroll-reveal (IntersectionObserver) ----
    const revealEls = document.querySelectorAll('.reveal');
    const io = new IntersectionObserver((entries) => {
      entries.forEach(e => {
        if (e.isIntersecting) {
          e.target.classList.add('is-visible');
          io.unobserve(e.target);
        }
      });
    }, { threshold: 0.12 });
    revealEls.forEach(el => io.observe(el));

    // ---- Animated counters ----
    const counters = document.querySelectorAll('.stat-num');
    const cio = new IntersectionObserver((entries) => {
      entries.forEach(e => {
        if (!e.isIntersecting) return;
        const el = e.target;
        const target = +el.dataset.count;
        const suffix = el.dataset.suffix || '';
        const duration = 1200;
        const t0 = performance.now();
        const step = (now) => {
          const t = Math.min(1, (now - t0) / duration);
          const eased = 1 - Math.pow(1 - t, 3);
          el.textContent = Math.round(eased * target).toLocaleString() + (t === 1 ? suffix : '');
          if (t < 1) requestAnimationFrame(step);
        };
        requestAnimationFrame(step);
        cio.unobserve(el);
      });
    }, { threshold: 0.4 });
    counters.forEach(c => cio.observe(c));
  </script>
