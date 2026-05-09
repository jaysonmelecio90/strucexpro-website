'use client';
import { useEffect } from 'react';

export default function RebarCalculatorPage() {
  useEffect(() => {
    const _$ = (s) => document.querySelector(s);
    const _fmt = (n, d = 2) =>
      isNaN(n) ? '—' : Number(n).toLocaleString(undefined, {
        maximumFractionDigits: d,
        minimumFractionDigits: d,
      });
    const _as = (d) => (Math.PI / 4) * d * d;
    const _uw = (d) => 0.006165 * d * d;
    const _pcs = (w, s) => (w > 0 && s > 0 ? Math.floor((w * 1e3) / s) + 1 : 0);

    const _m = _$('#mode');
    const _cb = _$('#countBox');
    const _sb = _$('#spacingBox');

    function modeHandler() {
      _cb.style.display = _m.value === 'count' ? '' : 'none';
      _sb.style.display = _m.value === 'spacing' ? '' : 'none';
    }
    _m.addEventListener('change', modeHandler);

    function _calc() {
      const d = parseFloat(_$('#diameter').value);
      const pl = parseFloat(_$('#pieceLen').value);
      const ex = parseFloat(_$('#extraPerPiece').value);
      const wp = parseFloat(_$('#wastePct').value) || 0;
      const sl = parseFloat(_$('#stockLen').value) || 6;
      let q = 0;
      if (_m.value === 'count') {
        q = parseInt(_$('#qty').value || 0);
      } else {
        const w = parseFloat(_$('#panelWidth').value || 0);
        const sp = parseFloat(_$('#spacing').value || 0);
        q = _pcs(w, sp);
        _$('#qty').value = q;
      }
      if (!(d > 0 && pl >= 0 && q >= 0)) {
        alert('Please enter valid inputs.');
        return;
      }
      const w = _uw(d);
      const A = _as(d);
      const net = pl + ex;
      const tLen = net * q;
      const wLen = tLen * (wp / 100);
      const tLenW = tLen + wLen;
      const tWt = tLenW * w;
      const tAs = A * q;
      _$('#kpiPieces').textContent = q;
      _$('#kpiLen').textContent = _fmt(tLenW);
      _$('#kpiWt').textContent = _fmt(tWt);
      _$('#kpiAs').textContent = `${_fmt(tAs, 0)} mm² (${_fmt(tAs / 100, 2)} cm²)`;
      const tb = _$('#breakdownBody');
      tb.innerHTML = '';
      const tr = document.createElement('tr');
      [d, q, pl, ex, net, tLen, wLen, tWt, A, tAs].forEach((v, i) => {
        const td = document.createElement('td');
        td.textContent = i === 0 || i === 1 ? v : _fmt(v, i >= 8 ? 0 : 2);
        tr.appendChild(td);
      });
      tb.appendChild(tr);
      const pcsPS = Math.floor((sl + 1e-9) / net);
      let note = '';
      if (pcsPS >= 1) {
        const need = Math.ceil(q / pcsPS);
        const left = sl - pcsPS * net;
        note = `From ${sl}m stock, cut ${pcsPS} pcs of ${_fmt(net)}m. Leftover ≈ ${_fmt(left)}m. Bars needed: ${need}.`;
      } else {
        note = `Each piece (${_fmt(net)}m) exceeds stock (${sl}m).`;
      }
      _$('#packWrap').dataset.quick = note;
      if (_$('#packWrap table')) _pack();
    }

    function _pack() {
      const d = parseFloat(_$('#diameter').value);
      const q = parseInt(_$('#qty').value || 0);
      const net = parseFloat(_$('#pieceLen').value) + parseFloat(_$('#extraPerPiece').value);
      const pL = parseFloat(_$('#packLen').value) || 6;
      const mR = Math.max(1, parseInt(_$('#packMax').value || 8));
      if (!(d > 0 && q > 0 && net > 0)) {
        alert('Calculate first.');
        return;
      }
      const pcsPS = Math.floor((pL + 1e-9) / net);
      const wrap = _$('#packWrap');
      wrap.innerHTML = '';
      if (pcsPS < 1) {
        wrap.innerHTML = `<div class="c_d_x">Piece ${_fmt(net)}m &gt; stock ${pL}m.</div>`;
        return;
      }
      const tbl = document.createElement('table');
      tbl.className = 'table table-sm table-bordered';
      tbl.innerHTML =
        '<thead><tr><th>Stock #</th><th>Pieces</th><th>Used Len (m)</th><th>Leftover (m)</th></tr></thead>';
      const tb = document.createElement('tbody');
      let rem = q;
      let idx = 1;
      while (rem > 0 && idx <= mR) {
        const cut = Math.min(rem, pcsPS);
        const used = cut * net;
        const left = pL - used;
        const tr = document.createElement('tr');
        tr.innerHTML = `<td>${idx}</td><td>${cut}</td><td>${_fmt(used)}</td><td>${_fmt(left)}</td>`;
        tb.appendChild(tr);
        rem -= cut;
        idx++;
      }
      tbl.appendChild(tb);
      wrap.appendChild(tbl);
      const note = document.createElement('div');
      note.className = 'c_f_x';
      note.textContent = wrap.dataset.quick || '';
      wrap.appendChild(note);
    }

    function convertHandler() {
      const dO = parseFloat(_$('#oldSize').value);
      const dN = parseFloat(_$('#newSize').value);
      const nO = parseFloat(_$('#oldNum').value);
      const AsInput = parseFloat(_$('#oldAs').value);
      if (!(dO > 0 && dN > 0)) { alert('Invalid bar sizes'); return; }
      let AsOld = 0;
      if (AsInput > 0) AsOld = AsInput;
      else if (nO > 0) AsOld = nO * _as(dO);
      else { alert('Enter either number of bars or steel area.'); return; }
      _$('#newNum').value = _fmt(AsOld / _as(dN), 2);
    }

    const calcBtn = _$('#calcBtn');
    const resetBtn = _$('#resetBtn');
    const packBtn = _$('#packBtn');
    const convertBtn = _$('#convertBtn');
    function resetHandler() { location.reload(); }

    calcBtn.addEventListener('click', _calc);
    resetBtn.addEventListener('click', resetHandler);
    packBtn.addEventListener('click', _pack);
    convertBtn.addEventListener('click', convertHandler);

    _calc();

    return () => {
      _m.removeEventListener('change', modeHandler);
      calcBtn.removeEventListener('click', _calc);
      resetBtn.removeEventListener('click', resetHandler);
      packBtn.removeEventListener('click', _pack);
      convertBtn.removeEventListener('click', convertHandler);
    };
  }, []);

  return (
    <>
      <style>{`
        body { background-color: #f8f9fa; }
        .c_p_x { font-size: 12px; border-radius: 50rem; padding: 0.2rem 0.6rem; background: #e9ecef; color: #495057; margin-left: 6px; }
        #breakdownTbl th, #breakdownTbl td { vertical-align: middle; font-size: 0.9rem; }
        .c_k_x .v { font-weight: 700; font-size: 1.2rem; }
        .c_k_x .l { font-size: 0.8rem; color: #6c757d; }
        .c_f_x { font-size: 0.8rem; color: #6c757d; margin-top: 0.5rem; }
        .c_d_x { color: #dc3545; }
      `}</style>

      <div className="container my-4">
        <header className="d-flex flex-wrap align-items-center justify-content-between mb-4">
          <div>
            <h1 className="h3 fw-bold mb-1">Rebar Calculator</h1>
            <small className="text-muted">
              Metric units • defaults for PH (6.0 m stock). Uses unit weight w = 0.006165·d² (kg/m).
            </small>
          </div>
        </header>

        <div className="row g-3">
          {/* Conversion */}
          <section className="col-12">
            <div className="card p-3">
              <h5>Bar Conversion</h5>
              <div className="row g-3">
                <div className="col-md">
                  <label className="form-label">Original Size (mm)</label>
                  <select id="oldSize" className="form-select" defaultValue="16">
                    {[8,10,12,16,18,20,22,25,28,32,36].map(v => <option key={v}>{v}</option>)}
                  </select>
                </div>
                <div className="col-md">
                  <label className="form-label">Original Number of Bars</label>
                  <input type="number" id="oldNum" defaultValue="4" className="form-control" />
                </div>
                <div className="col-md">
                  <label className="form-label">Or Enter Steel Area As (mm²)</label>
                  <input type="number" id="oldAs" defaultValue="" className="form-control" placeholder="Optional" />
                </div>
              </div>
              <div className="row g-3 mt-2">
                <div className="col-md">
                  <label className="form-label">Convert To Size (mm)</label>
                  <select id="newSize" className="form-select" defaultValue="20">
                    {[8,10,12,16,18,20,22,25,28,32,36].map(v => <option key={v}>{v}</option>)}
                  </select>
                </div>
                <div className="col-md">
                  <label className="form-label">Equivalent Number of Bars</label>
                  <input type="text" id="newNum" readOnly className="form-control" />
                </div>
              </div>
              <button className="btn btn-primary mt-3" id="convertBtn">Convert</button>
              <div className="c_f_x">
                Formula: n<sub>new</sub> = (n<sub>old</sub> × A<sub>old</sub> or As) / A<sub>new</sub>
              </div>
            </div>
          </section>

          {/* Inputs */}
          <section className="col-lg-7">
            <div className="card p-3">
              <h5>Inputs</h5>
              <div className="row g-3">
                <div className="col-md">
                  <label className="form-label">Bar Diameter, d (mm)</label>
                  <select id="diameter" className="form-select" defaultValue="16">
                    {[8,10,12,16,18,20,22,25,28,32,36].map(v => <option key={v}>{v}</option>)}
                  </select>
                </div>
                <div className="col-md">
                  <label className="form-label">Steel Grade <span className="c_p_x">FY 415–500</span></label>
                  <select id="grade" className="form-select" defaultValue="Not needed (optional)">
                    <option>Not needed (optional)</option>
                    <option>Grade 415</option>
                    <option>Grade 500</option>
                  </select>
                </div>
              </div>
              <div className="row g-3 mt-2">
                <div className="col-md">
                  <label className="form-label">Piece Length (m)</label>
                  <input type="number" id="pieceLen" defaultValue="5.0" step="0.01" className="form-control" />
                </div>
                <div className="col-md">
                  <label className="form-label">Extra per Piece (m)</label>
                  <input type="number" id="extraPerPiece" defaultValue="0.0" step="0.01" className="form-control" />
                </div>
              </div>
              <div className="row g-3 mt-2">
                <div className="col-md">
                  <label className="form-label">Takeoff Mode</label>
                  <select id="mode" className="form-select" defaultValue="count">
                    <option value="count">By Count</option>
                    <option value="spacing">By Spacing over a Width</option>
                  </select>
                </div>
                <div className="col-md" id="countBox">
                  <label className="form-label">Quantity (pcs)</label>
                  <input type="number" id="qty" defaultValue="10" className="form-control" />
                </div>
                <div className="col-md" id="spacingBox" style={{ display: 'none' }}>
                  <label className="form-label">Clear Width (m) &amp; Spacing (mm)</label>
                  <div className="input-group">
                    <input type="number" id="panelWidth" defaultValue="3.0" step="0.01" className="form-control" />
                    <input type="number" id="spacing" defaultValue="150" step="1" className="form-control" />
                  </div>
                  <div className="c_f_x">Pieces = floor(width·1000 / spacing) + 1</div>
                </div>
              </div>
              <div className="row g-3 mt-2">
                <div className="col-md">
                  <label className="form-label">Waste/Loss (%)</label>
                  <input type="number" id="wastePct" defaultValue="3" step="0.5" className="form-control" />
                </div>
                <div className="col-md">
                  <label className="form-label">Stock Bar Length (m)</label>
                  <input type="number" id="stockLen" defaultValue="6.0" step="0.1" className="form-control" />
                </div>
              </div>
              <div className="mt-3 d-flex gap-2">
                <button className="btn btn-success" id="calcBtn">Calculate</button>
                <button className="btn btn-outline-secondary" id="resetBtn">Reset</button>
              </div>
            </div>
          </section>

          {/* Results */}
          <section className="col-lg-5">
            <div className="card p-3">
              <h5>Results</h5>
              <div className="row row-cols-2 g-2 c_k_x">
                <Kpi label="Pieces" id="kpiPieces" />
                <Kpi label="Total Length (m)" id="kpiLen" />
                <Kpi label="Total Weight (kg)" id="kpiWt" />
                <Kpi label="Total Steel Area As" id="kpiAs" />
              </div>
              <div className="c_f_x mt-2">
                Unit weight w=0.006165×d². Area As=π/4×d². Waste applies to total length.
              </div>
            </div>
          </section>

          {/* Cutting Plan */}
          <section className="col-12">
            <div className="card p-3">
              <h5>Cutting &amp; Bundling Plan</h5>
              <div className="row g-3">
                <div className="col-md">
                  <label className="form-label">Auto Pack into Stock Bars of (m)</label>
                  <input type="number" id="packLen" defaultValue="6.0" step="0.1" className="form-control" />
                </div>
                <div className="col-md">
                  <label className="form-label">Show Table up to (bars)</label>
                  <input type="number" id="packMax" defaultValue="8" step="1" className="form-control" />
                </div>
              </div>
              <button className="btn btn-primary mt-3" id="packBtn">Generate Cutting Table</button>
              <div id="packWrap" className="c_f_x mt-2">Enter inputs and click Generate.</div>
            </div>
          </section>

          {/* Breakdown */}
          <section className="col-12">
            <div className="card p-3">
              <h5>Detailed Breakdown</h5>
              <div className="table-responsive">
                <table className="table table-sm table-bordered" id="breakdownTbl">
                  <thead className="table-light">
                    <tr>
                      <th>Bar Ø</th><th>Pieces</th><th>Piece Len</th><th>Extra</th><th>Net/pc</th>
                      <th>Total Len</th><th>Waste</th><th>Wt</th><th>As/pc</th><th>As total</th>
                    </tr>
                  </thead>
                  <tbody id="breakdownBody">
                    <tr>
                      <td colSpan="10" className="text-center text-muted">No data yet.</td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </section>
        </div>

        <div className="c_f_x mt-3">
          Tip: For hooks, add multiples of bar diameter (9d for 90°, 12d for 135°). For laps, add lap length (≈50d tension lap).
        </div>
      </div>
    </>
  );
}

function Kpi({ label, id }) {
  return (
    <div className="col">
      <div className="border rounded p-2 text-center">
        <div className="l">{label}</div>
        <div className="v" id={id}>—</div>
      </div>
    </div>
  );
}
