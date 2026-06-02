    </main>

    <!-- Improved Footer -->
    <footer class="footer-area">
        <div class="footer-top">
            <div class="container">
                <div class="row g-5">
                    <div class="col-lg-5 animate-fade-up">
                        <a href="index" class="d-inline-block mb-3">
                            <img src="assets/img/logo.png" alt="JRB Logo" style="height: 50px; width: auto; border-radius: 6px;">
                        </a>
                        <p class="text-mid mt-3 pe-lg-4" style="line-height: 1.8;">
                            Building clean, intuitive, and professional digital experiences. Open for opportunities to enhance my technical and leadership skills.
                        </p>
<?php
if (!isset($profile)) {
    $stmt_footer = $pdo->query("SELECT * FROM profile LIMIT 1");
    $profile = $stmt_footer->fetch();
}
?>
                        <div class="d-flex gap-3 mt-4">
                            <?php if(!empty($profile['linkedin'])): ?>
                            <a href="<?= htmlspecialchars($profile['linkedin']) ?>" target="_blank" class="social-icon">
                                <i class="fa-brands fa-linkedin-in"></i>
                            </a>
                            <?php endif; ?>
                            <?php if(!empty($profile['github'])): ?>
                            <a href="<?= htmlspecialchars($profile['github']) ?>" target="_blank" class="social-icon">
                                <i class="fa-brands fa-github"></i>
                            </a>
                            <?php endif; ?>
                            <?php if(!empty($profile['email'])): ?>
                            <a href="mailto:<?= htmlspecialchars($profile['email']) ?>" class="social-icon">
                                <i class="fa-solid fa-envelope"></i>
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="col-lg-3 col-md-6 animate-fade-up delay-100">
                        <h5 class="text-white mb-4 fw-bold">Quick Links</h5>
                        <div class="footer-links">
                            <a href="./"><i class="fa-solid fa-chevron-right me-2 small"></i> Home</a>
                            <a href="about"><i class="fa-solid fa-chevron-right me-2 small"></i> About</a>
                            <a href="services"><i class="fa-solid fa-chevron-right me-2 small"></i> Services</a>
                            <a href="portfolio"><i class="fa-solid fa-chevron-right me-2 small"></i> Portfolio</a>
                        </div>
                    </div>
                    
                    <div class="col-lg-4 col-md-6 animate-fade-up delay-200">
                        <h5 class="text-white mb-4 fw-bold">Contact Info</h5>
                        <ul class="list-unstyled text-mid">
                            <li class="mb-3 d-flex align-items-start">
                                <i class="fa-solid fa-location-dot mt-1 me-3 text-light"></i>
                                <span>Darluz Subdivision Sto.Tomas Davao Del Norte</span>
                            </li>
                            <li class="mb-3 d-flex align-items-center">
                                <i class="fa-solid fa-phone me-3 text-light"></i>
                                <span>09945866259</span>
                            </li>
                            <li class="d-flex align-items-center">
                                <i class="fa-solid fa-envelope me-3 text-light"></i>
                                <span>josephrenz.binondo@yahoo.com</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="footer-bottom text-center">
            <div class="container">
                <p class="mb-0 text-mid small">
                    &copy; <?php echo date('Y'); ?> Joseph Renz Binondo. Crafted with precision.
                </p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
    <script src="assets/js/main.js?v=<?= time() ?>"></script>
</body>
</html>
