<?php require_once("../../resources/config.php"); ?>
<?php
  $key = isset($_GET['key']) ? trim($_GET['key']) : '';
  $pkg = $key ? get_package_by_key($key) : null;
  $title = $pkg ? $pkg['moduleName'] : 'Module — Coming Soon';
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?php echo htmlspecialchars($title); ?> — Coming Soon</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link rel="stylesheet" href="css/tutorial.css" />
  <link rel="stylesheet" href="css/udemy.css" />
</head>

<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg fixed-top" id="navbar">
    <div class="container">
      <a class="navbar-brand fw-bold" href="../index.php" id="logo">
        Struc<span><?php echo htmlspecialchars($pkg['moduleName'] ?? 'Ex'); ?></span>
      </a>

      <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
        <ul class="navbar-nav mx-auto">
          <li class="nav-item">
            <a class="nav-link" href="../index.php">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="#HomeTutorial">Tutorial</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="../index.php#packages">All Modules</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero -->
  <div class="HomeTutorial" id="HomeTutorial">
    <div class="container">
      <div class="main-txt">
        <h1><span>C</span>oming Soon</h1>
        <p class="text-secondary mb-0">
          Tutorial videos for this module are currently being recorded.
        </p>
      </div>
    </div>
  </div>

  <?php
    if ($pkg) {
        render_in_process_panel($pkg['tutorial_key'] ?? '', $pkg);
    } else {
        // Generic fallback if no key/package was matched
        render_in_process_panel('', null);
    }
  ?>

  <?php include(TEMPLATE_FRONT . DS . "footer.php"); ?>
