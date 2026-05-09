'use client';
import { useEffect, useState } from 'react';

const ROTATING = ['Beams', 'Slabs', 'Columns', 'Footings', 'Retaining Walls'];

export default function HomeHero() {
  const [idx, setIdx] = useState(0);

  useEffect(() => {
    const id = setInterval(() => setIdx((i) => (i + 1) % ROTATING.length), 2200);
    return () => clearInterval(id);
  }, []);

  return (
    <section className="home" id="home">
      <div className="content reveal is-visible">
        <h5>Welcome to StrucEx Program</h5>
        <h1>
          Design for <span className="changecontent">{ROTATING[idx]}</span>
        </h1>
        <p>
          StrucEx Program assists engineers in designing and analyzing
          structural components, optimizing performance, and ensuring safety
          and compliance — all in one modern toolkit.
        </p>
        <div className="hero-cta-row">
          <a
            className="download-btn"
            href="https://github.com/jaysonmelecio90/StructuralExcelProgramVersion/raw/refs/heads/main/Structural%20Excel%20Program.exe"
          >
            <i className="fa-solid fa-download"></i> Download StrucEx
          </a>
          <a className="download-btn ghost" href="#packages">
            <i className="fa-regular fa-circle-play"></i> View Modules
          </a>
        </div>
      </div>
      <div className="hero-scroll-hint">
        <span></span>
        <small>Scroll to explore</small>
      </div>
    </section>
  );
}
