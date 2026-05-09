'use client';
export default function TutorialNavbar({ brandSuffix }) {
  return (
    <nav className="navbar navbar-expand-lg fixed-top" id="navbar">
      <div className="container">
        <a className="navbar-brand fw-bold" href="/" id="logo">
          Struc<span>{brandSuffix}</span>
        </a>

        <button className="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
          <span className="navbar-toggler-icon"></span>
        </button>

        <div className="collapse navbar-collapse justify-content-center" id="navbarNav">
          <ul className="navbar-nav mx-auto">
            <li className="nav-item"><a className="nav-link active" href="#HomeTutorial">Course</a></li>
            <li className="nav-item"><a className="nav-link" href="#report">Reports</a></li>
            <li className="nav-item"><a className="nav-link" href="/">Home</a></li>
          </ul>
        </div>
      </div>
    </nav>
  );
}
