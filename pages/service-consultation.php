<?php
$pageTitle = 'Free 1:1 Maritime Consultation';
$metaDesc  = 'Book a free initial 1:1 maritime advisory consultation with Capt. A.K. Srivastava.';
require_once '../includes/header.php';
?>

<section class="page-hero">
  <div class="container">
    <div class="page-hero-content">
      <div class="breadcrumb">
        <a href="<?= SITE_URL ?>">Home</a>
        <span class="sep">/</span>
        <a href="<?= asset('pages/services.php') ?>">Services</a>
        <span class="sep">/</span>
        <span class="current">Free Consultation</span>
      </div>
      <h1>Free 1:1 Maritime Advisory Consultation</h1>
      <p class="lead">Schedule a confidential introductory session with Capt. A.K. Srivastava to discuss your shipping dispute or marine claim.</p>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="contact-grid">
      <div class="contact-info-card">
        <h3>What to Expect</h3>
        <p>A focused 30-minute confidential session designed to give you immediate directional clarity.</p>
        <div class="contact-detail">
          <div class="contact-detail-icon">1</div>
          <div class="contact-detail-body">
            <div class="label">Step One</div>
            <div class="val">Review the core facts and governing charter or contract terms.</div>
          </div>
        </div>
        <div class="contact-detail">
          <div class="contact-detail-icon">2</div>
          <div class="contact-detail-body">
            <div class="label">Step Two</div>
            <div class="val">Identify key technical, evidentiary, and time-bar considerations.</div>
          </div>
        </div>
        <div class="contact-detail">
          <div class="contact-detail-icon">3</div>
          <div class="contact-detail-body">
            <div class="label">Step Three</div>
            <div class="val">Outline practical options across negotiation, mediation, or arbitration.</div>
          </div>
        </div>
      </div>

      <div class="contact-form-card">
        <h3 style="margin-bottom:.5rem;">Request Your Session</h3>
        <p style="font-size:.9rem;margin-bottom:1.5rem;">Fill out the form below and we will confirm your consultation slot promptly.</p>
        <div id="formMsg" class="alert" style="display:none;"></div>
        <form id="contactForm" action="<?= asset('pages/contact.php') ?>" method="POST">
          <?= csrfField() ?>
          <div class="form-row">
            <div class="form-group">
              <label class="form-label">Full Name *</label>
              <input type="text" name="name" class="form-control" required placeholder="Your full name">
            </div>
            <div class="form-group">
              <label class="form-label">Email Address *</label>
              <input type="email" name="email" class="form-control" required placeholder="you@company.com">
            </div>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label class="form-label">Phone / WhatsApp</label>
              <input type="text" name="phone" class="form-control" placeholder="+971 ...">
            </div>
            <div class="form-group">
              <label class="form-label">Company / Organization</label>
              <input type="text" name="company" class="form-control" placeholder="Company name">
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">Service Area</label>
            <select name="service_type" class="form-control">
              <option value="Free 1:1 Consultation" selected>Free 1:1 Consultation</option>
              <option value="Maritime Arbitration">Maritime Arbitration</option>
              <option value="Mediation & ADR">Mediation &amp; ADR</option>
              <option value="Marine Claims Advisory">Marine Claims Advisory</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Subject *</label>
            <input type="text" name="subject" class="form-control" required placeholder="Brief summary of your matter">
          </div>
          <div class="form-group">
            <label class="form-label">Brief Case Summary &amp; Preferred Time *</label>
            <textarea name="message" class="form-control" required placeholder="Share key details and your preferred time zone / availability..."></textarea>
          </div>
          <button type="submit" class="btn btn-primary btn-lg">Request Free Consultation</button>
        </form>
      </div>
    </div>
  </div>
</section>

<?php require_once '../includes/footer.php'; ?>
