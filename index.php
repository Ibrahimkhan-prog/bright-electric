<?php
$pageTitle = 'Home Services';
$pageDesc  = 'Bright-Electric\'s Backup Generator Solutions in Partnership with Generac – Greater Montreal.';
require_once __DIR__ . '/includes/header.php';
?>

<!-- ═══════ SPRING OFFER POPUP ═══════ -->
<div class="popup-overlay" id="springPopup" role="dialog" aria-modal="true" aria-label="Spring Offer">
  <div class="popup-box">
    <button class="popup-close" id="popupClose" aria-label="Close">&#x2715;</button>
    <div class="popup-eyebrow">🌿 Spring Offer</div>
    <h2 class="popup-title">Spring Generator Special</h2>
    <p class="popup-desc">Book your Generac generator installation or maintenance this spring and save! Limited-time offer for Greater Montreal homeowners.</p>
    <ul class="popup-perks">
      <li class="popup-perk"><span class="popup-perk-check">✓</span> Free in-home assessment</li>
      <li class="popup-perk"><span class="popup-perk-check">✓</span> Complimentary first maintenance</li>
      <li class="popup-perk"><span class="popup-perk-check">✓</span> Preferred scheduling</li>
    </ul>
    <a href="/pages/contact.php" class="btn btn-primary btn-lg popup-cta" id="popupCta">Claim This Offer</a>
    <p class="popup-skip"><a href="#" id="popupSkip">No thanks, I'll pay full price</a></p>
  </div>
</div>

<!-- ═══════ HERO ═══════ -->
<section class="hero">
  <div class="container hero-inner">
    <div class="hero-content">
      <h1 class="hero-title">Bright-Electric's Backup Generator Solutions in&nbsp;Partnership with Generac</h1>
      <p class="hero-body">At Bright-Electric Home Services, we are seeing a growing demand for partial and whole home back up power systems across the Greater Montreal and surrounding areas due to increased power outages over the last few years.</p>
      <p class="hero-body">No matter the size of your home, no matter your energy consumption needs, we can match you with the right size generator and accessories, so you never have to worry about being caught in the dark again.</p>
      <p class="hero-highlight">Reach out to us today for a free quote!</p>
      <div class="hero-actions">
        <a href="#contact" class="btn btn-primary btn-lg">Get a Free Quote</a>
        <a href="tel:5147687778" class="btn btn-outline btn-lg" style="border-color:rgba(255,255,255,.5);color:#fff;">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.9 13.5a19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 3.81 3h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 10.91a16 16 0 0 0 6 6l.96-.96a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 18.2z"/></svg>
          (514) 768-7778
        </a>
      </div>
    </div>

    <div class="hero-img-wrap">
      <img src="https://electrika.ca/wp-content/uploads/2026/04/generac-electrika-generator.jpg"
           alt="Generac Bright-Electric Generator" width="580" height="400" loading="eager">
    </div>
  </div>
</section>

<!-- ═══════ TRUST BAR ═══════ -->
<section class="trust-bar">
  <div class="container">
    <div class="trust-bar-inner">

      <div class="trust-item">
        <div class="trust-icon">💲</div>
        <div class="trust-text">
          <h4>Upfront Pricing</h4>
          <p>Clear, detailed quotes before any work begins—no hidden fees.</p>
        </div>
      </div>

      <div class="trust-item">
        <div class="trust-icon">🛡️</div>
        <div class="trust-text">
          <h4>Qualified Technicians</h4>
          <p>Fully certified professionals backed by proper insurance.</p>
        </div>
      </div>

      <div class="trust-item">
        <div class="trust-icon">✅</div>
        <div class="trust-text">
          <h4>Peace of Mind</h4>
          <p>All work backed by strong warranties for long-term confidence.</p>
        </div>
      </div>

      <div class="trust-item">
        <div class="trust-icon">⚡</div>
        <div class="trust-text">
          <h4>Same-Day Service</h4>
          <p>Fast, reliable service when you need it most across Montreal.</p>
        </div>
      </div>

      <div class="trust-item">
        <div class="trust-icon">⭐</div>
        <div class="trust-text">
          <h4>Five-Star Experience</h4>
          <p>Respectful, meticulous service from arrival to clean-up.</p>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ═══════ RATINGS BAND ═══════ -->
<div class="ratings-band">
  <div class="container">
    <div class="ratings-band-inner" style="justify-content:center;">
      <div class="rating-block">
        <span class="rating-stars">★★★★★</span>
        <span class="rating-text">Rated <strong>4.8★</strong> on Google by <strong>2,100+</strong> Local Greater Montreal Homeowners</span>
      </div>
    </div>
  </div>
</div>

<!-- ═══════ WHY CHOOSE US ═══════ -->
<section style="padding:80px 0;background:#fff;">
  <div class="container">
    <h2 class="section-title">Why Greater Montreal Homeowners <span>Choose Us</span></h2>
    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:2rem;margin-top:1rem;">

      <div style="text-align:center;padding:2.5rem 2rem;border:1px solid var(--gray-200);border-radius:var(--radius-lg);transition:box-shadow .2s;" onmouseover="this.style.boxShadow='0 8px 32px rgba(0,0,0,.10)'" onmouseout="this.style.boxShadow='none'">
        <div style="font-size:2.5rem;margin-bottom:1rem;">⚡</div>
        <h3 style="font-size:1.1rem;font-weight:800;color:var(--dark);margin-bottom:.75rem;">24/7 Emergency Service</h3>
        <p style="font-size:.88rem;color:var(--gray-600);line-height:1.7;">Power outage at 2am on Christmas? We answer. Our emergency line runs around the clock, every day of the year — holidays included.</p>
      </div>

      <div style="text-align:center;padding:2.5rem 2rem;border:2px solid var(--blue);border-radius:var(--radius-lg);background:var(--blue-light);transition:box-shadow .2s;" onmouseover="this.style.boxShadow='0 8px 32px rgba(29,109,212,.15)'" onmouseout="this.style.boxShadow='none'">
        <div style="font-size:2.5rem;margin-bottom:1rem;">🏆</div>
        <h3 style="font-size:1.1rem;font-weight:800;color:var(--blue);margin-bottom:.75rem;">Generac Authorized Dealer</h3>
        <p style="font-size:.88rem;color:var(--gray-800);line-height:1.7;">We are one of the only Generac Authorized Service Dealers in Greater Montreal — meaning factory-trained techs, genuine parts and full warranty coverage.</p>
      </div>

      <div style="text-align:center;padding:2.5rem 2rem;border:1px solid var(--gray-200);border-radius:var(--radius-lg);transition:box-shadow .2s;" onmouseover="this.style.boxShadow='0 8px 32px rgba(0,0,0,.10)'" onmouseout="this.style.boxShadow='none'">
        <div style="font-size:2.5rem;margin-bottom:1rem;">📋</div>
        <h3 style="font-size:1.1rem;font-weight:800;color:var(--dark);margin-bottom:.75rem;">Free In-Home Assessment</h3>
        <p style="font-size:.88rem;color:var(--gray-600);line-height:1.7;">Not sure what size generator you need? We come to you, assess your home's power requirements, and give you a detailed quote — completely free.</p>
      </div>

    </div>
    <div style="text-align:center;margin-top:2.5rem;">
      <a href="/pages/contact.php" class="btn btn-primary btn-lg">Book a Free Assessment</a>
    </div>
  </div>
</section>


<!-- ═══════ MAINTENANCE ═══════ -->
<section class="maintenance-section">
  <div class="container maintenance-inner">

    <div>
      <h2 class="section-title" style="text-align:left;margin-bottom:2rem">What's Included in Each Visit</h2>
      <div class="maint-lists">

        <div class="maint-group">
          <h3>Generator Maintenance:</h3>
          <ul class="maint-list">
            <li>Change oil</li>
            <li>Replace oil filter</li>
            <li>Replace air filter</li>
            <li>Replace spark plugs</li>
            <li>Check wiring for loose connections, corrosion</li>
            <li>Clean and tighten battery terminals</li>
            <li>Valve adjustments (if required)</li>
            <li>Transfer power for 10 min (if ATS accessible)</li>
            <li>Check battery state</li>
            <li>Check battery cranking voltage</li>
            <li>Gas pressure test</li>
            <li>Check generator voltage and amperage output</li>
            <li>Check fuel pressure under load</li>
            <li>Clean interior and exterior of generator</li>
            <li>Run generator 5 minutes off load</li>
          </ul>
        </div>

        <div class="maint-group">
          <h3>Generator Tune Up:</h3>
          <ul class="maint-list">
            <li>Pre-winter inspection</li>
            <li>Start-up</li>
            <li>Check voltage</li>
            <li>Check oil</li>
          </ul>
        </div>

      </div>
    </div>

    <div class="maint-images">
      <img src="https://electrika.ca/wp-content/uploads/2026/04/electrika-truck-1.png"
           alt="Bright-Electric Service Truck" loading="lazy">
      <img src="https://electrika.ca/wp-content/uploads/2026/04/generac-generator.png"
           alt="Generac Generator" loading="lazy">
    </div>

  </div>
</section>

<!-- ═══════ BENEFITS ═══════ -->
<section class="benefits-section">
  <div class="container">
    <h2 class="section-title">A New Generac Standby Generator from Bright-Electric Home Services<br>Can Offer Several Compelling <span>Benefits</span></h2>

    <div class="benefits-grid">

      <?php
      $benefits = [
        ['Reliability',                   'Generac generators are known for their reliability and ability to provide continuous power during outages, ensuring your home remains powered and functional.'],
        ['Automatic Operation',           'These generators automatically detect power outages and start up within seconds, providing a seamless transition and minimizing disruption.'],
        ['Fuel Options',                  'Generac generators can run on natural gas or liquid propane, providing flexibility in fuel choice and ensuring a steady supply of power.'],
        ['Protection for Home Appliances','By providing a stable power source, these generators can protect your sensitive home appliances and electronics from damage caused by power surges or interruptions.'],
        ['Increased Home Value',          'Installing a standby generator can enhance your home\'s value and appeal, making it a valuable investment.'],
        ['Professional Installation',     'Bright-Electric Home Services offers professional installation and maintenance, ensuring your generator is correctly set up and functioning optimally, with ongoing support as needed.'],
        ['Peace of Mind',                 'With a standby generator, you can have peace of mind knowing your home will remain powered during emergencies, protecting your family\'s comfort and safety.'],
      ];
      foreach ($benefits as $b): ?>
      <div class="benefit-card">
        <div class="benefit-icon-wrap">
          <img src="https://electrika.ca/wp-content/uploads/2026/04/electrika-montreal-check-e1776711959240.png"
               alt="check" width="26" height="26">
        </div>
        <div class="benefit-body">
          <h4><?= htmlspecialchars($b[0]) ?></h4>
          <p><?= htmlspecialchars($b[1]) ?></p>
        </div>
      </div>
      <?php endforeach; ?>

    </div>
  </div>
</section>

<!-- ═══════ CONTACT ═══════ -->
<section class="contact-section" id="contact">
  <div class="container contact-inner">

    <!-- Form -->
    <div class="contact-form-box">
      <h2 class="contact-form-title">Contact Us</h2>
      <p class="contact-form-sub">We'll get back to you promptly</p>

      <!-- Success message (hidden by default) -->
      <div id="formSuccess" class="form-success" style="display:none">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>
        <span id="formSuccessMsg"></span>
      </div>

      <form id="contactForm" novalidate>

        <div class="form-row">
          <label for="f-name">Name <span class="required">*</span></label>
          <input type="text" id="f-name" name="name" placeholder="Your full name" autocomplete="name">
          <span class="form-error-msg" id="e-name"></span>
        </div>

        <div class="form-row">
          <label for="f-email">Email <span class="required">*</span></label>
          <input type="email" id="f-email" name="email" placeholder="your@email.com" autocomplete="email">
          <span class="form-error-msg" id="e-email"></span>
        </div>

        <div class="form-row">
          <label for="f-phone">Phone</label>
          <input type="tel" id="f-phone" name="phone" placeholder="(514) 000-0000" autocomplete="tel">
        </div>

        <div class="form-row">
          <label>Service(s) Required</label>
          <div class="cb-group">
            <label class="cb-label"><input type="checkbox" name="services" value="Electrical"> Electrical</label>
            <label class="cb-label"><input type="checkbox" name="services" value="Heating / Cooling"> Heating / Cooling</label>
            <label class="cb-label"><input type="checkbox" name="services" value="Service / Maintenance"> Service / Maintenance</label>
            <label class="cb-label"><input type="checkbox" name="services" value="Home Generators" checked> Home Generators</label>
          </div>
        </div>

        <div class="form-row">
          <label for="f-message">Message <span class="required">*</span></label>
          <textarea id="f-message" name="message" placeholder="Tell us about your project or question…" rows="5"></textarea>
          <span class="form-error-msg" id="e-message"></span>
        </div>

        <button type="submit" id="submitBtn" class="btn btn-primary btn-lg btn-block">
          <span id="submitText">Send Message</span>
          <span id="submitSpinner" style="display:none">Sending…</span>
        </button>

      </form>
    </div><!-- /.contact-form-box -->

    <!-- Sidebar -->
    <div class="contact-sidebar">
      <!-- Google Map embed (Lasalle, QC) -->
      <div class="contact-map-placeholder">
        <iframe
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2798.0!2d-73.638!3d45.434!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNDXCsDI2JzAyLjQiTiA3M8KwMzgnMTYuOCJX!5e0!3m2!1sen!2sca!4v1"
          allowfullscreen="" loading="lazy"
          referrerpolicy="no-referrer-when-downgrade"
          title="Bright-Electric location map">
        </iframe>
      </div>

      <div class="contact-info-card">
        <h3>Get In Touch</h3>
        <div class="ci-row">
          <div class="ci-icon">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
          </div>
          <div>7864-7862 Elmslie<br>Lasalle, QC H8N 2W6</div>
        </div>
        <div class="ci-row">
          <div class="ci-icon">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.9 13.5a19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 3.81 3h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 10.91a16 16 0 0 0 6 6l.96-.96a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 18.2z"/></svg>
          </div>
          <div><a href="tel:5147687778">(514) 768-7778</a></div>
        </div>
        <div class="ci-row">
          <div class="ci-icon">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
          </div>
          <div>Mon–Fri: 7:00 am – 6:00 pm<br><strong>Emergency 24/7 — Holidays Included</strong></div>
        </div>
        <img src="https://https://electrika.ca/wp-content/uploads/2026/04/English-1-scaled.png"
             alt="Bright-Electric certified" class="contact-cert" loading="lazy">
      </div>
    </div><!-- /.contact-sidebar -->

  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
