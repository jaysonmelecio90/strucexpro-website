<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>StrucEx Rebar Calculator</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        body {
            background-color: #f8f9fa;
        }

        .c_p_x {
            font-size: 12px;
            border-radius: 50rem;
            padding: 0.2rem 0.6rem;
            background: #e9ecef;
            color: #495057;
            margin-left: 6px;
        }

        #breakdownTbl th,
        #breakdownTbl td {
            vertical-align: middle;
            font-size: 0.9rem;
        }

        .c_k_x .v {
            font-weight: 700;
            font-size: 1.2rem;
        }

        .c_k_x .l {
            font-size: 0.8rem;
            color: #6c757d;
        }

        .c_f_x {
            font-size: 0.8rem;
            color: #6c757d;
            margin-top: 0.5rem;
        }

        .c_d_x {
            color: #dc3545;
        }
    </style>
</head>

<body>
    <div class="container my-4">
        <header class="d-flex flex-wrap align-items-center justify-content-between mb-4">
            <div>
                <h1 class="h3 fw-bold mb-1">Rebar Calculator</h1>
                <small class="text-muted">
                    Metric units • defaults for PH (6.0 m stock). Uses unit weight w =
                    0.006165·d² (kg/m).
                </small>
            </div>
        </header>

        <div class="row g-3">
            <!-- Conversion Tool -->
            <section class="col-12">
                <div class="card p-3">
                    <h5>Bar Conversion</h5>
                    <div class="row g-3">
                        <div class="col-md">
                            <label class="form-label">Original Size (mm)</label>
                            <select id="oldSize" class="form-select">
                                <option>8</option>
                                <option>10</option>
                                <option>12</option>
                                <option selected>16</option>
                                <option>18</option>
                                <option>20</option>
                                <option>22</option>
                                <option>25</option>
                                <option>28</option>
                                <option>32</option>
                                <option>36</option>
                            </select>
                        </div>
                        <div class="col-md">
                            <label class="form-label">Original Number of Bars</label>
                            <input type="number" id="oldNum" value="4" class="form-control" />
                        </div>
                        <div class="col-md">
                            <label class="form-label">Or Enter Steel Area As (mm²)</label>
                            <input type="number" id="oldAs" value="" class="form-control" placeholder="Optional" />
                        </div>
                    </div>
                    <div class="row g-3 mt-2">
                        <div class="col-md">
                            <label class="form-label">Convert To Size (mm)</label>
                            <select id="newSize" class="form-select">
                                <option>8</option>
                                <option>10</option>
                                <option>12</option>
                                <option>16</option>
                                <option>18</option>
                                <option selected>20</option>
                                <option>22</option>
                                <option>25</option>
                                <option>28</option>
                                <option>32</option>
                                <option>36</option>
                            </select>
                        </div>
                        <div class="col-md">
                            <label class="form-label">Equivalent Number of Bars</label>
                            <input type="text" id="newNum" readonly class="form-control" />
                        </div>
                    </div>
                    <button class="btn btn-primary mt-3" id="convertBtn">
                        Convert
                    </button>
                    <div class="c_f_x">
                        Formula: n<sub>new</sub> = (n<sub>old</sub> × A<sub>old</sub> or
                        As) / A<sub>new</sub>
                    </div>
                </div>
            </section>

            <!-- Inputs -->
            <section class="col-lg-7">
                <div class="card p-3">
                    <h5>Inputs</h5>
                    <div class="row g-3">
                        <div class="col-md">
                            <label class="form-label">Bar Diameter, d (mm)</label>
                            <select id="diameter" class="form-select">
                                <option>8</option>
                                <option>10</option>
                                <option>12</option>
                                <option selected>16</option>
                                <option>18</option>
                                <option>20</option>
                                <option>22</option>
                                <option>25</option>
                                <option>28</option>
                                <option>32</option>
                                <option>36</option>
                            </select>
                        </div>
                        <div class="col-md">
                            <label class="form-label">Steel Grade <span class="c_p_x">FY 415–500</span></label>
                            <select id="grade" class="form-select">
                                <option selected>Not needed (optional)</option>
                                <option>Grade 415</option>
                                <option>Grade 500</option>
                            </select>
                        </div>
                    </div>
                    <div class="row g-3 mt-2">
                        <div class="col-md">
                            <label class="form-label">Piece Length (m)</label>
                            <input type="number" id="pieceLen" value="5.0" step="0.01" class="form-control" />
                        </div>
                        <div class="col-md">
                            <label class="form-label">Extra per Piece (m)</label>
                            <input type="number" id="extraPerPiece" value="0.0" step="0.01" class="form-control" />
                        </div>
                    </div>
                    <div class="row g-3 mt-2">
                        <div class="col-md">
                            <label class="form-label">Takeoff Mode</label>
                            <select id="mode" class="form-select">
                                <option value="count">By Count</option>
                                <option value="spacing">By Spacing over a Width</option>
                            </select>
                        </div>
                        <div class="col-md" id="countBox">
                            <label class="form-label">Quantity (pcs)</label>
                            <input type="number" id="qty" value="10" class="form-control" />
                        </div>
                        <div class="col-md" id="spacingBox" style="display: none">
                            <label class="form-label">Clear Width (m) & Spacing (mm)</label>
                            <div class="input-group">
                                <input type="number" id="panelWidth" value="3.0" step="0.01" class="form-control" />
                                <input type="number" id="spacing" value="150" step="1" class="form-control" />
                            </div>
                            <div class="c_f_x">
                                Pieces = floor(width·1000 / spacing) + 1
                            </div>
                        </div>
                    </div>
                    <div class="row g-3 mt-2">
                        <div class="col-md">
                            <label class="form-label">Waste/Loss (%)</label>
                            <input type="number" id="wastePct" value="3" step="0.5" class="form-control" />
                        </div>
                        <div class="col-md">
                            <label class="form-label">Stock Bar Length (m)</label>
                            <input type="number" id="stockLen" value="6.0" step="0.1" class="form-control" />
                        </div>
                    </div>
                    <div class="mt-3 d-flex gap-2">
                        <button class="btn btn-success" id="calcBtn">Calculate</button>
                        <button class="btn btn-outline-secondary" id="resetBtn">
                            Reset
                        </button>
                    </div>
                </div>
            </section>

            <!-- Results -->
            <section class="col-lg-5">
                <div class="card p-3">
                    <h5>Results</h5>
                    <div class="row row-cols-2 g-2 c_k_x">
                        <div class="col">
                            <div class="border rounded p-2 text-center">
                                <div class="l">Pieces</div>
                                <div class="v" id="kpiPieces">—</div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="border rounded p-2 text-center">
                                <div class="l">Total Length (m)</div>
                                <div class="v" id="kpiLen">—</div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="border rounded p-2 text-center">
                                <div class="l">Total Weight (kg)</div>
                                <div class="v" id="kpiWt">—</div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="border rounded p-2 text-center">
                                <div class="l">Total Steel Area As</div>
                                <div class="v" id="kpiAs">—</div>
                            </div>
                        </div>
                    </div>
                    <div class="c_f_x mt-2">
                        Unit weight w=0.006165×d². Area As=π/4×d². Waste applies to total
                        length.
                    </div>
                </div>
            </section>

            <!-- Cutting Plan -->
            <section class="col-12">
                <div class="card p-3">
                    <h5>Cutting & Bundling Plan</h5>
                    <div class="row g-3">
                        <div class="col-md">
                            <label class="form-label">Auto Pack into Stock Bars of (m)</label>
                            <input type="number" id="packLen" value="6.0" step="0.1" class="form-control" />
                        </div>
                        <div class="col-md">
                            <label class="form-label">Show Table up to (bars)</label>
                            <input type="number" id="packMax" value="8" step="1" class="form-control" />
                        </div>
                    </div>
                    <button class="btn btn-primary mt-3" id="packBtn">
                        Generate Cutting Table
                    </button>
                    <div id="packWrap" class="c_f_x mt-2">
                        Enter inputs and click Generate.
                    </div>
                </div>
            </section>

            <!-- Breakdown -->
            <section class="col-12">
                <div class="card p-3">
                    <h5>Detailed Breakdown</h5>
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered" id="breakdownTbl">
                            <thead class="table-light">
                                <tr>
                                    <th>Bar Ø</th>
                                    <th>Pieces</th>
                                    <th>Piece Len</th>
                                    <th>Extra</th>
                                    <th>Net/pc</th>
                                    <th>Total Len</th>
                                    <th>Waste</th>
                                    <th>Wt</th>
                                    <th>As/pc</th>
                                    <th>As total</th>
                                </tr>
                            </thead>
                            <tbody id="breakdownBody">
                                <tr>
                                    <td colspan="10" class="text-center text-muted">
                                        No data yet.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        </div>

        <div class="c_f_x mt-3">
            Tip: For hooks, add multiples of bar diameter (9d for 90°, 12d for
            135°). For laps, add lap length (≈50d tension lap).
        </div>
    </div>

    <script>
        (function () {
            const _$ = (s) => document.querySelector(s),
                _fmt = (n, d = 2) =>
                    isNaN(n)
                        ? "—"
                        : Number(n).toLocaleString(void 0, {
                            maximumFractionDigits: d,
                            minimumFractionDigits: d,
                        });
            function _as(d) {
                return (Math.PI / 4) * d * d;
            }

            // Convert Bars or Steel Area
            _$("#convertBtn").addEventListener("click", () => {
                const dO = parseFloat(_$("#oldSize").value),
                    dN = parseFloat(_$("#newSize").value),
                    nO = parseFloat(_$("#oldNum").value),
                    AsInput = parseFloat(_$("#oldAs").value);

                if (!(dO > 0 && dN > 0)) {
                    alert("Invalid bar sizes");
                    return;
                }

                let AsOld = 0;
                if (AsInput > 0) {
                    AsOld = AsInput; // user entered steel area
                } else if (nO > 0) {
                    AsOld = nO * _as(dO); // compute from bars
                } else {
                    alert("Enter either number of bars or steel area.");
                    return;
                }

                const nNew = AsOld / _as(dN);
                _$("#newNum").value = _fmt(nNew, 2);
            });
        })();
    </script>

    <script>
        (function () {
            const _$ = (s) => document.querySelector(s),
                _fmt = (n, d = 2) =>
                    isNaN(n)
                        ? "—"
                        : Number(n).toLocaleString(void 0, {
                            maximumFractionDigits: d,
                            minimumFractionDigits: d,
                        }),
                _m = _$("#mode"),
                _cb = _$("#countBox"),
                _sb = _$("#spacingBox");
            _m.addEventListener("change", () => {
                _cb.style.display = _m.value === "count" ? "" : "none";
                _sb.style.display = _m.value === "spacing" ? "" : "none";
            });
            function _uw(d) {
                return 0.006165 * d * d;
            }
            function _as(d) {
                return (Math.PI / 4) * d * d;
            }
            function _pcs(w, s) {
                return w > 0 && s > 0 ? Math.floor((w * 1e3) / s) + 1 : 0;
            }
            function _calc() {
                const d = parseFloat(_$("#diameter").value),
                    pl = parseFloat(_$("#pieceLen").value),
                    ex = parseFloat(_$("#extraPerPiece").value),
                    wp = parseFloat(_$("#wastePct").value) || 0,
                    sl = parseFloat(_$("#stockLen").value) || 6;
                let q = 0;
                if (_m.value === "count") {
                    q = parseInt(_$("#qty").value || 0);
                } else {
                    const w = parseFloat(_$("#panelWidth").value || 0),
                        sp = parseFloat(_$("#spacing").value || 0);
                    q = _pcs(w, sp);
                    _$("#qty").value = q;
                }
                if (!(d > 0 && pl >= 0 && q >= 0)) {
                    alert("Please enter valid inputs.");
                    return;
                }
                const w = _uw(d),
                    A = _as(d),
                    net = pl + ex,
                    tLen = net * q,
                    wLen = tLen * (wp / 100),
                    tLenW = tLen + wLen,
                    tWt = tLenW * w,
                    tAs = A * q;
                _$("#kpiPieces").textContent = q;
                _$("#kpiLen").textContent = _fmt(tLenW);
                _$("#kpiWt").textContent = _fmt(tWt);
                _$("#kpiAs").textContent = `${_fmt(tAs, 0)} mm² (${_fmt(
                    tAs / 100,
                    2
                )} cm²)`;
                const tb = _$("#breakdownBody");
                tb.innerHTML = "";
                const tr = document.createElement("tr");
                [d, q, pl, ex, net, tLen, wLen, tWt, A, tAs].forEach((v, i) => {
                    const td = document.createElement("td");
                    td.textContent = i === 0 || i === 1 ? v : _fmt(v, i >= 8 ? 0 : 2);
                    tr.appendChild(td);
                });
                tb.appendChild(tr);
                const pcsPS = Math.floor((sl + 1e-9) / net);
                let note = "";
                if (pcsPS >= 1) {
                    const need = Math.ceil(q / pcsPS),
                        left = sl - pcsPS * net;
                    note = `From ${sl}m stock, cut ${pcsPS} pcs of ${_fmt(
                        net
                    )}m. Leftover ≈ ${_fmt(left)}m. Bars needed: ${need}.`;
                } else note = `Each piece (${_fmt(net)}m) exceeds stock (${sl}m).`;
                _$("#packWrap").dataset.quick = note;
                if (_$("#packWrap table")) _pack();
            }
            function _pack() {
                const d = parseFloat(_$("#diameter").value),
                    q = parseInt(_$("#qty").value || 0),
                    net =
                        parseFloat(_$("#pieceLen").value) +
                        parseFloat(_$("#extraPerPiece").value),
                    pL = parseFloat(_$("#packLen").value) || 6,
                    mR = Math.max(1, parseInt(_$("#packMax").value || 8));
                if (!(d > 0 && q > 0 && net > 0)) {
                    alert("Calculate first.");
                    return;
                }
                const pcsPS = Math.floor((pL + 1e-9) / net),
                    wrap = _$("#packWrap");
                wrap.innerHTML = "";
                if (pcsPS < 1) {
                    wrap.innerHTML = `<div class="c_d_x">Piece ${_fmt(
                        net
                    )}m > stock ${pL}m.</div>`;
                    return;
                }
                const tbl = document.createElement("table");
                tbl.className = "table table-sm table-bordered";
                tbl.innerHTML =
                    "<thead><tr><th>Stock #</th><th>Pieces</th><th>Used Len (m)</th><th>Leftover (m)</th></tr></thead>";
                const tb = document.createElement("tbody");
                let rem = q,
                    idx = 1;
                while (rem > 0 && idx <= mR) {
                    const cut = Math.min(rem, pcsPS),
                        used = cut * net,
                        left = pL - used,
                        tr = document.createElement("tr");
                    tr.innerHTML = `<td>${idx}</td><td>${cut}</td><td>${_fmt(
                        used
                    )}</td><td>${_fmt(left)}</td>`;
                    tb.appendChild(tr);
                    rem -= cut;
                    idx++;
                }
                tbl.appendChild(tb);
                wrap.appendChild(tbl);
                const note = document.createElement("div");
                note.className = "c_f_x";
                note.textContent = wrap.dataset.quick || "";
                wrap.appendChild(note);
            }
            _$("#calcBtn").addEventListener("click", _calc);
            _$("#resetBtn").addEventListener("click", () => location.reload());
            _$("#packBtn").addEventListener("click", _pack);
            _$("#printBtn") &&
                _$("#printBtn").addEventListener("click", () => print());
            _$("#shareBtn") &&
                _$("#shareBtn").addEventListener("click", async () => {
                    try {
                        await navigator.clipboard.writeText(
                            JSON.stringify(
                                {
                                    diameter: _$("#diameter").value,
                                    pieceLen: _$("#pieceLen").value,
                                    extraPerPiece: _$("#extraPerPiece").value,
                                    mode: _$("#mode").value,
                                    qty: _$("#qty").value,
                                    panelWidth: _$("#panelWidth").value,
                                    spacing: _$("#spacing").value,
                                    wastePct: _$("#wastePct").value,
                                    stockLen: _$("#stockLen").value,
                                },
                                null,
                                2
                            )
                        );
                        alert("Inputs copied to clipboard.");
                    } catch {
                        alert("Copy failed.");
                    }
                });
            _$("#convertBtn").addEventListener("click", () => {
                const dO = parseFloat(_$("#oldSize").value),
                    dN = parseFloat(_$("#newSize").value),
                    nO = parseFloat(_$("#oldNum").value);
                if (!(dO > 0 && dN > 0 && nO > 0)) {
                    alert("Invalid values");
                    return;
                }
                _$("#newNum").value = _fmt(nO * (_as(dO) / _as(dN)), 2);
            });
            _calc();
        })();
    </script>
</body>

</html>