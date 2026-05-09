import { getAllPackages } from '@/lib/tutorials';

function rewriteHref(href) {
  if (!href) return '/';
  let h = href;
  if (h.startsWith('tutorial/')) h = '/' + h;
  h = h.replace('beamTutorial.php', '/tutorial/beam')
       .replace('slabTutorial.php', '/tutorial/slab')
       .replace('RetainingTutorial.php', '/tutorial/retaining')
       .replace('FEAExtractTutorial.php', '/tutorial/fea');
  if (h.includes('comingSoon.php')) {
    const m = h.match(/key=([^&]+)/);
    return m ? `/tutorial/coming-soon?key=${m[1]}` : '/tutorial/coming-soon';
  }
  return h;
}

export default async function InProcessPanel({ pkg, currentKey = '' }) {
  const name = pkg?.moduleName ?? 'This module';
  const desc = pkg?.moduleDescription ?? 'Tutorial content for this module is in production.';
  const img = pkg?.pictureLocation ?? 'https://cdn-icons-png.flaticon.com/512/2920/2920078.png';

  const all = await getAllPackages();
  const others = all.filter((p) => !currentKey || p.tutorial_key !== currentKey);

  return (
    <div className="udemy-shell">
      <div className="in-process-card">
        <div className="ip-icon-col">
          <img src={img} alt={name} />
        </div>
        <div className="ip-body">
          <span className="ip-pill"><i className="fa-regular fa-clock"></i> Tutorial In Process</span>
          <h2>{name} — Coming Soon</h2>
          <p>{desc}</p>
          <p className="ip-sub">
            We&apos;re recording this course right now. In the meantime, explore the modules
            already available below, or download StrucEx and start designing today.
          </p>
          <div className="ip-actions">
            <a href="/#packages" className="btn btn-primary">
              <i className="fa-solid fa-grip"></i> Browse All Modules
            </a>
            <a
              href="https://github.com/jaysonmelecio90/StructuralExcelProgramVersion/raw/refs/heads/main/Structural%20Excel%20Program.exe"
              className="btn btn-outline-success"
            >
              <i className="fa-solid fa-download"></i> Download StrucEx
            </a>
          </div>
        </div>
      </div>

      {others.length > 0 && (
        <div className="other-packages">
          <div className="other-head">
            <h3>Other Modules</h3>
            <small>Click any module to view its tutorial or status.</small>
          </div>
          <div className="other-grid">
            {others.map((p) => (
              <a key={p.moduleId} href={rewriteHref(p.tutorialLocation ?? '')} className="other-card">
                <img src={p.pictureLocation ?? ''} alt={p.moduleName} />
                <div className="other-meta">
                  <strong>{p.moduleName}</strong>
                  {p.status === 'active' ? (
                    <span className="other-tag other-tag-active">
                      <i className="fa-solid fa-circle-check"></i> Available
                    </span>
                  ) : (
                    <span className="other-tag other-tag-soon">
                      <i className="fa-regular fa-clock"></i> Soon
                    </span>
                  )}
                </div>
              </a>
            ))}
          </div>
        </div>
      )}
    </div>
  );
}
