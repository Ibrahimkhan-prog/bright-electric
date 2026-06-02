<?php
$pageTitle = 'Electrical Services';
$pageDesc  = 'Professional residential electrical services in Greater Montreal by Bright-Electric Home Services.';
require_once __DIR__ . '/../includes/header.php';

$services = [
  ['electrical-heating', 'Electrical Heating',     '🔥', 'Safe, efficient electric heating solutions for every room in your home.'],
  ['lighting',           'Lighting',               '💡', 'Indoor and outdoor lighting design, installation, and upgrades.'],
  ['rewiring',           'Rewiring',               '🔌', 'Full and partial home rewiring with minimal disruption.'],
  ['ev-charger',         'Electric Car Charger',   '🚗', 'Level 2 EV charger installation for all major vehicle brands.'],
  ['outdoor',            'Outdoor Lighting',       '🌿', 'Landscape and outdoor lighting for safety and curb appeal.'],
  ['spas',               'Spas & Pools',           '🏊', 'Safe electrical connections for spas, hot tubs, and pools.'],
  ['automation',         'Home Automation',        '🏠', 'Smart home systems — lighting, security, and more.'],
  ['panel',              'Panel Upgrades',         '⚡', 'Upgrade your electrical panel for modern power demands.'],
  ['surge',              'Surge Protection',       '🛡️', 'Whole-home surge protection to safeguard your appliances.'],
  ['diagnostics',        'Diagnostics & Repairs',  '🔧', 'Expert diagnosis and repair of any electrical issue.'],
  ['other',              'Other Services',         '➕', 'Ask us about any electrical need not listed above.'],
];
?>

<section class="page-hero">
  <div class="container">
    <div class="breadcrumb"><a href="/index.php">Home</a> › Electrical</div>
    <h1 class="hero-title" style="font-size:2.2rem">Electrical Services</h1>
    <p class="hero-body" style="max-width:600px">Certified electricians serving Greater Montreal, Laval, West Island, and South Shore. Upfront pricing, same-day service, backed by strong warranties.</p>
    <div class="hero-actions" style="margin-top:1.5rem">
      <a href="/pages/contact.php" class="btn btn-primary btn-lg">Book Appointment</a>
      <a href="tel:5147687778" class="btn btn-outline btn-lg" style="border-color:rgba(255,255,255,.5);color:#fff;">(514) 768-7778</a>
    </div>
  </div>
</section>

<section style="padding:72px 0;background:#fff">
  <div class="container">
    <h2 class="section-title">Our <span>Electrical</span> Services</h2>
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:1.25rem">
      <?php foreach ($services as $s): ?>
      <div id="<?= $s[0] ?>" class="benefit-card" style="flex-direction:column;align-items:flex-start;gap:.85rem">
        <div class="benefit-icon-wrap" style="font-size:1.3rem;background:var(--blue-light)"><?= $s[2] ?></div>
        <div>
          <h4 style="font-size:1rem;font-weight:700;margin-bottom:.35rem"><?= htmlspecialchars($s[1]) ?></h4>
          <p style="font-size:.87rem;color:var(--gray-600);margin-bottom:.75rem"><?= htmlspecialchars($s[3]) ?></p>
          <a href="/pages/contact.php" class="btn btn-outline btn-sm">Book Now</a>
        </div>
      </div>
      <?php endforeach ?>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
