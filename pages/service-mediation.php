<?php
$pageTitle = 'Maritime Mediation & ADR';
$metaDesc  = 'Confidential, cost-effective maritime mediation and alternative dispute resolution by Capt. A.K. Srivastava.';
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
        <span class="current">Mediation &amp; ADR</span>
      </div>
      <h1>Maritime Mediation &amp; Dispute Resolution</h1>
      <p class="lead">Resolving shipping disputes swiftly, confidentially, and commercially—without the cost and delay of formal litigation.</p>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow">Comparison</span>
      <h2>Mediation vs. Arbitration</h2>
      <p>Choosing the right dispute resolution path depends on your commercial priorities and relationship goals.</p>
    </div>

    <div class="admin-card" style="overflow-x:auto;">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Feature</th>
            <th>Maritime Mediation</th>
            <th>Maritime Arbitration</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><strong>Outcome</strong></td>
            <td>Mutually agreed commercial settlement</td>
            <td>Binding, enforceable legal award</td>
          </tr>
          <tr>
            <td><strong>Timeline</strong></td>
            <td>Days to a few weeks</td>
            <td>Several months to 1+ year</td>
          </tr>
          <tr>
            <td><strong>Cost</strong></td>
            <td>Significantly lower procedural cost</td>
            <td>Moderate to high (tribunal &amp; legal fees)</td>
          </tr>
          <tr>
            <td><strong>Business Relationship</strong></td>
            <td>Preserves ongoing chartering &amp; trade partnerships</td>
            <td>Adversarial process</td>
          </tr>
          <tr>
            <td><strong>Confidentiality</strong></td>
            <td>100% private &amp; without-prejudice</td>
            <td>Private &amp; confidential</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</section>

<section class="section" style="background:var(--off-white);">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow">Scope</span>
      <h2>Disputes Suited for Mediation</h2>
    </div>
    <div class="values-grid" style="grid-template-columns:repeat(auto-fit,minmax(250px,1fr));">
      <div class="value-card">
        <div class="value-icon"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></div>
        <h4>Demurrage &amp; Off-Hire</h4>
        <p style="font-size:.875rem;margin-top:.5rem;">Rapid commercial resolution of laytime, slow-steaming, and off-hire deductions.</p>
      </div>
      <div class="value-card">
        <div class="value-icon"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg></div>
        <h4>Cargo Conflicts</h4>
        <p style="font-size:.875rem;margin-top:.5rem;">Pragmatic settlement of shortage, delay, and condition claims.</p>
      </div>
      <div class="value-card">
        <div class="value-icon"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg></div>
        <h4>Contract Settlements</h4>
        <p style="font-size:.875rem;margin-top:.5rem;">Renegotiation and commercial exit of long-term charter agreements.</p>
      </div>
      <div class="value-card">
        <div class="value-icon"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M2 21c.6.5 1.2 1 2.5 1 2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1 .6.5 1.2 1 2.5 1 2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1"/><path d="M19.38 20A11.6 11.6 0 0 0 21 14l-9-4-9 4c0 2.9.94 5.34 2.81 7.76"/><path d="M19 13V7a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v6"/><path d="M12 10v4"/></svg></div>
        <h4>Shipyard &amp; Repair</h4>
        <p style="font-size:.875rem;margin-top:.5rem;">Technical &amp; financial resolution of dry-docking and repair overruns.</p>
      </div>
    </div>
  </div>
</section>

<section class="section cta-section">
  <div class="container">
    <div class="cta-inner">
      <h2>Explore a Faster Path to Settlement</h2>
      <p>Discuss whether neutral maritime mediation can resolve your current dispute.</p>
      <div class="cta-actions">
        <a href="<?= asset('pages/contact.php') ?>" class="btn btn-secondary btn-lg">Request Mediation</a>
      </div>
    </div>
  </div>
</section>

<?php require_once '../includes/footer.php'; ?>
