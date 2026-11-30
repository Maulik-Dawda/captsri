<?php
/**
 * CaptSri — Homepage
 * Capt. A.K. Srivastava | Maritime Arbitration, Mediation & Shipping Advisory
 */
$isHome = true;
require_once 'includes/header.php';
?>

<!-- ================================================================
     SECTION 1 — HERO
     ================================================================ -->
<section class="hero" aria-label="Hero">
  <div class="hero-bg-pattern" aria-hidden="true"></div>
  <div class="hero-glow"  aria-hidden="true"></div>
  <div class="hero-glow-2" aria-hidden="true"></div>

  <div class="container">
    <div class="hero-content">

      <!-- Left column: text -->
      <div class="hero-text" data-animate="fade-up">
        <div class="badge">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="5" r="3"/><line x1="12" y1="22" x2="12" y2="8"/><path d="M5 12H2a10 10 0 0 0 20 0h-3"/></svg>
          <span>Your Arbitration Edge</span>
        </div>

        <h1>
          Navigating Complex Maritime Disputes with
          <span class="highlight">50+ Years</span> of Expertise
        </h1>

        <p class="lead">
          Capt. A.K. Srivastava — Master Mariner &amp; seasoned maritime arbitrator —
          brings decades of hands-on seafaring and dispute-resolution experience to
          every case, across LMAA, DIAC, ICA and SCMA forums.
        </p>

        <div class="hero-actions">
          <a href="<?= asset('pages/contact.php') ?>" class="btn btn-secondary btn-lg">
            Book Free Consultation
          </a>
          <a href="<?= asset('pages/services.php') ?>" class="btn btn-outline-white btn-lg">
            Explore Services
          </a>
        </div>

        <!-- Stats -->
        <div class="hero-stats">
          <div class="hero-stat">
            <span class="num">50+</span>
            <span class="label">Years Experience</span>
          </div>
          <div class="hero-stat">
            <span class="num">500+</span>
            <span class="label">Cases Resolved</span>
          </div>
          <div class="hero-stat">
            <span class="num">4</span>
            <span class="label">Global Hubs</span>
          </div>
        </div>
      </div><!-- /.hero-text -->

      <!-- Right column: floating profile card -->
      <div class="hero-visual" data-animate="fade-left">
        <div class="hero-card">
          <div class="hero-card-avatar" aria-hidden="true">AKS</div>
          <h3>Capt. A.K. Srivastava</h3>
          <p class="title">Master Mariner &bull; Maritime Arbitrator</p>

          <div class="hero-card-services" role="list">
            <div class="service-pill" role="listitem">
              <span class="dot" aria-hidden="true"></span>
              Maritime Arbitration (LMAA / DIAC / ICA)
            </div>
            <div class="service-pill" role="listitem">
              <span class="dot" aria-hidden="true"></span>
              Mediation &amp; Alternative Dispute Resolution
            </div>
            <div class="service-pill" role="listitem">
              <span class="dot" aria-hidden="true"></span>
              Marine Claims &amp; Shipping Advisory
            </div>
            <div class="service-pill" role="listitem">
              <span class="dot" aria-hidden="true"></span>
              Charter Party &amp; Cargo Dispute Expertise
            </div>
          </div>

          <a href="<?= asset('pages/service-consultation.php') ?>" class="hero-card-cta">
            Request a Free Consultation →
          </a>
        </div>
      </div><!-- /.hero-visual -->

    </div><!-- /.hero-content -->
  </div>

  <!-- Scroll cue -->
  <div class="scroll-indicator" aria-hidden="true">
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
         stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
      <path d="M12 5v14M5 12l7 7 7-7"/>
    </svg>
    <span>Scroll</span>
  </div>
</section>


<!-- ================================================================
     SECTION 2 — TRUST BAR
     ================================================================ -->
<section class="trust-bar" aria-label="Credentials">
  <div class="container">
    <div class="trust-bar-inner">

      <div class="trust-item">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
             fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
          <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
        </svg>
        <span>LMAA Arbitrator</span>
      </div>

      <div class="trust-divider" aria-hidden="true"></div>

      <div class="trust-item">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
             fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
          <circle cx="12" cy="12" r="10"/><path d="M12 8v4l3 3"/>
        </svg>
        <span>DIAC Registered</span>
      </div>

      <div class="trust-divider" aria-hidden="true"></div>

      <div class="trust-item">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
             fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
          <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
        </svg>
        <span>ICA Panelist</span>
      </div>

      <div class="trust-divider" aria-hidden="true"></div>

      <div class="trust-item">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
             fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
          <path d="M3 17l4-8 4 4 4-6 4 10"/><path d="M3 21h18"/>
        </svg>
        <span>Master Mariner</span>
      </div>

      <div class="trust-divider" aria-hidden="true"></div>

      <div class="trust-item">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
             fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
          <circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>
        </svg>
        <span>50+ Years</span>
      </div>

    </div>
  </div>
</section>


<!-- ================================================================
     SECTION 3 — SERVICES
     ================================================================ -->
<section class="section services-section" id="services" aria-labelledby="services-heading">
  <div class="container">
    <header class="section-header" data-animate="fade-up">
      <span class="eyebrow">What We Do</span>
      <h2 id="services-heading">Maritime Legal &amp; Advisory Services</h2>
      <p>
        Comprehensive dispute resolution and advisory services tailored to the
        unique complexities of the maritime and shipping industry.
      </p>
    </header>

    <div class="services-grid">

      <!-- Card 1 -->
      <article class="service-card" data-animate="fade-up" data-delay="0">
        <div class="service-card-media">
          <img src="<?= asset('images/maritime-arbitration.jpg') ?>" alt="Maritime Arbitration Chamber" loading="lazy">
        </div>
        <div class="service-icon" aria-hidden="true">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M12 3v18"/><path d="M5 7h14"/><path d="M5 7l-2 6h4l-2-6z"/><path d="M19 7l-2 6h4l-2-6z"/><path d="M8 21h8"/></svg>
        </div>
        <h3>Maritime Arbitration</h3>
        <p>
          Expert arbitration across LMAA, DIAC, ICA and SCMA forums for charter
          party disputes, cargo claims, demurrage, marine insurance conflicts and
          all shipping-related matters.
        </p>
        <a href="<?= asset('pages/service-arbitration.php') ?>" class="service-link">
          Learn More
          <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
               fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
            <path d="M5 12h14M12 5l7 7-7 7"/>
          </svg>
        </a>
      </article>

      <!-- Card 2 -->
      <article class="service-card" data-animate="fade-up" data-delay="100">
        <div class="service-card-media">
          <img src="<?= asset('images/maritime-advisory.jpg') ?>" alt="Maritime Mediation &amp; Legal Advisory" loading="lazy">
        </div>
        <div class="service-icon" aria-hidden="true">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        </div>
        <h3>Mediation &amp; ADR</h3>
        <p>
          Confidential, cost-effective mediation and alternative dispute resolution
          services that preserve commercial relationships while achieving durable
          settlements for all parties.
        </p>
        <a href="<?= asset('pages/service-mediation.php') ?>" class="service-link">
          Learn More
          <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
               fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
            <path d="M5 12h14M12 5l7 7-7 7"/>
          </svg>
        </a>
      </article>

      <!-- Card 3 -->
      <article class="service-card" data-animate="fade-up" data-delay="200">
        <div class="service-card-media">
          <img src="<?= asset('images/marine-claims.jpg') ?>" alt="Marine Claims &amp; Commercial Shipping" loading="lazy">
        </div>
        <div class="service-icon" aria-hidden="true">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
        </div>
        <h3>Marine Claims Advisory</h3>
        <p>
          Independent evaluation, claims preparation and strategic advisory for
          cargo damage, grounding, collision, P&amp;I and H&amp;M matters — bringing
          decades of operational sea experience to every assessment.
        </p>
        <a href="<?= asset('pages/service-claims.php') ?>" class="service-link">
          Learn More
          <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
               fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
            <path d="M5 12h14M12 5l7 7-7 7"/>
          </svg>
        </a>
      </article>

    </div>
  </div>
</section>


<!-- ================================================================
     SECTION 4 — WHY CHOOSE US
     ================================================================ -->
<section class="section why-section" id="why-us" aria-labelledby="why-heading">
  <div class="container">
    <div class="why-grid">

      <!-- Left: features list -->
      <div data-animate="fade-right">
        <header class="section-header" style="text-align:left; margin-bottom:2.5rem;">
          <span class="eyebrow">Why Choose Us</span>
          <h2 id="why-heading">The Right Partner for Maritime Disputes</h2>
        </header>

        <ul class="why-features">

          <li class="why-feature">
            <div class="why-feature-icon" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg></div>
            <div class="why-feature-body">
              <h4>Global Reach</h4>
              <p>Operating across four key maritime hubs — Dubai, London, Singapore and
                 Mumbai — we bring truly international arbitration experience to every case.</p>
            </div>
          </li>

          <li class="why-feature">
            <div class="why-feature-icon" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg></div>
            <div class="why-feature-body">
              <h4>Neutral &amp; Confidential</h4>
              <p>Strictly neutral and bound by confidentiality, ensuring all proceedings
                 and outcomes remain private and protected from commercial exposure.</p>
            </div>
          </li>

          <li class="why-feature">
            <div class="why-feature-icon" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg></div>
            <div class="why-feature-body">
              <h4>Proven Track Record</h4>
              <p>Over 500 successfully resolved maritime disputes spanning 50+ years —
                 a reputation built on consistent outcomes and professional integrity.</p>
            </div>
          </li>

          <li class="why-feature">
            <div class="why-feature-icon" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></div>
            <div class="why-feature-body">
              <h4>Cost-Effective</h4>
              <p>Efficient case management and practical dispute strategies that
                 reduce time-to-resolution and minimise legal costs for all parties.</p>
            </div>
          </li>

          <li class="why-feature">
            <div class="why-feature-icon" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="5" r="3"/><line x1="12" y1="22" x2="12" y2="8"/><path d="M5 12H2a10 10 0 0 0 20 0h-3"/></svg></div>
            <div class="why-feature-body">
              <h4>Industry Expertise</h4>
              <p>As a retired Master Mariner, Capt. Sri brings unmatched operational
                 insight that no purely legal practitioner can replicate.</p>
            </div>
          </li>

        </ul>
      </div>

      <!-- Right: profile visual card -->
      <div class="why-visual" data-animate="fade-left">
        <div class="why-image-wrap">
          <img src="<?= asset('images/maritime-advisory.jpg') ?>" alt="Maritime Legal & Arbitration Advisory Boardroom" loading="lazy">
          <div class="why-image-overlay">
            <h3 style="font-family:var(--font-serif); font-size:1.35rem; margin-bottom:0.25rem;">Capt. A.K. Srivastava</h3>
            <p style="font-size:0.85rem; color:rgba(255,255,255,0.8);">Master Mariner &bull; Maritime Arbitrator &amp; Legal Advisor</p>
          </div>
        </div>

        <div class="why-badge" aria-label="50+ Years of Maritime Experience">
          <div>
            <span class="num">50+</span>
            <span class="label">Years Experience</span>
          </div>
          <span aria-hidden="true" style="color:var(--primary-dark);display:flex;align-items:center;"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="5" r="3"/><line x1="12" y1="22" x2="12" y2="8"/><path d="M5 12H2a10 10 0 0 0 20 0h-3"/></svg></span>
        </div>
      </div>

    </div>
  </div>
</section>


<!-- ================================================================
     SECTION 5 — PROCESS (dark background)
     ================================================================ -->
<section class="section process-section" id="process" aria-labelledby="process-heading">
  <div class="container">
    <header class="section-header" data-animate="fade-up">
      <span class="eyebrow">How It Works</span>
      <h2 id="process-heading">Our Dispute Resolution Process</h2>
      <p>A structured, transparent four-step approach that keeps parties informed
         and proceedings on track from first contact to final award.</p>
    </header>

    <div class="process-grid" role="list">

      <div class="process-step" role="listitem" data-animate="fade-up" data-delay="0">
        <div class="step-icon" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg></div>
        <span class="step-num" aria-hidden="true">01</span>
        <h4>Initial Consultation</h4>
        <p>A confidential review of your dispute, documents and objectives to assess
           the most effective path to resolution.</p>
      </div>

      <div class="process-step" role="listitem" data-animate="fade-up" data-delay="100">
        <div class="step-icon" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg></div>
        <span class="step-num" aria-hidden="true">02</span>
        <h4>Case Assessment</h4>
        <p>Detailed evaluation of merits, applicable law, forum selection and
           evidentiary strengths to build a clear picture of your position.</p>
      </div>

      <div class="process-step" role="listitem" data-animate="fade-up" data-delay="200">
        <div class="step-icon" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/></svg></div>
        <span class="step-num" aria-hidden="true">03</span>
        <h4>Strategy &amp; Planning</h4>
        <p>Crafting a bespoke resolution strategy — arbitration, mediation or ADR —
           aligned with your commercial and legal priorities.</p>
      </div>

      <div class="process-step" role="listitem" data-animate="fade-up" data-delay="300">
        <div class="step-icon" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg></div>
        <span class="step-num" aria-hidden="true">04</span>
        <h4>Resolution</h4>
        <p>Conducting proceedings with impartiality and rigour, culminating in a
           binding award or mediated settlement that holds up globally.</p>
      </div>

    </div>
  </div>
</section>


<!-- ================================================================
     SECTION 6 — TESTIMONIALS
     ================================================================ -->
<section class="section testimonials-section" id="testimonials" aria-labelledby="testimonials-heading">
  <div class="container">
    <header class="section-header" data-animate="fade-up">
      <span class="eyebrow">Client Testimonials</span>
      <h2 id="testimonials-heading">Trusted by the Maritime Industry</h2>
      <p>Hear from shipowners, charterers and P&amp;I clubs who have worked with Capt. Sri.</p>
    </header>

    <div class="testimonials-grid">

      <!-- Testimonial 1 -->
      <article class="testimonial-card" data-animate="fade-up" data-delay="0">
        <div class="testimonial-stars" aria-label="5 out of 5 stars">
          <span aria-hidden="true">★★★★★</span>
        </div>
        <p>
          "Capt. Sri's maritime expertise and calm authority transformed a complex
           demurrage dispute into a swift, equitable settlement. His operational
           background gave him an edge that pure lawyers simply cannot match."
        </p>
        <div class="testimonial-author">
          <div class="testimonial-avatar" aria-hidden="true">RM</div>
          <div>
            <div class="name">Rajan Mehta</div>
            <div class="role">Operations Director, Oceanic Carriers Ltd.</div>
          </div>
        </div>
      </article>

      <!-- Testimonial 2 -->
      <article class="testimonial-card" data-animate="fade-up" data-delay="100">
        <div class="testimonial-stars" aria-label="5 out of 5 stars">
          <span aria-hidden="true">★★★★★</span>
        </div>
        <p>
          "We engaged Capt. Sri for a high-value cargo contamination claim. His
           technical knowledge of vessel operations and cargo handling was pivotal
           in securing a favourable outcome at DIAC within a remarkably short timeline."
        </p>
        <div class="testimonial-author">
          <div class="testimonial-avatar" aria-hidden="true">SL</div>
          <div>
            <div class="name">Sophie Laurent</div>
            <div class="role">P&amp;I Claims Manager, Europa Marine Group</div>
          </div>
        </div>
      </article>

      <!-- Testimonial 3 -->
      <article class="testimonial-card" data-animate="fade-up" data-delay="200">
        <div class="testimonial-stars" aria-label="5 out of 5 stars">
          <span aria-hidden="true">★★★★★</span>
        </div>
        <p>
          "Outstanding professionalism and deep knowledge of LMAA procedures. Capt.
           Sri guided us through a challenging off-hire dispute with clarity and
           precision. We would not hesitate to appoint him again."
        </p>
        <div class="testimonial-author">
          <div class="testimonial-avatar" aria-hidden="true">AK</div>
          <div>
            <div class="name">Arvind Kapoor</div>
            <div class="role">Legal Counsel, IndoShip Holdings Pte Ltd</div>
          </div>
        </div>
      </article>

    </div>
  </div>
</section>


<!-- ================================================================
     SECTION 7 — BLOG PREVIEW
     ================================================================ -->
<section class="section" id="blog" aria-labelledby="blog-heading">
  <div class="container">
    <header class="section-header" data-animate="fade-up">
      <span class="eyebrow">Insights &amp; Analysis</span>
      <h2 id="blog-heading">Latest from the Maritime Desk</h2>
      <p>Perspectives on maritime law, arbitration trends and shipping disputes
         from Capt. A.K. Srivastava.</p>
    </header>

    <?php
    $latestPosts = getLatestPosts(3);
    if (!empty($latestPosts)) : ?>
    <div class="blog-grid">
      <?php foreach ($latestPosts as $post) : ?>
      <article class="blog-card" data-animate="fade-up">
        <a href="<?= asset('pages/blog-detail.php?slug=' . clean($post['slug'])) ?>"
           class="blog-card-image"
           aria-label="<?= clean($post['title']) ?>">
          <?php if (!empty($post['featured_image'])) : ?>
            <img src="<?= asset('uploads/blog/' . clean($post['featured_image'])) ?>"
                 alt="<?= clean($post['title']) ?>"
                 loading="lazy">
          <?php else : ?>
            <span class="blog-card-image-placeholder" aria-hidden="true">⚓</span>
          <?php endif; ?>
        </a>

        <div class="blog-card-body">
          <div class="blog-card-meta">
            <?php if (!empty($post['category_name'])) : ?>
              <span class="blog-category-badge">
                <?= clean($post['category_name']) ?>
              </span>
            <?php endif; ?>
            <time class="blog-date"
                  datetime="<?= date('Y-m-d', strtotime($post['published_at'])) ?>">
              <?= formatDate($post['published_at']) ?>
            </time>
          </div>
          <h3>
            <a href="<?= asset('pages/blog-detail.php?slug=' . clean($post['slug'])) ?>">
              <?= clean($post['title']) ?>
            </a>
          </h3>
          <?php if (!empty($post['excerpt'])) : ?>
            <p><?= clean($post['excerpt']) ?></p>
          <?php endif; ?>
        </div>

        <footer class="blog-card-footer">
          <span><?= clean($post['author_name'] ?? 'Capt. A.K. Srivastava') ?></span>
          <a href="<?= asset('pages/blog-detail.php?slug=' . clean($post['slug'])) ?>"
             class="blog-read-more" aria-label="Read <?= clean($post['title']) ?>">
            Read →
          </a>
        </footer>
      </article>
      <?php endforeach; ?>
    </div>

    <?php else : ?>
    <p class="text-center" style="color:var(--gray-400); text-align:center; padding:3rem 0;">
      Insights and articles coming soon. Check back shortly.
    </p>
    <?php endif; ?>

    <div style="text-align:center; margin-top:3rem;" data-animate="fade-up">
      <a href="<?= asset('pages/blog.php') ?>" class="btn btn-outline btn-lg">
        View All Articles
      </a>
    </div>
  </div>
</section>


<!-- ================================================================
     SECTION 8 — CONSULTATION & INQUIRY FORM
     ================================================================ -->
<section class="section" id="consultation" style="background:var(--off-white);" aria-labelledby="consult-heading">
  <div class="container">
    <div class="contact-grid">
      <div class="contact-info-card">
        <h3>Request a Consultation</h3>
        <p>Direct, confidential maritime legal and arbitration advisory across Dubai, London, Singapore, and Mumbai.</p>
        <div class="contact-detail">
          <div class="contact-detail-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg></div>
          <div class="contact-detail-body">
            <div class="label">Official Email</div>
            <div class="val"><a href="mailto:arbitration@captsri.com" style="color:#fff;">arbitration@captsri.com</a></div>
          </div>
        </div>
        <div class="contact-detail">
          <div class="contact-detail-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 3v18"/><path d="M5 7h14"/><path d="M5 7l-2 6h4l-2-6z"/><path d="M19 7l-2 6h4l-2-6z"/><path d="M8 21h8"/></svg></div>
          <div class="contact-detail-body">
            <div class="label">Practice Areas</div>
            <div class="val">Maritime Arbitration, Mediation &amp; Marine Claims</div>
          </div>
        </div>
        <div class="contact-detail">
          <div class="contact-detail-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg></div>
          <div class="contact-detail-body">
            <div class="label">Jurisdictions</div>
            <div class="val">LMAA &bull; DIAC &bull; SCMA &bull; ICA</div>
          </div>
        </div>
      </div>

      <div class="contact-form-card">
        <span class="eyebrow">Free 1:1 Advisory</span>
        <h3 id="consult-heading" style="margin-bottom:.5rem;">Book Your Maritime Consultation</h3>
        <p style="font-size:.9rem;margin-bottom:1.5rem;">Share your shipping dispute or claims inquiry below and our office will respond promptly.</p>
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
              <label class="form-label">Phone / WhatsApp</label>
              <input type="text" name="phone" class="form-control" placeholder="+971 / +44 / +65 ...">
            </div>
            <div class="form-group">
              <label class="form-label">Company / Organization</label>
              <input type="text" name="company" class="form-control" placeholder="Shipowner / Law Firm / P&amp;I">
            </div>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label class="form-label">Service Required</label>
              <select name="service_type" class="form-control">
                <option value="Free 1:1 Consultation">Free 1:1 Maritime Advisory Consultation</option>
                <option value="Maritime Arbitration">Maritime &amp; Shipping Arbitration</option>
                <option value="Mediation & ADR">Maritime Mediation &amp; ADR</option>
                <option value="Marine Claims Advisory">Marine Claims &amp; Shipping Advisory</option>
              </select>
            </div>
            <div class="form-group">
              <label class="form-label">Subject *</label>
              <input type="text" name="subject" class="form-control" required placeholder="Charter party / Cargo / Demurrage">
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">Case Overview *</label>
            <textarea name="message" class="form-control" required placeholder="Briefly describe your dispute, governing rules, or advisory need..."></textarea>
          </div>
          <button type="submit" class="btn btn-primary btn-lg">Submit Consultation Request</button>
        </form>
      </div>
    </div>
  </div>
</section>

<!-- ================================================================
     SECTION 9 — CALL TO ACTION
     ================================================================ -->
<section class="section cta-section" aria-labelledby="cta-heading">
  <div class="container">
    <div class="cta-inner" data-animate="fade-up">
      <span class="eyebrow" style="color:var(--primary-light);
            background:rgba(109,177,191,0.15); border-color:rgba(109,177,191,0.3);">
        Get Started Today
      </span>
      <h2 id="cta-heading">Ready to Resolve Your Maritime Dispute?</h2>
      <p>
        Whether you face an urgent charter party dispute, a cargo claim or a complex
        multi-party arbitration, Capt. Sri is ready to guide you to resolution.
        Start with a no-obligation free consultation.
      </p>
      <div class="cta-actions">
        <a href="<?= asset('pages/contact.php') ?>" class="btn btn-secondary btn-lg">
          Book Free Consultation
        </a>
        <a href="<?= asset('pages/services.php') ?>" class="btn btn-outline-white btn-lg">
          Explore All Services
        </a>
      </div>
    </div>
  </div>
</section>


<?php require_once 'includes/footer.php'; ?>
