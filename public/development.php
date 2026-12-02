<?php $pageTitle = "Development — Building the Future | Pulisanbay";
$pageDescription = "Follow the progress of KEK Likupang's infrastructure development — from road improvements to the visionary International Marina at Pulisanbay.";
$navStyle = ""; ?>
<!DOCTYPE html>
<html lang="en">

<head><?php include __DIR__ . '/../includes/head.php'; ?>
  <link rel="stylesheet"
    href="/assets/<?= $isProd ? 'dist/css/culture-enhanced.min.css' : 'css/culture-enhanced.css' ?>" />
</head>

<body>
  <?php include __DIR__ . '/../includes/navbar.php'; ?>
  <?php
  $heroImage = '/assets/images/development/SEZ LIK_View A_Final.webp';
  $heroTitle = 'Development';
  $heroSubtitle = 'Transforming a vision into reality — building world-class infrastructure that harmonizes with the natural landscape of Pulisan Bay.';
  include __DIR__ . '/../includes/hero.php';
  ?>

  <section class="section-lg section-bg-white">
    <div class="container">
      <div class="section-header"><span class="section-label">Current Development</span>
        <h2 class="reveal reveal-delay-1">Infrastructure Development</h2>
        <p class="reveal reveal-delay-2">The KEK Likupang Special Economic Zone is advancing steadily — with careful
          attention to environmental
          integration at every stage.</p>
      </div>
      <div class="grid-2">
        <div class="reveal reveal-delay-2 card" style="border-top: 3px solid var(--oceanic-turquoise);">
          <div class="card-body" style="padding:2.5rem;">
            <div style="display:flex;align-items:center;gap:12px;margin-bottom:1.25rem;">
              <div
                style="width:48px;height:48px;background:linear-gradient(135deg,var(--oceanic-turquoise),var(--deep-sea));display:flex;align-items:center;justify-content:center;">
                <i class="fas fa-road" style="color:var(--white);"></i>
              </div>
              <h3 style="margin:0;">Road Network</h3>
            </div>
            <p style="color:var(--slate);">Major improvements to the regional road network connecting Sam Ratulangi
              Airport to the KEK Likupang area.</p>
            <!-- <div style="margin-top:1.5rem;display:flex;align-items:baseline;gap:0.5rem;">
              <span
                style="font-family:'Cormorant Garamond',serif;font-size:2.5rem;font-weight:600;color:var(--oceanic-turquoise);line-height:1;">75%</span>
              <span
                style="font-size:0.8rem;color:var(--light-slate);letter-spacing:0.06em;text-transform:uppercase;">Complete</span>
            </div> -->
          </div>
        </div>
        <div class="reveal reveal-delay-2 card" style="border-top: 3px solid var(--forest-green);">
          <div class="card-body" style="padding:2.5rem;">
            <div style="display:flex;align-items:center;gap:12px;margin-bottom:1.25rem;">
              <div
                style="width:48px;height:48px;background:linear-gradient(135deg,var(--forest-green),#22C55E);display:flex;align-items:center;justify-content:center;">
                <i class="fas fa-bolt" style="color:var(--white);"></i>
              </div>
              <h3 style="margin:0;">Utilities</h3>
            </div>
            <p style="color:var(--slate);">Comprehensive utilities infrastructure including reliable electricity, clean
              water, and telecommunications.</p>
          </div>
        </div>
        <div class="reveal reveal-delay-2 card" style="border-top: 3px solid var(--savanna-gold);">
          <div class="card-body" style="padding:2.5rem;">
            <div style="display:flex;align-items:center;gap:12px;margin-bottom:1.25rem;">
              <div
                style="width:48px;height:48px;background:linear-gradient(135deg,var(--savanna-gold),#B8860B);display:flex;align-items:center;justify-content:center;">
                <i class="fas fa-building" style="color:var(--white);"></i>
              </div>
              <h3 style="margin:0;">Resort Facilities</h3>
            </div>
            <p style="color:var(--slate);">Construction of premium resort facilities including The Pulisan
              accommodation, dining venues, and wellness center.</p>
            <!-- <div style="margin-top:1.5rem;display:flex;align-items:baseline;gap:0.5rem;">
              <span
                style="font-family:'Cormorant Garamond',serif;font-size:2.5rem;font-weight:600;color:var(--savanna-gold);line-height:1;">45%</span>
              <span
                style="font-size:0.8rem;color:var(--light-slate);letter-spacing:0.06em;text-transform:uppercase;">Complete</span>
            </div> -->
          </div>
        </div>
        <div class="reveal reveal-delay-2 card" style="border-top: 3px solid #7C3AED;">
          <div class="card-body" style="padding:2.5rem;">
            <div style="display:flex;align-items:center;gap:12px;margin-bottom:1.25rem;">
              <div
                style="width:48px;height:48px;background:linear-gradient(135deg,#7C3AED,#A855F7);display:flex;align-items:center;justify-content:center;">
                <i class="fas fa-tree" style="color:var(--white);"></i>
              </div>
              <h3 style="margin:0;">Conservation Zones</h3>
            </div>
            <p style="color:var(--slate);">Formal delineation and protection of conservation zones, wildlife corridors,
              and marine protected areas.</p>
            <!-- <div style="margin-top:1.5rem;display:flex;align-items:baseline;gap:0.5rem;">
              <span
                style="font-family:'Cormorant Garamond',serif;font-size:2.5rem;font-weight:600;color:#7C3AED;line-height:1;">85%</span>
              <span
                style="font-size:0.8rem;color:var(--light-slate);letter-spacing:0.06em;text-transform:uppercase;">Complete</span>
            </div> -->
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="section-lg" style="padding-bottom: 2rem;">
    <div class="container">
      <div class="section-header" style="margin-bottom: 2rem;">
        <span class="section-label">Master Plan</span>
        <h2 class="reveal reveal-delay-1">Development Area Plan</h2>
        <p class="reveal reveal-delay-2">A comprehensive overview of the planned infrastructure and facilities across
          the Pulisanbay landscape.</p>
      </div>
    </div>
  </section>

  <div style="width: 100%; line-height: 0;">
    <img src="/assets/images/development/pulisanbay-development-area-plan.webp" alt="Pulisanbay Development Area Plan"
      style="width: 100%; height: auto; display: block;">
  </div>

  <section class="section-lg section-bg-dark">
    <div class="container">
      <div class="section-header"><span class="section-label" style="color:var(--savanna-gold);">Looking
          Ahead</span>
        <h2 class="reveal reveal-delay-1">Long-Term Vision</h2>
        <p class="reveal reveal-delay-2">Beyond what stands today lies a bold vision for the future.</p>
      </div>
      <div class="grid-3">
        <div class="cult-echoes__card reveal reveal-delay-3" data-num="01">
          <div class="cult-echoes__icon"
            style="background-image: linear-gradient(135deg, var(--oceanic-turquoise), var(--deep-sea));">
            <i class="fas fa-ship"></i>
          </div>
          <h3>International Marina</h3>
          <p>A state-of-the-art marina welcoming international yachts and vessels.</p>
        </div>
        <div class="cult-echoes__card  reveal reveal-delay-4" data-num="02">
          <div class="cult-echoes__icon"
            style="background-image: linear-gradient(135deg, var(--forest-green), #22c55e);">
            <i class="fas fa-horse"></i>
          </div>
          <h3>Sports &amp; Equestrian</h3>
          <p>An integrated sports complex with equestrian facilities and fitness centers.</p>
        </div>
        <div class="cult-echoes__card  reveal reveal-delay-5" data-num="03">
          <div class="cult-echoes__icon"
            style="background-image: linear-gradient(135deg, var(--savanna-gold), #b8860b);">
            <i class="fas fa-people-roof"></i>
          </div>
          <h3>MICE Convention Center</h3>
          <p>International-standard convention center for global events.</p>
        </div>
      </div>
    </div>
  </section>

  <?php $ctaTitle = "Watch This Space";
  $ctaText = "The future of Pulisanbay is being built today. Explore partnership opportunities with us.";
  $ctaLabel = "Start Collaborating with Us";
  include __DIR__ . '/../includes/cta-banner.php'; ?>
  <?php include __DIR__ . '/../includes/footer.php'; ?>
  <script src="/assets/<?= $isProd ? 'dist/js/main.min.js' : 'js/main.js' ?>"></script>
</body>

</html>