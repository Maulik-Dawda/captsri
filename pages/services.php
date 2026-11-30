<?php
$pageTitle = 'Maritime Services';
$metaDesc = 'Explore our comprehensive maritime services: arbitration, mediation & ADR, marine claims advisory, and free consultation. Expert dispute resolution by Capt. A.K. Srivastava.';
require_once '../includes/header.php';
?>

<!-- ====== PAGE HERO ====== -->
<section class="page-hero">
  <div class="container">
    <div class="page-hero-content">
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="<?= SITE_URL ?>">Home</a>
        <span class="sep">›</span>
        <span class="current">Services</span>
      </nav>
      <h1>Our Maritime Services</h1>
      <p class="lead">From complex arbitration proceedings to practical claims advisory, we bring 50+ years of real-world maritime expertise to every dispute — protecting your interests across global trade lanes.</p>
    </div>
  </div>
</section>

<!-- ====== SERVICES GRID ====== -->
<section class="section">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow">What We Offer</span>
      <h2>End-to-End Maritime Dispute Resolution</h2>
      <p>Whether you face a charter party dispute, cargo claim or complex insurance conflict, our services are designed to deliver efficient, enforceable outcomes.</p>
    </div>

    <div class="services-detail-grid">

      <!-- Card 1: Arbitration -->
      <article class="service-detail-card">
        <div class="sdc-media"><img src="<?= asset('images/maritime-arbitration.jpg') ?>" alt="Maritime Arbitration Chamber" loading="lazy"></div>
        <div class="sdc-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M12 3v18"/><path d="M5 7h14"/><path d="M5 7l-2 6h4l-2-6z"/><path d="M19 7l-2 6h4l-2-6z"/><path d="M8 21h8"/></svg></div>
        <div class="sdc-body">
          <h3>Maritime &amp; Shipping Arbitration</h3>
          <p>Binding, confidential and globally enforceable arbitration for the full spectrum of maritime disputes. As an accredited arbitrator across LMAA, DIAC, ICA and SCMA, Capt Sri delivers expert-led proceedings grounded in decades of seagoing and legal experience.</p>
          <ul class="sdc-list">
            <li>Charter party disputes &amp; breach of contract</li>
            <li>Demurrage, despatch &amp; laytime calculations</li>
            <li>Cargo damage, loss &amp; contamination claims</li>
            <li>Marine insurance conflicts &amp; coverage disputes</li>
            <li>Freight, hire &amp; lien disputes</li>
            <li>Collision, grounding &amp; salvage arbitration</li>
          </ul>
          <a href="<?= asset('pages/service-arbitration.php') ?>" class="sdc-link">
            Learn More
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12,5 19,12 12,19"/></svg>
          </a>
        </div>
      </article>

      <!-- Card 2: Mediation -->
      <article class="service-detail-card">
        <div class="sdc-media"><img src="<?= asset('images/maritime-advisory.jpg') ?>" alt="Maritime Mediation &amp; Legal Advisory" loading="lazy"></div>
        <div class="sdc-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></div>
        <div class="sdc-body">
          <h3>Maritime Mediation &amp; ADR</h3>
          <p>Faster, more cost-effective resolution through structured mediation and alternative dispute resolution (ADR). Preserve commercial relationships while achieving fair settlements without protracted litigation.</p>
          <ul class="sdc-list">
            <li>Off-hire disputes &amp; vessel performance claims</li>
            <li>Demurrage &amp; cargo conflict settlements</li>
            <li>Shipping contract renegotiation &amp; settlement</li>
            <li>Multi-party mediation for complex supply chains</li>
            <li>Pre-arbitration conciliation &amp; mini-trials</li>
            <li>Expert determination for technical disputes</li>
          </ul>
          <a href="<?= asset('pages/service-mediation.php') ?>" class="sdc-link">
            Learn More
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12,5 19,12 12,19"/></svg>
          </a>
        </div>
      </article>

      <!-- Card 3: Claims -->
      <article class="service-detail-card">
        <div class="sdc-media"><img src="<?= asset('images/marine-claims.jpg') ?>" alt="Marine Claims &amp; Commercial Shipping" loading="lazy"></div>
        <div class="sdc-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg></div>
        <div class="sdc-body">
          <h3>Marine Claims &amp; Shipping Advisory</h3>
          <p>Independent, expert claims evaluation and strategic advisory for shipowners, charterers, cargo interests and underwriters. We build technically robust claims and defence submissions backed by real-world operational knowledge.</p>
          <ul class="sdc-list">
            <li>Cargo damage, contamination &amp; shortage claims</li>
            <li>Grounding, collision &amp; total loss assessment</li>
            <li>P&amp;I and H&amp;M insurance claims support</li>
            <li>Port &amp; terminal liability disputes</li>
            <li>Claims preparation, documentation &amp; strategy</li>
            <li>Expert witness reports &amp; independent opinions</li>
          </ul>
          <a href="<?= asset('pages/service-claims.php') ?>" class="sdc-link">
            Learn More
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12,5 19,12 12,19"/></svg>
          </a>
        </div>
      </article>

      <!-- Card 4: Consultation -->
      <article class="service-detail-card service-detail-card--accent">
        <div class="sdc-media"><img src="<?= asset('images/hero-ship.jpg') ?>" alt="Free 1:1 Maritime Advisory Consultation" loading="lazy"></div>
        <div class="sdc-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg></div>
        <div class="sdc-body">
          <h3>Free 1:1 Consultation</h3>
          <p>Not sure which route to take? Book a complimentary consultation with Capt Sri to discuss your situation confidentially. We'll help you understand your options and recommend the most effective path forward.</p>
          <ul class="sdc-list">
            <li>Confidential case overview &amp; initial assessment</li>
            <li>Strategy guidance: arbitration vs mediation</li>
            <li>Jurisdiction &amp; forum selection advice</li>
            <li>Timeline and cost expectations</li>
            <li>Introductory review of key documents</li>
            <li>No commitment required — completely free</li>
          </ul>
          <a href="<?= asset('pages/service-consultation.php') ?>" class="sdc-link">
            Book Free Consultation
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12,5 19,12 12,19"/></svg>
          </a>
        </div>
      </article>

    </div>
  </div>
</section>

<!-- ====== WHY CHOOSE US ====== -->
<section class="section why-section">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow">Our Edge</span>
      <h2>Why Clients Trust Capt Sri</h2>
    </div>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:1.5rem;">
      <div class="value-card">
        <div class="value-icon">🌍</div>
        <h4>Global Reach</h4>
        <p>Registered across LMAA, DIAC, ICA and SCMA — handling disputes spanning every major shipping corridor from Dubai to Singapore.</p>
      </div>
      <div class="value-card">
        <div class="value-icon">🔒</div>
        <h4>Strictly Confidential</h4>
        <p>All proceedings and advisory engagements are handled with absolute discretion, protecting your commercial sensitivities.</p>
      </div>
      <div class="value-card">
        <div class="value-icon">🏆</div>
        <h4>Proven Track Record</h4>
        <p>500+ cases resolved across arbitration, mediation and claims advisory — with outcomes that stand up in courts worldwide.</p>
      </div>
      <div class="value-card">
        <div class="value-icon">⚡</div>
        <h4>Cost-Effective</h4>
        <p>Efficient processes that minimise time and cost — we focus on resolution, not prolonged proceedings that drain resources.</p>
      </div>
    </div>
  </div>
</section>

<!-- ====== CTA ====== -->
<section class="cta-section section">
  <div class="container">
    <div class="cta-inner">
      <span class="eyebrow" style="color:var(--primary-light);background:rgba(109,177,191,0.15);border-color:rgba(109,177,191,0.3);display:inline-block;padding:.3rem 1rem;border-radius:100px;font-size:.75rem;font-weight:600;letter-spacing:.15em;text-transform:uppercase;margin-bottom:1.25rem;">Get Started</span>
      <h2>Ready to Resolve Your Maritime Dispute?</h2>
      <p>Speak with Capt. A.K. Srivastava — no commitment, no cost for the first conversation.</p>
      <div class="cta-actions">
        <a href="<?= asset('pages/service-consultation.php') ?>" class="btn btn-secondary btn-lg">Book Free Consultation</a>
        <a href="<?= asset('pages/contact.php') ?>" class="btn btn-outline-white btn-lg">Contact Us</a>
      </div>
    </div>
  </div>
</section>

<style>
.services-detail-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
  gap: 2rem;
}
.service-detail-card {
  background: var(--white);
  border: 1px solid var(--gray-200);
  border-radius: var(--radius-lg);
  padding: 2.5rem;
  transition: var(--transition);
  display: flex;
  flex-direction: column;
  gap: 0;
}
.service-detail-card:hover {
  transform: translateY(-6px);
  box-shadow: var(--shadow-lg);
  border-color: var(--primary);
}
.service-detail-card--accent {
  background: linear-gradient(135deg, var(--secondary) 0%, #4d2d7a 100%);
  border-color: transparent;
}
.service-detail-card--accent h3,
.service-detail-card--accent p,
.service-detail-card--accent li {
  color: rgba(255,255,255,0.85) !important;
}
.service-detail-card--accent h3 { color: var(--white) !important; }
.service-detail-card--accent .sdc-link { color: var(--primary-light); }
.sdc-icon {
  font-size: 2.5rem;
  margin-bottom: 1.25rem;
  display: block;
}
.sdc-body h3 { font-size: 1.3rem; color: var(--secondary); margin-bottom: 0.75rem; }
.sdc-body p { font-size: 0.9rem; color: var(--gray-600); line-height: 1.75; margin-bottom: 1.25rem; }
.sdc-list {
  list-style: none;
  margin: 0 0 1.75rem;
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
}
.sdc-list li {
  font-size: 0.875rem;
  color: var(--gray-600);
  padding-left: 1.25rem;
  position: relative;
}
.sdc-list li::before {
  content: '✓';
  position: absolute;
  left: 0;
  color: var(--primary-dark);
  font-weight: 700;
  font-size: 0.8rem;
}
.sdc-link {
  display: inline-flex;
  align-items: center;
  gap: 0.4rem;
  font-size: 0.875rem;
  font-weight: 600;
  color: var(--primary-dark);
  margin-top: auto;
}
.sdc-link svg { transition: transform 0.3s ease; }
.sdc-link:hover svg { transform: translateX(4px); }
</style>

<?php require_once '../includes/footer.php'; ?>
