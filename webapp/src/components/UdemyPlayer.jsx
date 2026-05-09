'use client';
import { useState } from 'react';

export default function UdemyPlayer({ sections }) {
  const flatLessons = sections.flatMap((s) => s.videos);
  const first = flatLessons[0] ?? null;
  const totalLessons = flatLessons.length;
  const totalSections = sections.length;

  const [currentVideoId, setCurrentVideoId] = useState(first?.id ?? '');
  const [currentLabel, setCurrentLabel] = useState(first?.label ?? '');
  const [openSections, setOpenSections] = useState(() =>
    new Set(sections.length ? [sections[0].name] : []),
  );

  function toggleSection(name) {
    setOpenSections((prev) => {
      const next = new Set(prev);
      if (next.has(name)) next.delete(name);
      else next.add(name);
      return next;
    });
  }

  function playLesson(videoId, label) {
    setCurrentVideoId(videoId);
    setCurrentLabel(label);
    if (window.innerWidth < 992) {
      document.querySelector('.udemy-stage')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
  }

  return (
    <div className="udemy-shell">
      <div className="udemy-grid">
        <div className="udemy-stage">
          <div className="udemy-player-wrap">
            <iframe
              id="youtubePlayer"
              className="udemy-player"
              src={`https://www.youtube.com/embed/${currentVideoId}`}
              title="YouTube video player"
              frameBorder="0"
              allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
              referrerPolicy="strict-origin-when-cross-origin"
              allowFullScreen
            />
          </div>
          <div className="udemy-stage-meta">
            <h2 className="udemy-lesson-title">{currentLabel}</h2>
            <div className="udemy-meta-row">
              <span className="udemy-chip"><i className="fa-solid fa-graduation-cap"></i> {totalSections} sections</span>
              <span className="udemy-chip"><i className="fa-solid fa-play-circle"></i> {totalLessons} lessons</span>
              <span className="udemy-chip udemy-chip-accent"><i className="fa-brands fa-youtube"></i> Video Tutorial</span>
            </div>
          </div>
        </div>

        <aside className="udemy-curriculum">
          <div className="udemy-curriculum-head">
            <h3>Course Curriculum</h3>
            <small>{totalSections} sections · {totalLessons} lessons</small>
          </div>
          <div className="udemy-sections">
            {sections.map((section) => (
              <div
                key={section.name}
                className={`udemy-section${openSections.has(section.name) ? ' open' : ''}`}
              >
                <button
                  className="udemy-section-head"
                  type="button"
                  onClick={() => toggleSection(section.name)}
                >
                  <span className="udemy-section-title">
                    <i className="fa-solid fa-chevron-down udemy-chevron"></i>
                    {section.name}
                  </span>
                  <span className="udemy-section-count">{section.videos.length} lessons</span>
                </button>
                <ul className="udemy-lessons">
                  {section.videos.map((v) => (
                    <li
                      key={v.id + v.label}
                      className={`udemy-lesson${currentVideoId === v.id ? ' active' : ''}`}
                      onClick={() => playLesson(v.id, v.label)}
                    >
                      <span className="udemy-lesson-icon"><i className="fa-solid fa-circle-play"></i></span>
                      <span className="udemy-lesson-text">{v.label}</span>
                      <span className="udemy-duration">
                        {v.duration ? v.duration : <i className="fa-regular fa-clock"></i>}
                      </span>
                    </li>
                  ))}
                </ul>
              </div>
            ))}
          </div>
        </aside>
      </div>
    </div>
  );
}
