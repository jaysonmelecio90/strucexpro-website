'use client';
import { useEffect, useRef, useState } from 'react';

export default function DashboardClient({ username, licensePanel }) {
  const [section, setSection] = useState('dashboard');
  const chartRef = useRef(null);

  useEffect(() => {
    if (window.location.hash === '#licenses') setSection('licenses');
  }, []);

  useEffect(() => {
    if (section !== 'dashboard') return;
    let active = true;
    (async () => {
      const canvas = chartRef.current;
      if (!canvas) return;
      const { default: Chart } = await import('chart.js/auto').catch(() => ({ default: null }));
      if (!active || !Chart) return;
      const c = new Chart(canvas.getContext('2d'), {
        type: 'bar',
        data: {
          labels: ['January', 'February', 'March', 'April'],
          datasets: [{
            label: 'Concrete Volume (m³)',
            data: [30, 50, 70, 90],
            backgroundColor: 'rgba(3, 114, 68, 0.2)',
            borderColor: 'rgba(3, 114, 68, 1)',
            borderWidth: 1,
          }],
        },
        options: { scales: { y: { beginAtZero: true } } },
      });
      return () => c.destroy();
    })();
    return () => { active = false; };
  }, [section]);

  const navLink = (key, icon, label) => (
    <a
      href={key === 'licenses' ? '#licenses' : '#'}
      className={section === key ? 'active' : ''}
      onClick={(e) => { e.preventDefault(); setSection(key); }}
    >
      <i className={icon}></i> {label}
    </a>
  );

  return (
    <>
      <div className="sidebar" id="sidebar">
        <div className="profile">
          <h6>{username}</h6>
          <div className="position">Engineer</div>
        </div>

        {navLink('dashboard', 'fas fa-tachometer-alt', 'Dashboard')}
        {navLink('licenses', 'fa-solid fa-id-card-clip', 'My Licenses')}
        {navLink('financials', 'fa-solid fa-credit-card', 'Financials')}

        <div className="dropdown">
          <a className="dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
            <i className="fas fa-file-invoice"></i> Estimates
          </a>
          <ul className="dropdown-menu">
            <li><a className="dropdown-item" href="#" onClick={(e) => { e.preventDefault(); setSection('footing'); }}>
              <i className="fa fa-cube"></i> Footing
            </a></li>
            <li><a className="dropdown-item" href="#" onClick={(e) => e.preventDefault()}>
              <i className="fa fa-cogs"></i> Beam
            </a></li>
            <li><a className="dropdown-item" href="#" onClick={(e) => e.preventDefault()}>
              <i className="fa fa-cogs"></i> Column
            </a></li>
          </ul>
        </div>
      </div>

      <nav className="navbar navbar-expand-lg navbar-light">
        <div className="container-fluid">
          <span className="navbar-brand mb-0 h1"><i className="fa fa-building"></i> Project Dashboard</span>
          <ul className="navbar-nav ms-auto">
            <li className="nav-item">
              <span className="nav-link"><i className="fa fa-user"></i> Hello, {username}</span>
            </li>
            <li className="nav-item">
              <a className="nav-link" href="/api/auth/logout"><i className="fa fa-sign-out"></i> Logout</a>
            </li>
          </ul>
        </div>
      </nav>

      <div className="main-content">
        <div style={{ display: section === 'dashboard' ? 'block' : 'none' }}>
          <h2>Dashboard</h2>
          <div className="line"></div>
          <div className="row">
            <div className="col-md-6">
              <h4>Project Overview</h4>
              <div className="card">
                <div className="card-body">
                  <h5>Summary</h5>
                  <p>Concrete Volume: 2500 m³</p>
                  <p>Rebar Weight: 3500 kg</p>
                </div>
              </div>
            </div>
            <div className="col-md-6">
              <h4>Graphs</h4>
              <div className="chart-container">
                <canvas ref={chartRef} id="projectGraph"></canvas>
              </div>
            </div>
          </div>
        </div>

        <div style={{ display: section === 'licenses' ? 'block' : 'none' }}>
          <h2>My Licenses</h2>
          <div className="line"></div>
          {licensePanel}
        </div>

        <div style={{ display: section === 'financials' ? 'block' : 'none' }}>
          <h2>Financials</h2>
          <div className="line"></div>
          <p className="text-muted">Financial summaries will appear here.</p>
        </div>

        <div style={{ display: section === 'footing' ? 'block' : 'none' }}>
          <h2>Footing</h2>
          <div className="line"></div>
          <div className="card mt-4 mb-3">
            <div className="card-body">
              <h5>Project Footing Data</h5>
              <p className="mb-0">No footing data loaded.</p>
            </div>
          </div>
        </div>
      </div>
    </>
  );
}
