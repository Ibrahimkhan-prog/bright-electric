<?php
$pageTitle = 'FAQ';
$pageDesc  = 'Frequently asked questions about Bright-Electric Home Services — electrical installations in Greater Montreal.';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="page-hero">
  <div class="container">
    <div class="breadcrumb"><a href="/index.php">Home</a> &rsaquo; FAQ</div>
    <h1 class="hero-title" style="font-size:2.2rem">Frequently Asked Questions</h1>
    <p class="hero-body" style="max-width:580px">Everything you need to know about our electrical services, pricing, and process.</p>
  </div>
</section>

<section style="padding:72px 0;background:#fff;">
  <div class="container" style="max-width:800px;">

    <?php $faqs = [
      ['How much does pot light installation cost?',
       'The cost depends on the number of lights, ceiling type, and existing wiring. We provide a free on-site quote before any work begins so you know the exact price upfront — no surprises.'],
      ['How long does a pot light installation take?',
       'Most residential pot light jobs are completed in a single day. A typical room with 6–8 pot lights takes 2–4 hours depending on ceiling access and wiring conditions.'],
      ['Do you need to cut into my drywall?',
       'For new pot light installations we make small circular cuts for each fixture. For retrofit replacements of existing fixtures, there is no additional drywall work needed. We always leave the work area clean.'],
      ['Can you install a chandelier in any ceiling?',
       'Yes. We assess the ceiling structure before installation. For heavy chandeliers we install a proper support brace to ensure it is safely anchored — your ceiling type does not limit what we can install.'],
      ['Do baseboard heaters require a dedicated circuit?',
       'Yes. Electric baseboard heaters require a dedicated 240V circuit from your electrical panel. We handle all wiring and panel work as part of the installation.'],
      ['Are your electricians licensed in Quebec?',
       'Absolutely. All our technicians hold valid Quebec electrical licences (licence RBQ) and carry full liability insurance. We comply with all provincial electrical codes.'],
      ['Do you offer emergency electrical service?',
       'Yes. Our emergency line is available 24 hours a day, 7 days a week — including holidays. Call (514) 768-7778 any time.'],
      ['Do you provide free quotes?',
       'Yes. We offer free on-site assessments and quotes for all residential electrical work. Contact us to schedule yours.'],
      ['What areas do you serve?',
       'We serve Greater Montreal, Laval, the West Island, and the South Shore — including Lasalle, Verdun, NDG, Westmount, Lachine, DDO, Kirkland, Beaconsfield, Brossard, Longueuil, and surrounding areas.'],
      ['Can I supply my own light fixture or chandelier?',
       'Yes. You are welcome to purchase your own fixture and we will install it. Just make sure it is rated for the location (indoor/outdoor/wet) and we will handle everything else.'],
    ]; ?>

    <?php foreach ($faqs as $i => $faq): ?>
    <div style="border:1px solid var(--gray-200);border-radius:var(--radius-lg);margin-bottom:1rem;overflow:hidden;">
      <button onclick="this.parentElement.classList.toggle('faq-open')"
              style="width:100%;text-align:left;padding:1.25rem 1.5rem;background:none;border:none;cursor:pointer;display:flex;justify-content:space-between;align-items:center;font-size:.97rem;font-weight:700;color:var(--dark);">
        <?= $faq[0] ?>
        <svg style="flex-shrink:0;transition:transform .25s;margin-left:1rem;" class="faq-arrow" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--blue)" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
      </button>
      <div class="faq-answer" style="max-height:0;overflow:hidden;transition:max-height .35s ease,padding .35s ease;">
        <p style="padding:0 1.5rem 1.25rem;font-size:.92rem;color:var(--gray-600);line-height:1.75;"><?= $faq[1] ?></p>
      </div>
    </div>
    <?php endforeach; ?>

    <style>
      .faq-open .faq-answer { max-height:400px !important; }
      .faq-open .faq-arrow { transform: rotate(180deg); }
    </style>

    <div style="text-align:center;margin-top:3rem;">
      <p style="color:var(--gray-600);margin-bottom:1.25rem;">Still have a question? We're happy to help.</p>
      <a href="/pages/contact.php" class="btn btn-primary btn-lg">Contact Us</a>
    </div>

  </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>