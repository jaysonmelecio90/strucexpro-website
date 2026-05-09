import { projman, license } from '@/lib/db';
import { linkHolderAction, unlinkHolderAction } from '@/app/dashboard/actions';

function parseLicenseDate(s) {
  if (!s) return null;
  const fmts = [
    /^(\d{1,2})\/(\d{1,2})\/(\d{4})$/, // m/d/yyyy
  ];
  for (const f of fmts) {
    const m = s.match(f);
    if (m) {
      const [_, mm, dd, yy] = m;
      const d = new Date(+yy, +mm - 1, +dd);
      return isNaN(d) ? null : d;
    }
  }
  const d = new Date(s);
  return isNaN(d) ? null : d;
}

export default async function LicensePanel({ employeename }) {
  const user = await projman.projman_user.findUnique({
    where: { employeename },
    select: { program_holder_name: true },
  });

  const holder = user?.program_holder_name ?? '';
  const licenses = holder
    ? await license.ProgramDataList.findMany({
        where: { ProgramHolderName: holder },
        orderBy: { ProgramModuleID: 'asc' },
      })
    : [];

  const today = new Date(new Date().toDateString());
  const summary = { total: 0, full: 0, subs: 0, expired: 0 };
  for (const lic of licenses) {
    summary.total++;
    const t = (lic.ProgramType ?? '').trim().toLowerCase();
    if (t === 'full') summary.full++;
    if (t === 'subs') summary.subs++;
    if (t === 'subs' && lic.ProgramDate) {
      const exp = parseLicenseDate(lic.ProgramDate);
      if (exp && exp < today) summary.expired++;
    }
  }

  return (
    <div className="license-panel">
      <div className="license-head">
        <div>
          <h4 className="mb-1">
            <i className="fa-solid fa-id-card-clip me-2 text-success"></i>
            My StrucEx Licenses
          </h4>
          <small className="text-muted">License records pulled from the StrucExData server.</small>
        </div>
        {holder && (
          <div className="license-stats">
            <span className="lic-chip"><strong>{summary.total}</strong> total</span>
            <span className="lic-chip lic-full"><strong>{summary.full}</strong> Full</span>
            <span className="lic-chip lic-subs"><strong>{summary.subs}</strong> Subs</span>
            {summary.expired > 0 && (
              <span className="lic-chip lic-exp"><strong>{summary.expired}</strong> Expired</span>
            )}
          </div>
        )}
      </div>

      {!holder && (
        <div className="license-link-card">
          <p className="mb-2"><strong>Link your StrucEx license</strong></p>
          <p className="text-muted small mb-3">
            Enter the exact <em>Holder Name</em> registered with your desktop app
            (e.g. as it appears on your activation receipt). We&apos;ll show all
            license records tied to that name.
          </p>
          <form action={linkHolderAction} className="d-flex gap-2 flex-wrap">
            <input
              type="text"
              name="link_holder_name"
              className="form-control"
              placeholder="e.g. Juan Dela Cruz CE"
              required
              style={{ maxWidth: 420 }}
            />
            <button className="btn btn-success" type="submit">
              <i className="fa-solid fa-link me-1"></i> Link
            </button>
          </form>
        </div>
      )}

      {holder && licenses.length === 0 && (
        <div className="alert alert-warning">
          No licenses found for <strong>{holder}</strong>.
          <form action={unlinkHolderAction} className="mt-2">
            <button className="btn btn-sm btn-outline-secondary" type="submit">
              <i className="fa-solid fa-unlink me-1"></i> Unlink and try a different name
            </button>
          </form>
        </div>
      )}

      {holder && licenses.length > 0 && (
        <>
          <div className="license-current">
            Linked to: <strong>{holder}</strong>
            <form action={unlinkHolderAction} className="d-inline ms-2">
              <button className="btn btn-link btn-sm p-0" type="submit">
                <i className="fa-solid fa-arrow-rotate-left"></i> change
              </button>
            </form>
          </div>

          <div className="license-grid">
            {licenses.map((lic) => {
              const t = (lic.ProgramType ?? '').trim().toLowerCase();
              const isSubs = t === 'subs';
              let expClass = '';
              if (isSubs && lic.ProgramDate) {
                const exp = parseLicenseDate(lic.ProgramDate);
                if (exp && exp < today) expClass = 'lic-card-expired';
              }
              return (
                <div key={lic.id} className={`lic-card ${expClass}`}>
                  <div className="lic-card-head">
                    <span className="lic-mod-id">#{lic.ProgramModuleID}</span>
                    <span className={`lic-badge ${isSubs ? 'lic-badge-subs' : 'lic-badge-full'}`}>
                      {lic.ProgramType}
                    </span>
                  </div>
                  <h6 className="lic-name">{lic.ProgramName}</h6>
                  <div className="lic-meta">
                    <span>
                      <i className="fa-regular fa-calendar"></i>{' '}
                      {isSubs ? 'Renews / Expires' : 'Activated'}: {lic.ProgramDate}
                    </span>
                    {lic.FrameCE && (
                      <span><i className="fa-solid fa-cube"></i> {lic.FrameCE}</span>
                    )}
                  </div>
                </div>
              );
            })}
          </div>
        </>
      )}
    </div>
  );
}
