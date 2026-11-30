<?php
/**
 * CaptSri - Footer Include
 */
?>

<!-- ====== FOOTER ====== -->
<footer class="footer">
  <div class="container">
    <div class="footer-top">
      <!-- Brand -->
      <div class="footer-brand">
        <div class="logo">
          <div class="logo-icon">CS</div>
          <div class="logo-text">
            <strong>Capt Sri</strong>
            <span>Your Arbitration Edge</span>
          </div>
        </div>
        <p>Maritime Arbitration, Mediation &amp; Claims Advisory by Capt. A.K. Srivastava — a Master Mariner with 50+ years of international maritime expertise.</p>
        <div class="footer-social">
          <a href="#" aria-label="LinkedIn">in</a>
          <a href="#" aria-label="Twitter">𝕏</a>
          <a href="#" aria-label="Email">✉</a>
        </div>
      </div>

      <!-- Services -->
      <div class="footer-col">
        <h5>Services</h5>
        <ul>
          <li><a href="<?= asset('pages/service-arbitration.php') ?>">Maritime Arbitration</a></li>
          <li><a href="<?= asset('pages/service-mediation.php') ?>">Mediation &amp; ADR</a></li>
          <li><a href="<?= asset('pages/service-claims.php') ?>">Marine Claims Advisory</a></li>
          <li><a href="<?= asset('pages/service-consultation.php') ?>">Free Consultation</a></li>
        </ul>
      </div>

      <!-- Company -->
      <div class="footer-col">
        <h5>Company</h5>
        <ul>
          <li><a href="<?= asset('pages/about.php') ?>">About Capt Sri</a></li>
          <li><a href="<?= asset('pages/blog.php') ?>">Blog &amp; Insights</a></li>
          <li><a href="<?= asset('pages/contact.php') ?>">Contact Us</a></li>
          <li><a href="<?= asset('pages/contact.php') ?>">Book Consultation</a></li>
        </ul>
      </div>

      <!-- Contact -->
      <div class="footer-col">
        <h5>Contact</h5>
        <ul>
          <li><a href="mailto:info@captsri.com">info@captsri.com</a></li>
          <li><a href="#">Dubai, UAE</a></li>
          <li><a href="#">London, UK</a></li>
          <li><a href="#">Singapore</a></li>
          <li><a href="#">Mumbai, India</a></li>
        </ul>
      </div>
    </div>

    <div class="footer-bottom">
      <span>© <?= date('Y') ?> Capt Sri — All rights reserved.</span>
      <div style="display:flex;gap:1.5rem;">
        <a href="#">Privacy Policy</a>
        <a href="#">Terms of Service</a>
        <a href="<?= asset('admin/login.php') ?>">Admin</a>
      </div>
    </div>
  </div>
</footer>

<!-- Main JS -->
<script src="<?= asset('js/main.js?v=2.1') ?>"></script>
<?php if (isset($extraJs)) echo $extraJs; ?>
</body>
</html>
