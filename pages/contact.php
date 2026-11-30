<?php
/**
 * CaptSri - Contact Us Page
 */
require_once '../includes/functions.php';
startSecureSession();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        echo json_encode(['success' => false, 'message' => 'Security token mismatch. Please refresh and try again.']);
        exit;
    }

    $name        = trim($_POST['name'] ?? '');
    $email       = trim($_POST['email'] ?? '');
    $phone       = trim($_POST['phone'] ?? '');
    $company     = trim($_POST['company'] ?? '');
    $serviceType = trim($_POST['service_type'] ?? '');
    $subject     = trim($_POST['subject'] ?? '');
    $message     = trim($_POST['message'] ?? '');

    if (!$name || !$email || !$subject || !$message) {
        echo json_encode(['success' => false, 'message' => 'Please fill in all required fields.']);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Please enter a valid email address.']);
        exit;
    }

    try {
        $pdo = getDB();
        $stmt = $pdo->prepare("
            INSERT INTO contact_inquiries (name, email, phone, company, service_type, subject, message, ip_address)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([$name, $email, $phone, $company, $serviceType, $subject, $message, getUserIp()]);

        echo json_encode([
            'success' => true,
            'message' => 'Thank you! Your inquiry has been received. Capt. A.K. Srivastava\'s office will respond shortly.'
        ]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Unable to submit inquiry at this moment. Please email info@captsri.com directly.']);
    }
    exit;
}

$pageTitle = 'Contact Us';
$metaDesc  = 'Contact Capt. A.K. Srivastava for Maritime Arbitration, Mediation, and Marine Claims Advisory across UAE, London, Singapore, and India.';
require_once '../includes/header.php';
?>

<section class="page-hero">
  <div class="container">
    <div class="page-hero-content">
      <div class="breadcrumb">
        <a href="<?= SITE_URL ?>">Home</a>
        <span class="sep">/</span>
        <span class="current">Contact</span>
      </div>
      <h1>Contact Us</h1>
      <p class="lead">Confidential inquiries for arbitration appointments, mediation, marine claims advisory, or 1:1 consultations.</p>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="contact-grid">
      <div class="contact-info-card">
        <h3>Get in Touch</h3>
        <p>Available across international maritime time zones for urgent casualty, charter party, and arbitration matters.</p>

        <div class="contact-detail">
          <div class="contact-detail-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg></div>
          <div class="contact-detail-body">
            <div class="label">Email</div>
            <div class="val"><a href="mailto:info@captsri.com" style="color:rgba(255,255,255,.9);">info@captsri.com</a></div>
          </div>
        </div>

        <div class="contact-detail">
          <div class="contact-detail-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg></div>
          <div class="contact-detail-body">
            <div class="label">Global Hubs</div>
            <div class="val">Dubai (UAE) &bull; London (UK) &bull; Singapore &bull; Mumbai (India)</div>
          </div>
        </div>

        <div class="contact-detail">
          <div class="contact-detail-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></div>
          <div class="contact-detail-body">
            <div class="label">Consultation Hours</div>
            <div class="val">Monday – Saturday, 09:00 – 19:00 GST (Flexible for London &amp; Singapore)</div>
          </div>
        </div>

        <div class="contact-detail">
          <div class="contact-detail-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 3v18"/><path d="M5 7h14"/><path d="M5 7l-2 6h4l-2-6z"/><path d="M19 7l-2 6h4l-2-6z"/><path d="M8 21h8"/></svg></div>
          <div class="contact-detail-body">
            <div class="label">Confidentiality</div>
            <div class="val">All initial inquiries are treated in strict confidence.</div>
          </div>
        </div>
      </div>

      <div class="contact-form-card">
        <h3 style="margin-bottom:.5rem;">Send Us a Message</h3>
        <p style="font-size:.9rem;margin-bottom:1.5rem;">Complete the form below and our office will get back to you promptly.</p>

        <div id="formMsg" class="alert" style="display:none;"></div>

        <form id="contactForm" action="<?= asset('pages/contact.php') ?>" method="POST">
          <?= csrfField() ?>
          <div class="form-row">
            <div class="form-group">
              <label class="form-label">Full Name *</label>
              <input type="text" name="name" class="form-control" required placeholder="Capt. / Mr. / Ms. Full Name">
            </div>
            <div class="form-group">
              <label class="form-label">Email Address *</label>
              <input type="email" name="email" class="form-control" required placeholder="name@company.com">
            </div>
          </div>

          <div class="form-row">
            <div class="form-group">
              <label class="form-label">Phone Number</label>
              <input type="text" name="phone" class="form-control" placeholder="+971 / +44 / +65 ...">
            </div>
            <div class="form-group">
              <label class="form-label">Company / Organization</label>
              <input type="text" name="company" class="form-control" placeholder="Shipowner / Law Firm / P&I">
            </div>
          </div>

          <div class="form-group">
            <label class="form-label">Service Type</label>
            <select name="service_type" class="form-control">
              <option value="Maritime Arbitration">Maritime Arbitration</option>
              <option value="Mediation & ADR">Mediation &amp; ADR</option>
              <option value="Marine Claims Advisory">Marine Claims Advisory</option>
              <option value="Free 1:1 Consultation">Free 1:1 Consultation</option>
              <option value="Other">Other</option>
            </select>
          </div>

          <div class="form-group">
            <label class="form-label">Subject *</label>
            <input type="text" name="subject" class="form-control" required placeholder="e.g., Arbitrator Appointment / Charter Party Dispute">
          </div>

          <div class="form-group">
            <label class="form-label">Message *</label>
            <textarea name="message" class="form-control" required placeholder="Please provide a brief overview of your inquiry..."></textarea>
          </div>

          <button type="submit" class="btn btn-primary btn-lg">Send Message</button>
        </form>
      </div>
    </div>
  </div>
</section>

<section class="section" style="background:var(--off-white);">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow">Frequently Asked Questions</span>
      <h2>Common Inquiries</h2>
    </div>
    <div style="max-width:820px;margin:0 auto;display:grid;gap:1rem;">
      <div class="admin-card" style="padding:1.5rem;">
        <h4 style="margin-bottom:.5rem;">Which arbitration rules do you accept appointments under?</h4>
        <p style="margin:0;font-size:.9rem;">Capt. Srivastava accepts appointments under LMAA, DIAC, SCMA, ICA, and ad-hoc UNCITRAL or bespoke charter party arbitration clauses.</p>
      </div>
      <div class="admin-card" style="padding:1.5rem;">
        <h4 style="margin-bottom:.5rem;">Can consultations and mediations be conducted remotely?</h4>
        <p style="margin:0;font-size:.9rem;">Yes. Virtual consultations, mediations, and procedural hearings are regularly conducted via secure video conferencing across Dubai, London, Singapore, and India time zones.</p>
      </div>
      <div class="admin-card" style="padding:1.5rem;">
        <h4 style="margin-bottom:.5rem;">Is the initial 1:1 consultation truly confidential?</h4>
        <p style="margin:0;font-size:.9rem;">Yes. All preliminary discussions are strictly confidential and subject to conflict-of-interest screening prior to any formal engagement.</p>
      </div>
    </div>
  </div>
</section>

<?php require_once '../includes/footer.php'; ?>
