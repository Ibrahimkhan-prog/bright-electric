<?php
$pageTitle = 'Careers';
$pageDesc  = 'Join the Bright-Electric Home Services team — licensed electricians wanted in Greater Montreal.';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="page-hero">
  <div class="container">
    <div class="breadcrumb"><a href="/index.php">Home</a> &rsaquo; Careers</div>
    <h1 class="hero-title" style="font-size:2.2rem">Join Our Team</h1>
    <p class="hero-body" style="max-width:580px">We're always looking for skilled, licensed electricians who take pride in their work and want to be part of a growing team in Greater Montreal.</p>
  </div>
</section>

<section style="padding:72px 0;background:#fff;">
  <div class="container" style="max-width:900px;">

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:2rem;margin-bottom:3.5rem;">
      <?php $perks = [
        ['&#9889;', 'Steady Work', 'Full-time positions with consistent schedules across Greater Montreal residential projects.'],
        ['&#128176;', 'Competitive Pay', 'Above-market wages based on experience, plus performance incentives.'],
        ['&#128296;', 'Quality Tools', 'We equip our team with everything needed to do the job right the first time.'],
        ['&#11088;', 'Great Culture', 'A respectful, professional environment where your skills and opinions are valued.'],
      ]; foreach ($perks as $p): ?>
      <div style="background:var(--off-white);border:1px solid var(--gray-200);border-radius:var(--radius-lg);padding:1.75rem;">
        <div style="font-size:2rem;margin-bottom:.75rem;"><?= $p[0] ?></div>
        <h3 style="font-size:1rem;font-weight:800;color:var(--dark);margin-bottom:.5rem;"><?= $p[1] ?></h3>
        <p style="font-size:.88rem;color:var(--gray-600);line-height:1.7;"><?= $p[2] ?></p>
      </div>
      <?php endforeach; ?>
    </div>

    <h2 style="font-size:1.4rem;font-weight:800;color:var(--dark);margin-bottom:1rem;">What We're Looking For</h2>
    <ul style="margin-bottom:2.5rem;">
      <?php $reqs = [
        'Valid Quebec electrician licence (licence RBQ) — required',
        'Experience with residential electrical work (pot lights, panels, wiring)',
        'Reliable, punctual, and professional attitude',
        'Clean driving record and own transportation',
        'Ability to work independently and as part of a team',
        'French or English fluency (bilingual is an asset)',
      ]; foreach ($reqs as $r): ?>
      <li style="padding:.5rem 0 .5rem 1.5rem;position:relative;font-size:.92rem;color:var(--gray-800);border-bottom:1px solid var(--gray-100);">
        <span style="position:absolute;left:0;color:var(--blue);font-weight:700;">&#10003;</span>
        <?= $r ?>
      </li>
      <?php endforeach; ?>
    </ul>

    <div style="background:var(--blue);border-radius:var(--radius-lg);padding:2.5rem;text-align:center;color:#fff;">
      <h3 style="font-size:1.3rem;font-weight:800;margin-bottom:.75rem;">Interested? Get In Touch</h3>
      <p style="color:rgba(255,255,255,.85);margin-bottom:1.5rem;max-width:480px;margin-left:auto;margin-right:auto;">Send us a message through our contact page or call us directly. Include your experience and licence number and we'll get back to you promptly.</p>
      <a href="/pages/contact.php" class="btn btn-white btn-lg">Apply Now</a>
    </div>

  </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>