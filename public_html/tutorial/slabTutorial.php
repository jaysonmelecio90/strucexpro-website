<?php require_once("../../resources/config.php"); ?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>StrucEx Slab — Course</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

  <link rel="stylesheet" href="css/content.css" />
  <link rel="stylesheet" href="css/tutorial.css" />
  <link rel="stylesheet" href="css/udemy.css" />
</head>

<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg fixed-top" id="navbar">
    <div class="container">
      <a class="navbar-brand fw-bold" href="../index.php" id="logo">
        Struc<span>Ex Slab</span>
      </a>

      <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
        <ul class="navbar-nav mx-auto">
          <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="#HomeTutorial">Course</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#report">Reports</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#blogs">Blogs</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="../index.php">Home</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Course Header -->
  <div class="HomeTutorial" id="HomeTutorial">
    <div class="container">
      <div class="main-txt">
        <h1><span>S</span>trucEx Slab — Tutorial Course</h1>
        <p class="text-secondary mb-0">Design one-way, two-way, and cantilever slabs with confidence.</p>
      </div>
    </div>
  </div>

  <!-- Udemy-style Course Player -->
  <?php
    $sections = get_tutorial_videos('slab');
    render_udemy_player($sections, 'slab');
  ?>

  <!-- Report Samples -->
  <section class="report" id="report">
    <div class="container">
      <div class="main-txt">
        <h1><span>R</span>eport Samples</h1>
      </div>

      <div class="row g-3" style="margin-top: 1rem;">
        <?php
        foreach ($slabGallery as $imageData) {
          echo renderImageCard($imageData);
        }
        ?>
      </div>
    </div>
  </section>

  <!-- Blogs -->
  <section class="blogs" id="blogs" style="padding: 4rem 0; background-color: #f8f9fa">
    <div class="container">
      <div class="main-txt">
        <h1><span>B</span>logs</h1>
      </div>

      <header class="hero py-5" id="top">
        <div class="container">
          <div class="row align-items-center g-4">
            <div class="col-lg-7">
              <span class="token mb-2">Reinforced Concrete • Slab Design</span>
              <h1 class="display-5 fw-bold mt-2">
                Slab Design Using the
                <span style="color: #006400">Coefficient Method</span>
              </h1>
              <p class="lead text-secondary">
                A historical and hands-on guide covering when to use the
                method, how it works, and a clean timeline of its development.
              </p>
              <div class="d-flex gap-2">
                <a href="#history" class="btn btn-primary" style="background-color: #006400; border: none">
                  <i class="bi bi-clock-history me-1"></i> View Timeline
                </a>
                <a href="#steps" class="btn btn-outline-primary"
                  style="border: 1px solid #006400; color: #006400">Design Steps</a>
              </div>
            </div>
            <div class="col-lg-5">
              <div class="card shadow-sm border-0">
                <div class="card-body">
                  <h5 class="card-title">Quick Formula</h5>
                  <p class="mb-1">Bending Moment</p>
                  <div class="p-3 bg-light rounded border">
                    <code>M = C · w · l²</code>
                  </div>
                  <ul class="small text-secondary mt-3 mb-0">
                    <li><strong>C</strong> = moment coefficient (from code tables)</li>
                    <li><strong>w</strong> = uniform load per unit area</li>
                    <li><strong>l</strong> = span length (see code definitions)</li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>
      </header>

      <main class="py-4">
        <div class="container">
          <div class="row g-5">
            <aside class="col-lg-3 d-none d-lg-block">
              <div class="sticky-toc">
                <div class="list-group list-group-flush shadow-sm rounded overflow-hidden">
                  <a class="list-group-item list-group-item-action" href="#intro">Overview</a>
                  <a class="list-group-item list-group-item-action" href="#history">Historical Timeline</a>
                  <a class="list-group-item list-group-item-action" href="#applicability">Applicability</a>
                  <a class="list-group-item list-group-item-action" href="#coeff">Moment Coefficients</a>
                  <a class="list-group-item list-group-item-action" href="#steps">Design Steps</a>
                  <a class="list-group-item list-group-item-action" href="#proscons">Pros & Limitations</a>
                  <a class="list-group-item list-group-item-action" href="#conclusion">Conclusion</a>
                </div>
              </div>
            </aside>

            <section class="col-lg-9">
              <section id="intro" class="mb-5">
                <h2 class="h3">Overview</h2>
                <p>
                  Among various methods for reinforced concrete slab analysis,
                  the <strong>Coefficient Method</strong> (also called the
                  <em>Direct Design Method</em> in many codes) remains a fast,
                  code-compliant approach for regular two-way slab systems
                  subject to uniform loading.
                </p>
              </section>

              <section id="history" class="mb-5">
                <h2 class="h3 mb-3">Historical Timeline</h2>
                <div id="timeline" class="timeline">
                  <div class="tl-item">
                    <span class="tl-dot"></span>
                    <div class="card tl-card shadow-sm border-0">
                      <div class="card-body">
                        <h5 class="card-title mb-1">
                          <span class="badge badge-dark-green me-2">1905</span>
                          Turner's experimental studies on RC slabs
                        </h5>
                        <p class="card-text mb-0">Early lab tests and elastic theory build foundational understanding of slab behavior.</p>
                      </div>
                    </div>
                  </div>
                  <div class="tl-item">
                    <span class="tl-dot"></span>
                    <div class="card tl-card shadow-sm border-0">
                      <div class="card-body">
                        <h5 class="card-title mb-1">
                          <span class="badge badge-dark-green me-2">1916</span>
                          Moment coefficient tables in early ACI documents
                        </h5>
                        <p class="card-text mb-0">Empirical and analytical work condensed into practical design tables.</p>
                      </div>
                    </div>
                  </div>
                  <div class="tl-item">
                    <span class="tl-dot"></span>
                    <div class="card tl-card shadow-sm border-0">
                      <div class="card-body">
                        <h5 class="card-title mb-1">
                          <span class="badge badge-dark-green me-2">1940s–1960s</span>
                          Direct Design Method codified (ACI 318)
                        </h5>
                        <p class="card-text mb-0">Idealized continuous slab systems yield the familiar interior/end-span coefficients.</p>
                      </div>
                    </div>
                  </div>
                  <div class="tl-item">
                    <span class="tl-dot"></span>
                    <div class="card tl-card shadow-sm border-0">
                      <div class="card-body">
                        <h5 class="card-title mb-1">
                          <span class="badge badge-dark-green me-2">Present</span>
                          Method remains in major codes (ACI 318, NSCP, Eurocode)
                        </h5>
                        <p class="card-text mb-0">Used for preliminary design, verification, and repetitive layouts.</p>
                      </div>
                    </div>
                  </div>
                </div>
              </section>

              <section id="applicability" class="mb-5">
                <h2 class="h3">Applicability</h2>
                <ul class="list-group shadow-sm">
                  <li class="list-group-item"><i class="bi bi-check2-circle text-success me-2"></i>Rectangular panels; length/width ≤ 2</li>
                  <li class="list-group-item"><i class="bi bi-check2-circle text-success me-2"></i>Uniformly distributed loads (dead + live)</li>
                  <li class="list-group-item"><i class="bi bi-check2-circle text-success me-2"></i>Minimum three continuous spans in each direction</li>
                  <li class="list-group-item"><i class="bi bi-check2-circle text-success me-2"></i>Regular geometry, similar spans and loading</li>
                </ul>
              </section>

              <section id="coeff" class="mb-5">
                <h2 class="h3">Typical Moment Coefficients (Illustrative)</h2>
                <div class="table-responsive">
                  <table class="table table-bordered table-striped align-middle code-table">
                    <thead class="table-light">
                      <tr>
                        <th>Span Condition</th>
                        <th>Negative Moment Coefficient (Top)</th>
                        <th>Positive Moment Coefficient (Bottom)</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr><td>Interior span</td><td>0.041</td><td>0.031</td></tr>
                      <tr><td>End span (continuous end)</td><td>0.041</td><td>0.026</td></tr>
                      <tr><td>End span (free end)</td><td>—</td><td>0.037</td></tr>
                    </tbody>
                  </table>
                </div>
              </section>

              <section id="steps" class="mb-5">
                <h2 class="h3">Step-by-Step Design</h2>
                <ol class="list-group list-group-numbered shadow-sm">
                  <li class="list-group-item">Define inputs: spans, thickness, f'c, fy, dead & live loads.</li>
                  <li class="list-group-item">Confirm applicability (regularity, loading, spans, supports).</li>
                  <li class="list-group-item">Compute factored load: <code>w<sub>u</sub> = 1.2D + 1.6L</code>.</li>
                  <li class="list-group-item">Get design moments: <code>M = C · w<sub>u</sub> · l²</code>.</li>
                  <li class="list-group-item">Design reinforcement: <code>A<sub>s</sub> = M / (φ f<sub>y</sub> j d)</code>.</li>
                  <li class="list-group-item">Serviceability checks: deflection, crack control, spacing.</li>
                  <li class="list-group-item">Produce detailing: top/bottom steel, development, laps.</li>
                </ol>
              </section>

              <section id="proscons" class="mb-5">
                <div class="row g-3">
                  <div class="col-md-6">
                    <div class="card h-100 shadow-sm border-0">
                      <div class="card-body">
                        <h3 class="h5"><i class="bi bi-hand-thumbs-up me-2 text-success"></i>Advantages</h3>
                        <ul class="mb-0">
                          <li>Fast and practical for regular floor systems</li>
                          <li>Recognized by major codes (ACI 318, NSCP, Eurocode)</li>
                          <li>Great for preliminary sizing and verification</li>
                        </ul>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="card h-100 shadow-sm border-0">
                      <div class="card-body">
                        <h3 class="h5"><i class="bi bi-exclamation-triangle me-2 text-warning"></i>Limitations</h3>
                        <ul class="mb-0">
                          <li>Not for irregular geometry, openings, or point loads</li>
                          <li>Assumes uniform stiffness and loading</li>
                          <li>Requires minimum three continuous spans per direction</li>
                        </ul>
                      </div>
                    </div>
                  </div>
                </div>
              </section>

              <section id="conclusion" class="mb-4">
                <h2 class="h3">Conclusion</h2>
                <p>
                  The Coefficient Method persists because it is efficient,
                  transparent, and reliable under its stated assumptions.
                </p>
              </section>
            </section>
          </div>
        </div>
      </main>
    </div>
  </section>

  <?php include(TEMPLATE_FRONT . DS . "footer.php"); ?>
