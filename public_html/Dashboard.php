<?php require_once("../resources/config.php"); ?>
<?php
  // ---------- Handle license-link form actions ----------
  if (isset($_SESSION['employeename'])) {
      if (isset($_POST['link_holder_submit']) && !empty(trim($_POST['link_holder_name'] ?? ''))) {
          set_user_program_holder($_SESSION['employeename'], trim($_POST['link_holder_name']));
          set_message("License holder linked.");
          redirect("Dashboard.php#licenses");
          exit;
      }
      if (isset($_POST['unlink_holder_submit'])) {
          set_user_program_holder($_SESSION['employeename'], '');
          set_message("License holder unlinked.");
          redirect("Dashboard.php#licenses");
          exit;
      }
  }
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Project Dashboard</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

  <link rel="stylesheet" href="css/dashboard.css">
</head>


<?php display_message(); ?>


<!-- Sidebar -->
<div class="sidebar" id="sidebar">
  <div class="profile">
    <h6>
      <?php echo htmlspecialchars($_SESSION['employeename'] ?? 'Guest'); ?>
    </h6>
    <div class="position">
      Engineer
    </div>
  </div>

  <a href="#" class="active" onclick="showSection('dashboardContent', this); return false;">
    <i class="fas fa-tachometer-alt"></i> Dashboard
  </a>

  <a href="#licenses" onclick="showSection('licenseContent', this); return false;">
    <i class="fa-solid fa-id-card-clip"></i> My Licenses
  </a>

  <a href="#" onclick="showSection('financialsContent', this); return false;">
    <i class="fa-solid fa-credit-card"></i> Financials
  </a>

  <div class="dropdown">
    <a class="dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
      <i class="fas fa-file-invoice"></i> Estimates
    </a>
    <ul class="dropdown-menu">
      <li><a class="dropdown-item" href="#" onclick="showSection('footingContent', this); return false;"><i class="fa fa-cube"></i> Footing</a></li>
      <li><a class="dropdown-item" href="#" onclick="alert('Beam section'); return false;"><i class="fa fa-cogs"></i> Beam</a></li>
      <li><a class="dropdown-item" href="#" onclick="alert('Column section'); return false;"><i class="fa fa-cogs"></i> Column</a></li>
    </ul>
  </div>
</div>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light">
  <div class="container-fluid">
    <span class="navbar-brand mb-0 h1"><i class="fa fa-building"></i> Project Dashboard</span>
    <ul class="navbar-nav ms-auto">
      <li class="nav-item">
        <span class="nav-link"><i class="fa fa-user"></i> Hello,
          <?php echo htmlspecialchars($_SESSION['employeename'] ?? 'Guest'); ?>
        </span>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="index.php?logout" <?php logout_user(); ?>><i class="fa fa-sign-out"></i>
          Logout</a>
      </li>
    </ul>
  </div>
</nav>

<!-- Main Content -->
<div class="main-content">

  <!-- Dashboard Section -->
  <div id="dashboardContent">
    <h2>Dashboard</h2>
    <div class="line"></div>
    <div class="row">
      <div class="col-md-6">
        <h4>Project Overview</h4>
        <div class="card">
          <div class="card-body">
            <h5>Summary</h5>
            <p>Concrete Volume: 2500 m³</p>
            <p>Rebar Weight: 3500 kg</p>
          </div>
        </div>
      </div>

      <div class="col-md-6">
        <h4>Graphs</h4>
        <div class="chart-container">
          <canvas id="projectGraph"></canvas>
        </div>
      </div>
    </div>
  </div>

  <!-- My Licenses Section -->
  <div id="licenseContent" style="display: none;">
    <h2>My Licenses</h2>
    <div class="line"></div>
    <?php
      if (isset($_SESSION['employeename'])) {
          render_license_panel($_SESSION['employeename']);
      } else {
          echo '<div class="alert alert-info">Please <a href="Registration.php">log in</a> to view your licenses.</div>';
      }
    ?>
  </div>

  <!-- Financials Section -->
  <div id="financialsContent" style="display: none;">
    <h2>Financials</h2>
    <div class="line"></div>
    <p class="text-muted">Financial summaries will appear here.</p>
  </div>

  <!-- Footing Data Section -->
  <div id="footingContent" style="display: none;">
    <h2>Footing</h2>
    <div class="line"></div>
    <div class="card mt-4 mb-3">
      <div class="card-body">
        <h5>Project Footing Data</h5>
        <p class="mb-0">No footing data loaded.</p>
      </div>
    </div>
  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  // Section switcher (global so onclick can find it)
  function showSection(sectionId, link) {
    ['dashboardContent', 'licenseContent', 'financialsContent', 'footingContent']
      .forEach(id => {
        const el = document.getElementById(id);
        if (el) el.style.display = (id === sectionId) ? 'block' : 'none';
      });
    document.querySelectorAll('.sidebar > a').forEach(a => a.classList.remove('active'));
    if (link && link.classList) link.classList.add('active');
  }

  // If the URL hash is #licenses, open the licenses tab on load.
  document.addEventListener('DOMContentLoaded', function () {
    if (window.location.hash === '#licenses') {
      const link = document.querySelector('.sidebar a[href="#licenses"]');
      showSection('licenseContent', link);
    }

    // Optional Chart.js demo (only if canvas + Chart available)
    const canvas = document.getElementById('projectGraph');
    if (canvas && typeof Chart !== 'undefined') {
      new Chart(canvas.getContext('2d'), {
        type: 'bar',
        data: {
          labels: ['January', 'February', 'March', 'April'],
          datasets: [{
            label: 'Concrete Volume (m³)',
            data: [30, 50, 70, 90],
            backgroundColor: 'rgba(3, 114, 68, 0.2)',
            borderColor: 'rgba(3, 114, 68, 1)',
            borderWidth: 1
          }]
        },
        options: { scales: { y: { beginAtZero: true } } }
      });
    }
  });
</script>

<?php include(TEMPLATE_FRONT . DS . "footer.php"); ?>
