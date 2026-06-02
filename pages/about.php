<?php
$pageTitle = 'About Us';
$pageDesc  = 'Learn about Bright-Electric Home Services – Greater Montreal\'s trusted electrical and HVAC team.';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="page-hero">
  <div class="container">
    <div class="breadcrumb"><a href="/index.php">Home</a> › About</div>
    <h1 class="hero-title" style="font-size:2.2rem">About Bright-Electric</h1>
    <p class="hero-body" style="max-width:580px">Greater Montreal's trusted residential electrical and HVAC team — built on expertise, transparency and a genuine commitment to your home.</p>
  </div>
</section>

<!-- Who we are -->
<section style="padding:72px 0;background:#fff;">
  <div class="container" style="display:grid;grid-template-columns:1fr 1fr;gap:4rem;align-items:start;max-width:1100px;">
    <div>
      <h2 style="font-size:1.6rem;font-weight:800;letter-spacing:-.02em;margin-bottom:1.25rem;color:var(--dark);">Who We Are</h2>
      <p style="color:var(--gray-600);margin-bottom:1rem;line-height:1.75;">Bright-Electric Home Services is a fully licensed, fully insured residential contractor specialising in electrical, HVAC and backup generator solutions across Greater Montreal, Laval, the West Island and the South Shore.</p>
      <p style="color:var(--gray-600);margin-bottom:1rem;line-height:1.75;">We were founded on a simple belief: homeowners deserve upfront pricing, expert workmanship and a team they can actually trust. That's why every quote is detailed before work begins, every technician is certified, and every job is backed by a satisfaction guarantee.</p>
      <p style="color:var(--gray-600);margin-bottom:2rem;line-height:1.75;">We're also proud to be a <strong style="color:var(--dark);">Generac Authorized Service Dealer</strong> — one of only a handful in the Greater Montreal area — giving our customers access to the industry's leading standby generator technology and warranties.</p>
      <a href="/pages/contact.php" class="btn btn-primary">Book an Appointment</a>
    </div>
    <div>
      <!-- Stats grid -->
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.25rem;">
        <?php $stats = [
          ['2,100+', 'Google Reviews'],
          ['4.8★', 'Average Rating'],
          ['24/7', 'Emergency Service'],
          ['10+', 'Years Serving Montreal'],
          ['100%', 'Certified & Insured'],
          ['Generac', 'Authorized Dealer'],
        ]; foreach ($stats as $s): ?>
        <div style="background:var(--off-white);border:1px solid var(--gray-200);border-radius:var(--radius-lg);padding:1.5rem;text-align:center;">
          <div style="font-size:1.8rem;font-weight:900;color:var(--blue);letter-spacing:-.03em;"><?= $s[0] ?></div>
          <div style="font-size:.82rem;color:var(--gray-600);font-weight:600;margin-top:.25rem;"><?= $s[1] ?></div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<!-- Values -->
<section class="trust-bar" style="padding:60px 0;">
  <div class="container">
    <h2 class="section-title" style="color:#ffffff;">Our Values</h2>
    <div class="trust-bar-inner">
      <div class="trust-item">
        <div class="trust-icon">💲</div>
        <div class="trust-text">
          <h4>Upfront Pricing</h4>
          <p>Detailed written quotes before any work starts. The price we quote is the price you pay.</p>
        </div>
      </div>
      <div class="trust-item">
        <div class="trust-icon">🛡️</div>
        <div class="trust-text">
          <h4>Certified Technicians</h4>
          <p>Every member of our field team holds proper Quebec licensing and carries full liability insurance.</p>
        </div>
      </div>
      <div class="trust-item">
        <div class="trust-icon">⚡</div>
        <div class="trust-text">
          <h4>Fast Response</h4>
          <p>Same-day and next-day appointments available. Emergency calls answered 24 hours a day, 365 days a year.</p>
        </div>
      </div>
      <div class="trust-item">
        <div class="trust-icon">✅</div>
        <div class="trust-text">
          <h4>Workmanship Warranty</h4>
          <p>We stand behind every job. If something isn't right, we come back and make it right — no charge.</p>
        </div>
      </div>
      <div class="trust-item">
        <div class="trust-icon">⭐</div>
        <div class="trust-text">
          <h4>5-Star Service</h4>
          <p>We treat every home as if it were our own — respectful, clean and meticulous from arrival to clean-up.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Service area -->
<section style="padding:72px 0;background:#fff;">
  <div class="container" style="max-width:900px;text-align:center;">
    <h2 class="section-title">Where We Serve</h2>
    <p style="color:var(--gray-600);max-width:600px;margin:0 auto 2rem;">We proudly serve homeowners across the Greater Montreal region, including:</p>
    <div style="display:flex;flex-wrap:wrap;justify-content:center;gap:.75rem 1.25rem;">
      <?php $areas = ['Montreal', 'Laval', 'West Island', 'South Shore', 'Lasalle', 'Verdun', 'NDG', 'Westmount', 'Lachine', 'Dollard-des-Ormeaux', 'Kirkland', 'Beaconsfield', 'Brossard', 'Longueuil', 'Saint-Lambert'];
      foreach ($areas as $a): ?>
      <span style="background:var(--blue-light);color:var(--blue);padding:.4rem 1rem;border-radius:999px;font-size:.86rem;font-weight:600;"><?= $a ?></span>
      <?php endforeach; ?>
    </div>
    <p style="color:var(--gray-600);margin-top:1.5rem;font-size:.9rem;">Not seeing your city? <a href="/pages/contact.php" style="color:var(--blue);font-weight:600;">Call us</a> — we may still service your area.</p>
  </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
