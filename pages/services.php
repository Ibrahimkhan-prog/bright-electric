<?php
$pageTitle = 'Our Services';
$pageDesc  = 'Bright-Electric Home Services — Spotlights, Chandeliers, Baseboard Heaters & Full Electrical Services in Greater Montreal.';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="page-hero">
  <div class="container">
    <div class="breadcrumb"><a href="/index.php">Home</a> &rsaquo; Services</div>
    <h1 class="hero-title" style="font-size:2.2rem">Our Electrical Services</h1>
    <p class="hero-body" style="max-width:580px">From recessed pot lights and chandeliers to baseboard heaters and panel upgrades &mdash; Bright-Electric covers every electrical need in your home. Certified technicians, upfront pricing, and 24/7 emergency support.</p>
  </div>
</section>

<!-- SPOTLIGHTS -->
<section class="service-body" id="spotlights">
  <div class="container service-grid">
    <div class="service-article">
      <h2>Recessed Spotlights &amp; Pot Lights</h2>
      <p>Pot lights are one of the most popular electrical upgrades in Montreal homes. Our certified electricians handle everything &mdash; from layout planning to wiring and finishing &mdash; leaving your ceiling clean and your home beautifully lit.</p>

      <h3>New Pot Light Installation</h3>
      <p>We install modern LED recessed pot lights in any room: living rooms, kitchens, bedrooms, hallways, and basements. We plan the layout for optimal coverage and ambiance before a single hole is cut.</p>

      <h3>Retrofit &amp; Replacement</h3>
      <p>Replacing old pot lights with modern LED fixtures? We handle retrofit installations quickly and cleanly &mdash; no drywall damage, no mess.</p>

      <h3>Dimmer Switch Integration</h3>
      <p>Pair your new pot lights with smart or standard dimmer switches for full control over your lighting ambiance in every room.</p>

      <h3>Exterior &amp; Soffit Lighting</h3>
      <p>Boost your home's curb appeal and security with professionally installed exterior pot lights and soffit lighting around your roofline and garage.</p>

      <h3>Basement &amp; Stairwell Lighting</h3>
      <p>Proper lighting in basements and stairwells is both a comfort and a safety requirement. We design and install solutions that are bright, energy-efficient, and code-compliant.</p>

      <a href="/pages/contact.php" class="btn btn-primary" style="margin-top:1.5rem">Get a Free Quote</a>
    </div>
    <aside>
      <div class="service-sidebar-box">
        <h3>Ready to book?</h3>
        <p>Our team responds within 24 hours &mdash; often same day.</p>
        <a href="/pages/contact.php" class="btn btn-white btn-block" style="margin-bottom:.75rem">Book Appointment</a>
        <a href="tel:5147687778" class="btn btn-outline btn-block" style="border-color:rgba(255,255,255,.5);color:#fff;">
          Call (514) 768-7778
        </a>
        <hr style="border-color:rgba(255,255,255,.15);margin:1.25rem 0;">
        <p style="font-size:.83rem;color:rgba(255,255,255,.75);">Emergency Service 24/7 &mdash; Holidays Included</p>
      </div>
    </aside>
  </div>
</section>

<!-- CHANDELIERS -->
<section class="benefits-section" id="chandeliers">
  <div class="container">
    <h2 class="section-title">Chandeliers &amp; <span>Light Fixtures</span></h2>
    <p style="text-align:center;color:var(--gray-600);max-width:640px;margin:0 auto 2.5rem;">Elevate any room with a stunning chandelier or custom fixture. Our electricians handle all types of installations safely and cleanly.</p>
    <div class="benefits-grid">
      <?php
      $fixtures = [
        ['Chandelier Installation',       'From dining rooms to entryways, we install all sizes and styles of chandeliers &mdash; including heavy fixtures requiring ceiling reinforcement.'],
        ['Pendant Light Installation',    'Single or multi-pendant installations over kitchen islands, dining tables, and living spaces for a modern, designer look.'],
        ['Flush &amp; Semi-Flush Mounts', 'Clean, low-profile ceiling fixtures for bedrooms, hallways, and bathrooms &mdash; installed quickly with zero mess.'],
        ['Fan &amp; Light Combo Install', 'Ceiling fan and light combination units installed in any room, including new wiring and switch installation where required.'],
        ['Fixture Replacement',           'Swapping out an old fixture for something new? We disconnect the old unit, install your new fixture, and leave everything clean.'],
        ['Outdoor Fixture Installation',  'Wall sconces, post lights, and decorative exterior fixtures to illuminate your entryway, porch, or backyard beautifully.'],
      ];
      foreach ($fixtures as $item): ?>
      <div class="benefit-card">
        <div class="benefit-icon-wrap">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="var(--blue)" stroke-width="2.2"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>
        </div>
        <div class="benefit-body">
          <h4><?= $item[0] ?></h4>
          <p><?= $item[1] ?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <div style="text-align:center;margin-top:2.5rem;">
      <a href="/pages/contact.php" class="btn btn-primary btn-lg">Book a Fixture Installation</a>
    </div>
  </div>
</section>

<!-- BASEBOARDS -->
<section class="service-body" id="baseboards" style="background:#fff;">
  <div class="container service-grid">
    <div class="service-article">
      <h2>Baseboard Heaters</h2>
      <p>Electric baseboard heaters are one of the most common and cost-effective heating solutions for Quebec homes. Our team installs, replaces, and wires all types of baseboard heaters &mdash; quickly and up to code.</p>

      <h3>New Baseboard Installation</h3>
      <p>Adding heating to a new room, basement, or extension? We size and install the right baseboard heater for your space, including all necessary wiring and breaker work.</p>

      <h3>Baseboard Replacement</h3>
      <p>Old or malfunctioning baseboards replaced same-day in most cases. We disconnect the old unit, install the new one, and verify proper operation before we leave.</p>

      <h3>Thermostat Wiring &amp; Upgrades</h3>
      <p>We install and wire line-voltage thermostats for individual room control, or upgrade to programmable and smart thermostats for better energy efficiency.</p>

      <h3>240V Circuit Installation</h3>
      <p>Baseboard heaters require dedicated 240V circuits. We run new circuits from your panel to wherever heating is needed &mdash; safely and to Quebec electrical code.</p>

      <h3>Multi-Zone Heating Layout</h3>
      <p>Planning to heat an entire floor or addition? We design and install multi-zone baseboard systems so each room has independent temperature control.</p>

      <a href="/pages/contact.php" class="btn btn-primary" style="margin-top:1.5rem">Get a Free Quote</a>
    </div>
    <aside>
      <div class="service-sidebar-box">
        <h3>Need heating installed?</h3>
        <p>Most baseboard jobs are completed in a single visit.</p>
        <a href="/pages/contact.php" class="btn btn-white btn-block" style="margin-bottom:.75rem">Book Appointment</a>
        <a href="tel:5147687778" class="btn btn-outline btn-block" style="border-color:rgba(255,255,255,.5);color:#fff;">
          Call (514) 768-7778
        </a>
        <hr style="border-color:rgba(255,255,255,.15);margin:1.25rem 0;">
        <p style="font-size:.83rem;color:rgba(255,255,255,.75);">Emergency Service 24/7 &mdash; Holidays Included</p>
      </div>
    </aside>
  </div>
</section>

<!-- MORE SERVICES -->
<section class="benefits-section" id="more">
  <div class="container">
    <h2 class="section-title">More <span>Electrical Services</span></h2>
    <p style="text-align:center;color:var(--gray-600);max-width:640px;margin:0 auto 2.5rem;">Beyond lighting and heating, we handle the full range of residential electrical work across Greater Montreal.</p>
    <div class="benefits-grid">
      <?php
      $more = [
        ['Electrical Panel Upgrades',   'Upgrade your 60A or 100A panel to a modern 200A service &mdash; safely, up to code, and with minimal disruption to your home.'],
        ['EV Charger Installation',     'Level 2 (240V) EV charging station installation for all major brands. Hydro-Quebec rebate assistance available.'],
        ['Whole-Home Surge Protection', 'Protect your appliances, electronics, and smart devices from damaging power surges with a whole-home protector.'],
        ['Outlet &amp; Switch Upgrades','Add new outlets, USB outlets, or GFCI-protected outlets anywhere in your home. Switch replacements and smart switch installs too.'],
        ['Smoke &amp; CO Detector Wiring', 'Hardwired smoke and carbon monoxide detector installation &mdash; interconnected and code-compliant throughout your home.'],
        ['Rewiring &amp; Diagnostics',  'Knob-and-tube or aluminum wiring? We assess, advise, and rewire safely &mdash; bringing your home up to current Quebec electrical standards.'],
      ];
      foreach ($more as $item): ?>
      <div class="benefit-card">
        <div class="benefit-icon-wrap">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="var(--blue)" stroke-width="2.2"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>
        </div>
        <div class="benefit-body">
          <h4><?= $item[0] ?></h4>
          <p><?= $item[1] ?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <div style="text-align:center;margin-top:2.5rem;">
      <a href="/pages/contact.php" class="btn btn-primary btn-lg">Book an Appointment</a>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>