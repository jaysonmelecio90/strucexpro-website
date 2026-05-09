<!-- Footer Start -->
<footer id="footer">
    <div class="footer-grid">

        <div class="footer-col footer-brand">
            <h1><span>Struc</span>Ex Program</h1>
            <p>
                A modern structural design suite built for practicing engineers —
                code-compliant, fast, and ready for real projects.
            </p>
            <div class="social-links">
                <a href="https://www.facebook.com/StrucExProgram" target="_blank" aria-label="Facebook">
                    <i class="fa-brands fa-facebook"></i>
                </a>
                <a href="https://www.instagram.com" target="_blank" aria-label="Instagram">
                    <i class="fa-brands fa-instagram"></i>
                </a>
                <a href="https://www.youtube.com/@CioRandomStuff" target="_blank" aria-label="YouTube">
                    <i class="fa-brands fa-youtube"></i>
                </a>
            </div>
        </div>

        <div class="footer-col">
            <h6>Modules</h6>
            <ul>
                <li><a href="<?php echo defined('IS_TUTORIAL_PAGE') ? '../' : ''; ?>tutorial/beamTutorial.php">Beam</a></li>
                <li><a href="<?php echo defined('IS_TUTORIAL_PAGE') ? '../' : ''; ?>tutorial/slabTutorial.php">Slab</a></li>
                <li><a href="<?php echo defined('IS_TUTORIAL_PAGE') ? '../' : ''; ?>tutorial/RetainingTutorial.php">Retaining Wall</a></li>
                <li><a href="<?php echo defined('IS_TUTORIAL_PAGE') ? '../' : ''; ?>tutorial/FEAExtractTutorial.php">FEA Extract</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h6>Resources</h6>
            <ul>
                <li><a href="https://github.com/jaysonmelecio90/StructuralExcelProgramVersion/raw/refs/heads/main/Structural%20Excel%20Program.exe">Download</a></li>
                <li><a href="<?php echo defined('IS_TUTORIAL_PAGE') ? '../' : ''; ?>Registration.php">Login / Register</a></li>
                <li><a href="<?php echo defined('IS_TUTORIAL_PAGE') ? '../' : ''; ?>tutorial/rebarCalculator.php">Rebar Calculator</a></li>
                <li><a href="<?php echo defined('IS_TUTORIAL_PAGE') ? '../' : ''; ?>tutorial/constructionGeoTagger.php">Photo GeoTagger</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h6>Connect</h6>
            <ul>
                <li><a href="mailto:cdengineering2014@gmail.com"><i class="fa-regular fa-envelope me-1"></i> Contact</a></li>
                <li><a href="https://www.facebook.com/StrucExProgram" target="_blank"><i class="fa-brands fa-facebook me-1"></i> Facebook</a></li>
                <li><a href="https://www.youtube.com/@CioRandomStuff" target="_blank"><i class="fa-brands fa-youtube me-1"></i> YouTube</a></li>
            </ul>
        </div>

    </div>

    <div class="copyright">
        <p>&copy; <?php echo date('Y'); ?> CDEngineering Services. All Rights Reserved.</p>
    </div>
</footer>

<script>
    function playVideo(videoId) {
        const player = document.getElementById("youtubePlayer");
        if (player) player.src = "https://www.youtube.com/embed/" + videoId;
    }
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
