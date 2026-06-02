<?php
$pageTitle = 'FAQ';
$pageDesc  = 'Frequently asked questions about Bright-Electric Home Services.';
require_once __DIR__ . '/../includes/header.php';

$faqs = [
  ['Do you offer free quotes?',            'Yes — we provide free in-home assessments and detailed written quotes before any work begins.'],
  ['What areas do you serve?',             'Greater Montreal, Laval, West Island, and the South Shore.'],
  ['Are your technicians certified?',      'Absolutely. All our electricians and HVAC technicians are fully licensed and insured in Quebec.'],
  ['Do you work on weekends?',             'We offer emergency service 24/7, including weekends and holidays. Scheduled work is Monday–Friday 7am–6pm.'],
  ['How quickly can you respond?',         'Same-day service is often available. For emergencies, we respond around the clock.'],
  ['Do you carry generator brands?',       'We are a Generac Authorized Dealer and Service Provider. We can supply, install, and maintain Generac standby generators.'],
  ['Can you help with rebates?',           'Yes! We help clients identify and apply for provincial and federal grants for heat pumps, EV chargers, and energy upgrades.'],
];
?>
<section class="page-hero">
  <div class="container">
    <div class="breadcrumb"><a href="/index.php">Home</a> › FAQ</div>
    <h1 class="hero-title" style="font-size:2rem">Frequently Asked Questions</h1>
  </div>
</section>
<section style="padding:72px 0">
  <div class="container" style="max-width:800px">
    <?php foreach ($faqs as $i => $faq): ?>
    <div style="border:1px solid var(--gray-200);border-radius:var(--radius-lg);margin-bottom:1rem;overflow:hidden">
      <button onclick="this.nextElementSibling.style.display=this.nextElementSibling.style.display==='block'?'none':'block';this.querySelector('.faq-arrow').style.transform=this.nextElementSibling.style.display==='block'?'rotate(180deg)':'rotate(0deg)'"
        style="width:100%;text-align:left;padding:1.1rem 1.5rem;background:none;border:none;cursor:pointer;display:flex;justify-content:space-between;align-items:center;font-family:inherit;font-size:.97rem;font-weight:700;color:var(--dark)">
        <?= htmlspecialchars($faq[0]) ?>
        <svg class="faq-arrow" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="flex-shrink:0;transition:transform .25s"><path d="M6 9l6 6 6-6"/></svg>
      </button>
      <div style="display:none;padding:0 1.5rem 1.25rem;font-size:.9rem;color:var(--gray-600);line-height:1.7">
        <?= htmlspecialchars($faq[1]) ?>
      </div>
    </div>
    <?php endforeach ?>
  </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
