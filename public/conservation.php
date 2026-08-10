<?php $pageTitle = "Conservation — Protecting Wallacea | Pulisanbay";
$pageDescription = "Learn about Pulisanbay's conservation programs — Wallace Conservation Licoupang (WCL) and 3R waste management initiatives protecting North Sulawesi's biodiversity.";
$navStyle = ""; ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <?php include __DIR__ . '/../includes/head.php'; ?>
  <link rel="stylesheet"
    href="/assets/<?= $isProd ? 'dist/css/conservation-enhanced.min.css' : 'css/conservation-enhanced.css' ?>" />
</head>

<body>
  <?php include __DIR__ . '/../includes/navbar.php'; ?>
  <?php
  $heroImage = '/assets/images/conservation/conservation-hero.webp';
  $heroTitle = 'Conservation';
  $heroSubtitle = 'At Pulisanbay, conservation isn\'t a side project — it is the very foundation upon which everything is built.';
  include __DIR__ . '/../includes/hero.php';
  ?>

  <!-- WALLACE CONSERVATION LICOUPANG -->
  <section class="section-lg section-bg-white">
    <div class="container">
      <div class="split-section" style="align-items: start;">
        <div><span class="section-label">Research &amp; <span
              style="color: rgba(140, 198, 64, 1);">Education</span></span>
          <h2 class="reveal reveal-delay-1">Wallace Conservation Licoupang</h2>
          <p class="reveal reveal-delay-2" style="color:var(--slate);margin-bottom:1.5rem;">Named in honor of Alfred
            Russel Wallace — the naturalist
            who first documented the extraordinary biodiversity of this region — the Wallace Conservation Licoupang
            (WCL) serves as Pulisanbay's dedicated center for ecosystem education and regional biodiversity research.
          </p>
          <p class="reveal reveal-delay-3" style="color:var(--slate);margin-bottom:1.5rem;">WCL conducts field studies
            on endemic species, hosts
            educational programs for visitors and local students, and collaborates with international conservation
            organizations to protect the Wallacea bioregion's unique ecological heritage.</p>
          <p class="reveal reveal-delay-4" style="color:var(--slate);margin-bottom:2rem;">Guests are invited to
            participate in guided conservation
            walks, attend wildlife briefings, and even contribute to citizen science projects during their stay.</p>
          <a target="_blank" href="https://indonesiabiru.org/our-projects#e850b215-d1bb-4628-bcfe-7fb9dd046fc8"
            class="btn-cta-dark reveal reveal-delay-5" style="background: var(--forest-green);">More About WCL <i
              class="fas fa-arrow-right"></i></a>
        </div>
        <div>
          <div class="overlap-gallery">
            <div class="overlap-img overlap-main">
              <img src="/assets/images/conservation/WCL-rangers.webp" alt="WCL Rangers">
            </div>
            <div class="overlap-img overlap-sub1">
              <img src="/assets/images/conservation/hidden-camera.webp" alt="Tree Tagging">
            </div>
            <div class="overlap-img overlap-sub2">
              <img src="/assets/images/conservation/tree-tagging.webp" alt="Hidden Camera">
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- SUSTAINABILITY — 3R Staggered Cards -->
  <section class="cons-3r" id="sustainability">
    <div class="cons-3r__inner">
      <div class="cons-3r__header">
        <span class="section-label">Sustainability</span>
        <h2 class="reveal reveal-delay-1">3R Initiatives</h2>
        <p class="reveal reveal-delay-2">Reduce. Reuse. Recycle. Our comprehensive approach to environmental stewardship
          ensures that every aspect of
          Pulisanbay's operation treads lightly on the earth.</p>
      </div>

      <div class="cons-3r__grid">
        <!-- Card 1 — Reduce -->
        <div class="cons-3r__card">
          <div class="cons-3r__card-content">
            <span class="cons-3r__number"
              style="background-image: linear-gradient(135deg, var(--forest-green), #22C55E);">01</span>
            <h3>Reduce</h3>
            <p>Minimizing waste generation through thoughtful procurement, eliminating single-use plastics, and adopting
              sustainable building materials sourced from the region. Every operational decision is guided by its
              environmental footprint.</p>
          </div>
          <div class="cons-3r__card-img">
            <img src="/assets/images/conservation/reduce.webp" alt="Reduce initiatives at Pulisanbay">
          </div>
        </div>

        <!-- Card 2 — Reuse -->
        <div class="cons-3r__card">
          <div class="cons-3r__card-content">
            <span class="cons-3r__number"
              style="background-image: linear-gradient(135deg, var(--oceanic-turquoise), var(--deep-sea));">02</span>
            <h3>Reuse</h3>
            <p>Implementing creative reuse programs — from composting organic waste for resort gardens to repurposing
              construction materials for community projects.</p>
          </div>
          <div class="cons-3r__card-img">
            <img src="/assets/images/conservation/reuse.webp" alt="Reuse initiatives at Pulisanbay">
          </div>
        </div>

        <!-- Card 3 — Recycle -->
        <div class="cons-3r__card">
          <div class="cons-3r__card-content">
            <span class="cons-3r__number"
              style="background-image: linear-gradient(135deg, var(--savanna-gold), #B8860B);">03</span>
            <h3>Recycle</h3>
            <p>State-of-the-art waste processing facilities ensure that recyclable materials are properly sorted,
              processed, and reintroduced into the supply chain.</p>
          </div>
          <div class="cons-3r__card-img">
            <img src="/assets/images/conservation/recycle.webp" alt="Recycle initiatives at Pulisanbay">
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- FOREST STEWARDSHIP — Immersive Dark Layout -->
  <section class="cons-forest" id="forest-stewardship">
    <div class="cons-forest__inner">
      <!-- Text panel — left side -->
      <div class="cons-forest__text-panel">
        <div class="cons-forest__text-inner">
          <span class="section-label">Forest Stewardship</span>
          <h2 class="reveal reveal-delay-1">Protecting the Protected Forest</h2>
          <p class="reveal reveal-delay-2">Pulisanbay's development is intrinsically linked to the preservation of the
            surrounding protected forest —
            a vital habitat for endemic species and a crucial carbon sink for the region.</p>
          <p class="reveal reveal-delay-3">Through active reforestation programs, anti-poaching patrols with trained
            local rangers, and partnerships
            with international conservation bodies, we ensure that our presence enhances — rather than diminishes — the
            ecological integrity of this irreplaceable landscape.</p>

          <div class="cons-forest__stats">
            <div class="cons-forest__stat">
              <span class="cons-forest__stat-num">500+</span>
              <span class="cons-forest__stat-label">Hectares Protected</span>
            </div>
            <div class="cons-forest__stat">
              <span class="cons-forest__stat-num">24/7</span>
              <span class="cons-forest__stat-label">Ranger Patrols</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Image panel — right side -->
      <div class="cons-forest__img-panel">
        <img src="/assets/images/conservation/protected-forest.webp" alt="Protected forest at Pulisanbay">
      </div>
    </div>
  </section>

  <!-- UNSRAT PARTNERSHIP — Land Adventures Layout -->
  <section class="cons-unsrat" id="unsrat-partnership">
    <div class="cons-unsrat__inner">

      <!-- Column 1: Text + Image 1 below -->
      <div class="cons-unsrat__content">
        <span class="section-label">Academic Partnership</span>
        <h2 class="reveal reveal-delay-1">Pulisanbay &times; Universitas Sam Ratulangi</h2>
        <p class="reveal reveal-delay-2">The strategic partnership between Pulisanbay and Universitas Sam Ratulangi
          (UNSRAT) strengthens conservation
          efforts through the integration of academic research capabilities and regenerative ecotourism management.</p>

        <!-- Image 1 below text -->
        <div class="cons-unsrat__img-stack cons-unsrat__img-stack--left" style="margin-top: 3rem;">
          <div class="cons-unsrat__img-main">
            <img src="/assets/images/conservation/research-activity.webp" style="aspect-ratio: 2/1;"
              alt="Camera trap research at Pulisanbay">
          </div>
        </div>

        <!-- Image 2 below image 1 -->
        <div class="cons-unsrat__img-stack cons-unsrat__img-stack--left" style="margin-top: 2rem;">
          <div class="cons-unsrat__img-main">
            <img src="/assets/images/conservation/research-activity2.webp" style="aspect-ratio: 2/1;"
              alt="WCL Rangers in the field">
          </div>
        </div>
      </div>

      <!-- Column 2: Image 2 + Caption + Programs -->
      <div class="cons-unsrat__img-col">
        <div class="cons-unsrat__img-stack cons-unsrat__img-stack--right">
          <div class="cons-unsrat__img-main">
            <img src="/assets/images/conservation/tree-tagging.webp" alt="Field research with UNSRAT students">
          </div>
        </div>
        <p class="cons-unsrat__img-caption">Collaborative field research for biodiversity protection</p>

        <!-- Programs below image -->
        <div class="cons-unsrat__programs">
          <!-- Program 1 -->
          <div class="cons-unsrat__program">
            <div class="cons-unsrat__program-icon">
              <i class="fas fa-user-graduate"></i>
            </div>
            <div>
              <div class="cons-unsrat__program-title">Internship &amp; Field Conservation</div>
              <p class="cons-unsrat__program-desc">Forestry and environmental students participate directly in
                permaculture management, eco-trail maintenance, and forest exploration — building practical
                conservation skills while learning to live in harmony with nature.</p>
            </div>
          </div>

          <!-- Program 2 -->
          <div class="cons-unsrat__program">
            <div class="cons-unsrat__program-icon">
              <i class="fas fa-microscope"></i>
            </div>
            <div>
              <div class="cons-unsrat__program-title">Scientific Research &amp; Endemic Wildlife Monitoring</div>
              <p class="cons-unsrat__program-desc">Collaborative research with Wallace Conservation Licoupang uses
                camera traps to document and confirm the presence of protected endemic species such as the Yaki
                (Macaca nigra). This scientific data is critical for shaping effective biodiversity protection
                strategies in the Likupang region.</p>
            </div>
          </div>
        </div>
      </div>

    </div>
  </section>


  <?php $ctaTitle = "Join the Conservation Movement";
  $ctaText = "Your visit to Pulisanbay directly supports the preservation of one of Earth's most precious ecosystems.";
  $ctaLabel = "Get Involved";
  $ctaGradient = "linear-gradient(135deg,var(--forest-green),var(--deep-sea))";
  include __DIR__ . '/../includes/cta-banner.php'; ?>
  <?php include __DIR__ . '/../includes/footer.php'; ?>
  <script src="/assets/<?= $isProd ? 'dist/js/main.min.js' : 'js/main.js' ?>"></script>
</body>

</html>