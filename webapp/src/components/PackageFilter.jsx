'use client';
import { useState } from 'react';

export default function PackageFilter() {
  const [active, setActive] = useState('all');

  function handleClick(filter) {
    setActive(filter);
    const grid = document.getElementById('packageGrid');
    if (!grid) return;
    grid.querySelectorAll('.package-item').forEach((card) => {
      card.style.display =
        filter === 'all' || card.dataset.status === filter ? '' : 'none';
    });
  }

  const btn = (filter, label, icon) => (
    <button
      className={`pkg-filter-btn${active === filter ? ' active' : ''}`}
      onClick={() => handleClick(filter)}
    >
      {icon}
      {label}
    </button>
  );

  return (
    <div className="package-toolbar">
      <div className="pkg-filter" role="tablist">
        {btn('all', 'All', null)}
        {btn('active', ' Available', <i className="fa-solid fa-circle-check"></i>)}
        {btn('in_process', ' Coming Soon', <i className="fa-regular fa-clock"></i>)}
      </div>
    </div>
  );
}
