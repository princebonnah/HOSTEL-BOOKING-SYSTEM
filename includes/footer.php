<!-- Professional Footer -->
<footer class="footer-section bg-dark text-light pt-5 pb-4 mt-auto">
    <div class="container">
        <div class="row g-4 pb-4 border-bottom border-secondary">
            <div class="col-lg-4 col-md-6">
                <a class="d-flex align-items-center fw-bold fs-4 text-white text-decoration-none mb-3" href="<?= BASE_URL ?>/index.php">
                    <span class="brand-icon me-2"><i class="bi bi-buildings-fill"></i></span>
                    <span>Hostel<span class="text-accent">Hub</span></span>
                </a>
                <p class="text-white-50 small">
                    Ghana's modern student accommodation discovery and reservation platform. Connecting university students in Kumasi, Accra, Cape Coast, Sunyani, Koforidua, and Takoradi to safe, verified, and transparent housing.
                </p>
                <div class="d-flex gap-3 mt-3">
                    <a href="#" class="social-circle"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="social-circle"><i class="bi bi-twitter-x"></i></a>
                    <a href="#" class="social-circle"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="social-circle"><i class="bi bi-whatsapp"></i></a>
                </div>
            </div>
            <div class="col-lg-2 col-md-6">
                <h6 class="fw-bold text-white mb-3">Quick Links</h6>
                <ul class="list-unstyled small text-white-50 d-grid gap-2">
                    <li><a href="<?= BASE_URL ?>/index.php" class="footer-link">Home</a></li>
                    <li><a href="<?= BASE_URL ?>/hostels.php" class="footer-link">Browse Hostels</a></li>
                    <li><a href="<?= BASE_URL ?>/login.php" class="footer-link">Student Login</a></li>
                    <li><a href="<?= BASE_URL ?>/register.php" class="footer-link">Create Account</a></li>
                </ul>
            </div>
            <div class="col-lg-3 col-md-6">
                <h6 class="fw-bold text-white mb-3">Campus Hubs</h6>
                <ul class="list-unstyled small text-white-50 d-grid gap-2">
                    <li><a href="<?= BASE_URL ?>/hostels.php?city=Kumasi" class="footer-link">USTED & Kumasi Hostels</a></li>
                    <li><a href="<?= BASE_URL ?>/hostels.php?city=Kumasi" class="footer-link">KNUST & Kumasi Hostels</a></li>
                    <li><a href="<?= BASE_URL ?>/hostels.php?city=Accra" class="footer-link">University of Ghana (Legon)</a></li>
                    <li><a href="<?= BASE_URL ?>/hostels.php?city=Cape+Coast" class="footer-link">UCC & Cape Coast</a></li>
                    <li><a href="<?= BASE_URL ?>/hostels.php?city=Sunyani" class="footer-link">UENR & Sunyani</a></li>
                    <li><a href="<?= BASE_URL ?>/hostels.php?city=Takoradi" class="footer-link">UMaT & Takoradi</a></li>
                </ul>
            </div>
            <div class="col-lg-3 col-md-6">
                <h6 class="fw-bold text-white mb-3">Support & Contact</h6>
                <ul class="list-unstyled small text-white-50 d-grid gap-2">
                    <li><i class="bi bi-geo-alt-fill text-accent me-2"></i> Kumasi & Accra, Ghana</li>
                    <li><i class="bi bi-envelope-fill text-accent me-2"></i> bonnahprince8@gmail.com</li>
                    <li><i class="bi bi-telephone-fill text-accent me-2"></i> +233 (0) 59 9801 625</li>
                    <li><i class="bi bi-shield-check text-accent me-2"></i> Paystack Secured (GHS)</li>
                </ul>
            </div>
        </div>
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center pt-3 small text-white-50">
            <p class="mb-2 mb-md-0">&copy; <?= date('Y') ?> HostelHub Ghana. All rights reserved. Note: Sample listings are clearly labeled for demonstration.</p>
            <div>
                <a href="#" class="footer-link me-3">Privacy Policy</a>
                <a href="#" class="footer-link">Terms of Service</a>
            </div>
        </div>
    </div>
</footer>

<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- AOS Animation JS -->
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<!-- Chart.js for Admin Analytics -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<!-- Custom HostelHub JS -->
<script src="<?= BASE_URL ?>/assets/js/main.js"></script>
</body>
</html>
