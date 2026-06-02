<?php
$pageTitle = 'Blog';
$pageDesc  = 'Tips, news, and advice from the Bright-Electric Home Services team.';
require_once __DIR__ . '/../includes/header.php';

$posts = [
  ['Why Every Montreal Homeowner Needs a Standby Generator',   'Power outages are increasing across Quebec. Here\'s why a Generac standby generator is the smartest investment you can make.',   '2026-04-15'],
  ['Heat Pump vs. Central Air: What\'s Right for Your Home?',  'We break down the pros and cons of each system to help you make the best decision for your budget and comfort.',               '2026-03-28'],
  ['Top 5 Signs Your Electrical Panel Needs an Upgrade',       'Tripping breakers? Flickering lights? Your panel might be telling you something important.',                                   '2026-03-10'],
  ['EV Charger Installation: What to Expect',                   'Everything you need to know before booking your Level 2 home charger installation with Bright-Electric.',                            '2026-02-22'],
];
?>
<section class="page-hero">
  <div class="container">
    <div class="breadcrumb"><a href="/index.php">Home</a> › Blog</div>
    <h1 class="hero-title" style="font-size:2rem">Blog &amp; Resources</h1>
  </div>
</section>
<section style="padding:72px 0">
  <div class="container">
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:1.5rem">
      <?php foreach ($posts as $post): ?>
      <article style="background:#fff;border:1px solid var(--gray-200);border-radius:var(--radius-lg);overflow:hidden;transition:box-shadow .22s,transform .22s" onmouseover="this.style.boxShadow='0 8px 32px rgba(0,0,0,.12)';this.style.transform='translateY(-3px)'" onmouseout="this.style.boxShadow='';this.style.transform=''">
        <div style="height:140px;background:linear-gradient(135deg,var(--navy),var(--blue));display:flex;align-items:center;justify-content:center;font-size:2.5rem">⚡</div>
        <div style="padding:1.5rem">
          <p style="font-size:.75rem;color:var(--gray-400);margin-bottom:.5rem;font-weight:600"><?= $post[2] ?></p>
          <h3 style="font-size:.97rem;font-weight:700;margin-bottom:.6rem;color:var(--dark);line-height:1.4"><?= htmlspecialchars($post[0]) ?></h3>
          <p style="font-size:.84rem;color:var(--gray-600);margin-bottom:1rem;line-height:1.6"><?= htmlspecialchars($post[1]) ?></p>
          <a href="/pages/contact.php" class="btn btn-outline btn-sm">Read More</a>
        </div>
      </article>
      <?php endforeach ?>
    </div>
  </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
