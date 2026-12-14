<?php require_once 'includes/config.php'; include 'includes/header.php'; ?>

<!-- ── HERO ─────────────────────────────────────────────── -->
<section class="hero">
  <div class="hero-bg-shape"></div>
  <div class="hero-bg-dots"></div>
  <div class="container">
    <div class="hero-content">
      <div class="hero-left">
        <div class="hero-eyebrow">
          <span class="hero-eyebrow-dot"></span>
          <span><?= htmlspecialchars(get_setting('hero_badge','ISO Certified · Since 2005')) ?></span>
        </div>
        <h1><?php
          $h = get_setting('hero_heading','Ezee Racks suits to all stotres.');
          $parts = explode(' ', $h, 4);
          if(count($parts)>=2) {
            echo htmlspecialchars($parts[0].' '.($parts[1]??''));
            echo '<em>'.htmlspecialchars(implode(' ',array_slice($parts,2))).'</em>';
          } else echo htmlspecialchars($h);
        ?></h1>
        <p class="hero-desc"><?= htmlspecialchars(get_setting('hero_sub','India\'s premier manufacturer & distributor of storage rack systems.')) ?></p>
        <div class="hero-btns">
          <a href="pages/products.php" class="btn btn-red">Explore Products</a>
          <a href="pages/contact.php" class="btn btn-outline">Get Free Quote</a>
        </div>
        
      </div>
      <div class="hero-right">
        <div class="hero-img-card">
          <div class="hrc-title">Our Installations</div>
          <div class="hero-img-grid">
            <div class="hero-img-thumb"><img src="<?= $root ?>assets/images/gallery/03-supermarket-setup.jpg" alt="Supermarket Racks"></div>
            <div class="hero-img-thumb"><img src="<?= $root ?>assets/images/gallery/04-pharmacy-racks.jpg" alt="Pharmacy Racks"></div>
            <div class="hero-img-thumb"><img src="<?= $root ?>assets/images/gallery/01-ss-veg-racks.jpg" alt="Vegetable Racks"></div>
            <div class="hero-img-thumb"><img src="<?= $root ?>assets/images/gallery/06-school-racks.jpg" alt="School Racks"></div>
          </div>
          <div style="text-align:center;margin-top:1.2rem">
            <a href="pages/gallery.php" class="btn btn-red" style="font-size:.78rem;padding:.55rem 1.3rem">View All Projects →</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ── TICKER ─────────────────────────────────────────────── -->
<div class="ticker" aria-hidden="true">
  <div class="ticker-inner">
    <?php foreach(['Super Market Racks','Hyper Mart Racks','Pharmacy Racks','WineShop Racks','Warehouse Racks','Institution Racks','Free Site Survey','Custom Manufacturing','Pan-India Delivery','5-Year Warranty'] as $t): ?>
    <span class="ticker-item"><?= $t ?></span>
    <?php endforeach; ?>
  </div>
</div>


<!-- ── ABOUT ──────────────────────────────────────────────── -->
<section class="about-sec">
  <div class="container">
    <div class="about-grid">
      <div class="about-vis reveal" style="position:relative">
        <div class="about-img-real">
          <img src="<?= $root ?>assets/images/gallery/03-supermarket-setup.jpg" alt="Ezee Racks Installation">
        </div>
        <div class="about-badge"><div class="ab-num"><?= get_setting('stats_years','18') ?>+</div><div class="ab-lbl">Years of Excellence</div></div>
      </div>
      <div class="about-text reveal">
        <span class="sec-tag">Who We Are</span>
        <h2 class="sec-title" style="text-align:left"><?= htmlspecialchars(get_setting('about_heading','Built on Trust, Steel & Service')) ?></h2>
        <div class="divider left"></div>
        <p><?= htmlspecialchars(get_setting('about_text','Founded in 2005, Ezee Racks is one of South India\'s most trusted manufacturers and distributors of storage rack systems.')) ?></p>
        <p><?= htmlspecialchars(get_setting('about_text2','We serve clients across warehousing, retail, pharmaceutical, hospitality, and education sectors.')) ?></p>
        <div class="about-pts">
          <div class="apt"><div class="apt-ico">🏭</div><div class="apt-body"><strong>In-House Manufacturing</strong><span>Full CNC fabrication &amp; powder-coat finishing</span></div></div>
          <div class="apt"><div class="apt-ico">📐</div><div class="apt-body"><strong>Design to Delivery</strong><span>Site survey, design, manufacturing, installation</span></div></div>
          <div class="apt"><div class="apt-ico">🛡️</div><div class="apt-body"><strong>ISO Certified Quality</strong><span>IS-certified materials &amp; international standards</span></div></div>
          <div class="apt"><div class="apt-ico">🚚</div><div class="apt-body"><strong>Pan-India Delivery</strong><span>Teams across 50+ cities nationwide</span></div></div>
        </div>
        <div style="margin-top:1.8rem"><a href="pages/about.php" class="btn btn-red">Learn More About Us</a></div>
      </div>
    </div>
  </div>
</section>

<!-- ── SERVICES (limited by backend setting) ──────────────── -->
<?php
$services     = db_rows('SELECT * FROM services WHERE is_active=1 ORDER BY sort_order');
$services_lim = (int)get_setting('services_limit','4');
$services_shown = array_slice($services, 0, $services_lim);
?>
<section class="services-sec">
  <div class="container">
    <div class="sec-head reveal">
      <span class="sec-tag">What We Do</span>
      <h2 class="sec-title"><?= htmlspecialchars(get_setting('services_heading','Our Services')) ?></h2>
      <div class="divider"></div>
      <p class="sec-sub">From free site survey to professional installation — we handle every step of your storage solution.</p>
    </div>
    <div class="svc-grid reveal" style="grid-template-columns:repeat(<?= min($services_lim,4) ?>,1fr)">
      <?php foreach($services_shown as $s): ?>
      <div class="svc-card">
        <div class="svc-icon"><?= htmlspecialchars($s['icon']) ?></div>
        <div class="svc-title"><?= htmlspecialchars($s['title']) ?></div>
        <p class="svc-text"><?= htmlspecialchars($s['description']) ?></p>
      </div>
      <?php endforeach; ?>
    </div>
    <?php if(count($services) > $services_lim): ?>
    <div style="text-align:center;margin-top:2rem" class="reveal">
      <a href="pages/about.php#services" class="btn btn-outline">View All Services</a>
    </div>
    <?php endif; ?>
  </div>
</section>

<!-- ── STATS ──────────────────────────────────────────────── -->
<div class="stats-strip">
  <div class="container"> 
    <div class="stats-grid">
      <div class="stat-box"><div class="stat-num" data-count="<?= get_setting('stats_projects','500') ?>" data-suffix="+"><?= get_setting('stats_projects','500') ?>+</div><div class="stat-lbl">Projects Completed</div></div>
      <div class="stat-box"><div class="stat-num" data-count="<?= get_setting('stats_years','18') ?>" data-suffix="+"><?= get_setting('stats_years','18') ?>+</div><div class="stat-lbl">Years Experience</div></div>
      <div class="stat-box"><div class="stat-num" data-count="<?= get_setting('stats_cities','50') ?>" data-suffix="+"><?= get_setting('stats_cities','50') ?>+</div><div class="stat-lbl">Cities Served</div></div>
      <div class="stat-box"><div class="stat-num" data-count="<?= get_setting('stats_clients','1000') ?>" data-suffix="+"><?= get_setting('stats_clients','1000') ?>+</div><div class="stat-lbl">Happy Clients</div></div>
    </div>
  </div>
</div>

<!-- ── PRODUCTS (ordered: SuperMkt, HyperMart, Pharmacy, WineShop, Warehouse, Institution) ── -->
<section class="products-sec">
  <div class="container">
    <div class="sec-head reveal">
      <span class="sec-tag">What We Make</span>
      <h2 class="sec-title">Our Product Range</h2>
      <div class="divider"></div>
      <p class="sec-sub">Premium storage racks for every industry — fabricated with IS-certified steel, precision crafted, and backed by our warranty.</p>
    </div>
    <div class="filter-row reveal">
      <button class="fbtn active" data-filter="all">All Products</button>
      <?php $cats = db_rows('SELECT name FROM categories WHERE is_active=1 ORDER BY sort_order'); foreach($cats as $c): ?>
      <button class="fbtn" data-filter="<?= htmlspecialchars($c['name']) ?>"><?= htmlspecialchars($c['name']) ?></button>
      <?php endforeach; ?>
    </div>
    <div class="prod-grid">
      <?php foreach($products as $p): ?>
      <div class="prod-card reveal" data-cat="<?= htmlspecialchars($p['cat']) ?>">
        <div class="prod-img-wrap">
          <img src="<?= $root . htmlspecialchars($p['image_path'] ?: 'assets/images/products/supermarket-gondola-racks.jpg') ?>"
               alt="<?= htmlspecialchars($p['name']) ?>" loading="lazy">
          <div class="prod-cat-badge"><?= htmlspecialchars($p['cat']) ?></div>
          <?php if(!empty($p['warranty'])): ?><div class="prod-warranty-badge">🛡 <?= htmlspecialchars($p['warranty']) ?></div><?php endif; ?>
        </div>
        <div class="prod-body">
          <h3 class="prod-name"><?= htmlspecialchars($p['name']) ?></h3>
          <p class="prod-desc"><?= htmlspecialchars($p['short_desc']) ?></p>
          <ul class="prod-feats">
            <?php foreach(array_slice($p['features'],0,3) as $f): ?><li><?= htmlspecialchars($f) ?></li><?php endforeach; ?>
          </ul>
          <a href="pages/contact.php?product=<?= urlencode($p['name']) ?>" class="prod-link">Request Quote →</a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <div style="text-align:center;margin-top:2.5rem" class="reveal">
      <a href="pages/products.php" class="btn btn-outline">View All Products</a>
    </div>
  </div>
</section>

<!-- ── INDUSTRIES (image cards) ───────────────────────────── -->
<section class="ind-sec">
  <div class="container">
    <div class="sec-head reveal">
      <span class="sec-tag" style="background:rgba(255,255,255,.12);color:#fff">Sectors We Serve</span>
      <h2 class="sec-title light">Industries We Serve</h2>
      <div class="divider"></div>
      <p class="sec-sub light">From large hypermarkets to neighbourhood pharmacies — Ezee Racks has the right solution for your industry.</p>
    </div>
    <div class="ind-img-grid">
      <?php foreach($industries as $ind): ?>
      <a href="pages/industries.php" class="ind-img-card reveal">
        <div class="ind-img-wrap">
          <img src="<?= $root . htmlspecialchars($ind['image_path'] ?: 'assets/images/industries/supermarket.jpg') ?>"
               alt="<?= htmlspecialchars($ind['name']) ?>" loading="lazy">
          <div class="ind-img-overlay">
            <span class="ind-img-icon"><?= htmlspecialchars($ind['icon']) ?></span>
            <div class="ind-img-name"><?= htmlspecialchars($ind['name']) ?></div>
            <div class="ind-img-tag"><?= htmlspecialchars($ind['tagline']) ?></div>
          </div>
        </div>
      </a>
      <?php endforeach; ?>
    </div>
    <div style="text-align:center;margin-top:2.5rem" class="reveal">
      <a href="pages/industries.php" class="btn btn-white-outline">View All Industries</a>
    </div>
  </div>
</section>

<!-- ── CLIENT LOGO SLIDER (one at a time) ────────────────── -->
<?php $clients = db_rows('SELECT * FROM client_logos WHERE is_active=1 ORDER BY sort_order'); ?>
<?php if(!empty($clients)): ?>
<div class="clients-sec">
  <div class="container">
    <div class="clients-label">Trusted by Leading Businesses Across India</div>
    <div class="logo-single-slider" id="logoSlider">
      <button class="lss-prev" id="lssPrev" aria-label="Previous">&#8249;</button>
      <div class="lss-track">
        <?php foreach($clients as $i => $c): ?>
        <div class="lss-slide<?= $i===0 ? ' active' : '' ?>" data-idx="<?= $i ?>">
          <?php if(!empty($c['image_path'])): ?>
            <img src="<?= $root . htmlspecialchars($c['image_path']) ?>" alt="<?= htmlspecialchars($c['name']) ?>">
          <?php else: ?>
            <div class="logo-placeholder"><?= htmlspecialchars($c['name']) ?></div>
          <?php endif; ?>
          <div class="lss-name"><?= htmlspecialchars($c['name']) ?></div>
        </div>
        <?php endforeach; ?>
      </div>
      <button class="lss-next" id="lssNext" aria-label="Next">&#8250;</button>
      <div class="lss-dots">
        <?php foreach($clients as $i => $c): ?>
        <span class="lss-dot<?= $i===0 ? ' active' : '' ?>" data-idx="<?= $i ?>"></span>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</div>
<script>
(function(){
  const slides = document.querySelectorAll('.lss-slide');
  const dots   = document.querySelectorAll('.lss-dot');
  let cur = 0, timer;
  if (!slides.length) return;
  function goTo(n) {
    slides[cur].classList.remove('active');
    dots[cur] && dots[cur].classList.remove('active');
    cur = (n + slides.length) % slides.length;
    slides[cur].classList.add('active');
    dots[cur] && dots[cur].classList.add('active');
  }
  function startAuto() { timer = setInterval(() => goTo(cur + 1), 3000); }
  function stopAuto()  { clearInterval(timer); }
  document.getElementById('lssPrev').addEventListener('click', () => { stopAuto(); goTo(cur-1); startAuto(); });
  document.getElementById('lssNext').addEventListener('click', () => { stopAuto(); goTo(cur+1); startAuto(); });
  dots.forEach(d => d.addEventListener('click', () => { stopAuto(); goTo(+d.dataset.idx); startAuto(); }));
  const sl = document.getElementById('logoSlider');
  sl.addEventListener('mouseenter', stopAuto);
  sl.addEventListener('mouseleave', startAuto);
  startAuto();
})();
</script>
<?php endif; ?>

<!-- ── WHY US ─────────────────────────────────────────────── -->
<section class="why-sec">
  <div class="container">
    <div class="sec-head reveal">
      <span class="sec-tag">Our Edge</span>
      <h2 class="sec-title">Why Choose Ezee Racks?</h2>
      <div class="divider"></div>
    </div>
    <div class="why-grid">
      <?php $ws=[['🏭','Custom Manufacturing','Every rack fabricated in-house to your exact specs — zero off-the-shelf compromises.'],['🔩','Premium Steel','IS-certified high-tensile steel with powder-coat or galvanised finish throughout.'],['🚚','Pan-India Delivery','Dedicated logistics &amp; install teams across 50+ cities in India.'],['🛡️','5-Year Warranty','Structural warranty on all products — we stand behind every weld and bolt.'],['📐','Free Site Survey','Engineers visit your premises, assess needs, and design the ideal layout — free.'],['⏱️','On-Time Delivery','Storage downtime costs money. We commit to deadlines and honour them.'],['💬','After-Sales Support','Spare parts, modifications, and installation guidance — long after delivery.'],['💰','Factory-Direct Price','No middlemen markup — premium quality at the most competitive prices.']];
      foreach($ws as $w): ?>
      <div class="why-card reveal">
        <div class="why-icon"><?= $w[0] ?></div>
        <div class="why-title"><?= $w[1] ?></div>
        <p class="why-text"><?= $w[2] ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ── TESTIMONIALS ───────────────────────────────────────── -->
<section class="testi-sec">
  <div class="container">
    <div class="sec-head reveal">
      <span class="sec-tag">Client Stories</span>
      <h2 class="sec-title">What Our Clients Say</h2>
      <div class="divider"></div>
    </div>
    <div class="testi-grid">
      <?php foreach($testimonials as $t): ?>
      <div class="testi-card reveal">
        <div class="testi-qmark">"</div>
        <p class="testi-text"><?= htmlspecialchars($t['text']) ?></p>
        <div class="testi-stars"><?= str_repeat('★',$t['stars']??5) ?></div>
        <div class="testi-author">
          <div class="testi-av"><?= strtoupper(substr($t['name'],0,1).substr(strrchr($t['name'],' '),1,1)) ?></div>
          <div><div class="testi-name"><?= htmlspecialchars($t['name']) ?></div><div class="testi-co"><?= htmlspecialchars($t['co']??'') ?></div></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ── CTA ────────────────────────────────────────────────── -->
<div class="cta-banner">
  <div class="container">
    <div class="cta-inner">
      <div class="cta-text"><h2>Ready to Upgrade Your Storage?</h2><p>Free consultation &amp; site survey — no obligation, just expert advice.</p></div>
      <div class="cta-btns">
        <a href="pages/contact.php" class="btn btn-white">Get Free Quote</a>
        <a href="tel:+919876543210" class="btn btn-white-outline">📞 Call Now</a>
      </div>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
