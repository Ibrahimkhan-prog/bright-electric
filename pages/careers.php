<?php
$pageTitle = 'Careers';
$pageDesc  = 'Join the Bright-Electric Home Services team in Greater Montreal.';
require_once __DIR__ . '/../includes/header.php';
?>
<section class="page-hero">
  <div class="container">
    <div class="breadcrumb"><a href="/index.php">Home</a> › Careers</div>
    <h1 class="hero-title" style="font-size:2rem">Join Our Team</h1>
    <p class="hero-body" style="max-width:560px">We're always looking for talented, motivated individuals to join the Bright-Electric family.</p>
  </div>
</section>
<section style="padding:72px 0">
  <div class="container" style="max-width:800px">
    <h2 style="font-size:1.3rem;font-weight:800;margin-bottom:1.25rem">Why Work With Us?</h2>
    <ul style="display:flex;flex-direction:column;gap:.65rem;margin-bottom:2rem">
      <?php foreach (['Competitive wages and benefits','Company vehicle provided','Ongoing training and certifications','Supportive, team-oriented culture','Stable year-round employment in Greater Montreal'] as $item): ?>
      <li style="display:flex;align-items:center;gap:.75rem;font-size:.95rem;color:var(--gray-800)">
        <span style="width:22px;height:22px;border-radius:50%;background:var(--blue);color:#fff;display:flex;align-items:center;justify-content:center;font-size:.7rem;font-weight:700;flex-shrink:0">✓</span>
        <?= htmlspecialchars($item) ?>
      </li>
      <?php endforeach ?>
    </ul>
    <p style="color:var(--gray-600);margin-bottom:2rem">Send your resume to <a href="mailto:info@electrika.ca" style="color:var(--blue);font-weight:600">info@electrika.ca</a> or use the contact form below.</p>
    <a href="/pages/contact.php" class="btn btn-primary">Send Your Resume</a>
  </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
