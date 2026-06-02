<?php
$pageTitle = 'Home Services';
$pageDesc  = 'Bright-Electric Home Services – Electrical, HVAC, Generators, EV Chargers and more in Greater Montreal.';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="page-hero">
  <div class="container">
    <div class="breadcrumb"><a href="/index.php">Home</a> › Home Services</div>
    <h1 class="hero-title" style="font-size:2.2rem">Our Home Services</h1>
    <p class="hero-body" style="max-width:580px">From generators and electrical panels to HVAC and EV chargers — Bright-Electric covers everything your home needs. Certified technicians, upfront pricing, and 24/7 emergency support.</p>
  </div>
</section>

<!-- ═══ ELECTRICAL ═══ -->
<section class="service-body" id="electrical">
  <div class="container service-grid">
    <div class="service-article">
      <h2>Electrical Services</h2>
      <p>Our licensed electricians handle everything from simple repairs to full rewiring projects. We serve homes across Greater Montreal, Laval, the West Island and South Shore.</p>

      <h3 id="panel">Electrical Panel Upgrades</h3>
      <p>Older panels (60–100A) struggle to meet the demands of modern homes. We upgrade to 200A panels safely and up to code — no disruption, no surprises.</p>

      <h3 id="ev">EV Charger Installation</h3>
      <p>We install Level 2 (240V) EV charging stations for all major vehicle brands. Claim the available Hydro-Québec rebate — we handle the paperwork.</p>

      <h3 id="surge">Surge Protection</h3>
      <p>Whole-home surge protectors guard your appliances, entertainment systems and smart devices from damaging voltage spikes.</p>

      <h3 id="smart">Home Automation</h3>
      <p>Smart lighting, automated blinds, integrated thermostats — we wire and configure modern home automation systems to your spec.</p>

      <h3>Rewiring &amp; Diagnostics</h3>
      <p>Knob-and-tube or aluminum wiring? We assess, advise and rewire — safely bringing your home up to current standards.</p>

      <h3>Outdoor &amp; Landscape Lighting</h3>
      <p>Curb appeal meets safety. We design and install low-voltage LED landscape lighting, pathway lights and security fixtures.</p>

      <h3>Spa &amp; Pool Wiring</h3>
      <p>Pools and hot tubs require dedicated circuits and strict safety codes. Our team installs and inspects all aquatic electrical connections.</p>

      <a href="/pages/contact.php" class="btn btn-primary" style="margin-top:1.5rem">Get a Free Quote</a>
    </div>
    <aside>
      <div class="service-sidebar-box">
        <h3>Ready to book?</h3>
        <p>Our team responds within 24 hours — often same day.</p>
        <a href="/pages/contact.php" class="btn btn-white btn-block" style="margin-bottom:.75rem">Book Appointment</a>
        <a href="tel:5147687778" class="btn btn-outline btn-block" style="border-color:rgba(255,255,255,.5);color:#fff;">
          Call (514) 768-7778
        </a>
        <hr style="border-color:rgba(255,255,255,.15);margin:1.25rem 0;">
        <p style="font-size:.83rem;color:rgba(255,255,255,.75);">Emergency Service 24/7 — Holidays Included</p>
      </div>
    </aside>
  </div>
</section>

<!-- ═══ HVAC ═══ -->
<section class="benefits-section" id="hvac">
  <div class="container">
    <h2 class="section-title">Heating &amp; Cooling <span>(HVAC)</span></h2>
    <p style="text-align:center;color:var(--gray-600);max-width:640px;margin:0 auto 2.5rem;">Keep your home comfortable year-round. Our certified HVAC technicians install, service and repair all major systems.</p>
    <div class="benefits-grid">
      <?php
      $hvac = [
        ['Air Conditioning', 'Central AC, ductless splits and multi-zone systems — we size, supply and install for maximum efficiency.'],
        ['Mini Split Systems', 'Perfect for homes without ductwork. Quiet, energy-efficient heating and cooling for individual rooms or zones.'],
        ['Heat Pumps', 'Eligible for Hydro-Québec rebates. Heat pumps heat in winter and cool in summer — highly efficient and eco-friendly.'],
        ['Furnace Installation & Repair', 'Gas and electric furnace installation, tune-ups and emergency repairs — same-day service available.'],
        ['Humidifier & Dehumidifier', 'Whole-home humidification systems maintain ideal indoor humidity for health and comfort.'],
        ['Air Filtration & Quality', 'HEPA and UV air purification systems that eliminate allergens, bacteria and pollutants from your indoor air.'],
        ['Air Exchanger (HRV/ERV)', 'Heat recovery ventilators improve indoor air quality while keeping energy costs low — required in new builds.'],
        ['HVAC Maintenance', 'Annual tune-ups extend equipment life, improve efficiency, and prevent costly breakdowns.'],
      ];
      foreach ($hvac as $item): ?>
      <div class="benefit-card">
        <div class="benefit-icon-wrap" style="background:var(--blue-light);">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="var(--blue)" stroke-width="2.2"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>
        </div>
        <div class="benefit-body">
          <h4><?= htmlspecialchars($item[0]) ?></h4>
          <p><?= htmlspecialchars($item[1]) ?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <div style="text-align:center;margin-top:2.5rem;">
      <a href="/pages/contact.php" class="btn btn-primary btn-lg">Book an HVAC Appointment</a>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
