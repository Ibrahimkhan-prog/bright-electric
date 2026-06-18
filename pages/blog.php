<?php
$pageTitle = 'Blog';
$pageDesc  = 'Electrical tips, news and insights from Bright-Electric Home Services in Greater Montreal.';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="page-hero">
  <div class="container">
    <div class="breadcrumb"><a href="/index.php">Home</a> &rsaquo; Blog</div>
    <h1 class="hero-title" style="font-size:2.2rem">Electrical Tips &amp; Insights</h1>
    <p class="hero-body" style="max-width:580px">Advice from our certified electricians to help Montreal homeowners make smarter decisions about their home's electrical systems.</p>
  </div>
</section>

<section style="padding:72px 0;background:#fff;">
  <div class="container" style="max-width:960px;">
    <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:2rem;">

      <?php $posts = [
        ['How Many Pot Lights Do You Need Per Room?', 'A practical guide to calculating the right number of recessed lights for living rooms, kitchens, bedrooms, and basements &mdash; based on ceiling height and room size.', '5 min read'],
        ['Pot Lights vs. Chandeliers: Which Is Right for Your Space?', 'Both are popular choices, but the right option depends on your ceiling height, room size, and the ambiance you want to create. Here\'s how to decide.', '4 min read'],
        ['The Complete Guide to Baseboard Heater Installation in Quebec', 'Everything Montreal homeowners need to know about sizing, wiring, thermostat options, and code requirements for electric baseboard heaters.', '6 min read'],
        ['When Should You Upgrade Your Electrical Panel?', 'Signs your 100A panel is no longer keeping up with your home\'s demand &mdash; and what a 200A upgrade involves.', '4 min read'],
        ['LED Pot Lights: What Colour Temperature Should You Choose?', '2700K, 3000K, or 4000K? The difference matters more than most homeowners realize. Here\'s a simple breakdown for each room.', '3 min read'],
        ['Do You Need a Permit for Electrical Work in Quebec?', 'A quick overview of which residential electrical jobs require a permit in Quebec and what happens when you skip one.', '4 min read'],
      ]; foreach ($posts as $post): ?>
      <div style="border:1px solid var(--gray-200);border-radius:var(--radius-lg);padding:1.75rem;transition:box-shadow .2s;" onmouseover="this.style.boxShadow='var(--shadow)'" onmouseout="this.style.boxShadow='none'">
        <span style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:var(--blue);"><?= $post[2] ?></span>
        <h3 style="font-size:1rem;font-weight:800;color:var(--dark);margin:.6rem 0 .75rem;line-height:1.4;"><?= $post[0] ?></h3>
        <p style="font-size:.86rem;color:var(--gray-600);line-height:1.7;"><?= $post[1] ?></p>
      </div>
      <?php endforeach; ?>

    </div>

    <div style="text-align:center;margin-top:3rem;padding:2rem;background:var(--blue-light);border-radius:var(--radius-lg);">
      <p style="color:var(--blue);font-weight:700;margin-bottom:1rem;">Have a question about your home's electrical system?</p>
      <a href="/pages/contact.php" class="btn btn-primary">Ask Our Electricians</a>
    </div>

  </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>