export default function Footer() {
  const year = new Date().getFullYear();
  return (
    <footer id="footer">
      <div className="footer-grid">
        <div className="footer-col footer-brand">
          <h1><span>Struc</span>Ex Program</h1>
          <p>
            A modern structural design suite built for practicing engineers —
            code-compliant, fast, and ready for real projects.
          </p>
          <div className="social-links">
            <a href="https://www.facebook.com/StrucExProgram" target="_blank" rel="noreferrer" aria-label="Facebook">
              <i className="fa-brands fa-facebook"></i>
            </a>
            <a href="https://www.instagram.com" target="_blank" rel="noreferrer" aria-label="Instagram">
              <i className="fa-brands fa-instagram"></i>
            </a>
            <a href="https://www.youtube.com/@CioRandomStuff" target="_blank" rel="noreferrer" aria-label="YouTube">
              <i className="fa-brands fa-youtube"></i>
            </a>
          </div>
        </div>

        <div className="footer-col">
          <h6>Modules</h6>
          <ul>
            <li><a href="/tutorial/beam">Beam</a></li>
            <li><a href="/tutorial/slab">Slab</a></li>
            <li><a href="/tutorial/retaining">Retaining Wall</a></li>
            <li><a href="/tutorial/fea">FEA Extract</a></li>
          </ul>
        </div>

        <div className="footer-col">
          <h6>Resources</h6>
          <ul>
            <li><a href="https://github.com/jaysonmelecio90/StructuralExcelProgramVersion/raw/refs/heads/main/Structural%20Excel%20Program.exe">Download</a></li>
            <li><a href="/login">Login / Register</a></li>
            <li><a href="/tutorial/rebar-calculator">Rebar Calculator</a></li>
            <li><a href="/tutorial/photo-geotagger">Photo GeoTagger</a></li>
          </ul>
        </div>

        <div className="footer-col">
          <h6>Connect</h6>
          <ul>
            <li><a href="mailto:cdengineering2014@gmail.com"><i className="fa-regular fa-envelope me-1"></i> Contact</a></li>
            <li><a href="https://www.facebook.com/StrucExProgram" target="_blank" rel="noreferrer"><i className="fa-brands fa-facebook me-1"></i> Facebook</a></li>
            <li><a href="https://www.youtube.com/@CioRandomStuff" target="_blank" rel="noreferrer"><i className="fa-brands fa-youtube me-1"></i> YouTube</a></li>
          </ul>
        </div>
      </div>

      <div className="copyright">
        <p>&copy; {year} CDEngineering Services. All Rights Reserved.</p>
      </div>
    </footer>
  );
}
