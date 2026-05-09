'use client';
import { useEffect, useState } from 'react';

export default function Navbar() {
  const [scrolled, setScrolled] = useState(false);

  useEffect(() => {
    const onScroll = () => setScrolled(window.scrollY > 20);
    window.addEventListener('scroll', onScroll);
    return () => window.removeEventListener('scroll', onScroll);
  }, []);

  return (
    <nav className={`navbar navbar-expand-lg fixed-top${scrolled ? ' scrolled' : ''}`} id="navbar">
      <div className="container">
        <a className="navbar-brand fw-bold" href="/" id="logo">
          Struc<span>Ex</span>
        </a>

        <button
          className="navbar-toggler border-0"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#navbarNav"
        >
          <span className="navbar-toggler-icon"></span>
        </button>

        <div className="collapse navbar-collapse justify-content-center" id="navbarNav">
          <ul className="navbar-nav mx-auto">
            <li className="nav-item"><a className="nav-link active" href="#home">Home</a></li>
            <li className="nav-item"><a className="nav-link" href="#features">Features</a></li>
            <li className="nav-item"><a className="nav-link" href="#packages">Packages</a></li>
            <li className="nav-item"><a className="nav-link" href="#about">About</a></li>
          </ul>

          <div className="d-flex align-items-center gap-2">
            <a href="/login" className="btn custom-btn">
              <i className="fa-solid fa-right-to-bracket me-1"></i> Login
            </a>

            <select
              className="btn custom-btn"
              defaultValue=""
              onChange={(e) => { if (e.target.value) window.location.assign(e.target.value); }}
            >
              <option value="" disabled>Tools</option>
              <option value="/tutorial/rebar-calculator">Rebar Calculator</option>
              <option value="/tutorial/photo-geotagger">Photo GeoTagger</option>
            </select>
          </div>
        </div>
      </div>
    </nav>
  );
}
