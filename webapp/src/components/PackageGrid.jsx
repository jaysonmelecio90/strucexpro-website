import { projman } from '@/lib/db';
import PackageFilter from './PackageFilter';

function rewriteTutorialHref(href) {
  if (!href) return '/';
  let h = href;
  if (h.startsWith('tutorial/')) h = '/' + h;
  if (h.endsWith('beamTutorial.php'))      return '/tutorial/beam';
  if (h.endsWith('slabTutorial.php'))      return '/tutorial/slab';
  if (h.endsWith('RetainingTutorial.php')) return '/tutorial/retaining';
  if (h.endsWith('FEAExtractTutorial.php'))return '/tutorial/fea';
  if (h.includes('comingSoon.php')) {
    const m = h.match(/key=([^&]+)/);
    return m ? `/tutorial/coming-soon?key=${m[1]}` : '/tutorial/coming-soon';
  }
  return h;
}

export default async function PackageGrid() {
  const packages = await projman.strucexpackages.findMany({
    orderBy: [{ sort_order: 'asc' }, { moduleId: 'asc' }],
  });

  const items = packages.map((p) => ({
    moduleId: p.moduleId,
    name: p.moduleName,
    description: p.moduleDescription ?? '',
    image: p.pictureLocation ?? '',
    href: rewriteTutorialHref(p.tutorialLocation ?? ''),
    status: p.status || 'active',
  }));

  return (
    <>
      <PackageFilter />
      <div className="row g-4 package-grid" id="packageGrid" style={{ marginTop: 10 }}>
        {items.map((p) => {
          const isActive = p.status === 'active';
          return (
            <div
              key={p.moduleId}
              className={`col-md-6 col-lg-4 package-item ${isActive ? 'pkg-active' : 'pkg-inprocess'}`}
              data-status={p.status}
            >
              <div className="card h-100 shadow-sm pkg-card">
                {!isActive && <span className="pkg-ribbon">In Process</span>}
                <div className="pkg-img-wrap">
                  <img src={p.image} className="card-img-top card-img-hover" alt={p.name} />
                </div>
                <div className="card-body d-flex flex-column">
                  <h3 className="card-title">{p.name}</h3>
                  <p className="card-text">{p.description}</p>
                  <a href={p.href} className="mt-auto btn btn-primary pkg-btn">
                    {isActive ? (
                      <><i className="fa-solid fa-circle-play me-1"></i> Video Tutorial</>
                    ) : (
                      <><i className="fa-regular fa-clock me-1"></i> Coming Soon</>
                    )}
                  </a>
                </div>
              </div>
            </div>
          );
        })}
      </div>
    </>
  );
}
