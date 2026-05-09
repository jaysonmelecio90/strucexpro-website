import TutorialNavbar from '@/components/TutorialNavbar';
import UdemyPlayer from '@/components/UdemyPlayer';
import InProcessPanel from '@/components/InProcessPanel';
import ImageCard from '@/components/ImageCard';
import Footer from '@/components/Footer';
import { getTutorialSections, getPackageByKey } from '@/lib/tutorials';
import { slabGallery } from '@/lib/galleries';

export const metadata = { title: 'StrucEx Slab — Course' };
export const revalidate = 60;

export default async function SlabTutorialPage() {
  const sections = await getTutorialSections('slab');
  const pkg = await getPackageByKey('slab');

  return (
    <>
      <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />

      <TutorialNavbar brandSuffix="Ex Slab" />

      <div className="HomeTutorial" id="HomeTutorial">
        <div className="container">
          <div className="main-txt">
            <h1><span>S</span>trucEx Slab — Tutorial Course</h1>
            <p className="text-secondary mb-0">Design one-way, two-way, and cantilever slabs with confidence.</p>
          </div>
        </div>
      </div>

      {sections.length > 0
        ? <UdemyPlayer sections={sections} />
        : <InProcessPanel pkg={pkg} currentKey="slab" />
      }

      <section className="report" id="report">
        <div className="container">
          <div className="main-txt">
            <h1><span>R</span>eport Samples</h1>
          </div>
          <div className="row g-3" style={{ marginTop: '1rem' }}>
            {slabGallery.map((g, i) => <ImageCard key={i} {...g} />)}
          </div>
        </div>
      </section>

      <section className="blogs" id="blogs" style={{ padding: '4rem 0', backgroundColor: '#f8f9fa' }}>
        <div className="container">
          <div className="main-txt">
            <h1><span>B</span>logs</h1>
          </div>

          <header className="hero py-5" id="top">
            <div className="container">
              <div className="row align-items-center g-4">
                <div className="col-lg-7">
                  <span className="token mb-2">Reinforced Concrete • Slab Design</span>
                  <h1 className="display-5 fw-bold mt-2">
                    Slab Design Using the <span style={{ color: '#006400' }}>Coefficient Method</span>
                  </h1>
                  <p className="lead text-secondary">
                    A historical and hands-on guide covering when to use the
                    method, how it works, and a clean timeline of its development.
                  </p>
                  <div className="d-flex gap-2">
                    <a href="#history" className="btn btn-primary" style={{ backgroundColor: '#006400', border: 'none' }}>
                      <i className="bi bi-clock-history me-1"></i> View Timeline
                    </a>
                    <a href="#steps" className="btn btn-outline-primary" style={{ border: '1px solid #006400', color: '#006400' }}>
                      Design Steps
                    </a>
                  </div>
                </div>
                <div className="col-lg-5">
                  <div className="card shadow-sm border-0">
                    <div className="card-body">
                      <h5 className="card-title">Quick Formula</h5>
                      <p className="mb-1">Bending Moment</p>
                      <div className="p-3 bg-light rounded border"><code>M = C · w · l²</code></div>
                      <ul className="small text-secondary mt-3 mb-0">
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

          <main className="py-4">
            <div className="container">
              <div className="row g-5">
                <aside className="col-lg-3 d-none d-lg-block">
                  <div className="sticky-toc">
                    <div className="list-group list-group-flush shadow-sm rounded overflow-hidden">
                      <a className="list-group-item list-group-item-action" href="#intro">Overview</a>
                      <a className="list-group-item list-group-item-action" href="#history">Historical Timeline</a>
                      <a className="list-group-item list-group-item-action" href="#applicability">Applicability</a>
                      <a className="list-group-item list-group-item-action" href="#coeff">Moment Coefficients</a>
                      <a className="list-group-item list-group-item-action" href="#steps">Design Steps</a>
                      <a className="list-group-item list-group-item-action" href="#proscons">Pros &amp; Limitations</a>
                      <a className="list-group-item list-group-item-action" href="#conclusion">Conclusion</a>
                    </div>
                  </div>
                </aside>

                <section className="col-lg-9">
                  <section id="intro" className="mb-5">
                    <h2 className="h3">Overview</h2>
                    <p>
                      Among various methods for reinforced concrete slab analysis,
                      the <strong>Coefficient Method</strong> (also called the
                      <em>Direct Design Method</em> in many codes) remains a fast,
                      code-compliant approach for regular two-way slab systems
                      subject to uniform loading.
                    </p>
                  </section>

                  <section id="history" className="mb-5">
                    <h2 className="h3 mb-3">Historical Timeline</h2>
                    <div id="timeline" className="timeline">
                      <TimelineItem year="1905" title="Turner's experimental studies on RC slabs"
                        body="Early lab tests and elastic theory build foundational understanding of slab behavior." />
                      <TimelineItem year="1916" title="Moment coefficient tables in early ACI documents"
                        body="Empirical and analytical work condensed into practical design tables." />
                      <TimelineItem year="1940s–1960s" title="Direct Design Method codified (ACI 318)"
                        body="Idealized continuous slab systems yield the familiar interior/end-span coefficients." />
                      <TimelineItem year="Present" title="Method remains in major codes (ACI 318, NSCP, Eurocode)"
                        body="Used for preliminary design, verification, and repetitive layouts." />
                    </div>
                  </section>

                  <section id="applicability" className="mb-5">
                    <h2 className="h3">Applicability</h2>
                    <ul className="list-group shadow-sm">
                      <li className="list-group-item"><i className="bi bi-check2-circle text-success me-2"></i>Rectangular panels; length/width ≤ 2</li>
                      <li className="list-group-item"><i className="bi bi-check2-circle text-success me-2"></i>Uniformly distributed loads (dead + live)</li>
                      <li className="list-group-item"><i className="bi bi-check2-circle text-success me-2"></i>Minimum three continuous spans in each direction</li>
                      <li className="list-group-item"><i className="bi bi-check2-circle text-success me-2"></i>Regular geometry, similar spans and loading</li>
                    </ul>
                  </section>

                  <section id="coeff" className="mb-5">
                    <h2 className="h3">Typical Moment Coefficients (Illustrative)</h2>
                    <div className="table-responsive">
                      <table className="table table-bordered table-striped align-middle code-table">
                        <thead className="table-light">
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

                  <section id="steps" className="mb-5">
                    <h2 className="h3">Step-by-Step Design</h2>
                    <ol className="list-group list-group-numbered shadow-sm">
                      <li className="list-group-item">Define inputs: spans, thickness, f&apos;c, fy, dead &amp; live loads.</li>
                      <li className="list-group-item">Confirm applicability (regularity, loading, spans, supports).</li>
                      <li className="list-group-item">Compute factored load: <code>w<sub>u</sub> = 1.2D + 1.6L</code>.</li>
                      <li className="list-group-item">Get design moments: <code>M = C · w<sub>u</sub> · l²</code>.</li>
                      <li className="list-group-item">Design reinforcement: <code>A<sub>s</sub> = M / (φ f<sub>y</sub> j d)</code>.</li>
                      <li className="list-group-item">Serviceability checks: deflection, crack control, spacing.</li>
                      <li className="list-group-item">Produce detailing: top/bottom steel, development, laps.</li>
                    </ol>
                  </section>

                  <section id="proscons" className="mb-5">
                    <div className="row g-3">
                      <div className="col-md-6">
                        <div className="card h-100 shadow-sm border-0">
                          <div className="card-body">
                            <h3 className="h5"><i className="bi bi-hand-thumbs-up me-2 text-success"></i>Advantages</h3>
                            <ul className="mb-0">
                              <li>Fast and practical for regular floor systems</li>
                              <li>Recognized by major codes (ACI 318, NSCP, Eurocode)</li>
                              <li>Great for preliminary sizing and verification</li>
                            </ul>
                          </div>
                        </div>
                      </div>
                      <div className="col-md-6">
                        <div className="card h-100 shadow-sm border-0">
                          <div className="card-body">
                            <h3 className="h5"><i className="bi bi-exclamation-triangle me-2 text-warning"></i>Limitations</h3>
                            <ul className="mb-0">
                              <li>Not for irregular geometry, openings, or point loads</li>
                              <li>Assumes uniform stiffness and loading</li>
                              <li>Requires minimum three continuous spans per direction</li>
                            </ul>
                          </div>
                        </div>
                      </div>
                    </div>
                  </section>

                  <section id="conclusion" className="mb-4">
                    <h2 className="h3">Conclusion</h2>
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

      <Footer />
    </>
  );
}

function TimelineItem({ year, title, body }) {
  return (
    <div className="tl-item">
      <span className="tl-dot"></span>
      <div className="card tl-card shadow-sm border-0">
        <div className="card-body">
          <h5 className="card-title mb-1">
            <span className="badge badge-dark-green me-2">{year}</span>
            {title}
          </h5>
          <p className="card-text mb-0">{body}</p>
        </div>
      </div>
    </div>
  );
}
