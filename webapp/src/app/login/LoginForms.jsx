'use client';
import { useState, useTransition } from 'react';
import { loginAction, registerAction } from './actions';

export default function LoginForms() {
  const [active, setActive] = useState(false);
  const [error, setError] = useState('');
  const [isPending, startTransition] = useTransition();

  function togglePassword(id, btn) {
    const input = document.getElementById(id);
    if (!input) return;
    if (input.type === 'password') {
      input.type = 'text';
      btn.classList.remove('uil-eye-slash');
      btn.classList.add('uil-eye');
    } else {
      input.type = 'password';
      btn.classList.remove('uil-eye');
      btn.classList.add('uil-eye-slash');
    }
  }

  async function handleLogin(formData) {
    setError('');
    startTransition(async () => {
      const r = await loginAction(null, formData);
      if (r?.error) setError(r.error);
    });
  }

  async function handleRegister(formData) {
    setError('');
    startTransition(async () => {
      const r = await registerAction(null, formData);
      if (r?.error) setError(r.error);
    });
  }

  return (
    <>
      <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.8/css/line.css" />

      {error && (
        <div className="alert alert-warning text-center" role="alert" style={{ margin: '1rem auto', maxWidth: 480 }}>
          {error}
        </div>
      )}

      <div className={`form-container${active ? ' active' : ''}`} id="formContainer">
        <div className="form-wrapper">
          {/* LOGIN */}
          <div className="form-box">
            <div className="logo">
              <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="Company Logo" />
            </div>
            <div className="title">Company Project Management</div>
            <form action={handleLogin}>
              <div className="mb-3 input-group">
                <input type="text" className="form-control" placeholder="Employee Name" required name="usernameLogIn" />
                <span className="input-group-text"><i className="uil uil-user"></i></span>
              </div>

              <div className="mb-3 input-group">
                <input type="password" className="form-control" placeholder="Password" required name="passwordLogIn" id="loginPassword" />
                <span className="input-group-text">
                  <i className="uil uil-eye-slash" onClick={(e) => togglePassword('loginPassword', e.currentTarget)}></i>
                </span>
              </div>

              <button type="submit" disabled={isPending} className="btn btn-primary w-100">
                {isPending ? 'Signing in…' : 'Login'}
              </button>
            </form>

            <div className="login-signup">
              Not a member? <a onClick={() => setActive(true)}>Signup Now</a>
            </div>
          </div>

          {/* SIGNUP */}
          <div className="form-box">
            <div className="title">Registration</div>
            <form action={handleRegister}>
              <div className="mb-3 input-group">
                <input type="text" className="form-control" placeholder="Software ID" required name="software_id" />
                <span className="input-group-text"><i className="uil uil-key-skeleton"></i></span>
              </div>

              <div className="mb-3 input-group">
                <input type="text" className="form-control" placeholder="Employee Name" required name="employee_name" />
                <span className="input-group-text"><i className="uil uil-user"></i></span>
              </div>

              <div className="mb-3 input-group">
                <select className="form-select" required name="designation" defaultValue="">
                  <option value="" disabled>Select Designation</option>
                  <option value="Admin">Admin</option>
                  <option value="Employee">Employee</option>
                </select>
                <span className="input-group-text"><i className="uil uil-briefcase"></i></span>
              </div>

              <div className="mb-3 input-group">
                <input type="password" className="form-control" placeholder="Password" required name="password" id="signupPassword" />
                <span className="input-group-text">
                  <i className="uil uil-eye-slash" onClick={(e) => togglePassword('signupPassword', e.currentTarget)}></i>
                </span>
              </div>

              <div className="mb-3 input-group">
                <input type="password" className="form-control" placeholder="Confirm Password" required name="password2" id="confirmPassword" />
                <span className="input-group-text">
                  <i className="uil uil-eye-slash" onClick={(e) => togglePassword('confirmPassword', e.currentTarget)}></i>
                </span>
              </div>

              <button type="submit" disabled={isPending} className="btn btn-primary w-100">
                {isPending ? 'Creating account…' : 'Signup'}
              </button>
            </form>

            <div className="login-signup">
              Already a member? <a onClick={() => setActive(false)}>Login Now</a>
            </div>
          </div>
        </div>
      </div>
    </>
  );
}
