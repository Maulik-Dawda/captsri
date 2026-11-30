<?php
$pageTitle = 'Marine Claims & Shipping Advisory';
$metaDesc  = 'Independent marine claims evaluation, preparation, and shipping advisory for cargo, hull, P&I, and casualty matters.';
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
        <span class="current">Marine Claims Advisory</span>
      </div>
      <h1>Marine Claims &amp; Shipping Advisory</h1>
      <p class="lead">Independent evaluation, documentation, and strategic advisory—resolving marine claims before they escalate into costly litigation.</p>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="about-grid">
      <div>
        <span class="eyebrow" style="display:inline-block;font-size:.75rem;font-weight:600;letter-spacing:.15em;text-transform:uppercase;color:var(--primary-dark);background:rgba(109,177,191,.12);padding:.3rem 1rem;border-radius:100px;margin-bottom:1rem;">Strategic Support</span>
        <h2 style="margin-bottom:1.25rem;">Why Independent Claims Advisory Matters</h2>
        <p>Many maritime claims are lost or undervalued not on their merits, but due to incomplete early evidence, missed time bars, or weak technical framing. Early independent review protects your commercial recovery.</p>
        <p>Capt. A.K. Srivastava assists shipowners, charterers, cargo underwriters, and P&amp;I correspondents in assembling watertight technical and documentary positions.</p>
      </div>
      <div class="admin-card" style="padding:2rem;">
        <h4 style="margin-bottom:1rem;">Claims &amp; Incidents Covered</h4>
        <ul style="display:flex;flex-direction:column;gap:.85rem;color:var(--gray-600);font-size:.92rem;">
          <li><strong>Cargo Claims:</strong> Contamination, moisture damage, temperature abuse, and short delivery.</li>
          <li><strong>Maritime Casualties:</strong> Grounding, collision, allision, fire, and general average matters.</li>
          <li><strong>Port &amp; Terminal Disputes:</strong> Berth damage, stevedore liability, and unsafe berth allegations.</li>
          <li><strong>Insurance Claims:</strong> P&amp;I Club and Hull &amp; Machinery (H&amp;M) claim preparation and review.</li>
        </ul>
      </div>
    </div>
  </div>
</section>

<section class="section cta-section">
  <div class="container">
    <div class="cta-inner">
      <h2>Need an Independent Claim Assessment?</h2>
      <p>Get clarity on liability, documentation, and recovery strategy before committing to formal proceedings.</p>
      <div class="cta-actions">
        <a href="<?= asset('pages/contact.php') ?>" class="btn btn-secondary btn-lg">Consult Capt Sri</a>
      </div>
    </div>
  </div>
</section>

<?php require_once '../includes/footer.php'; ?>
