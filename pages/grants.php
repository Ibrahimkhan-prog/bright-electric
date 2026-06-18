<?php
$pageTitle = 'Rebates & Grants';
$pageDesc  = 'Available government rebates and grants for electrical upgrades in Quebec — Bright-Electric Home Services.';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="page-hero">
  <div class="container">
    <div class="breadcrumb"><a href="/index.php">Home</a> &rsaquo; Rebates &amp; Grants</div>
    <h1 class="hero-title" style="font-size:2.2rem">Rebates &amp; Grants</h1>
    <p class="hero-body" style="max-width:580px">Quebec homeowners may be eligible for government rebates on certain electrical upgrades. We help you identify and apply for available programs.</p>
  </div>
</section>

<section style="padding:72px 0;background:#fff;">
  <div class="container" style="max-width:900px;">

    <div class="benefits-grid">
      <?php $programs = [
        ['Hydro-Quebec EV Charger Rebate', 'Get up to $600 back on the installation of a Level 2 electric vehicle charger at your home. We handle the paperwork and ensure your installation qualifies.'],
        ['Hydro-Quebec Heat Pump Program', 'Eligible heat pump installations may qualify for significant rebates through Hydro-Quebec\'s Residential program. Ask us about combined electrical and HVAC work.'],
        ['Canada Greener Homes Grant', 'Federal grants of up to $5,000 for eligible home energy improvements, including insulation, windows, and heat pumps. Requires a pre- and post-retrofit EnerGuide evaluation.'],
        ['Novoclimat Program', 'Quebec\'s Novoclimat program supports energy-efficient construction and renovation. Certain electrical upgrades as part of a broader renovation may qualify.'],
        ['RenovVert Credit', 'A Quebec provincial tax credit for qualifying green renovation work. Consult your tax advisor to see if your electrical upgrade qualifies.'],
        ['Municipal Programs', 'Some Montreal-area municipalities offer additional rebates for energy efficiency upgrades. We can help you identify what\'s available in your city.'],
      ]; foreach ($programs as $p): ?>
      <div class="benefit-card">
        <div class="benefit-icon-wrap">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="var(--blue)" stroke-width="2.2"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>
        </div>
        <div class="benefit-body">
          <h4><?= $p[0] ?></h4>
          <p><?= $p[1] ?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <div style="background:var(--blue);border-radius:var(--radius-lg);padding:2.5rem;text-align:center;color:#fff;margin-top:3rem;">
      <h3 style="font-size:1.3rem;font-weight:800;margin-bottom:.75rem;">Not Sure What You Qualify For?</h3>
      <p style="color:rgba(255,255,255,.85);margin-bottom:1.5rem;max-width:480px;margin-left:auto;margin-right:auto;">Book a free consultation and we'll walk you through any available rebates that apply to your project before we start any work.</p>
      <a href="/pages/contact.php" class="btn btn-white btn-lg">Book a Free Consultation</a>
    </div>

  </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>