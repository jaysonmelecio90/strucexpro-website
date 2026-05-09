import Navbar from '@/components/Navbar';
import Footer from '@/components/Footer';
import HomeHero from '@/components/HomeHero';
import RevealOnScroll from '@/components/RevealOnScroll';
import StatsCounter from '@/components/StatsCounter';
import PackageGrid from '@/components/PackageGrid';

export const revalidate = 60;

export default function HomePage() {
  return (
    <>
      <Navbar />
      <HomeHero />

      {/* Stats strip */}
      <section className="stats-strip" id="stats">
        <div className="container">
          <div className="stats-grid">
            <div className="stat-item reveal">
              <div className="stat-num" data-count="11">0</div>
              <div className="stat-label">Design Modules</div>
            </div>
            <div className="stat-item reveal" style={{ '--reveal-delay': '0.05s' }}>
              <div className="stat-num" data-count="44">0</div>
              <div className="stat-label">Tutorial Lessons</div>
            </div>
            <div className="stat-item reveal" style={{ '--reveal-delay': '0.10s' }}>
              <div className="stat-num" data-count="1200" data-suffix="+">0</div>
              <div className="stat-label">Engineers Onboard</div>
            </div>
            <div className="stat-item reveal" style={{ '--reveal-delay': '0.15s' }}>
              <div className="stat-num" data-count="3" data-suffix="+">0</div>
              <div className="stat-label">FEA Integrations</div>
            </div>
          </div>
        </div>
      </section>

      {/* Features */}
      <section className="features-section" id="features">
        <div className="container">
          <div className="main-txt reveal">
            <h1><span>F</span>eatures</h1>
            <p className="section-sub">Everything a structural engineer needs — from sketch to schedule.</p>
          </div>

          <div className="features-grid">
            <Feature icon="fa-shield-halved" iconBg="rgba(3,114,68,0.10)" iconColor="var(--brand)"
              title="Code Compliant"
              body="Built around ACI 318 and NSCP — every check, every coefficient, traceable to source." />
            <Feature icon="fa-bolt" iconBg="rgba(255,165,0,0.12)" iconColor="#b36b00" delay="0.05s"
              title="Lightning Fast"
              body="Auto-design routines size beams, columns, and footings in seconds — not minutes." />
            <Feature icon="fa-arrow-down-up-across-line" iconBg="rgba(54,185,204,0.12)" iconColor="#2196b8" delay="0.10s"
              title="FEA Import"
              body="One-click import from FrameCe, STAAD, and ETABS. Member forces in, design out." />
            <Feature icon="fa-file-pdf" iconBg="rgba(231,74,59,0.10)" iconColor="#c0392b" delay="0.15s"
              title="Detailed Reports"
              body="Generate stamp-ready PDF calculations and detailing schedules with one button." />
            <Feature icon="fa-pencil-ruler" iconBg="rgba(155,89,182,0.10)" iconColor="#8e44ad" delay="0.20s"
              title="DXF Drafting"
              body="Auto-generate reinforcement drawings and bar bending schedules — straight to AutoCAD." />
            <Feature icon="fa-graduation-cap" iconBg="rgba(3,114,68,0.10)" iconColor="var(--brand)" delay="0.25s"
              title="Course-Style Tutorials"
              body="Udemy-like curriculum for every module — sectioned lessons, search, and progress tracking." />
          </div>
        </div>
      </section>

      {/* Code Compliance */}
      <section className="compliance-strip">
        <div className="container">
          <div className="compliance-inner reveal">
            <span className="compliance-tag"><i className="fa-solid fa-circle-check"></i> Code Compliant</span>
            <div className="codes">
              <div className="code-badge"><strong>ACI 318</strong><small>American Concrete Institute</small></div>
              <div className="code-badge"><strong>NSCP</strong><small>Philippines Structural Code</small></div>
              <div className="code-badge"><strong>AISC</strong><small>Steel Construction</small></div>
              <div className="code-badge"><strong>Eurocode 2</strong><small>European Concrete Standard</small></div>
            </div>
          </div>
        </div>
      </section>

      {/* Packages */}
      <section className="packages py-5" id="packages">
        <div className="container">
          <div className="main-txt reveal">
            <h1><span>P</span>ackages</h1>
            <p className="section-sub">21 modules covering every common structural design task.</p>
          </div>
          <div className="cardcontainer reveal" id="cardcontainer">
            <PackageGrid />
          </div>
        </div>
      </section>

      {/* About */}
      <section className="about" id="about">
        <div className="container">
          <div className="main-txt reveal">
            <h1>About <span>Us</span></h1>
          </div>

          <div className="row g-5 align-items-center">
            <div className="col-lg-5 reveal">
              <div className="about-visual">
                <img src="https://cdn-icons-png.flaticon.com/512/11498/11498734.png" alt="Structural Icon" />
                <div className="about-pill"><i className="fa-solid fa-helmet-safety"></i> Built by Engineers</div>
              </div>
            </div>

            <div className="col-lg-7 reveal" style={{ '--reveal-delay': '0.10s' }}>
              <h2>How StrucEx Program Works</h2>
              <p>
                StrucEx is a unified suite of structural design tools built for
                practicing engineers. Import results from FEA software, run
                code-compliant checks, and generate reports and DXF schedules
                in minutes — not hours.
              </p>

              <div className="mini-stats">
                <div className="mini-stat">
                  <i className="fa-solid fa-clock"></i>
                  <div><strong>10× Faster</strong><small>vs. manual calculations</small></div>
                </div>
                <div className="mini-stat">
                  <i className="fa-solid fa-cube"></i>
                  <div><strong>11 Modules</strong><small>and growing</small></div>
                </div>
                <div className="mini-stat">
                  <i className="fa-solid fa-globe"></i>
                  <div><strong>Global Codes</strong><small>ACI · NSCP · AISC · EC</small></div>
                </div>
              </div>

              <a id="about-btn" href="#packages" role="button">Explore Packages</a>
            </div>
          </div>
        </div>
      </section>

      {/* CTA Banner */}
      <section className="cta-banner reveal">
        <div className="container">
          <div className="cta-inner">
            <div className="cta-text">
              <h2>Start designing today.</h2>
              <p>Download StrucEx free and skip the spreadsheets.</p>
            </div>
            <div className="cta-actions">
              <a className="btn cta-btn-primary"
                href="https://github.com/jaysonmelecio90/StructuralExcelProgramVersion/raw/refs/heads/main/Structural%20Excel%20Program.exe">
                <i className="fa-solid fa-download"></i> Download StrucEx
              </a>
              <a className="btn cta-btn-ghost" href="/login">
                <i className="fa-solid fa-user-plus"></i> Create Account
              </a>
            </div>
          </div>
        </div>
      </section>

      <Footer />

      <RevealOnScroll />
      <StatsCounter />
    </>
  );
}

function Feature({ icon, iconBg, iconColor, title, body, delay }) {
  return (
    <div className="feature-card reveal" style={delay ? { '--reveal-delay': delay } : undefined}>
      <div className="feature-icon" style={{ '--icon-bg': iconBg, '--icon-color': iconColor }}>
        <i className={`fa-solid ${icon}`}></i>
      </div>
      <h4>{title}</h4>
      <p>{body}</p>
    </div>
  );
}
