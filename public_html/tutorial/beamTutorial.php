<?php require_once("../../resources/config.php"); ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StrucEx Beam — Course</title>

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
                Struc<span>Ex Beam</span>
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="#HomeTutorial">Course</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#report">Reports</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../index.php">Home</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Course Header -->
    <div class="HomeTutorial" id="HomeTutorial">
        <div class="container">
            <div class="main-txt">
                <h1><span>S</span>trucEx Beam — Tutorial Course</h1>
                <p class="text-secondary mb-0">Master beam design from import to detailing, lesson by lesson.</p>
            </div>
        </div>
    </div>

    <!-- Udemy-style Course Player -->
    <?php
        $sections = get_tutorial_videos('beam');
        render_udemy_player($sections, 'beam');
    ?>

    <!-- Report Samples -->
    <section class="report" id="report">
        <div class="container">
            <div class="main-txt">
                <h1><span>R</span>eport Samples</h1>
            </div>

            <div class="row g-3" style="margin-top: 1rem;">
                <?php
                foreach ($beamGallery as $imageData) {
                    echo renderImageCard($imageData);
                }
                ?>
            </div>
        </div>
    </section>

    <?php include(TEMPLATE_FRONT . DS . "footer.php"); ?>
