<?php require_once("../resources/config.php"); ?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>StrucManager</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Unicons -->
  <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.8/css/line.css" />

  <link rel="stylesheet" href="css/registration.css" />

</head>

<body>
  <?php display_message(); ?>

  <div class="form-container" id="formContainer">
    <div class="form-wrapper">


      <!-- LOGIN FORM -->
      <div class="form-box">
        <div class="logo">
          <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="Company Logo" />
        </div>
        <div class="title">Company Project Management</div>
        <form method="POST">
          <?php loginNewuser(); ?>

          <div class="mb-3 input-group">
            <input type="text" class="form-control" placeholder="Employee Name" required name="usernameLogIn" />
            <span class="input-group-text"><i class="uil uil-user"></i></span>
          </div>

          <div class="mb-3 input-group">
            <input type="password" class="form-control" placeholder="Password" required name="passwordLogIn"
              id="loginPassword" />
            <span class="input-group-text"><i class="uil uil-eye-slash"
                onclick="togglePassword('loginPassword', this)"></i></span>
          </div>

          <button type="submit" name="login_submit" class="btn btn-primary w-100">Login</button>
        </form>

        <div class="login-signup">
          Not a member? <a onclick="toggleForm()">Signup Now</a>
        </div>
      </div>

      <!-- SIGNUP FORM -->
      <div class="form-box">
        <div class="title">Registration</div>
        <form method="POST">
          <?php registerNewuser(); ?>

          <div class="mb-3 input-group">
            <input type="text" class="form-control" placeholder="Software ID" required name="software_id" />
            <span class="input-group-text"><i class="uil uil-key-skeleton"></i></span>
          </div>

          <div class="mb-3 input-group">
            <input type="text" class="form-control" placeholder="Employee Name" required name="employee_name" />
            <span class="input-group-text"><i class="uil uil-user"></i></span>
          </div>

          <div class="mb-3 input-group">
            <select class="form-select" required name="designation">
              <option value="" disabled selected>Select Designation</option>
              <option value="Admin">Admin</option>
              <option value="Employee">Employee</option>
            </select>
            <span class="input-group-text"><i class="uil uil-briefcase"></i></span>
          </div>

          <div class="mb-3 input-group">
            <input type="password" class="form-control" placeholder="Password" required name="password"
              id="signupPassword" />
            <span class="input-group-text"><i class="uil uil-eye-slash"
                onclick="togglePassword('signupPassword', this)"></i></span>
          </div>

          <div class="mb-3 input-group">
            <input type="password" class="form-control" placeholder="Confirm Password" required name="password2"
              id="confirmPassword" />
            <span class="input-group-text"><i class="uil uil-eye-slash"
                onclick="togglePassword('confirmPassword', this)"></i></span>
          </div>

          <button type="submit" name="register_submit" class="btn btn-primary w-100">Signup</button>
        </form>

        <div class="login-signup">
          Already a member? <a onclick="toggleForm()">Login Now</a>
        </div>
      </div>

    </div>
  </div>

  <script>
    function toggleForm() {
      document.getElementById("formContainer").classList.toggle("active");
    }

    window.togglePassword = function (inputId, icon) {
      const input = document.getElementById(inputId);
      if (input.type === "password") {
        input.type = "text";
        icon.classList.remove("uil-eye-slash");
        icon.classList.add("uil-eye");
      } else {
        input.type = "password";
        icon.classList.remove("uil-eye");
        icon.classList.add("uil-eye-slash");
      }
    };

  </script>




  <script src="js/dashboard.js"></script>

  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>